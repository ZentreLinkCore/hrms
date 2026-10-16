<template>
  <div class="h-full flex flex-col bg-white dark:bg-slate-900 overflow-hidden z-20">
    <!-- Thread Header (hidden when the host panel provides the unified header) -->
    <div
      v-if="!hideHeader"
      class="h-16 px-4 border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 flex items-center justify-between shrink-0"
    >
      <div class="min-w-0">
        <h4 class="text-[15px] font-bold text-slate-800 dark:text-white">Thread</h4>
        <p v-if="subtitle" class="text-xs font-semibold text-teal-600 dark:text-teal-400 truncate">{{ subtitle }}</p>
      </div>
      <button
        type="button"
        title="Close thread"
        aria-label="Close thread"
        class="w-9 h-9 rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-200 cursor-pointer"
        @click="$emit('close')"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <div class="relative flex-1 min-h-0">
      <div ref="threadScrollRef" class="h-full overflow-y-auto pb-3" @scroll="handleScroll">
        <!-- Root message: the same row as in the feed, on the surface colour -->
        <div v-if="rootMessage" class="bg-slate-50 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80">
          <MessageRow
            :message="rootMessage"
            :in-thread="true"
            :is-thread-root-row="true"
            :current-user-id="currentUserId"
            :current-user-name="currentUserName"
            :actions="actions"
            :conversation-id="conversationId"
            :conversation-type="conversationType"
            :conversation-name="channelName"
            :fetch-seen-by="fetchSeenBy"
            @toggle-reaction="(msgId: number, emoji: string) => $emit('toggle-reaction', msgId, emoji)"
            @edit-message="startEdit"
            @delete-message="(msgId: number) => $emit('delete-message', msgId)"
            @pin="(msgId: number) => $emit('pin', msgId)"
          />
        </div>

        <!-- "N replies" -->
        <div class="flex items-center gap-2 px-4 my-3">
          <span class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></span>
          <span
            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-[11px] font-bold text-slate-500 dark:text-slate-400"
          >
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
            </svg>
            {{ replies.length }} {{ replies.length === 1 ? 'reply' : 'replies' }}
          </span>
          <span class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></span>
        </div>

        <!-- Loading -->
        <div v-if="isLoading" class="py-8 flex flex-col items-center justify-center text-slate-500 dark:text-slate-400" role="status">
          <svg class="animate-spin w-5 h-5 text-teal-600 mb-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
          </svg>
          <span class="text-xs">Loading thread...</span>
        </div>

        <!-- Could not load -->
        <div v-else-if="loadError" class="py-8 px-6 text-center">
          <p class="text-xs text-slate-500 dark:text-slate-400">Could not load this thread.</p>
          <button
            type="button"
            class="mt-1.5 text-xs font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer"
            @click="$emit('retry')"
          >
            Tap to retry
          </button>
        </div>

        <!-- Empty -->
        <p v-else-if="replies.length === 0" class="py-8 px-6 text-center text-xs text-slate-500 dark:text-slate-400">
          No replies in this thread yet. Send a message below to start the discussion.
        </p>

        <!-- Replies: flat rows, grouped by sender like the feed -->
        <template v-else>
          <MessageRow
            v-for="item in groupedReplies"
            :key="item.message.id"
            :message="item.message"
            :is-grouped="item.isGrouped"
            :is-group-end="item.isGroupEnd"
            :in-thread="true"
            :current-user-id="currentUserId"
            :current-user-name="currentUserName"
            :actions="actions"
            :conversation-id="conversationId"
            :conversation-type="conversationType"
            :conversation-name="channelName"
            :fetch-seen-by="fetchSeenBy"
            @toggle-reaction="(msgId: number, emoji: string) => $emit('toggle-reaction', msgId, emoji)"
            @edit-message="startEdit"
            @delete-message="(msgId: number) => $emit('delete-message', msgId)"
            @pin="(msgId: number) => $emit('pin', msgId)"
          />
        </template>
      </div>

      <button
        v-if="showLatest"
        type="button"
        class="absolute right-3.5 bottom-3 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-md hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        @click="scrollToBottomSmooth"
      >
        <svg class="w-3.5 h-3.5 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M19 9l-7 7-7-7" />
        </svg>
        <span class="text-[11px] font-bold text-teal-700 dark:text-teal-300">Latest</span>
      </button>
    </div>

    <!-- Reply composer: the same composer as the conversation (mobapp ThreadModal reuses ChatInputBar) -->
    <ConversationReadOnlyBar v-if="readOnlyReason" :reason="readOnlyReason" :conversation-name="channelName" />
    <MessageComposer
      v-else
      v-model="replyText"
      v-model:also-send-to-channel="alsoSendToChannel"
      class="shrink-0"
      :placeholder="editingReply ? 'Edit message...' : 'Add a reply...'"
      :show-also-send="!editingReply"
      :also-send-label="alsoSendLabel"
      :allow-attachments="false"
      :editing-message="editingReply"
      :conversation-id="conversationId"
      :current-user-id="currentUserId"
      :current-user-name="currentUserName"
      @send="submitReply"
      @cancel-edit="cancelEdit"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, nextTick, ref, watch } from 'vue';
import MessageRow from '../feed/MessageRow.vue';
import MessageComposer from '../composer/MessageComposer.vue';
import ConversationReadOnlyBar from '../ConversationReadOnlyBar.vue';
import { flashMessageRow, shouldGroupWithPrevious, stripForwardedPrefix } from '../../utils/messages.utils';
import type { MessageAction, MessageItem, SeenByEntry } from '../../types/types.messages';

// One thread, as the mobile app's ThreadModal draws it: the root message on the surface colour, an "N replies"
// divider, flat reply rows, a "Latest" pill, and the same composer with "Also send to ...".
const props = withDefaults(
  defineProps<{
    rootMessage: MessageItem | null;
    replies: MessageItem[];
    channelName?: string;
    isLoading?: boolean;
    loadError?: boolean;
    /** A message of this thread to scroll to and flash once the replies are loaded ("View thread" on a broadcast reply). */
    focusMessageId?: number | null;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    conversationId?: number;
    conversationType?: string;
    hideHeader?: boolean;
    /** What the host can really do with a message in the thread. */
    actions?: MessageAction[];
    /** Set when the viewer cannot reply (archived, or an announcement channel). */
    readOnlyReason?: 'archived' | 'announcement' | null;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
  }>(),
  {
    channelName: '',
    isLoading: false,
    loadError: false,
    focusMessageId: null,
    currentUserId: null,
    currentUserName: '',
    conversationId: undefined,
    conversationType: '',
    hideHeader: false,
    actions: () => ['react', 'copy'] as MessageAction[],
    readOnlyReason: null,
    fetchSeenBy: null,
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'send-reply', text: string, isBroadcast: boolean, mentions: any[]): void;
  (e: 'edit-reply', messageId: number, text: string, mentions: any[]): void;
  (e: 'toggle-reaction', msgId: number, emoji: string): void;
  (e: 'delete-message', msgId: number): void;
  (e: 'pin', msgId: number): void;
  (e: 'retry'): void;
}>();

const replyText = ref('');
const alsoSendToChannel = ref(false);
const editingReply = ref<MessageItem | null>(null);
const threadScrollRef = ref<HTMLElement | null>(null);
const showLatest = ref(false);

const LATEST_AFTER_PX = 80;

// "#channel" for a channel, its name otherwise: the line under "Thread"
const subtitle = computed(() => {
  const name = props.channelName;
  if (props.conversationType === 'channel' || props.conversationType === 'announcement') return `#${name || 'general'}`;
  return name || 'Direct message';
});

// Where "Also send" posts the reply: same wording as mobapp ThreadModal
const alsoSendLabel = computed(() => {
  const type = props.conversationType;
  if (type === 'channel' || type === 'announcement') return `to #${props.channelName || 'channel'}`;
  if (type === 'group') return `to ${props.channelName || 'group'}`;
  if (type === 'direct') return 'as a direct message';
  return 'to channel';
});

// Every reply answers the root, so a quote of the root does not break a block of one sender's replies
const groupedReplies = computed(() => {
  const list = props.replies;
  return list.map((message, index) => {
    const prev = index > 0 ? list[index - 1] : null;
    const next = index < list.length - 1 ? list[index + 1] : null;
    return {
      message,
      isGrouped: prev ? shouldGroupWithPrevious(message, prev, { inThread: true }) : false,
      isGroupEnd: !next || !shouldGroupWithPrevious(next, message, { inThread: true }),
    };
  });
});

// ── Edit one of your own replies (or the root) from the thread ───────────────────────────────────────────────────
const startEdit = (message: MessageItem) => {
  editingReply.value = message;
  replyText.value = stripForwardedPrefix(message.text) || message.text || '';
};

const cancelEdit = () => {
  editingReply.value = null;
  replyText.value = '';
};

const submitReply = (text: string, mentions: any[] = []) => {
  if (!text.trim()) return;
  if (editingReply.value) {
    emit('edit-reply', editingReply.value.id, text, mentions);
    cancelEdit();
    return;
  }
  emit('send-reply', text, alsoSendToChannel.value, mentions);
  replyText.value = '';
  // Your own send always scrolls to the end
  scrollToBottom();
};

// ── Scrolling ────────────────────────────────────────────────────────────────────────────────────────────────────
const distanceFromBottom = () => {
  const el = threadScrollRef.value;
  return el ? el.scrollHeight - el.scrollTop - el.clientHeight : 0;
};

const scrollToBottom = () => {
  nextTick(() => {
    if (threadScrollRef.value) threadScrollRef.value.scrollTop = threadScrollRef.value.scrollHeight;
  });
};

const scrollToBottomSmooth = () => {
  threadScrollRef.value?.scrollTo({ top: threadScrollRef.value.scrollHeight, behavior: 'smooth' });
  showLatest.value = false;
};

const handleScroll = () => {
  showLatest.value = distanceFromBottom() > LATEST_AFTER_PX;
};

// A new reply follows only when the "Latest" pill is not showing; opening another thread starts at the top (the root)
watch(
  () => props.rootMessage?.id,
  () => {
    showLatest.value = false;
    cancelEdit();
    nextTick(() => {
      if (threadScrollRef.value) threadScrollRef.value.scrollTop = 0;
    });
  }
);

// Opened from "View thread": centre the reply the viewer came from and flash it. It is looked up inside this panel
// because the same reply is also a row of the feed, so its element id (`message-<id>`) exists twice on the page.
const focusReply = () => {
  const container = threadScrollRef.value;
  if (!container || props.focusMessageId === null || props.focusMessageId === undefined) return;
  const row = container.querySelector<HTMLElement>(`[data-message-id="${props.focusMessageId}"]`);
  if (!row) return;
  const rowTop = row.getBoundingClientRect().top - container.getBoundingClientRect().top + container.scrollTop;
  container.scrollTo({ top: Math.max(0, rowTop - (container.clientHeight - row.offsetHeight) / 2), behavior: 'smooth' });
  flashMessageRow(row);
};

// Runs once the replies of the thread have arrived. They are cleared and re-fetched on every open, so clicking "View
// thread" on the same reply again scrolls again; a live reply arriving later does not toggle loading, so it does not
// pull the viewer back.
watch(
  () => props.isLoading,
  (loading) => {
    if (!loading) nextTick(focusReply);
  }
);

watch(
  () => props.replies.length,
  (newLength, oldLength) => {
    if (newLength > (oldLength || 0) && !showLatest.value && (oldLength || 0) > 0) scrollToBottom();
  }
);
</script>
