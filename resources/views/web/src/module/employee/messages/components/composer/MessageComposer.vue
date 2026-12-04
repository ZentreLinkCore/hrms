<template>
  <div class="p-3 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700/80 transition-colors relative">
    <!-- Mention Autocomplete Popover (Mobapp Categorized MentionPickerPanel) -->
    <MentionPickerPanel
      v-if="mentionTarget"
      ref="mentionPopoverRef"
      :search-query="mentionTarget.query"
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

    <!-- Linked HR request chip (sent with the message, like the mobapp's) -->
    <div
      v-if="linkedTicket"
      class="mb-1.5 flex items-center gap-2 px-3 py-2 rounded-xl bg-teal-50 dark:bg-teal-950/30 border border-teal-200/70 dark:border-teal-900/50"
    >
      <Ticket class="w-4 h-4 text-teal-600 dark:text-teal-400 shrink-0" />
      <div class="min-w-0 flex-1">
        <p class="text-[11px] font-bold text-teal-700 dark:text-teal-300 truncate">
          {{ linkedTicket.str_type || linkedTicket.title || 'Linked request' }}
        </p>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
          {{ linkedTicket.docnumber || linkedTicket.id }}
        </p>
      </div>
      <button
        type="button"
        title="Remove linked request"
        aria-label="Remove linked request"
        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-white/60 dark:hover:bg-slate-800/60 transition-colors cursor-pointer shrink-0"
        @click="$emit('cancel-linked-ticket')"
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

    <!-- Thread mode: "Also send to ..." (mobapp ThreadModal parity) -->
    <label v-if="showAlsoSend" class="mb-2 px-0.5 flex w-fit items-center gap-2 cursor-pointer select-none">
      <input
        type="checkbox"
        :checked="alsoSendToChannel"
        @change="$emit('update:alsoSendToChannel', ($event.target as HTMLInputElement).checked)"
        class="w-4 h-4 rounded-sm border-slate-300 dark:border-slate-600 accent-amber-500 cursor-pointer"
      />
      <span
        class="text-xs"
        :class="alsoSendToChannel ? 'font-semibold text-slate-800 dark:text-slate-100' : 'font-medium text-slate-500 dark:text-slate-400'"
      >
        Also send {{ alsoSendLabel }}
      </span>
    </label>

    <p v-if="isOverLimit" role="alert" class="mb-2 px-0.5 text-xs font-semibold text-red-600 dark:text-red-400">
      Message is too long (max {{ MAX_MESSAGE_LENGTH }} characters).
    </p>

    <!-- Unified Card Container -->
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
          :active-formats="activeFormats"
          @format="formatText"
        />
      </transition>

      <!-- Block Input Area: text lines and code block cards in message order (mobapp block composer) -->
      <div ref="blocksScrollRef" class="px-3.5 py-1.5 max-h-[220px] overflow-y-auto">
        <div class="min-h-[32px] flex flex-col justify-center" @mousedown.self.prevent="focusLastBlock">
          <div
            v-for="(block, index) in blocks"
            :key="block.id"
            class="relative w-full"
            :class="block.type === 'code'
              ? [
                  'rounded-md border bg-[#F1F5F9] dark:bg-[#141E30] transition-colors',
                  block.id === focusedBlockId
                    ? 'border-[#94A3B8] dark:border-[#475569]'
                    : 'border-[#CBD5E1] dark:border-[#334155]',
                  index < blocks.length - 1 ? 'mb-1.5' : '',
                  index > 0 && blocks[index - 1].type === 'text' ? 'mt-1' : '',
                ]
              : ''"
          >
            <!-- Picked @mentions highlighted behind the transparent textarea text (same metrics, color only) -->
            <div
              v-if="highlightRuns[block.id]"
              aria-hidden="true"
              class="pointer-events-none absolute inset-0 overflow-hidden whitespace-pre-wrap break-words"
              :class="[blockMetricsClass(block), blockTextColorClass(block)]"
            ><template v-for="(run, runIndex) in highlightRuns[block.id]" :key="runIndex"><span
                v-if="run.mention"
                :class="run.mention.isSelf ? 'text-[#9C5A22] dark:text-[#E2A35A]' : 'text-sky-700 dark:text-sky-400'"
              >{{ run.text }}</span><template v-else>{{ run.text }}</template></template></div>

            <textarea
              :ref="(el) => setBlockRef(block.id, el)"
              :value="block.text"
              rows="1"
              :placeholder="blockPlaceholder(block)"
              :aria-label="block.type === 'code' ? 'Code block' : 'Message'"
              :spellcheck="block.type !== 'code'"
              class="relative block w-full bg-transparent resize-none overflow-hidden focus:outline-hidden placeholder-slate-400 dark:placeholder-slate-500"
              :class="[
                blockMetricsClass(block),
                highlightRuns[block.id]
                  ? 'text-transparent caret-slate-900 dark:caret-slate-100 selection:bg-amber-300/40 dark:selection:bg-amber-500/30'
                  : blockTextColorClass(block),
              ]"
              @input="handleBlockInput(block, $event)"
              @keydown="handleBlockKeydown(block, $event)"
              @keyup="handleBlockKeyup(block, $event)"
              @click="refreshMentionQuery(block.id)"
              @focus="handleBlockFocus(block)"
              @blur="handleBlockBlur(block)"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Bottom Toolbar inside Card: [ (+)  Aa  ☺  @ ] ... [ Send ] -->
      <div class="px-2.5 pb-2 pt-1 flex items-center justify-between border-t border-slate-100/60 dark:border-slate-800/60">
        <!-- Left Tools Row -->
        <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400">
          <!-- (+) Tools: attach a file, drop in an HR template, or link one of your requests,
               the same three things the mobapp's tools drawer offers. -->
          <template v-if="allowAttachments">
            <input
              ref="fileInputRef"
              type="file"
              multiple
              class="hidden"
              @change="handleFileUpload"
            />
            <div class="relative" ref="toolsContainerRef">
              <button
                type="button"
                @mousedown.prevent
                @click="toggleToolsMenu"
                title="Attach, template or request"
                :aria-expanded="toolsTab !== null"
                class="p-1.5 rounded-lg transition-colors cursor-pointer"
                :class="toolsTab !== null
                  ? 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200'
                  : 'hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800'"
              >
                <Plus class="w-4 h-4" :stroke-width="2.2" />
              </button>

              <Transition
                enter-active-class="transition duration-150 ease-out"
                enter-from-class="opacity-0 scale-95 translate-y-1"
                enter-to-class="opacity-100 scale-100 translate-y-0"
                leave-active-class="transition duration-100 ease-in"
                leave-from-class="opacity-100 scale-100 translate-y-0"
                leave-to-class="opacity-0 scale-95 translate-y-1"
              >
                <div
                  v-if="toolsTab !== null"
                  class="absolute bottom-full left-0 mb-2 w-72 origin-bottom-left rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl overflow-hidden z-30"
                >
                  <!-- Menu -->
                  <div v-if="toolsTab === 'menu'" class="p-1">
                    <button
                      type="button"
                      class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                      @click="pickFiles"
                    >
                      <Paperclip class="w-4 h-4 text-slate-400 shrink-0" />
                      <span class="min-w-0">
                        <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">Attach file</span>
                        <span class="block text-[11px] text-slate-400">Image, PDF, spreadsheet or document</span>
                      </span>
                    </button>

                    <button
                      type="button"
                      class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                      @click="toolsTab = 'templates'"
                    >
                      <FileText class="w-4 h-4 text-slate-400 shrink-0" />
                      <span class="min-w-0">
                        <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">HR templates</span>
                        <span class="block text-[11px] text-slate-400">Start from a common request</span>
                      </span>
                    </button>

                    <button
                      type="button"
                      class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                      @click="openTicketsTab"
                    >
                      <Ticket class="w-4 h-4 text-slate-400 shrink-0" />
                      <span class="min-w-0">
                        <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">Link a request</span>
                        <span class="block text-[11px] text-slate-400">Attach one of your pending applications</span>
                      </span>
                    </button>
                  </div>

                  <!-- Templates -->
                  <div v-else-if="toolsTab === 'templates'">
                    <div class="flex items-center gap-2 px-2.5 py-2 border-b border-slate-100 dark:border-slate-700">
                      <button
                        type="button"
                        class="text-teal-600 dark:text-teal-400 hover:underline text-[11px] font-bold cursor-pointer"
                        @click="toolsTab = 'menu'"
                      >
                        Back
                      </button>
                      <span class="text-xs font-bold text-slate-700 dark:text-slate-200">HR Templates</span>
                    </div>
                    <div class="p-1 max-h-64 overflow-y-auto scrollbar">
                      <button
                        v-for="tpl in HR_TEMPLATES"
                        :key="tpl.id"
                        type="button"
                        class="w-full px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                        @click="applyTemplate(tpl)"
                      >
                        <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">{{ tpl.label }}</span>
                        <span class="block text-[11px] text-slate-400 line-clamp-2 mt-0.5">{{ tpl.text }}</span>
                      </button>
                    </div>
                  </div>

                  <!-- Pending requests -->
                  <div v-else-if="toolsTab === 'tickets'">
                    <div class="flex items-center gap-2 px-2.5 py-2 border-b border-slate-100 dark:border-slate-700">
                      <button
                        type="button"
                        class="text-teal-600 dark:text-teal-400 hover:underline text-[11px] font-bold cursor-pointer"
                        @click="toolsTab = 'menu'"
                      >
                        Back
                      </button>
                      <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Link a request</span>
                    </div>

                    <p v-if="isLoadingTickets" class="px-3 py-6 text-center text-[11px] text-slate-400">
                      Loading your requests...
                    </p>
                    <p v-else-if="pendingTickets.length === 0" class="px-3 py-6 text-center text-[11px] text-slate-400">
                      No pending requests to link.
                    </p>
                    <div v-else class="p-1 max-h-64 overflow-y-auto scrollbar">
                      <button
                        v-for="ticket in pendingTickets"
                        :key="`${ticket.type}-${ticket.id}`"
                        type="button"
                        class="w-full flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
                        @click="applyTicket(ticket)"
                      >
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-teal-500/15 text-teal-600 dark:text-teal-400 shrink-0 uppercase">
                          {{ ticket.type }}
                        </span>
                        <span class="min-w-0">
                          <span class="block text-xs font-bold text-slate-700 dark:text-slate-200 truncate">
                            {{ ticket.str_type || ticket.title || 'Request' }}
                          </span>
                          <span class="block text-[11px] text-slate-400 truncate">
                            {{ ticket.docnumber || ticket.id }}<template v-if="ticket.date"> &middot; {{ ticket.date }}</template>
                          </span>
                        </span>
                      </button>
                    </div>
                  </div>
                </div>
              </Transition>
            </div>
          </template>

          <!-- Aa Formatting Toggle Button (Matches Mobapp Aa Toggle) -->
          <button
            type="button"
            @mousedown.prevent
            @click="toggleFormatting"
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
              @mousedown.prevent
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
                @mousedown.prevent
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
            @mousedown.prevent
            @click="triggerMentionManual"
            title="Mention colleague (@)"
            class="p-1.5 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
            :class="{ 'text-amber-600 bg-amber-50 dark:bg-amber-950/40': mentionTarget }"
          >
            <AtSign class="w-4 h-4" :stroke-width="2.2" />
          </button>
        </div>

        <!-- Right Side: Send Button -->
        <button
          type="button"
          :disabled="!canSend"
          @mousedown.prevent
          @click="submitMessage"
          title="Send"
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
import { Plus, Send, Smile, AtSign, X, Paperclip, FileText, Ticket } from 'lucide-vue-next';
import RichTextFormatToolbar, { type FormatActionType } from './RichTextFormatToolbar.vue';
import MentionPickerPanel from './MentionPickerPanel.vue';
import { applyMarkdownFormat, type MentionItem } from '../../utils/markdown.utils';
import {
  MAX_MESSAGE_LENGTH,
  type BlockEdit,
  type ComposerBlock,
  type ComposerMention,
  type MentionRun,
  blocksHaveContent,
  collapseDeletedMention,
  convertTypedFence,
  createTextBlock,
  extractMentions,
  getMentionQuery,
  handleBackspaceAtStart,
  handleCodeEnter,
  insertMentionText,
  mergeMentions,
  messageLength,
  parseMarkdownToBlocks,
  serializeBlocksToMarkdown,
  splitKnownMentions,
  toggleCodeBlock,
} from '../../utils/composer.utils';
import type { MessageItem, Attachment } from '../../types/types.messages';

const QUICK_EMOJIS = ['👍', '❤️', '🔥', '🎉', '😊', '👏', '🙏', '💯', '🚀', '✅', '👀', '💡', '😂', '✨', '⚡'];
const BROADCAST_MENTION_TYPES = ['all', 'here', 'channel'];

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
    /** Shows the (+) attach button; off where the parent cannot send attachments (thread replies). */
    allowAttachments?: boolean;
    /** An HR request picked from the (+) menu, sent along with the message. */
    linkedTicket?: any | null;
    /** The viewer's pending applications, supplied by the page (as the mobapp's screen does). */
    pendingTickets?: any[];
    isLoadingTickets?: boolean;
    /** Thread mode: the "Also send ..." checkbox above the card. */
    showAlsoSend?: boolean;
    alsoSendToChannel?: boolean;
    alsoSendLabel?: string;
  }>(),
  {
    modelValue: '',
    placeholder: 'Type a message...',
    replyingTo: null,
    editingMessage: null,
    attachments: () => [],
    conversationId: undefined,
    currentUserId: null,
    currentUserName: '',
    allowAttachments: true,
    linkedTicket: null,
    pendingTickets: () => [],
    isLoadingTickets: false,
    showAlsoSend: false,
    alsoSendToChannel: false,
    alsoSendLabel: 'to channel',
  }
);

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void;
  (e: 'update:alsoSendToChannel', value: boolean): void;
  (e: 'send', text: string, mentions?: any[]): void;
  (e: 'cancel-reply'): void;
  (e: 'cancel-edit'): void;
  (e: 'add-attachment', att: any): void;
  (e: 'remove-attachment', id: number): void;
  (e: 'link-ticket', ticket: any): void;
  (e: 'cancel-linked-ticket'): void;
  /** Asked the first time the request list is opened, so the page only fetches it on demand. */
  (e: 'request-tickets'): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const showEmojiMenu = ref(false);
const emojiContainerRef = ref<HTMLElement | null>(null);
const blocksScrollRef = ref<HTMLElement | null>(null);
const isFormattingOpen = ref(false);

// ── Block state (mobapp MessageInputBar block model) ────────────────────────
const blocks = ref<ComposerBlock[]>(parseMarkdownToBlocks(props.modelValue || ''));
const focusedBlockId = ref<string>(blocks.value[blocks.value.length - 1].id);
const blockRefs = new Map<string, HTMLTextAreaElement>();
// What we last sent up through v-model, so our own echo is not parsed back into blocks
let lastEmittedValue = props.modelValue || '';

// Picked mentions, matched against the block text by their '@name'
const mentions = ref<ComposerMention[]>([]);
const mentionTarget = ref<{ blockId: string; start: number; query: string } | null>(null);
const mentionPopoverRef = ref<any>(null);

const focusedBlock = computed(
  () => blocks.value.find((block) => block.id === focusedBlockId.value) || blocks.value[blocks.value.length - 1]
);

const activeFormats = computed<Partial<Record<FormatActionType, boolean>>>(() => ({
  codeBlock: focusedBlock.value?.type === 'code',
}));

const serializedMessage = computed(() => serializeBlocksToMarkdown(blocks.value));
const isOverLimit = computed(() => messageLength(serializedMessage.value) > MAX_MESSAGE_LENGTH);

const canSend = computed(
  () => (blocksHaveContent(blocks.value) || props.attachments.length > 0) && !isOverLimit.value
);

const highlightRuns = computed(() => {
  const runsByBlock: Record<string, MentionRun<ComposerMention>[] | null> = {};
  if (mentions.value.length === 0) return runsByBlock;
  for (const block of blocks.value) {
    const runs = splitKnownMentions(block.text, mentions.value);
    runsByBlock[block.id] = runs.some((run) => run.mention) ? runs : null;
  }
  return runsByBlock;
});

const placeholderText = computed(() => {
  if (props.editingMessage) return 'Edit message...';
  if (props.replyingTo) return 'Reply to message...';
  return props.placeholder;
});

const blockPlaceholder = (block: ComposerBlock) => {
  if (block.type === 'code') return 'Type code here…';
  return blocks.value.length === 1 ? placeholderText.value : 'Add text…';
};

// Shared by the textarea and its highlight backdrop: they must lay text out identically
const blockMetricsClass = (block: ComposerBlock) =>
  block.type === 'code'
    ? 'font-mono text-[13px] leading-5 px-3 py-2'
    : 'font-sans text-[13.5px] leading-[21px] py-0.5';

const blockTextColorClass = (block: ComposerBlock) =>
  block.type === 'code' ? 'text-[#0F172A] dark:text-[#E2E8F0]' : 'text-slate-900 dark:text-slate-100';

// ── Focus & sizing ───────────────────────────────────────────────────────────
const setBlockRef = (id: string, el: unknown) => {
  if (el) {
    blockRefs.set(id, el as HTMLTextAreaElement);
  } else {
    blockRefs.delete(id);
  }
};

const resizeTextarea = (el: HTMLTextAreaElement) => {
  el.style.height = 'auto';
  el.style.height = `${el.scrollHeight}px`;
};

const resizeAllBlocks = () => {
  blockRefs.forEach(resizeTextarea);
};

const focusBlock = (id: string, caret?: number) =>
  nextTick(() => {
    resizeAllBlocks();
    const el = blockRefs.get(id);
    if (!el) return;
    el.focus();
    if (caret !== undefined) {
      const pos = Math.max(0, Math.min(caret, el.value.length));
      el.setSelectionRange(pos, pos);
    }
  });

const focusLastBlock = () => {
  const last = blocks.value[blocks.value.length - 1];
  focusBlock(last.id, last.text.length);
};

const applyEdit = (edit: BlockEdit | null): boolean => {
  if (!edit) return false;
  blocks.value = edit.blocks;
  focusedBlockId.value = edit.focusId;
  mentionTarget.value = null;
  focusBlock(edit.focusId, edit.caret);
  return true;
};

const findBlock = (id: string) => blocks.value.find((block) => block.id === id);

// ── v-model sync ─────────────────────────────────────────────────────────────
const mentionsFromMessage = (message: MessageItem | null): ComposerMention[] => {
  const list = Array.isArray(message?.mentions) ? message!.mentions : [];
  return list
    .filter((m: any) => m && (m.mention_text || m.display_name))
    .map((m: any) => {
      const displayName = m.display_name || String(m.mention_text).replace(/^@/, '');
      const type = m.type || 'user';
      return {
        type,
        target_id: m.target_id ?? null,
        display_name: displayName,
        mention_text: String(m.mention_text || '').startsWith('@') ? m.mention_text : `@${displayName}`,
        isSelf:
          BROADCAST_MENTION_TYPES.includes(type) ||
          (type === 'user' && props.currentUserId != null && String(m.target_id) === String(props.currentUserId)),
      };
    });
};

const loadValue = (value: string) => {
  const next = parseMarkdownToBlocks(value);
  // Keep the first block's id so its textarea (and focus) survives the reload
  next[0] = { ...next[0], id: blocks.value[0]?.id ?? next[0].id };
  blocks.value = next;
  mentions.value = value ? mentionsFromMessage(props.editingMessage) : [];
  mentionTarget.value = null;
  const last = next[next.length - 1];
  focusedBlockId.value = last.id;
  if (value) {
    focusBlock(last.id, last.text.length);
  } else {
    nextTick(resizeAllBlocks);
  }
};

watch(
  () => props.modelValue,
  (value) => {
    const next = value || '';
    if (next === lastEmittedValue) return;
    lastEmittedValue = next;
    loadValue(next);
  }
);

watch(serializedMessage, (markdown) => {
  if (markdown === lastEmittedValue) return;
  lastEmittedValue = markdown;
  emit('update:modelValue', markdown);
});

watch(blocks, () => nextTick(resizeAllBlocks), { deep: true });

// Starting a reply or an edit puts the caret in the composer
watch(
  () => [props.replyingTo, props.editingMessage],
  ([replyingTo, editingMessage]) => {
    if (!replyingTo && !editingMessage) return;
    const block = focusedBlock.value;
    if (block) focusBlock(block.id, block.text.length);
  }
);

// ── Block input & keys ───────────────────────────────────────────────────────
const handleBlockFocus = (block: ComposerBlock) => {
  focusedBlockId.value = block.id;
  refreshMentionQuery(block.id);
};

// Mobapp trims a code block's trailing blank lines when it loses focus
const handleBlockBlur = (block: ComposerBlock) => {
  if (block.type !== 'code') return;
  const clean = block.text.replace(/[\r\n\s]+$/, '');
  if (clean !== block.text) block.text = clean;
};

const handleBlockInput = (block: ComposerBlock, e: Event) => {
  const el = e.target as HTMLTextAreaElement;
  const nextText = el.value;

  if (!(e as InputEvent).isComposing) {
    const collapsed = collapseDeletedMention(block.text, nextText, mentions.value);
    if (collapsed) {
      block.text = collapsed.text;
      el.value = collapsed.text;
      el.setSelectionRange(collapsed.caret, collapsed.caret);
      resizeTextarea(el);
      refreshMentionQuery(block.id);
      return;
    }
  }

  block.text = nextText;
  if (block.type === 'text' && nextText.includes('```') && applyEdit(convertTypedFence(blocks.value, block.id))) {
    return;
  }
  resizeTextarea(el);
  refreshMentionQuery(block.id);
};

const FORMAT_SHORTCUTS: Record<string, FormatActionType> = { b: 'bold', i: 'italic', u: 'underline', k: 'link' };

const handleBlockKeydown = (block: ComposerBlock, e: KeyboardEvent) => {
  if (e.isComposing) return;

  // Mention picker navigation
  if (mentionTarget.value) {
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

  const el = e.target as HTMLTextAreaElement;
  const start = el.selectionStart ?? 0;
  const end = el.selectionEnd ?? 0;
  const isCollapsed = start === end;

  // Ctrl/Cmd+Enter sends from any block, code included
  if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
    e.preventDefault();
    submitMessage();
    return;
  }

  // Formatting shortcuts; like the toolbar they do nothing inside code
  if ((e.ctrlKey || e.metaKey) && !e.shiftKey && !e.altKey) {
    const format = FORMAT_SHORTCUTS[e.key.toLowerCase()];
    if (format) {
      e.preventDefault();
      formatText(format);
      return;
    }
  }

  if (e.key === 'Enter' && !e.shiftKey && !e.altKey) {
    if (block.type === 'code') {
      // Enter on an empty code line leaves the code; otherwise it is a line break
      if (isCollapsed && applyEdit(handleCodeEnter(blocks.value, block.id, start))) e.preventDefault();
      return;
    }
    e.preventDefault();
    submitMessage();
    return;
  }

  if (e.key === 'Tab' && !e.shiftKey && block.type === 'code') {
    e.preventDefault();
    replaceSelection(block, el, '  ');
    return;
  }

  if (e.key === 'Backspace' && isCollapsed && start === 0) {
    if (applyEdit(handleBackspaceAtStart(blocks.value, block.id))) e.preventDefault();
    return;
  }

  // Arrow keys cross from one block into the next
  const index = blocks.value.findIndex((b) => b.id === block.id);
  if (e.key === 'ArrowUp' && isCollapsed && start === 0 && index > 0) {
    e.preventDefault();
    const previous = blocks.value[index - 1];
    focusBlock(previous.id, previous.text.length);
    return;
  }
  if (e.key === 'ArrowDown' && isCollapsed && end === el.value.length && index < blocks.value.length - 1) {
    e.preventDefault();
    focusBlock(blocks.value[index + 1].id, 0);
  }
};

const CARET_KEYS = ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];

const handleBlockKeyup = (block: ComposerBlock, e: KeyboardEvent) => {
  if (CARET_KEYS.includes(e.key) && !mentionTarget.value) refreshMentionQuery(block.id);
};

const replaceSelection = (block: ComposerBlock, el: HTMLTextAreaElement, insert: string) => {
  const start = el.selectionStart ?? block.text.length;
  const end = el.selectionEnd ?? start;
  block.text = block.text.slice(0, start) + insert + block.text.slice(end);
  return focusBlock(block.id, start + insert.length);
};

// ── Toolbar actions ──────────────────────────────────────────────────────────
const toggleFormatting = () => {
  isFormattingOpen.value = !isFormattingOpen.value;
  const block = focusedBlock.value;
  if (block && document.activeElement !== blockRefs.get(block.id)) focusBlock(block.id);
};

const formatText = (type: FormatActionType) => {
  const block = focusedBlock.value;
  if (!block) return;
  const el = blockRefs.get(block.id);

  if (type === 'codeBlock') {
    applyEdit(toggleCodeBlock(blocks.value, block.id, el?.selectionStart ?? block.text.length));
    return;
  }

  // Mobapp: inline formats do nothing inside a code block
  if (block.type === 'code' || !el) return;
  const { nextText, nextCursor } = applyMarkdownFormat(el, type);
  block.text = nextText;
  focusBlock(block.id, nextCursor);
};

const insertAtCaret = (insert: string) => {
  const block = focusedBlock.value;
  if (!block) return;
  const el = blockRefs.get(block.id);
  if (!el) {
    block.text += insert;
    return focusBlock(block.id, block.text.length);
  }
  return replaceSelection(block, el, insert);
};

const insertEmoji = (emoji: string) => {
  showEmojiMenu.value = false;
  insertAtCaret(emoji);
};

const triggerFileInput = () => {
  fileInputRef.value?.click();
};

// ── (+) tools menu: attach / templates / link a request (mobapp ChatToolsDrawer) ──────────────
/** The mobapp's canned HR messages, kept identical so both apps offer the same starting points. */
const HR_TEMPLATES = [
  {
    id: 'leave',
    label: 'Leave Status Check',
    text: 'Dear HR, I would like to check the status of my filed Sick Leave request. Thank you.',
  },
  {
    id: 'overtime',
    label: 'Overtime Log Clarification',
    text: 'Hi Team, requesting clarification regarding the overtime hours approved on my logs for June 15 shift.',
  },
  {
    id: 'payroll',
    label: 'Payroll Dispute Draft',
    text: 'Hi Payroll department, my latest payslip does not reflect the holiday pay for June 12. Kindly review.',
  },
  {
    id: 'attendance',
    label: 'Log Correction Inquiry',
    text: 'Dear Timekeeping, I missed logging out yesterday due to system downtime. Can we file an adjustment?',
  },
];

type ToolsTab = 'menu' | 'templates' | 'tickets';
const toolsTab = ref<ToolsTab | null>(null);
const toolsContainerRef = ref<HTMLElement | null>(null);
const hasRequestedTickets = ref(false);

const closeToolsMenu = () => {
  toolsTab.value = null;
};

const toggleToolsMenu = () => {
  toolsTab.value = toolsTab.value === null ? 'menu' : null;
};

const pickFiles = () => {
  closeToolsMenu();
  triggerFileInput();
};

const openTicketsTab = () => {
  toolsTab.value = 'tickets';
  if (!hasRequestedTickets.value) {
    hasRequestedTickets.value = true;
    emit('request-tickets');
  }
};

const applyTemplate = (tpl: { text: string }) => {
  closeToolsMenu();
  lastEmittedValue = tpl.text;
  loadValue(tpl.text);
  emit('update:modelValue', tpl.text);
};

const applyTicket = (ticket: any) => {
  closeToolsMenu();
  emit('link-ticket', ticket);
};

const handleToolsClickOutside = (event: MouseEvent) => {
  const container = toolsContainerRef.value;
  if (!container || toolsTab.value === null) return;
  if (event.composedPath().includes(container)) return;
  closeToolsMenu();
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

// ── Mentions ─────────────────────────────────────────────────────────────────
// Works in text and code blocks alike; inside code the '@name' stays plain text (mobapp)
const refreshMentionQuery = (blockId: string) => {
  const block = findBlock(blockId);
  const el = blockRefs.get(blockId);
  if (!block || !el || el.selectionStart !== el.selectionEnd) {
    mentionTarget.value = null;
    return;
  }
  const match = getMentionQuery(block.text, el.selectionStart);
  mentionTarget.value = match ? { blockId, start: match.start, query: match.query } : null;
};

const triggerMentionManual = () => {
  const block = focusedBlock.value;
  if (!block) return;
  const el = blockRefs.get(block.id);
  const caret = el?.selectionStart ?? block.text.length;
  const charBefore = caret > 0 ? block.text[caret - 1] : ' ';
  const insert = /\s/.test(charBefore) ? '@' : ' @';
  insertAtCaret(insert)?.then(() => refreshMentionQuery(block.id));
};

const handleSelectMention = (item: MentionItem) => {
  const target = mentionTarget.value;
  const block = target ? findBlock(target.blockId) : null;
  if (!target || !block) return;

  const el = blockRefs.get(block.id);
  const caret = el?.selectionStart ?? target.start + target.query.length + 1;
  const mentionText = `@${item.display_name}`;
  const next = insertMentionText(block.text, target.start, Math.max(caret, target.start + 1), mentionText);
  block.text = next.text;

  mentions.value = mergeMentions(mentions.value, {
    type: item.type,
    target_id: item.id ?? null,
    display_name: item.display_name,
    mention_text: mentionText,
    isSelf: Boolean(item.isSelf),
  });

  closeMentionPicker();
  focusedBlockId.value = block.id;
  focusBlock(block.id, next.caret);
};

const closeMentionPicker = () => {
  mentionTarget.value = null;
};

// ── Send ─────────────────────────────────────────────────────────────────────
const submitMessage = () => {
  if (!canSend.value) return;

  const markdown = serializedMessage.value;
  emit('send', markdown, extractMentions(blocks.value, mentions.value));

  const firstId = blocks.value[0].id;
  blocks.value = [createTextBlock('', firstId)];
  focusedBlockId.value = firstId;
  mentions.value = [];
  closeMentionPicker();
  focusBlock(firstId, 0);
};

// ── Lifecycle ────────────────────────────────────────────────────────────────
const handleClickOutside = (e: MouseEvent) => {
  if (emojiContainerRef.value && !emojiContainerRef.value.contains(e.target as Node)) {
    showEmojiMenu.value = false;
  }
};

// Wrapping changes when the composer is resized (thread panel, dock window)
let resizeObserver: ResizeObserver | null = null;

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
  document.addEventListener('click', handleToolsClickOutside);
  if (typeof ResizeObserver !== 'undefined' && blocksScrollRef.value) {
    resizeObserver = new ResizeObserver(() => resizeAllBlocks());
    resizeObserver.observe(blocksScrollRef.value);
  }
  nextTick(resizeAllBlocks);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
  document.removeEventListener('click', handleToolsClickOutside);
  resizeObserver?.disconnect();
  resizeObserver = null;
});
</script>
