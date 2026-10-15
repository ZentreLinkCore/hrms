<template>
  <div class="relative flex-1 min-h-0 flex flex-col bg-white dark:bg-slate-900/90 overflow-hidden">
    <!-- Messages Scroll Area -->
    <div
      ref="feedContainerRef"
      @scroll="handleScroll"
      class="flex-1 overflow-y-auto px-1 sm:px-2 py-4 space-y-0.5 select-text"
    >
      <!-- Loading skeleton / spinner -->
      <div v-if="isLoading" class="py-12 flex flex-col items-center justify-center text-slate-400">
        <svg class="animate-spin w-6 h-6 text-teal-500 mb-2" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <p class="text-xs">Loading message history...</p>
      </div>

      <!-- Empty state -->
      <div
        v-else-if="messages.length === 0"
        class="h-full min-h-[220px] flex flex-col items-center justify-center text-center px-4 py-8 text-slate-400 dark:text-slate-500"
      >
        <div class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-teal-950/40 text-teal-500 flex items-center justify-center mb-3 shadow-xs">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </div>
        <h4 class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
          No messages here yet
        </h4>
        <p class="text-[11px] max-w-xs text-slate-400">
          Start the conversation by sending a greeting or sharing workplace updates.
        </p>
      </div>

      <!-- Chronological Stream with Date Dividers -->
      <template v-else>
        <template v-for="(item, index) in enrichedMessages" :key="item.message.id">
          <!-- Date Divider -->
          <div
            v-if="item.showDateDivider"
            class="flex items-center my-4 px-4"
          >
            <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700/80"></div>
            <span class="px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 rounded-full shadow-2xs border border-slate-200/60 dark:border-slate-700/60">
              {{ item.dateLabel }}
            </span>
            <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700/80"></div>
          </div>

          <!-- Message Row -->
          <SlackMessageRow
            :message="item.message"
            :is-grouped="item.isGrouped"
            :current-user-id="currentUserId"
            :current-user-name="currentUserName"
            :seen-avatars="getSeenAvatarsForMessage(item.message.id)"
            @toggle-reaction="(msgId, emoji) => $emit('toggle-reaction', msgId, emoji)"
            @open-thread="(msg) => $emit('open-thread', msg)"
            @edit-message="(msg) => $emit('edit-message', msg)"
            @delete-message="(msgId) => $emit('delete-message', msgId)"
          />
        </template>
      </template>

      <!-- Typing Indicator -->
      <div
        v-if="isTyping"
        class="px-4 py-2 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 italic"
      >
        <span class="flex gap-1 items-center">
          <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-bounce"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-bounce [animation-delay:0.2s]"></span>
          <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-bounce [animation-delay:0.4s]"></span>
        </span>
        <span class="text-[11px] font-medium">{{ typingUser || 'Someone' }} is typing...</span>
      </div>
    </div>

    <!-- Scroll to bottom pill when scrolled up -->
    <button
      v-if="showScrollToBottom"
      type="button"
      @click="scrollToBottomSmooth"
      class="absolute bottom-4 right-4 p-2 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-200 rounded-full shadow-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer z-10 flex items-center gap-1.5 text-xs font-semibold"
    >
      <svg class="w-4 h-4 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
      </svg>
      <span class="text-[10px]">New messages</span>
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted } from 'vue';
import SlackMessageRow from './SlackMessageRow.vue';
import { shouldGroupWithPrevious } from '../../utils/messages.utils';
import type { MessageItem } from '../../types/types.messages';

const props = withDefaults(
  defineProps<{
    messages: MessageItem[];
    isLoading?: boolean;
    isTyping?: boolean;
    typingUser?: string;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    seenReceipts?: Record<string | number, any[]>;
  }>(),
  {
    isLoading: false,
    isTyping: false,
    typingUser: '',
    currentUserId: null,
    currentUserName: '',
    seenReceipts: () => ({}),
  }
);

const emit = defineEmits<{
  (e: 'toggle-reaction', messageId: number, emoji: string): void;
  (e: 'open-thread', message: MessageItem): void;
  (e: 'edit-message', message: MessageItem): void;
  (e: 'delete-message', messageId: number): void;
  (e: 'scroll-bottom'): void;
}>();

const feedContainerRef = ref<HTMLElement | null>(null);
const showScrollToBottom = ref(false);

const getSeenAvatarsForMessage = (messageId: number | string) => {
  return props.seenReceipts?.[messageId] || [];
};

const formatDateLabel = (dateStr?: string) => {
  if (!dateStr) return 'Today';
  const d = new Date(dateStr);
  if (isNaN(d.getTime())) return 'Today';

  const today = new Date();
  if (d.toDateString() === today.toDateString()) {
    return 'Today';
  }
  const yesterday = new Date();
  yesterday.setDate(today.getDate() - 1);
  if (d.toDateString() === yesterday.toDateString()) {
    return 'Yesterday';
  }
  return d.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: d.getFullYear() !== today.getFullYear() ? 'numeric' : undefined,
  });
};

const enrichedMessages = computed(() => {
  return props.messages.map((msg, idx) => {
    const prevMsg = idx > 0 ? props.messages[idx - 1] : null;
    const isGrouped = prevMsg ? shouldGroupWithPrevious(msg, prevMsg) : false;

    // Check date divider
    let showDateDivider = false;
    let dateLabel = '';
    const currentMsgDate = msg.created_at ? new Date(msg.created_at).toDateString() : null;
    const prevMsgDate = prevMsg?.created_at ? new Date(prevMsg.created_at).toDateString() : null;

    if (idx === 0) {
      showDateDivider = true;
      dateLabel = formatDateLabel(msg.created_at);
    } else if (currentMsgDate && prevMsgDate && currentMsgDate !== prevMsgDate) {
      showDateDivider = true;
      dateLabel = formatDateLabel(msg.created_at);
    }

    return {
      message: msg,
      isGrouped,
      showDateDivider,
      dateLabel,
    };
  });
});

const scrollToBottom = () => {
  nextTick(() => {
    if (feedContainerRef.value) {
      feedContainerRef.value.scrollTop = feedContainerRef.value.scrollHeight;
    }
  });
};

const scrollToBottomSmooth = () => {
  if (feedContainerRef.value) {
    feedContainerRef.value.scrollTo({
      top: feedContainerRef.value.scrollHeight,
      behavior: 'smooth',
    });
  }
  showScrollToBottom.value = false;
};

const handleScroll = () => {
  if (!feedContainerRef.value) return;
  const { scrollTop, scrollHeight, clientHeight } = feedContainerRef.value;
  const isNearBottom = scrollHeight - scrollTop - clientHeight < 120;
  showScrollToBottom.value = !isNearBottom;

  if (isNearBottom) {
    emit('scroll-bottom');
  }
};

watch(
  () => props.messages.length,
  (newLen, oldLen) => {
    if (newLen > (oldLen || 0)) {
      if (!showScrollToBottom.value) {
        scrollToBottom();
      }
    }
  }
);

onMounted(() => {
  scrollToBottom();
});

defineExpose({
  scrollToBottom,
});
</script>
