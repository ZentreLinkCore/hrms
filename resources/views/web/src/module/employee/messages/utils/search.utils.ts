/**
 * Pure helpers for the Messages global search bar (navbar). No Vue, no DOM, no network, so they are unit-testable.
 *
 * Behavior mirrors the mobile app's MessagesSearchModal: typed modifiers (`has:file`, `is:pinned`, `during:7d`),
 * leading filters (`#channel`, `in:channel`, `@name`, `with:name`, `from:name`), a 300ms debounce, 30 per page,
 * and at most 6 recent searches.
 */
import { escapeHtml } from './markdown.utils';
import type { MessageConversation, SearchMessagesParams } from '../types/types.messages';

export const SEARCH_DEBOUNCE_MS = 300;
export const SEARCH_PAGE_SIZE = 30;
export const SEARCH_RECENTS_LIMIT = 6;
export const SEARCH_RECENT_PLACES_LIMIT = 8;

export type SearchFilterKind = 'channel' | 'person' | 'sender';

export interface SearchScopeFilters {
  /** A channel, or (when `type` is direct/dm) a direct-message partner. */
  channel: { id?: number; name: string; type?: string } | null;
  /** Restricts to one sender. `id`, when set, must be an ACCOUNT id, never a conversation id. */
  sender: { id?: number; name: string } | null;
  hasFile: boolean;
  isPinned: boolean;
  days: number | null;
}

export const isDirectType = (type?: string | null): boolean => type === 'direct' || type === 'dm';

export const hasActiveFilters = (filters: SearchScopeFilters): boolean =>
  Boolean(filters.channel || filters.sender || filters.hasFile || filters.isPinned || filters.days !== null);

/** A search runs for any non-blank text or any active filter, with no minimum length. */
export const hasSearchTarget = (query: string, filters: SearchScopeFilters): boolean =>
  query.trim().length > 0 || hasActiveFilters(filters);

export interface ExtractedModifiers {
  text: string;
  hasFile: boolean;
  isPinned: boolean;
  days: number | null;
}

/**
 * Pulls `has:file`, `is:pinned` and `during:Nd` out of the typed text, wherever they appear. The recognised tokens
 * are removed from `text`; the flags are only ever turned on here (removing a chip is the caller's job).
 */
export function extractModifiers(input: string): ExtractedModifiers {
  let text = input;
  let hasFile = false;
  let isPinned = false;
  let days: number | null = null;

  if (/has:(?:files?|attachments?)/i.test(text)) {
    hasFile = true;
    text = text.replace(/has:(?:files?|attachments?)\s*/gi, '');
  }

  if (/(?:is:pinned|has:pinned|has:pin)/i.test(text)) {
    isPinned = true;
    text = text.replace(/(?:is:pinned|has:pinned|has:pin)\s*/gi, '');
  }

  const daysMatch = text.match(/during:(\d+)d/i);
  if (daysMatch) {
    days = parseInt(daysMatch[1], 10);
    text = text.replace(/during:\d+d\s*/gi, '');
  }

  return { text, hasFile, isPinned, days };
}

export interface LeadingFilter {
  kind: SearchFilterKind;
  value: string;
  rest: string;
}

/**
 * `#chan rest` / `in:chan rest` -> channel, `@name rest` / `with:name rest` -> person (direct message),
 * `from:name rest` -> sender. The token only converts once whitespace follows it, so `from:j` keeps being typed
 * as text instead of becoming a "j" filter.
 */
export function matchLeadingFilter(input: string): LeadingFilter | null {
  const match = input.match(/^\s*(?:(?:#|in:#?)(\S+)|(?:@|with:@?)(\S+)|from:@?(\S+))\s+([\s\S]*)$/i);
  if (!match) return null;
  if (match[1]) return { kind: 'channel', value: match[1], rest: match[4] };
  if (match[2]) return { kind: 'person', value: match[2], rest: match[4] };
  return { kind: 'sender', value: match[3], rest: match[4] };
}

export interface TokenSuggestion {
  kind: SearchFilterKind;
  /** What has been typed after the token marker (may be empty). */
  needle: string;
}

/** A bare token as the whole input (`#`, `in:ge`, `@jo`, `with:`, `from:ma`) asks for autocomplete suggestions. */
export function detectTokenSuggestion(input: string): TokenSuggestion | null {
  const match = input.match(/^\s*(?:(#|in:#?)|(@|with:@?)|(from:@?))(\S*)$/i);
  if (!match) return null;
  const kind: SearchFilterKind = match[1] ? 'channel' : match[2] ? 'person' : 'sender';
  return { kind, needle: match[4] };
}

/** Case-, space-, hyphen- and underscore-insensitive form used to match suggestions ("Hr Team" ~ "hr-team"). */
export const normalizeForMatch = (value: string): string => value.toLowerCase().replace(/[\s\-_]+/g, '');

export const matchesNeedle = (name: string | null | undefined, needle: string): boolean => {
  const wanted = normalizeForMatch(needle);
  return wanted.length === 0 || normalizeForMatch(name ?? '').includes(wanted);
};

const MARK_CLASS = 'bg-teal-500/30 text-teal-300 font-semibold px-0.5 rounded';

/**
 * Returns HTML for `v-html` with each word of `query` wrapped in <mark>. The text is user-written, so every
 * segment is HTML-escaped on its own (escaping the whole string first would let the word "amp" cut an "&amp;"
 * entity in half).
 */
export function highlightHtml(text: string | null | undefined, query: string): string {
  if (!text) return '';
  const words = Array.from(new Set(query.trim().split(/\s+/).filter(Boolean)));
  if (words.length === 0) return escapeHtml(text);

  const pattern = words
    .sort((a, b) => b.length - a.length)
    .map((word) => word.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'))
    .join('|');

  // Splitting on a capturing group puts every match at an odd index.
  return text
    .split(new RegExp(`(${pattern})`, 'gi'))
    .map((part, index) => (index % 2 === 1 ? `<mark class="${MARK_CLASS}">${escapeHtml(part)}</mark>` : escapeHtml(part)))
    .join('');
}

/** Newest first, case-insensitive de-duplication, capped. Blank terms are ignored. */
export function pushRecentSearch(list: string[], term: string, limit: number = SEARCH_RECENTS_LIMIT): string[] {
  const trimmed = term.trim();
  if (!trimmed) return list;
  const lowered = trimmed.toLowerCase();
  return [trimmed, ...list.filter((item) => item.toLowerCase() !== lowered)].slice(0, limit);
}

/** Reads the stored recents defensively: anything that is not a JSON array of strings gives an empty list. */
export function parseRecentSearches(raw: string | null | undefined, limit: number = SEARCH_RECENTS_LIMIT): string[] {
  if (!raw) return [];
  try {
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed)) return [];
    return parsed.filter((item): item is string => typeof item === 'string' && item.trim().length > 0).slice(0, limit);
  } catch {
    return [];
  }
}

/** Appends `incoming` rows that are not already in `existing` (load-more can overlap after new messages arrive). */
export function mergeUniqueById<T extends { id: number }>(existing: T[], incoming: T[]): T[] {
  const seen = new Set(existing.map((item) => item.id));
  return [...existing, ...incoming.filter((item) => !seen.has(item.id))];
}

/**
 * The idle dropdown's "Recently visited" list: the first conversations of the sidebar order, without private
 * channels, and without direct messages that have no message history yet.
 */
export function selectRecentPlaces(
  conversations: MessageConversation[],
  limit: number = SEARCH_RECENT_PLACES_LIMIT
): MessageConversation[] {
  return conversations
    .filter((conv) => {
      if (isDirectType(conv.type)) return Boolean(conv.lastMessage);
      const isPrivate = (conv.type === 'channel' || conv.type === 'group') && Boolean(conv.isPrivate || conv.is_private);
      return !isPrivate;
    })
    .slice(0, limit);
}

export interface BuildSearchParamsOptions {
  page: number;
  limit?: number;
  /** The "Files" tab asks the server for messages with attachments only. */
  filesOnly?: boolean;
}

/**
 * Maps the typed text and the filters to the query string of GET api/employee/messages/search.
 * The server resolves a channel or colleague by NAME and ignores `conversation_id` when one is sent, so both go.
 */
export function buildSearchParams(
  query: string,
  filters: SearchScopeFilters,
  options: BuildSearchParamsOptions
): SearchMessagesParams {
  const params: SearchMessagesParams = {
    q: query.trim(),
    page: options.page,
    limit: options.limit ?? SEARCH_PAGE_SIZE,
  };

  if (filters.channel) {
    if (isDirectType(filters.channel.type)) {
      params.colleague = filters.channel.name;
      params.type = 'direct';
    } else {
      params.channel = filters.channel.name;
    }
    if (filters.channel.id !== undefined) params.conversation_id = filters.channel.id;
  }

  if (filters.sender) {
    params.from = filters.sender.name;
    if (filters.sender.id !== undefined) params.sender_id = filters.sender.id;
  }

  if (filters.hasFile || options.filesOnly) params.has_file = true;
  if (filters.isPinned) params.is_pinned = true;
  if (filters.days !== null) params.days = filters.days;

  return params;
}
