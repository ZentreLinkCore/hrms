/**
 * Pure helpers for the conversation view (feed, rows, thread): time stamps, divider labels, read receipts and the
 * unread anchor. No Vue, no DOM, no network, so they are unit-testable.
 *
 * Wording and rules mirror the mobile app (ChatDateDivider, MessageHeader, MessageThreadPreview, readReceipts.ts,
 * firstUnreadMessage.ts), so a message reads the same on both.
 */
import type { MessageItem } from '../types/types.messages';

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const DAY_MS = 24 * 60 * 60 * 1000;

/** Optimistic messages carry Date.now() as their id; server ids are far smaller. */
export const isOptimisticId = (id: number | string): boolean => Number(id) > 1_000_000_000;

const toDate = (value: string | number | Date | null | undefined): Date | null => {
  if (value === null || value === undefined || value === '') return null;
  const date = value instanceof Date ? value : new Date(value);
  return Number.isNaN(date.getTime()) ? null : date;
};

const startOfDay = (date: Date): number => new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();

/** Whole calendar days from `date` to `now` (0 = same day, 1 = yesterday). */
const daysAgo = (date: Date, now: Date): number => Math.round((startOfDay(now) - startOfDay(date)) / DAY_MS);

export const formatClockTime = (date: Date): string => {
  const hours = date.getHours();
  const minutes = String(date.getMinutes()).padStart(2, '0');
  return `${hours % 12 === 0 ? 12 : hours % 12}:${minutes} ${hours < 12 ? 'AM' : 'PM'}`;
};

/** "Today at 2:30 PM", "Yesterday at 10:15 AM", "Sep 14 at 9:00 AM", "Sep 14, 2025 at 9:00 AM". */
export function formatMessageStamp(value: string | Date | null | undefined, now: Date = new Date()): string {
  const date = toDate(value);
  if (!date) return '';
  const clock = formatClockTime(date);
  const diff = daysAgo(date, now);
  if (diff === 0) return `Today at ${clock}`;
  if (diff === 1) return `Yesterday at ${clock}`;
  const day = `${MONTHS[date.getMonth()]} ${date.getDate()}`;
  return date.getFullYear() === now.getFullYear() ? `${day} at ${clock}` : `${day}, ${date.getFullYear()} at ${clock}`;
}

/** The pill above the first message of each day: "Today", "Yesterday", a weekday for 2-6 days ago, else "Sep 2, 2026". */
export function formatDateDividerLabel(value: string | Date | null | undefined, now: Date = new Date()): string {
  const date = toDate(value);
  if (!date) return 'Today';
  const diff = daysAgo(date, now);
  if (diff === 0) return 'Today';
  if (diff === 1) return 'Yesterday';
  if (diff >= 2 && diff <= 6) return WEEKDAYS[date.getDay()];
  return `${MONTHS[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
}

/** "Just now", "5m ago", "1:22 PM", "Yesterday, 1:22 PM", "Sep 16, 1:22 PM" (thread card). */
export function formatLastReplyTime(value: string | Date | null | undefined, now: Date = new Date()): string {
  const date = toDate(value);
  if (!date) return '';
  const minutes = Math.floor((now.getTime() - date.getTime()) / 60000);
  if (minutes < 1) return 'Just now';
  if (minutes < 60) return `${minutes}m ago`;
  const clock = formatClockTime(date);
  const diff = daysAgo(date, now);
  if (diff === 0) return clock;
  if (diff === 1) return `Yesterday, ${clock}`;
  return `${MONTHS[date.getMonth()]} ${date.getDate()}, ${clock}`;
}

export const isSameCalendarDay = (a: string | Date | null | undefined, b: string | Date | null | undefined): boolean => {
  const first = toDate(a);
  const second = toDate(b);
  return Boolean(first && second && startOfDay(first) === startOfDay(second));
};

/** Where a broadcast reply was also posted: "Also sent to the #general", "Also sent to {group}", "Also sent as direct message". */
export function alsoSentLabel(conversationType?: string | null, conversationName?: string | null): string {
  if (conversationType === 'direct' || conversationType === 'dm') return 'Also sent as direct message';
  if (conversationType === 'group') return `Also sent to ${conversationName || 'the group'}`;
  return `Also sent to the #${conversationName || 'channel'}`;
}

export const SYSTEM_EVENT_TEXT_REGEX =
  /(created|renamed the channel from|changed the channel description|archived|unarchived|joined|left|added to|was added to|were added to|removed from|was removed from|were removed from|promoted to|changed to member|demoted to|is now the lead admin|pinned a message|unpinned a message)(\s+|$|[.,!])/i;

export const isSystemEventMessage = (message: Partial<MessageItem> | null | undefined): boolean => {
  if (!message) return false;
  if (
    message.isSystem ||
    message.system ||
    message.is_system ||
    message.type === 'system' ||
    message.isSystemEvent ||
    message.is_system_event ||
    message.system_event
  ) {
    return true;
  }
  const text = message.text || (message as any).content || (message as any).body || '';
  if (!text) return false;
  return SYSTEM_EVENT_TEXT_REGEX.test(text);
};

export const isMessagePinned = (message: Partial<MessageItem> | null | undefined): boolean =>
  Boolean(message && (message.isPinned || message.is_pinned));

/** The thread summary of a root message, tolerant of the older field names. */
export function threadStatsOf(message: Partial<MessageItem>) {
  return {
    count: Number(message.threadCount ?? message.reply_count ?? message.thread_reply_count ?? 0) || 0,
    lastReplyAt: message.threadLastReplyAt ?? null,
    lastReplyUser: message.threadLastReplyUser ?? null,
    lastReplyAvatar: message.threadLastReplyAvatar ?? null,
    participants: Array.isArray(message.threadParticipants) ? message.threadParticipants : [],
  };
}

/**
 * The first message the viewer had not read when the conversation was opened: from someone else, newer than the
 * last-read id, and not a system event. Their own messages never count. Returns null when nothing was unread.
 */
export function findFirstUnreadId(
  messages: Array<Partial<MessageItem>>,
  lastReadId: number,
  currentUserId?: number | string | null
): number | null {
  if (!lastReadId || lastReadId < 0) return null;
  for (const message of messages) {
    const id = Number(message.id);
    if (!id || isOptimisticId(id) || id <= lastReadId) continue;
    if (message.isSent || isSystemEventMessage(message)) continue;
    if (currentUserId !== null && currentUserId !== undefined && String(message.senderId) === String(currentUserId)) continue;
    return id;
  }
  return null;
}

// ─── Read receipts ("Seen by" avatars under a message) ───────────────────────────────────────────────────────────

export interface ReadReceipt {
  id: number;
  name: string;
  avatar?: string | null;
  last_read_message_id: number;
  seen_at?: string | null;
  seen_time?: string | null;
}

/** Read positions keyed by the reader's account id. */
export type ReadReceiptMap = Record<number, ReadReceipt>;

/**
 * Merges incoming read positions into the current ones. A position only moves forward: a stale page, a reconnect
 * refetch or an out-of-order `.MessagesRead` event with an older id is ignored, so an avatar never jumps back to an
 * older message. Returns `current` itself when nothing advanced.
 */
export function mergeReadReceipts(current: ReadReceiptMap, incoming: Array<Partial<ReadReceipt>> | undefined): ReadReceiptMap {
  if (!incoming || incoming.length === 0) return current;

  let next: ReadReceiptMap | null = null;
  for (const receipt of incoming) {
    const id = Number(receipt.id);
    const lastReadId = Number(receipt.last_read_message_id);
    if (!id || !lastReadId) continue;

    const existing = (next ?? current)[id];
    if (existing && existing.last_read_message_id >= lastReadId) continue;

    next = next ?? { ...current };
    next[id] = {
      ...existing,
      ...receipt,
      id,
      name: receipt.name ?? existing?.name ?? '',
      avatar: receipt.avatar ?? existing?.avatar ?? null,
      last_read_message_id: lastReadId,
    };
  }
  return next ?? current;
}

/** Turns the `.MessagesRead` payload (snake_case) into a receipt, or null when it carries no position. */
export function receiptFromReadEvent(payload: any): ReadReceipt | null {
  if (!payload || !payload.reader_id || !payload.last_read_id) return null;
  return {
    id: Number(payload.reader_id),
    name: payload.reader_name || '',
    avatar: payload.reader_avatar ?? null,
    last_read_message_id: Number(payload.last_read_id),
    seen_at: payload.seen_at ?? null,
    seen_time: payload.seen_time ?? null,
  };
}

/**
 * Messenger-style placement: each reader's avatar goes on the LATEST loaded message whose id is <= their read
 * position, never on every message they read. A reader whose latest read message is their own shows nothing there,
 * a position older than everything loaded places nothing, and optimistic rows or system events are never a target.
 */
export function placeSeenReaders(messages: MessageItem[], receipts: ReadReceiptMap): Map<number, ReadReceipt[]> {
  const placed = new Map<number, ReadReceipt[]>();
  const readers = Object.values(receipts);
  if (readers.length === 0 || messages.length === 0) return placed;

  const targets = messages
    .filter((m) => Number(m.id) > 0 && !isOptimisticId(m.id) && !isSystemEventMessage(m))
    .sort((a, b) => Number(a.id) - Number(b.id));
  if (targets.length === 0) return placed;

  for (const reader of readers) {
    let target: MessageItem | null = null;
    let lo = 0;
    let hi = targets.length - 1;
    while (lo <= hi) {
      const mid = (lo + hi) >> 1;
      if (Number(targets[mid].id) <= reader.last_read_message_id) {
        target = targets[mid];
        lo = mid + 1;
      } else {
        hi = mid - 1;
      }
    }
    if (!target) continue;
    if (target.senderId !== undefined && Number(target.senderId) === Number(reader.id)) continue;

    const list = placed.get(Number(target.id));
    if (list) list.push(reader);
    else placed.set(Number(target.id), [reader]);
  }

  placed.forEach((list) => list.sort((a, b) => (a.name || '').localeCompare(b.name || '')));
  return placed;
}
