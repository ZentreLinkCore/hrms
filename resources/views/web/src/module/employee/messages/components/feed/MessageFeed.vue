<template>
  <div class="flex-1 min-h-0 flex flex-col bg-white dark:bg-slate-900/90 overflow-hidden">
    <div class="relative flex-1 min-h-0">
      <!-- Messages scroll area -->
      <div ref="feedContainerRef" class="h-full overflow-y-auto pt-2 pb-4 select-text" @scroll="handleScroll">
        <!-- First load: skeleton rows that mimic the stream -->
        <div
          v-if="isLoading && messages.length === 0"
          class="px-4 py-4 space-y-5"
          role="status"
          aria-label="Loading messages"
        >
          <div v-for="n in 6" :key="n" class="flex gap-2 animate-pulse">
            <span class="w-9 h-9 rounded-full shrink-0 bg-slate-200 dark:bg-white/[0.08]"></span>
            <span class="flex-1 pt-1 space-y-2">
              <span class="flex items-center gap-2">
                <span class="h-3 w-28 rounded bg-slate-200 dark:bg-white/[0.08]"></span>
                <span class="h-2.5 w-14 rounded bg-slate-200 dark:bg-white/[0.08]"></span>
              </span>
              <span class="block h-3 rounded bg-slate-200 dark:bg-white/[0.08]" :style="{ width: `${90 - ((n * 13) % 45)}%` }"></span>
              <span v-if="n % 2 === 0" class="block h-3 w-2/5 rounded bg-slate-200 dark:bg-white/[0.08]"></span>
            </span>
          </div>
        </div>

        <!-- Could not load -->
        <div
          v-else-if="loadError && messages.length === 0"
          class="h-full min-h-[220px] flex flex-col items-center justify-center text-center px-6 py-8"
        >
          <h4 class="text-[15px] font-semibold text-slate-600 dark:text-slate-300">Could not load messages</h4>
          <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Check your connection and try again.</p>
          <button
            type="button"
            class="mt-4 min-w-[110px] px-4 py-2.5 rounded-[10px] bg-teal-600 hover:bg-teal-700 text-white text-[13px] font-bold cursor-pointer"
            @click="$emit('retry')"
          >
            Retry
          </button>
        </div>

        <!-- Empty conversation -->
        <div
          v-else-if="messages.length === 0"
          class="h-full min-h-[220px] flex flex-col items-center justify-center text-center px-6 py-8"
        >
          <svg class="w-11 h-11 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z" />
          </svg>
          <h4 class="mt-3 text-[15px] font-semibold text-slate-600 dark:text-slate-300">No messages yet</h4>
          <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Say hello to start the conversation!</p>
        </div>

        <!-- Stream -->
        <template v-else>
          <!-- Earlier history loads when this end is reached; the fixed height keeps the content from jumping -->
          <div v-if="hasOlder || isLoadingOlder" class="h-[52px] flex items-center justify-center" aria-live="polite">
            <svg v-if="isLoadingOlder" class="animate-spin w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
          </div>

          <template v-for="item in enrichedMessages" :key="item.message.id">
            <!-- Day pill -->
            <div v-if="item.showDateDivider" class="flex justify-center my-2">
              <span
                class="px-2.5 py-1 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-slate-100 dark:bg-slate-800 text-[11px] font-semibold tracking-[0.2px] text-slate-500 dark:text-slate-400"
              >
                {{ item.dateLabel }}
              </span>
            </div>

            <!-- Where the viewer stopped reading -->
            <div
              v-if="unreadDividerId !== null && Number(item.message.id) === Number(unreadDividerId)"
              :ref="setUnreadDividerRef"
              class="flex items-center my-2 px-4"
              role="separator"
              aria-label="New messages"
            >
              <span class="flex-1 h-px bg-red-500/35 dark:bg-red-500/45"></span>
              <span
                class="mx-2 px-2.5 py-0.5 rounded-full border border-red-200/90 dark:border-red-500/35 bg-red-50/95 dark:bg-red-500/[0.16] text-[10px] font-bold uppercase tracking-[0.8px] text-[#DC2626] dark:text-red-300"
              >
                New messages
              </span>
              <span class="flex-1 h-px bg-red-500/35 dark:bg-red-500/45"></span>
            </div>

            <SystemEventRow
              v-if="item.isSystemEvent"
              :message="item.message"
              @jump-to-message="(id: number) => $emit('jump-to-message', id)"
            />
            <MessageRow
              v-else
              :message="item.message"
              :is-grouped="item.isGrouped"
              :is-group-end="item.isGroupEnd"
              :current-user-id="currentUserId"
              :current-user-name="currentUserName"
              :seen-avatars="seenAvatarsFor(item.message.id)"
              :actions="actions"
              :conversation-id="conversationId"
              :conversation-type="conversationType"
              :conversation-name="conversationName"
              :fetch-seen-by="fetchSeenBy"
              @toggle-reaction="(msgId: number, emoji: string) => $emit('toggle-reaction', msgId, emoji)"
              @open-thread="(msg: MessageItem) => $emit('open-thread', msg)"
              @edit-message="(msg: MessageItem) => $emit('edit-message', msg)"
              @delete-message="(msgId: number) => $emit('delete-message', msgId)"
              @reply="(msg: MessageItem) => $emit('reply', msg)"
              @pin="(msgId: number) => $emit('pin', msgId)"
              @forward="(msg: MessageItem) => $emit('forward', msg)"
              @jump-to-message="(id: number) => $emit('jump-to-message', id)"
              @view-thread="(msg: MessageItem) => $emit('view-thread', msg)"
            />
          </template>
        </template>
      </div>

      <!-- "N new messages" / "Latest" when scrolled away from the newest message -->
      <button
        v-if="showScrollToBottom"
        type="button"
        class="absolute right-3.5 bottom-3 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        @click="onPillClick"
      >
        <svg class="w-3.5 h-3.5 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M19 9l-7 7-7-7" />
        </svg>
        <span class="text-[11px] font-bold text-teal-700 dark:text-teal-300">{{ pillLabel }}</span>
      </button>
    </div>

    <!-- Typing: one name, never yourself -->
    <div v-if="isTyping" class="px-4 pb-1 text-xs italic text-teal-700 dark:text-teal-300" aria-live="polite">
      {{ typingUser || 'Someone' }} is typing...
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import MessageRow from './MessageRow.vue';
import SystemEventRow from './SystemEventRow.vue';
import { shouldGroupWithPrevious } from '../../utils/messages.utils';
import {
  formatDateDividerLabel,
  isSystemEventMessage,
  placeSeenReaders,
  type ReadReceiptMap,
} from '../../utils/conversation.utils';
import type { MessageAction, MessageItem, SeenByEntry } from '../../types/types.messages';

// The message stream of one conversation, drawn like the mobile app's: day pills, a "NEW MESSAGES" divider, flat
// rows, system events, a typing line, and a "Latest" pill. History above the first message loads on scroll (the host
// answers `load-older`; the scroll position is kept), and a new message follows only when the viewer is at the end.
const props = withDefaults(
  defineProps<{
    messages: MessageItem[];
    isLoading?: boolean;
    /** The first load failed: show "Could not load messages" with Retry. */
    loadError?: boolean;
    isTyping?: boolean;
    typingUser?: string;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    /** Where each other member has read up to, keyed by account id (placed under the latest message they covered). */
    readReceipts?: ReadReceiptMap;
    /** Older shape: readers already keyed by message id. Used only where `readReceipts` is not provided. */
    seenReceipts?: Record<string | number, any[]>;
    /** The message the "NEW MESSAGES" divider goes above. */
    unreadDividerId?: number | null;
    hasOlder?: boolean;
    isLoadingOlder?: boolean;
    actions?: MessageAction[];
    conversationId?: number;
    conversationType?: string;
    conversationName?: string;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
  }>(),
  {
    isLoading: false,
    loadError: false,
    isTyping: false,
    typingUser: '',
    currentUserId: null,
    currentUserName: '',
    readReceipts: () => ({}),
    seenReceipts: () => ({}),
    unreadDividerId: null,
    hasOlder: false,
    isLoadingOlder: false,
    actions: () => ['react', 'thread', 'copy', 'edit', 'delete'] as MessageAction[],
    conversationId: undefined,
    conversationType: '',
    conversationName: '',
    fetchSeenBy: null,
  }
);

const emit = defineEmits<{
  (e: 'toggle-reaction', messageId: number, emoji: string): void;
  (e: 'open-thread', message: MessageItem): void;
  (e: 'edit-message', message: MessageItem): void;
  (e: 'delete-message', messageId: number): void;
  (e: 'reply', message: MessageItem): void;
  (e: 'pin', messageId: number): void;
  (e: 'forward', message: MessageItem): void;
  (e: 'jump-to-message', messageId: number): void;
  (e: 'view-thread', message: MessageItem): void;
  (e: 'scroll-bottom'): void;
  (e: 'load-older'): void;
  (e: 'retry'): void;
}>();

const feedContainerRef = ref<HTMLElement | null>(null);
const showScrollToBottom = ref(false);
const unreadDividerEl = ref<HTMLElement | null>(null);

// New messages from others that arrived while the viewer was scrolled away
const awayCount = ref(0);
const awayFirstId = ref<number | null>(null);

const NEAR_BOTTOM_PX = 150;
const PILL_AFTER_PX = 400;
const NEAR_TOP_PX = 120;

// ── Read receipts ────────────────────────────────────────────────────────────────────────────────────────────────
const placedReaders = computed(() => placeSeenReaders(props.messages, props.readReceipts));
const useReceiptMap = computed(() => Object.keys(props.readReceipts).length > 0);

const seenAvatarsFor = (messageId: number | string) => {
  if (useReceiptMap.value) return placedReaders.value.get(Number(messageId)) ?? [];
  return props.seenReceipts?.[messageId] ?? [];
};

// ── Rows ─────────────────────────────────────────────────────────────────────────────────────────────────────────
const enrichedMessages = computed(() => {
  const list = props.messages;
  return list.map((msg, idx) => {
    const prev = idx > 0 ? list[idx - 1] : null;
    const next = idx < list.length - 1 ? list[idx + 1] : null;
    const isSystemEvent = isSystemEventMessage(msg);

    const isGrouped = !isSystemEvent && prev ? shouldGroupWithPrevious(msg, prev) : false;
    const isGroupEnd = !next || isSystemEventMessage(next) || !shouldGroupWithPrevious(next, msg);

    // A day pill above the first message of each day; above the very first loaded one only when no history is left
    const day = msg.created_at ? new Date(msg.created_at).toDateString() : null;
    const prevDay = prev?.created_at ? new Date(prev.created_at).toDateString() : null;
    const showDateDivider = idx === 0 ? !props.hasOlder : Boolean(day && prevDay && day !== prevDay);

    return {
      message: msg,
      isSystemEvent,
      isGrouped,
      isGroupEnd,
      showDateDivider,
      dateLabel: showDateDivider ? formatDateDividerLabel(msg.created_at) : '',
    };
  });
});

const setUnreadDividerRef = (el: unknown) => {
  unreadDividerEl.value = (el as HTMLElement | null) ?? null;
};

// ── Scrolling ────────────────────────────────────────────────────────────────────────────────────────────────────
const distanceFromBottom = () => {
  const el = feedContainerRef.value;
  return el ? el.scrollHeight - el.scrollTop - el.clientHeight : 0;
};

const scrollToBottom = () => {
  nextTick(() => {
    if (feedContainerRef.value) {
      feedContainerRef.value.scrollTop = feedContainerRef.value.scrollHeight;
    }
  });
};

const scrollToBottomSmooth = () => {
  feedContainerRef.value?.scrollTo({ top: feedContainerRef.value.scrollHeight, behavior: 'smooth' });
  awayCount.value = 0;
  awayFirstId.value = null;
  showScrollToBottom.value = false;
};

// A conversation opens on its first unread message when there is one, otherwise on the newest
const initialScroll = async () => {
  await nextTick();
  if (props.unreadDividerId && unreadDividerEl.value) {
    unreadDividerEl.value.scrollIntoView({ block: 'center' });
    handleScroll();
  } else {
    scrollToBottom();
  }
};

const handleScroll = () => {
  const el = feedContainerRef.value;
  if (!el) return;

  const distance = distanceFromBottom();
  showScrollToBottom.value = distance > PILL_AFTER_PX;

  if (distance < NEAR_BOTTOM_PX) {
    awayCount.value = 0;
    awayFirstId.value = null;
  }
  if (distance < 120) emit('scroll-bottom');

  if (el.scrollTop < NEAR_TOP_PX && props.hasOlder && !props.isLoadingOlder) emit('load-older');
};

const pillLabel = computed(() =>
  awayCount.value > 0 ? `${awayCount.value} new message${awayCount.value > 1 ? 's' : ''}` : 'Latest'
);

const onPillClick = () => {
  const target =
    awayFirstId.value !== null
      ? feedContainerRef.value?.querySelector<HTMLElement>(`[data-message-id="${awayFirstId.value}"]`)
      : null;
  if (target) {
    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    awayCount.value = 0;
    awayFirstId.value = null;
    return;
  }
  scrollToBottomSmooth();
};

// What happened to the list: history put in front (keep the viewer where they were), a message added at the end
// (follow it if the viewer is at the end), or a different list altogether (a conversation was opened).
let previousFirstId: number | null = null;
let previousLastId: number | null = null;

watch(
  () => [props.messages.length, props.messages[0]?.id ?? null, props.messages[props.messages.length - 1]?.id ?? null].join(':'),
  () => {
    const list = props.messages;
    const firstId = list.length ? Number(list[0].id) : null;
    const lastId = list.length ? Number(list[list.length - 1].id) : null;
    const el = feedContainerRef.value;

    const prependedOlder =
      previousFirstId !== null &&
      firstId !== null &&
      firstId < previousFirstId &&
      lastId === previousLastId &&
      list.some((m) => Number(m.id) === previousFirstId);
    const appended =
      !prependedOlder && previousFirstId !== null && firstId === previousFirstId && lastId !== previousLastId;

    if (prependedOlder && el) {
      const before = { height: el.scrollHeight, top: el.scrollTop };
      nextTick(() => {
        el.scrollTop = before.top + (el.scrollHeight - before.height);
      });
    } else if (appended) {
      const newest = list[list.length - 1];
      const own = Boolean(newest.isSent);
      if (own || distanceFromBottom() < NEAR_BOTTOM_PX) {
        scrollToBottom();
      } else {
        awayCount.value += 1;
        if (awayFirstId.value === null) awayFirstId.value = Number(newest.id);
        showScrollToBottom.value = true;
      }
    } else if (list.length > 0) {
      awayCount.value = 0;
      awayFirstId.value = null;
      initialScroll();
    }

    previousFirstId = firstId;
    previousLastId = lastId;
  }
);

onMounted(() => {
  previousFirstId = props.messages.length ? Number(props.messages[0].id) : null;
  previousLastId = props.messages.length ? Number(props.messages[props.messages.length - 1].id) : null;
  initialScroll();
});

defineExpose({
  scrollToBottom,
});
</script>
