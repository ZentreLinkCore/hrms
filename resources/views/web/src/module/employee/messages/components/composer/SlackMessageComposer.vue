<template>
  <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700/80 transition-colors relative">
    <!-- Mention Autocomplete Popover (Mobapp Categorized MentionPickerPanel) -->
    <MentionPickerPanel
      v-if="showMentionPicker"
      ref="mentionPopoverRef"
      :search-query="mentionQuery"
      :conversation-id="conversationId"
      :current-user-id="currentUserId"
      :current-user-name="currentUserName"
      @select="handleSelectMention"
      @close="closeMentionPicker"
    />

    <!-- Reply Context Banner -->
    <div
      v-if="replyingTo"
      class="mb-2 px-3 py-1.5 bg-slate-100 dark:bg-slate-700/60 rounded-xl flex items-center justify-between text-xs"
    >
      <div class="flex items-center gap-2 truncate">
        <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
        <X class="w-3.5 h-3.5" />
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
        <X class="w-3.5 h-3.5" />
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
          <X class="w-3.5 h-3.5" />
        </button>
      </div>
    </div>

    <!-- Unified Slack Card Container -->
    <div class="relative rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-xs focus-within:ring-2 focus-within:ring-amber-500/20 focus-within:border-amber-500/50 transition-all overflow-hidden">
      <!-- Formatting Toolbar Docked on Top ONLY when isFormattingOpen is active (Mobapp Parity) -->
      <transition
        enter-active-class="transition duration-150 ease-out"
        enter-from-class="transform -translate-y-2 opacity-0"
        enter-to-class="transform translate-y-0 opacity-100"
        leave-active-class="transition duration-100 ease-in"
        leave-from-class="transform translate-y-0 opacity-100"
        leave-to-class="transform -translate-y-2 opacity-0"
      >
        <RichTextFormatToolbar
          v-if="isFormattingOpen"
          :active-formats="computedActiveFormats"
          @format="formatText"
        />
      </transition>

      <!-- Textarea / CodeBlock Input Area -->
      <div class="px-3.5 py-1.5 flex flex-col justify-center min-h-[44px]">
        <!-- Normal Textarea (Visible if NOT in code mode OR if there is preceding text before code) -->
        <textarea
          v-if="!isCodeMode || internalText.length > 0"
          ref="textareaRef"
          v-model="internalText"
          rows="1"
          :placeholder="isCodeMode ? 'Add a message before code...' : placeholderText"
          @keydown="handleKeydown"
          @input="handleInput"
          @click="checkMentionTrigger"
          @keyup="checkMentionTrigger"
          class="w-full bg-transparent text-[13.5px] text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden resize-none min-h-[24px] max-h-[140px] overflow-y-auto leading-normal font-sans py-0.5 block"
          :class="{ 'mb-2': isCodeMode }"
        ></textarea>

        <!-- Code Block Card (Exact Mobapp Parity: styles.codeBlockCard, NO X button) -->
        <div
          v-if="isCodeMode"
          class="relative w-full rounded-md border border-[#CBD5E1] dark:border-[#334155] bg-[#F1F5F9] dark:bg-[#141E30] transition-all focus-within:border-slate-400 dark:focus-within:border-slate-500 overflow-hidden"
        >
          <textarea
            ref="codeTextareaRef"
            v-model="codeText"
            rows="2"
            placeholder="Type code here…"
            @keydown="handleCodeKeydown"
            @input="adjustCodeHeight"
            class="w-full bg-transparent font-mono text-[13px] leading-5 text-[#0F172A] dark:text-[#E2E8F0] placeholder-slate-400 dark:placeholder-slate-500 focus:outline-hidden resize-none min-h-[36px] max-h-[200px] overflow-y-auto block px-3 py-2"
          ></textarea>
        </div>
      </div>

      <!-- Bottom Slack Toolbar inside Card: [ (+)  Aa  ☺  @ ] ... [ Send ] -->
      <div class="px-2.5 pb-2 pt-1 flex items-center justify-between border-t border-slate-100/60 dark:border-slate-800/60">
        <!-- Left Tools Row -->
        <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400">
          <!-- File Upload Button (+) -->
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
            class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
          >
            <Plus class="w-4 h-4" :stroke-width="2.2" />
          </button>

          <!-- Aa Formatting Toggle Button (Matches Mobapp Aa Toggle) -->
          <button
            type="button"
            @click="isFormattingOpen = !isFormattingOpen"
            title="Format text"
            class="px-2 py-0.5 rounded-md text-xs font-bold transition-all cursor-pointer flex items-center justify-center select-none"
            :class="isFormattingOpen
              ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300 ring-1 ring-amber-400/40'
              : 'hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400'"
          >
            Aa
          </button>

          <!-- Emoji Button -->
          <div class="relative" ref="emojiContainerRef">
            <button
              type="button"
              @click="showEmojiMenu = !showEmojiMenu"
              title="Add emoji"
              class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
              :class="{ 'text-amber-600 bg-amber-50 dark:bg-amber-950/30': showEmojiMenu }"
            >
              <Smile class="w-4 h-4" :stroke-width="2.2" />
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

          <!-- Mention Button (@) -->
          <button
            type="button"
            @click="triggerMentionManual"
            title="Mention colleague (@)"
            class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
            :class="{ 'text-amber-600 bg-amber-50 dark:bg-amber-950/40': showMentionPicker }"
          >
            <AtSign class="w-4 h-4" :stroke-width="2.2" />
          </button>
        </div>

        <!-- Right Side: Send Button -->
        <button
          type="button"
          :disabled="!canSend"
          @click="submitMessage"
          class="inline-flex items-center justify-center p-2 rounded-xl transition-all shadow-xs cursor-pointer"
          :class="canSend
            ? 'bg-amber-500 hover:bg-amber-600 text-white active:scale-95'
            : 'bg-slate-100 dark:bg-slate-800 text-slate-400 cursor-not-allowed opacity-60'"
        >
          <Send class="w-4 h-4" :stroke-width="2.2" />
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { Plus, Send, Smile, AtSign, X } from 'lucide-vue-next';
import RichTextFormatToolbar, { type FormatActionType } from './RichTextFormatToolbar.vue';
import MentionPickerPanel from './MentionPickerPanel.vue';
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
    currentUserName?: string | null;
  }>(),
  {
    modelValue: '',
    placeholder: 'Type a message... (use @ to mention, ``` for code)',
    replyingTo: null,
    editingMessage: null,
    attachments: () => [],
    conversationId: undefined,
    currentUserId: null,
    currentUserName: '',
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

// Code Block Mode state (Mobapp Parity)
const isCodeMode = ref(false);
const codeText = ref('');
const codeTextareaRef = ref<HTMLTextAreaElement | null>(null);

// Formatting Toolbar toggle state
const isFormattingOpen = ref(false);
const activeFormats = ref<Partial<Record<FormatActionType, boolean>>>({});

const computedActiveFormats = computed(() => ({
  ...activeFormats.value,
  codeBlock: isCodeMode.value,
}));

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
  const hasText = internalText.value.trim().length > 0;
  const hasCode = isCodeMode.value && codeText.value.trim().length > 0;
  return hasText || hasCode || props.attachments.length > 0;
});

const parseIncomingValue = (val: string) => {
  if (!val) {
    internalText.value = '';
    codeText.value = '';
    isCodeMode.value = false;
    return;
  }
  const codeBlockMatch = val.match(/^([\s\S]*?)```(?:[a-zA-Z0-9_\-]+)?\r?\n([\s\S]*?)```([\s\S]*)$/);
  if (codeBlockMatch) {
    const before = (codeBlockMatch[1] || '').trim();
    const code = (codeBlockMatch[2] || '').replace(/^[\r\n]+|[\r\n]+$/g, '');
    const after = (codeBlockMatch[3] || '').trim();
    internalText.value = [before, after].filter(Boolean).join('\n');
    codeText.value = code;
    isCodeMode.value = true;
  } else {
    internalText.value = val;
    codeText.value = '';
    isCodeMode.value = false;
  }
  nextTick(() => {
    adjustHeight();
    adjustCodeHeight();
  });
};

watch(
  () => props.modelValue,
  (val) => {
    parseIncomingValue(val || '');
  }
);

watch(internalText, (val) => {
  emit('update:modelValue', val);
});

// Toggle code mode ON/OFF with mobapp behavior
const toggleCodeMode = (explicitState?: boolean) => {
  const nextState = explicitState !== undefined ? explicitState : !isCodeMode.value;
  if (nextState) {
    // Turning code mode ON:
    // IMPORTANT: DO NOT clear or remove internalText! Text typed daan remains as message text!
    isCodeMode.value = true;
    if (!codeText.value) {
      codeText.value = '';
    }
    nextTick(() => {
      if (codeTextareaRef.value) {
        codeTextareaRef.value.focus();
        adjustCodeHeight();
      }
    });
  } else {
    // Turning code mode OFF:
    isCodeMode.value = false;
    // If there is code text, convert/append to internalText
    if (codeText.value.trim().length > 0) {
      if (internalText.value.trim().length > 0) {
        internalText.value += `\n${codeText.value.trim()}`;
      } else {
        internalText.value = codeText.value.trim();
      }
      codeText.value = '';
    }
    nextTick(() => {
      if (textareaRef.value) {
        textareaRef.value.focus();
        adjustHeight();
      }
    });
  }
};

// Markdown formatting helper
const formatText = (type: FormatActionType) => {
  if (type === 'codeBlock') {
    toggleCodeMode();
    return;
  }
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

  // Mobapp parity: automatically detect typing ``` in text
  if (internalText.value.includes('```')) {
    const parts = internalText.value.split('```');
    const before = parts[0] || '';
    const after = parts.slice(1).join('```') || '';
    // The text BEFORE ``` remains in internalText!
    internalText.value = before.replace(/[\r\n]+$/, '');
    // The code block starts with after (or empty)
    codeText.value = after.replace(/^[\r\n]+/, '');
    isCodeMode.value = true;
    nextTick(() => {
      if (codeTextareaRef.value) {
        codeTextareaRef.value.focus();
        adjustCodeHeight();
      }
    });
  }
};

const handleCodeKeydown = (e: KeyboardEvent) => {
  // 1. Submit on Ctrl+Enter or Cmd+Enter
  if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
    e.preventDefault();
    submitMessage();
    return;
  }

  // 2. Tab indents with 2 spaces
  if (e.key === 'Tab') {
    e.preventDefault();
    if (!codeTextareaRef.value) return;
    const start = codeTextareaRef.value.selectionStart || 0;
    const end = codeTextareaRef.value.selectionEnd || 0;
    const val = codeText.value;
    codeText.value = val.substring(0, start) + '  ' + val.substring(end);
    nextTick(() => {
      if (codeTextareaRef.value) {
        codeTextareaRef.value.selectionStart = codeTextareaRef.value.selectionEnd = start + 2;
        adjustCodeHeight();
      }
    });
    return;
  }

  // 3. Backspace when code is empty exits code mode and returns to text input
  if (e.key === 'Backspace' && codeText.value === '') {
    e.preventDefault();
    isCodeMode.value = false;
    nextTick(() => {
      if (textareaRef.value) {
        textareaRef.value.focus();
        const len = internalText.value.length;
        textareaRef.value.setSelectionRange(len, len);
      }
    });
    return;
  }

  // 4. Double enter on empty line exits code mode (Mobapp parity)
  if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey && !e.metaKey) {
    if (codeText.value.endsWith('\n')) {
      e.preventDefault();
      codeText.value = codeText.value.replace(/\n$/, '');
      isCodeMode.value = false;
      nextTick(() => {
        if (textareaRef.value) {
          textareaRef.value.focus();
          const len = internalText.value.length;
          textareaRef.value.setSelectionRange(len, len);
        }
      });
      return;
    }
  }

  // 5. ArrowUp at start of code moves focus to text input above
  if (e.key === 'ArrowUp' && codeTextareaRef.value?.selectionStart === 0) {
    if (textareaRef.value && internalText.value.length > 0) {
      e.preventDefault();
      textareaRef.value.focus();
      const len = internalText.value.length;
      textareaRef.value.setSelectionRange(len, len);
    }
  }
};

const adjustCodeHeight = () => {
  if (codeTextareaRef.value) {
    codeTextareaRef.value.style.height = 'auto';
    const nextH = Math.min(Math.max(codeTextareaRef.value.scrollHeight, 36), 200);
    codeTextareaRef.value.style.height = `${nextH}px`;
  }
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

  // Keyboard formatting shortcuts
  if ((e.ctrlKey || e.metaKey) && !e.shiftKey) {
    if (e.key === 'b' || e.key === 'B') {
      e.preventDefault();
      formatText('bold');
      return;
    }
    if (e.key === 'i' || e.key === 'I') {
      e.preventDefault();
      formatText('italic');
      return;
    }
    if (e.key === 'u' || e.key === 'U') {
      e.preventDefault();
      formatText('underline');
      return;
    }
    if (e.key === 'k' || e.key === 'K') {
      e.preventDefault();
      formatText('link');
      return;
    }
  }

  // ArrowDown at end of text input moves focus to code block below
  if (e.key === 'ArrowDown' && isCodeMode.value && textareaRef.value) {
    const cursor = textareaRef.value.selectionStart || 0;
    if (cursor >= internalText.value.length) {
      e.preventDefault();
      codeTextareaRef.value?.focus();
      codeTextareaRef.value?.setSelectionRange(0, 0);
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

  let textToSend = internalText.value.trim();
  if (isCodeMode.value && codeText.value.trim().length > 0) {
    const cleanCode = codeText.value.replace(/^[\r\n]+|[\r\n]+$/g, '');
    const codeBlockMd = `\`\`\`\n${cleanCode}\n\`\`\``;
    textToSend = textToSend ? `${textToSend}\n${codeBlockMd}` : codeBlockMd;
  }

  emit('send', textToSend, structuredMentions.value);
  internalText.value = '';
  codeText.value = '';
  isCodeMode.value = false;
  structuredMentions.value = [];
  closeMentionPicker();
  nextTick(() => {
    adjustHeight();
    adjustCodeHeight();
  });
};

const adjustHeight = () => {
  if (textareaRef.value) {
    textareaRef.value.style.height = 'auto';
    const nextH = Math.min(Math.max(textareaRef.value.scrollHeight, 24), 140);
    textareaRef.value.style.height = `${nextH}px`;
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
  parseIncomingValue(props.modelValue || '');
  nextTick(() => {
    adjustHeight();
    adjustCodeHeight();
  });
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>
