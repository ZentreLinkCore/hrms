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
            @click="toggleReplyCodeMode()"
            title="Code block (```)"
            class="p-1 rounded hover:bg-slate-200/60 dark:hover:bg-slate-700/60 text-slate-600 dark:text-slate-300 transition-colors cursor-pointer"
            :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 ring-1 ring-amber-400/40': isReplyCodeMode }"
          >
            <SquareCode class="w-3.5 h-3.5" :stroke-width="2.2" />
          </button>
        </div>

        <!-- Normal reply textarea (if not in code mode or has preceding text) -->
        <div v-if="!isReplyCodeMode || replyText.length > 0" class="min-h-[32px] mb-1.5">
          <textarea
            ref="replyTextareaRef"
            v-model="replyText"
            rows="1"
            :placeholder="isReplyCodeMode ? 'Add a message before code...' : 'Reply in thread... (use ``` for code)'"
            @keydown="handleKeydown"
            @input="handleReplyInput"
            class="w-full bg-transparent text-[13px] text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden resize-none min-h-[22px] max-h-24 leading-normal py-0.5 block font-sans"
          ></textarea>
        </div>

        <!-- Code Block Card (Exact Mobapp Parity: styles.codeBlockCard) -->
        <div
          v-if="isReplyCodeMode"
          class="relative w-full rounded-md border border-[#CBD5E1] dark:border-[#334155] bg-[#F1F5F9] dark:bg-[#141E30] transition-all focus-within:border-slate-400 dark:focus-within:border-slate-500 overflow-hidden mb-2"
        >
          <textarea
            ref="replyCodeTextareaRef"
            v-model="replyCodeText"
            rows="2"
            placeholder="Type code here…"
            @keydown="handleReplyCodeKeydown"
            class="w-full bg-transparent font-mono text-[13px] leading-5 text-[#0F172A] dark:text-[#E2E8F0] placeholder-slate-400 dark:placeholder-slate-500 focus:outline-hidden resize-none min-h-[36px] max-h-36 overflow-y-auto block px-3 py-2"
          ></textarea>

          <!-- Discreet close/remove button -->
          <button
            type="button"
            @click="toggleReplyCodeMode(false)"
            title="Exit code block"
            class="absolute top-1.5 right-1.5 p-1 rounded-sm text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
          >
            <X class="w-3.5 h-3.5" />
          </button>
        </div>

        <!-- Submit Row -->
        <div class="flex items-center justify-end">
          <button
            type="button"
            :disabled="!canSendReply"
            @click="submitReply"
            class="p-1.5 rounded-lg transition-all cursor-pointer shrink-0"
            :class="canSendReply ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-400 opacity-60 cursor-not-allowed'"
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
import { Bold, Italic, Code, SquareCode, Send, X } from 'lucide-vue-next';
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
const isReplyCodeMode = ref(false);
const replyCodeText = ref('');
const replyCodeTextareaRef = ref<HTMLTextAreaElement | null>(null);
const alsoSendToChannel = ref(false);
const threadScrollRef = ref<HTMLElement | null>(null);
const replyTextareaRef = ref<HTMLTextAreaElement | null>(null);

const canSendReply = computed(() => {
  return replyText.value.trim().length > 0 || (isReplyCodeMode.value && replyCodeText.value.trim().length > 0);
});

const renderedRootContent = computed(() => {
  return renderFormattedMessageHtml(
    props.rootMessage?.text || '',
    props.currentUserName || 'You',
    props.currentUserId
  );
});

const toggleReplyCodeMode = (explicitState?: boolean) => {
  const next = explicitState !== undefined ? explicitState : !isReplyCodeMode.value;
  if (next) {
    if (replyTextareaRef.value) {
      const start = replyTextareaRef.value.selectionStart || 0;
      const end = replyTextareaRef.value.selectionEnd || 0;
      if (start !== end) {
        replyCodeText.value = replyText.value.slice(start, end);
        replyText.value = replyText.value.slice(0, start) + replyText.value.slice(end);
      } else if (!replyCodeText.value && replyText.value.trim().length > 0) {
        replyCodeText.value = replyText.value.trim();
        replyText.value = '';
      }
    }
    isReplyCodeMode.value = true;
    nextTick(() => {
      replyCodeTextareaRef.value?.focus();
    });
  } else {
    if (replyCodeText.value.trim().length > 0) {
      if (replyText.value.trim().length > 0) {
        replyText.value += `\n${replyCodeText.value.trim()}`;
      } else {
        replyText.value = replyCodeText.value.trim();
      }
      replyCodeText.value = '';
    }
    isReplyCodeMode.value = false;
    nextTick(() => {
      replyTextareaRef.value?.focus();
    });
  }
};

const handleReplyInput = () => {
  if (replyText.value.includes('```')) {
    const parts = replyText.value.split('```');
    replyText.value = (parts[0] || '').trim();
    replyCodeText.value = (parts.slice(1).join('```') || '').trim();
    isReplyCodeMode.value = true;
    nextTick(() => {
      replyCodeTextareaRef.value?.focus();
    });
  }
};

const handleReplyCodeKeydown = (e: KeyboardEvent) => {
  if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
    e.preventDefault();
    submitReply();
    return;
  }
  if (e.key === 'Tab') {
    e.preventDefault();
    if (!replyCodeTextareaRef.value) return;
    const start = replyCodeTextareaRef.value.selectionStart || 0;
    const end = replyCodeTextareaRef.value.selectionEnd || 0;
    const val = replyCodeText.value;
    replyCodeText.value = val.substring(0, start) + '  ' + val.substring(end);
    nextTick(() => {
      if (replyCodeTextareaRef.value) {
        replyCodeTextareaRef.value.selectionStart = replyCodeTextareaRef.value.selectionEnd = start + 2;
      }
    });
    return;
  }
  if (e.key === 'Backspace' && replyCodeText.value === '') {
    e.preventDefault();
    toggleReplyCodeMode(false);
    return;
  }
  if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey && !e.metaKey) {
    if (replyCodeText.value.endsWith('\n')) {
      e.preventDefault();
      replyCodeText.value = replyCodeText.value.replace(/\n$/, '');
      toggleReplyCodeMode(false);
      return;
    }
  }
};

const formatReply = (type: any) => {
  if (type === 'codeBlock') {
    toggleReplyCodeMode();
    return;
  }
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
  if (!canSendReply.value) return;

  let textToSend = replyText.value.trim();
  if (isReplyCodeMode.value && replyCodeText.value.trim().length > 0) {
    const clean = replyCodeText.value.replace(/^[\r\n]+|[\r\n]+$/g, '');
    const codeBlockMd = `\`\`\`\n${clean}\n\`\`\``;
    textToSend = textToSend ? `${textToSend}\n${codeBlockMd}` : codeBlockMd;
  }

  emit('send-reply', textToSend, alsoSendToChannel.value);
  replyText.value = '';
  replyCodeText.value = '';
  isReplyCodeMode.value = false;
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
