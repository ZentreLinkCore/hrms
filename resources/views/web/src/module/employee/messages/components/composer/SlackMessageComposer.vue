<template>
  <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700/80 transition-colors relative">
    <!-- Mention Autocomplete Popover -->
    <MentionPickerPopover
      v-if="showMentionPicker"
      ref="mentionPopoverRef"
      :search-query="mentionQuery"
      :conversation-id="conversationId"
      :current-user-id="currentUserId"
      @select="handleSelectMention"
      @close="closeMentionPicker"
    />

    <!-- Reply Context Banner -->
    <div
      v-if="replyingTo"
      class="mb-2 px-3 py-1.5 bg-slate-100 dark:bg-slate-700/60 rounded-xl flex items-center justify-between text-xs"
    >
      <div class="flex items-center gap-2 truncate">
        <svg class="w-3.5 h-3.5 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
        </svg>
        <span class="text-slate-500 dark:text-slate-400">Replying to</span>
        <span class="font-bold text-slate-800 dark:text-slate-200 truncate">{{ replyingTo.sender || 'Colleague' }}:</span>
        <span class="text-slate-600 dark:text-slate-300 truncate">{{ replyingTo.text }}</span>
      </div>
      <button
        type="button"
        @click="$emit('cancel-reply')"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Edit Context Banner -->
    <div
      v-if="editingMessage"
      class="mb-2 px-3 py-1.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 rounded-xl flex items-center justify-between text-xs text-amber-800 dark:text-amber-300"
    >
      <div class="flex items-center gap-2 truncate">
        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
        </svg>
        <span class="font-bold">Editing message</span>
      </div>
      <button
        type="button"
        @click="$emit('cancel-edit')"
        class="text-amber-600 hover:text-amber-800 dark:hover:text-amber-200 p-1 cursor-pointer"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Attachment Chips Preview -->
    <div v-if="attachments.length > 0" class="mb-2 flex flex-wrap gap-1.5">
      <div
        v-for="(att, idx) in attachments"
        :key="att.id || idx"
        class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 dark:bg-slate-700 rounded-lg text-xs border border-slate-200 dark:border-slate-600"
      >
        <span class="text-slate-700 dark:text-slate-200 truncate max-w-[150px]">{{ att.name }}</span>
        <button
          type="button"
          @click="$emit('remove-attachment', att.id)"
          class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Composer Box Container -->
    <div class="relative rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 focus-within:ring-2 focus-within:ring-teal-500/30 focus-within:border-teal-500/60 transition-all overflow-hidden">
      <!-- Formatting Toolbar Header (Slack / Mobapp style) -->
      <div class="px-2.5 pt-2 pb-1.5 flex items-center gap-0.5 border-b border-slate-200/50 dark:border-slate-800/80 overflow-x-auto text-slate-500 dark:text-slate-400 select-none scrollbar-none">
        <!-- Bold -->
        <button
          type="button"
          @click="formatText('bold')"
          title="Bold (Ctrl+B / **)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer font-bold text-xs w-6 h-6 flex items-center justify-center"
        >
          B
        </button>

        <!-- Italic -->
        <button
          type="button"
          @click="formatText('italic')"
          title="Italic (Ctrl+I / _)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer italic text-xs w-6 h-6 flex items-center justify-center font-serif"
        >
          I
        </button>

        <!-- Strikethrough -->
        <button
          type="button"
          @click="formatText('strike')"
          title="Strikethrough (~~)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer line-through text-xs w-6 h-6 flex items-center justify-center"
        >
          S
        </button>

        <!-- Underline -->
        <button
          type="button"
          @click="formatText('underline')"
          title="Underline (<u>)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer underline text-xs w-6 h-6 flex items-center justify-center"
        >
          U
        </button>

        <div class="w-px h-3.5 bg-slate-200 dark:bg-slate-700 mx-1"></div>

        <!-- Link -->
        <button
          type="button"
          @click="formatText('link')"
          title="Insert Link ([text](url))"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer w-6 h-6 flex items-center justify-center"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
        </button>

        <!-- Ordered List -->
        <button
          type="button"
          @click="formatText('orderedList')"
          title="Numbered List"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer w-6 h-6 flex items-center justify-center"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h10M7 16h10M3 8h.01M3 12h.01M3 16h.01" />
          </svg>
        </button>

        <!-- Bullet List -->
        <button
          type="button"
          @click="formatText('bulletList')"
          title="Bullet List"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer w-6 h-6 flex items-center justify-center"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <!-- Blockquote -->
        <button
          type="button"
          @click="formatText('quote')"
          title="Quote (>)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer w-6 h-6 flex items-center justify-center"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
          </svg>
        </button>

        <div class="w-px h-3.5 bg-slate-200 dark:bg-slate-700 mx-1"></div>

        <!-- Inline Code -->
        <button
          type="button"
          @click="formatText('code')"
          title="Inline Code (`code`)"
          class="p-1 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer w-6 h-6 flex items-center justify-center font-mono text-[11px]"
        >
          &lt;/&gt;
        </button>

        <!-- Code Block -->
        <button
          type="button"
          @click="formatText('codeBlock')"
          title="Code Block (```)"
          class="px-1.5 py-0.5 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/40 rounded-md transition-colors cursor-pointer flex items-center gap-1 font-mono text-[10.5px] font-semibold text-slate-600 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60"
        >
          <svg class="w-3 h-3 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
          </svg>
          <span>Code Block</span>
        </button>
      </div>

      <!-- Textarea -->
      <textarea
        ref="textareaRef"
        v-model="internalText"
        rows="1"
        :placeholder="placeholderText"
        @keydown="handleKeydown"
        @input="handleInput"
        @click="checkMentionTrigger"
        @keyup="checkMentionTrigger"
        class="w-full px-3.5 pt-2 pb-1 bg-transparent text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden resize-none min-h-[46px] max-h-[140px] overflow-y-auto leading-relaxed font-sans"
      ></textarea>

      <!-- Bottom Toolbar Row -->
      <div class="px-2.5 pb-2 pt-1 flex items-center justify-between">
        <!-- Action Buttons -->
        <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400">
          <!-- File upload button -->
          <input
            ref="fileInputRef"
            type="file"
            multiple
            class="hidden"
            @change="handleFileUpload"
          />
          <button
            type="button"
            @click="triggerFileInput"
            title="Attach file"
            class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
            </svg>
          </button>

          <!-- Emoji button -->
          <div class="relative" ref="emojiContainerRef">
            <button
              type="button"
              @click="showEmojiMenu = !showEmojiMenu"
              title="Add emoji"
              class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </button>

            <!-- Quick Emoji Palette -->
            <div
              v-if="showEmojiMenu"
              class="absolute left-0 bottom-full mb-2 p-2 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 z-50 flex flex-wrap gap-1 w-52 select-none animate-in fade-in duration-100"
            >
              <button
                v-for="e in QUICK_EMOJIS"
                :key="e"
                type="button"
                @click="insertEmoji(e)"
                class="w-7 h-7 flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg text-base transition-transform active:scale-125 cursor-pointer"
              >
                {{ e }}
              </button>
            </div>
          </div>

          <!-- Mention button -->
          <button
            type="button"
            @click="triggerMentionManual"
            title="Mention colleague (@)"
            class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer font-bold text-xs"
            :class="{ 'text-teal-600 bg-teal-50 dark:bg-teal-950/40': showMentionPicker }"
          >
            @
          </button>
        </div>

        <!-- Send Button -->
        <button
          type="button"
          :disabled="!canSend"
          @click="submitMessage"
          class="inline-flex items-center justify-center p-2 rounded-xl transition-all shadow-xs cursor-pointer"
          :class="canSend
            ? 'bg-teal-500 hover:bg-teal-600 text-white active:scale-95'
            : 'bg-slate-200 dark:bg-slate-700 text-slate-400 cursor-not-allowed opacity-60'"
        >
          <svg class="w-4 h-4 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import MentionPickerPopover from './MentionPickerPopover.vue';
import { applyMarkdownFormat, type MentionItem } from '../../utils/markdown.utils';
import type { MessageItem, Attachment } from '../../types/types.messages';

const QUICK_EMOJIS = ['👍', '❤️', '🔥', '🎉', '😊', '👏', '🙏', '💯', '🚀', '✅', '👀', '💡', '😂', '✨', '⚡'];

const props = withDefaults(
  defineProps<{
    modelValue?: string;
    placeholder?: string;
    replyingTo?: MessageItem | null;
    editingMessage?: MessageItem | null;
    attachments?: Attachment[];
    conversationId?: number;
    currentUserId?: number | string | null;
  }>(),
  {
    modelValue: '',
    placeholder: 'Message... (use @ to mention, ``` for code blocks)',
    replyingTo: null,
    editingMessage: null,
    attachments: () => [],
    conversationId: undefined,
    currentUserId: null,
  }
);

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void;
  (e: 'send', text: string, mentions?: any[]): void;
  (e: 'cancel-reply'): void;
  (e: 'cancel-edit'): void;
  (e: 'add-attachment', att: any): void;
  (e: 'remove-attachment', id: number): void;
}>();

const internalText = ref(props.modelValue);
const textareaRef = ref<HTMLTextAreaElement | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);
const showEmojiMenu = ref(false);
const emojiContainerRef = ref<HTMLElement | null>(null);

// Mention state
const showMentionPicker = ref(false);
const mentionQuery = ref('');
const mentionStartIndex = ref<number>(-1);
const mentionPopoverRef = ref<any>(null);
const structuredMentions = ref<any[]>([]);

const placeholderText = computed(() => {
  if (props.editingMessage) return 'Edit your message...';
  if (props.replyingTo) return 'Reply to message...';
  return props.placeholder;
});

const canSend = computed(() => {
  return internalText.value.trim().length > 0 || props.attachments.length > 0;
});

watch(
  () => props.modelValue,
  (val) => {
    internalText.value = val;
    nextTick(adjustHeight);
  }
);

watch(internalText, (val) => {
  emit('update:modelValue', val);
});

// Markdown formatting helper
const formatText = (type: any) => {
  if (!textareaRef.value) return;
  const { nextText, nextCursor } = applyMarkdownFormat(textareaRef.value, type);
  internalText.value = nextText;
  nextTick(() => {
    if (textareaRef.value) {
      textareaRef.value.focus();
      textareaRef.value.setSelectionRange(nextCursor, nextCursor);
      adjustHeight();
    }
  });
};

const handleInput = () => {
  adjustHeight();
  checkMentionTrigger();
};

const handleKeydown = (e: KeyboardEvent) => {
  // If mention picker is active, handle navigation
  if (showMentionPicker.value) {
    if (e.key === 'ArrowDown') {
      e.preventDefault();
      mentionPopoverRef.value?.navigateNext();
      return;
    }
    if (e.key === 'ArrowUp') {
      e.preventDefault();
      mentionPopoverRef.value?.navigatePrev();
      return;
    }
    if (e.key === 'Enter' || e.key === 'Tab') {
      e.preventDefault();
      mentionPopoverRef.value?.selectHighlighted();
      return;
    }
    if (e.key === 'Escape') {
      e.preventDefault();
      closeMentionPicker();
      return;
    }
  }

  // Normal submit on Enter (Shift+Enter for newline)
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    submitMessage();
  }
};

const submitMessage = () => {
  if (!canSend.value) return;
  const text = internalText.value.trim();
  emit('send', text, structuredMentions.value);
  internalText.value = '';
  structuredMentions.value = [];
  closeMentionPicker();
  nextTick(adjustHeight);
};

const adjustHeight = () => {
  if (textareaRef.value) {
    textareaRef.value.style.height = 'auto';
    textareaRef.value.style.height = `${Math.min(textareaRef.value.scrollHeight, 140)}px`;
  }
};

const triggerFileInput = () => {
  if (fileInputRef.value) {
    fileInputRef.value.click();
  }
};

const handleFileUpload = (e: Event) => {
  const target = e.target as HTMLInputElement;
  if (!target.files || target.files.length === 0) return;

  Array.from(target.files).forEach((file) => {
    const isImg = file.type.startsWith('image/');
    emit('add-attachment', {
      id: Date.now() + Math.random(),
      name: file.name,
      size: `${(file.size / 1024).toFixed(1)} KB`,
      type: isImg ? 'image' : 'file',
      file,
    });
  });
  target.value = '';
};

const insertEmoji = (emoji: string) => {
  if (!textareaRef.value) {
    internalText.value += emoji;
    showEmojiMenu.value = false;
    return;
  }
  const start = textareaRef.value.selectionStart || 0;
  const end = textareaRef.value.selectionEnd || 0;
  const text = internalText.value;
  internalText.value = text.slice(0, start) + emoji + text.slice(end);
  showEmojiMenu.value = false;
  nextTick(() => {
    if (textareaRef.value) {
      textareaRef.value.focus();
      const pos = start + emoji.length;
      textareaRef.value.setSelectionRange(pos, pos);
      adjustHeight();
    }
  });
};

// ── Mention Autocomplete Logic ──────────────────────────────────────────────
const checkMentionTrigger = () => {
  if (!textareaRef.value) return;
  const cursor = textareaRef.value.selectionStart || 0;
  const textBeforeCursor = internalText.value.slice(0, cursor);

  // Find last @ before cursor
  const lastAtIndex = textBeforeCursor.lastIndexOf('@');
  if (lastAtIndex !== -1) {
    // Only valid if @ is preceded by start of line or whitespace
    const charBeforeAt = lastAtIndex > 0 ? textBeforeCursor[lastAtIndex - 1] : ' ';
    if (/\s/.test(charBeforeAt) || lastAtIndex === 0) {
      const query = textBeforeCursor.slice(lastAtIndex + 1);
      // Query should not contain spaces or linebreaks
      if (!/\s/.test(query) && query.length <= 25) {
        mentionQuery.value = query;
        mentionStartIndex.value = lastAtIndex;
        showMentionPicker.value = true;
        return;
      }
    }
  }

  showMentionPicker.value = false;
  mentionStartIndex.value = -1;
};

const triggerMentionManual = () => {
  if (!textareaRef.value) {
    internalText.value += '@';
    mentionQuery.value = '';
    showMentionPicker.value = true;
    return;
  }
  const cursor = textareaRef.value.selectionStart || 0;
  const text = internalText.value;
  const charBefore = cursor > 0 ? text[cursor - 1] : ' ';
  const addSpace = !/\s/.test(charBefore) && cursor > 0 ? ' ' : '';
  const insert = `${addSpace}@`;
  internalText.value = text.slice(0, cursor) + insert + text.slice(cursor);
  mentionStartIndex.value = cursor + addSpace.length;
  mentionQuery.value = '';
  showMentionPicker.value = true;
  nextTick(() => {
    if (textareaRef.value) {
      textareaRef.value.focus();
      const newCursor = cursor + insert.length;
      textareaRef.value.setSelectionRange(newCursor, newCursor);
      adjustHeight();
    }
  });
};

const handleSelectMention = (item: MentionItem) => {
  if (!textareaRef.value || mentionStartIndex.value === -1) {
    internalText.value += `@${item.display_name} `;
    closeMentionPicker();
    return;
  }

  const cursor = textareaRef.value.selectionStart || 0;
  const text = internalText.value;
  const beforeAt = text.slice(0, mentionStartIndex.value);
  const afterQuery = text.slice(cursor);

  const mentionTag = `@${item.display_name} `;
  internalText.value = beforeAt + mentionTag + afterQuery;

  // Track structured mention token
  structuredMentions.value.push({
    type: item.type,
    target_id: item.id,
    display_name: item.display_name,
    mention_text: `@${item.display_name}`,
  });

  closeMentionPicker();
  nextTick(() => {
    if (textareaRef.value) {
      textareaRef.value.focus();
      const nextPos = beforeAt.length + mentionTag.length;
      textareaRef.value.setSelectionRange(nextPos, nextPos);
      adjustHeight();
    }
  });
};

const closeMentionPicker = () => {
  showMentionPicker.value = false;
  mentionStartIndex.value = -1;
  mentionQuery.value = '';
};

const handleClickOutside = (e: MouseEvent) => {
  if (emojiContainerRef.value && !emojiContainerRef.value.contains(e.target as Node)) {
    showEmojiMenu.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>
