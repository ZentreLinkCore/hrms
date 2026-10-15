<template>
  <div class="h-full flex flex-col bg-white dark:bg-slate-800 border-l border-slate-200/80 dark:border-slate-700/80 overflow-hidden shadow-xl z-20">
    <!-- Thread Header -->
    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50 flex items-center justify-between shrink-0">
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <h4 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider">
          Thread
        </h4>
        <span v-if="channelName" class="text-[11px] text-slate-400 truncate max-w-[140px]">
          in {{ channelName }}
        </span>
      </div>

      <button
        type="button"
        @click="$emit('close')"
        title="Close thread"
        class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Scrollable Body: Root Message Card + Replies Stream -->
    <div ref="threadScrollRef" class="flex-1 overflow-y-auto px-3 py-3 space-y-3">
      <!-- Root Message Card -->
      <div v-if="rootMessage" class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/80 dark:border-slate-700/80">
        <div class="flex items-center gap-2.5 mb-1.5">
          <div
            class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-[10px] text-white shadow-2xs"
            :class="getAvatarBgClass(rootMessage.senderId || rootMessage.id)"
          >
            {{ getInitials(rootMessage.sender || 'Colleague') }}
          </div>
          <div>
            <span class="font-bold text-xs text-slate-900 dark:text-slate-100">
              {{ rootMessage.sender || 'Colleague' }}
            </span>
            <span class="ml-2 text-[10px] text-slate-400">
              {{ rootMessage.time || 'Original message' }}
            </span>
          </div>
        </div>
        <div class="text-xs text-slate-800 dark:text-slate-200 leading-relaxed break-words pl-9.5">
          <div v-html="renderedRootContent"></div>
        </div>
      </div>

      <!-- Divider for Replies -->
      <div class="flex items-center gap-2 my-2">
        <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
          {{ replies.length }} {{ replies.length === 1 ? 'Reply' : 'Replies' }}
        </span>
        <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
      </div>

      <!-- Loading replies state -->
      <div v-if="isLoading" class="py-6 flex items-center justify-center text-slate-400">
        <svg class="animate-spin w-5 h-5 text-teal-500 mr-2" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <span class="text-xs">Loading replies...</span>
      </div>

      <!-- Empty replies state -->
      <div v-else-if="replies.length === 0" class="py-6 text-center text-slate-400 dark:text-slate-500">
        <p class="text-xs">No replies yet. Be the first to reply!</p>
      </div>

      <!-- Replies List -->
      <div v-else class="space-y-1">
        <SlackMessageRow
          v-for="reply in replies"
          :key="reply.id"
          :message="reply"
          :is-grouped="false"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          @toggle-reaction="(msgId, emoji) => $emit('toggle-reaction', msgId, emoji)"
        />
      </div>
    </div>

    <!-- Thread Composer Footer -->
    <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 shrink-0">
      <!-- Checkbox: Also send to channel -->
      <div class="mb-2 flex items-center gap-2">
        <input
          id="broadcast-checkbox"
          v-model="alsoSendToChannel"
          type="checkbox"
          class="rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500/40 cursor-pointer"
        />
        <label for="broadcast-checkbox" class="text-[11px] text-slate-600 dark:text-slate-400 cursor-pointer select-none">
          Also send to channel
        </label>
      </div>

      <!-- Mini Composer Box with format actions -->
      <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 p-2 focus-within:ring-2 focus-within:ring-teal-500/30">
        <!-- Quick format tools -->
        <div class="flex items-center gap-1 mb-1.5 pb-1 border-b border-slate-200/50 dark:border-slate-800 text-slate-500 dark:text-slate-400 select-none">
          <button
            type="button"
            @click="formatReply('bold')"
            title="Bold"
            class="p-1 rounded hover:bg-slate-200/60 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer"
          >
            <Bold class="w-3.5 h-3.5" :stroke-width="2.4" />
          </button>
          <button
            type="button"
            @click="formatReply('italic')"
            title="Italic"
            class="p-1 rounded hover:bg-slate-200/60 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer"
          >
            <Italic class="w-3.5 h-3.5" :stroke-width="2.2" />
          </button>
          <button
            type="button"
            @click="formatReply('code')"
            title="Inline code"
            class="p-1 rounded hover:bg-slate-200/60 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer"
          >
            <Code class="w-3.5 h-3.5" :stroke-width="2.2" />
          </button>
          <button
            type="button"
            @click="formatReply('codeBlock')"
            title="Code block"
            class="p-1 rounded hover:bg-slate-200/60 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer"
          >
            <SquareCode class="w-3.5 h-3.5" :stroke-width="2.2" />
          </button>
        </div>

        <div class="flex items-center gap-2 min-h-[36px]">
          <textarea
            ref="replyTextareaRef"
            v-model="replyText"
            rows="1"
            placeholder="Reply in thread... (use ``` for code)"
            @keydown="handleKeydown"
            class="flex-1 bg-transparent text-[13px] text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden resize-none min-h-[22px] max-h-24 leading-normal py-0.5 my-auto block font-sans"
          ></textarea>

          <button
            type="button"
            :disabled="!replyText.trim()"
            @click="submitReply"
            class="p-1.5 rounded-lg transition-all cursor-pointer shrink-0"
            :class="replyText.trim() ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-400 opacity-60 cursor-not-allowed'"
          >
            <Send class="w-3.5 h-3.5" :stroke-width="2.2" />
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, nextTick, watch } from 'vue';
import { Bold, Italic, Code, SquareCode, Send } from 'lucide-vue-next';
import SlackMessageRow from '../feed/SlackMessageRow.vue';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import { renderFormattedMessageHtml, applyMarkdownFormat } from '../../utils/markdown.utils';
import type { MessageItem } from '../../types/types.messages';

const props = withDefaults(
  defineProps<{
    rootMessage: MessageItem | null;
    replies: MessageItem[];
    channelName?: string;
    isLoading?: boolean;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
  }>(),
  {
    channelName: '',
    isLoading: false,
    currentUserId: null,
    currentUserName: '',
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'send-reply', text: string, isBroadcast: boolean): void;
  (e: 'toggle-reaction', msgId: number, emoji: string): void;
}>();

const replyText = ref('');
const alsoSendToChannel = ref(false);
const threadScrollRef = ref<HTMLElement | null>(null);
const replyTextareaRef = ref<HTMLTextAreaElement | null>(null);

const renderedRootContent = computed(() => {
  return renderFormattedMessageHtml(
    props.rootMessage?.text || '',
    props.currentUserName || 'You',
    props.currentUserId
  );
});

const formatReply = (type: any) => {
  if (!replyTextareaRef.value) return;
  const { nextText, nextCursor } = applyMarkdownFormat(replyTextareaRef.value, type);
  replyText.value = nextText;
  nextTick(() => {
    if (replyTextareaRef.value) {
      replyTextareaRef.value.focus();
      replyTextareaRef.value.setSelectionRange(nextCursor, nextCursor);
    }
  });
};

const getInitials = (name?: string) => getMessageInitials(name || '?');

const getAvatarBgClass = (id?: number | string) => {
  const color = getMessageAvatarColor(id || 0);
  const map: Record<string, string> = {
    purple: 'bg-purple-600',
    blue: 'bg-blue-600',
    green: 'bg-emerald-600',
    orange: 'bg-amber-600',
    teal: 'bg-teal-600',
    pink: 'bg-pink-600',
    indigo: 'bg-indigo-600',
  };
  return map[color] || 'bg-slate-600';
};

const handleKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    submitReply();
  }
};

const submitReply = () => {
  const trimmed = replyText.value.trim();
  if (!trimmed) return;
  emit('send-reply', trimmed, alsoSendToChannel.value);
  replyText.value = '';
  scrollToBottom();
};

const scrollToBottom = () => {
  nextTick(() => {
    if (threadScrollRef.value) {
      threadScrollRef.value.scrollTop = threadScrollRef.value.scrollHeight;
    }
  });
};

watch(
  () => props.replies.length,
  () => {
    scrollToBottom();
  }
);
</script>
