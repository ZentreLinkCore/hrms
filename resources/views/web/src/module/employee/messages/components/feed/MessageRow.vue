<template>
  <SystemEventRow
    v-if="isSystemMsg"
    :message="message"
    @jump-to-message="(id: number) => $emit('jump-to-message', id)"
  />

  <div
    v-else
    :id="'message-' + message.id"
    :data-message-id="message.id"
    class="relative group flex flex-col transition-colors select-text"
    :class="[
      pinned ? 'bg-[#F59E0B]/[0.08] dark:bg-[#F59E0B]/[0.12]' : 'hover:bg-black/[0.03] dark:hover:bg-white/[0.04]',
      isGrouped ? 'pt-0.5' : 'pt-2.5',
      isGroupEnd ? 'pb-2.5' : 'pb-0.5',
    ]"
    @contextmenu="onContextMenu"
  >
    <!-- Quoted message: a curved connector from the avatar gutter to a one-line quote -->
    <button
      v-if="showQuote"
      type="button"
      class="flex items-center gap-1.5 pl-[18px] pr-4 mb-1 text-left cursor-pointer min-w-0"
      title="Go to the original message"
      @click="$emit('jump-to-message', message.replyTo!.id)"
    >
      <span
        class="shrink-0 w-[30px] h-3.5 translate-y-1.5 border-l-2 border-t-2 rounded-tl-[10px] border-slate-400/35 dark:border-slate-400/45"
        aria-hidden="true"
      ></span>
      <MessageAvatar :name="quoteSender" :src="message.replyTo?.senderAvatar" :size="16" />
      <span v-if="message.isThreadBroadcast" class="text-xs font-semibold text-teal-600 dark:text-teal-400 shrink-0">
        Reply in thread:
      </span>
      <span class="text-xs font-bold truncate shrink-0 max-w-[140px]">{{ quoteSender }}</span>
      <span class="text-xs italic text-slate-500 dark:text-slate-400 truncate">{{ quotePreview }}</span>
    </button>

    <div class="flex items-start gap-2 px-4">
      <!-- Avatar gutter (36px). Only the first row of a group shows it. -->
      <div class="w-9 shrink-0 flex items-start justify-center">
        <MessageAvatar
          v-if="!isGrouped"
          :name="senderName"
          :src="avatarSrc"
          :size="36"
        />
        <span
          v-else
          class="pt-1 text-[10px] leading-none text-slate-500 dark:text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap"
        >
          {{ compactTime }}
        </span>
      </div>

      <div class="flex-1 min-w-0">
        <!-- Header: first row of a group only -->
        <div v-if="!isGrouped" class="mb-0.5">
          <div class="flex items-center gap-1.5 min-w-0">
            <span
              class="text-sm font-bold truncate"
              :class="isOwnMessage ? 'text-amber-600 dark:text-amber-400' : 'text-slate-800 dark:text-white'"
            >
              {{ senderName }}<template v-if="isOwnMessage && senderName !== 'You'"> (You)</template>
            </span>
            <span
              v-if="departmentOrRole"
              class="shrink-0 px-1 py-0.5 rounded text-[10px] font-semibold leading-none border"
              :class="
                isOwnMessage
                  ? 'bg-amber-50 dark:bg-amber-900/30 border-slate-200 dark:border-slate-700 text-amber-700 dark:text-amber-300'
                  : 'bg-slate-100 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400'
              "
            >
              {{ departmentOrRole }}
            </span>
          </div>

          <div class="mt-0.5 flex items-center gap-1.5 flex-wrap">
            <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ stamp }}</span>

            <span
              v-if="pinned"
              class="inline-flex items-center gap-1 px-1.5 py-px rounded-full border text-[10px] font-bold bg-[#FEF3C7] dark:bg-[#F59E0B]/20 border-[#FDE68A] dark:border-[#F59E0B]/40 text-[#D97706] dark:text-[#FBBF24]"
            >
              <svg class="w-2.5 h-2.5 fill-[#F59E0B]" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 17v5M9 3h6l-1 6 3 3v2H7v-2l3-3-1-6z" />
              </svg>
              Pinned
            </span>

            <span v-if="message.edited" class="text-[10px] italic text-slate-500 dark:text-slate-400">(edited)</span>

            <!-- Delivery state of your own message -->
            <span v-if="isOwnMessage" class="inline-flex items-center" :title="statusTitle">
              <svg v-if="status === 'pending'" class="w-[11px] h-[11px] text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <circle cx="12" cy="12" r="9" stroke-width="2" />
                <path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2" />
              </svg>
              <svg v-else-if="status === 'read'" class="w-[13px] h-[13px] text-[#7C3AED] dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M2 13l4 4L16 7M10 17l1 1L22 7" />
              </svg>
              <svg v-else class="w-3 h-3 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7" />
              </svg>
            </span>
          </div>
        </div>

        <!-- Forwarded / also-sent markers -->
        <div v-if="forwarded.isForwarded" class="mb-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-lg border border-teal-500/20 dark:border-teal-400/30 bg-teal-500/[0.08] dark:bg-teal-400/[0.12] text-[11px] italic font-semibold text-teal-600 dark:text-teal-400">
          <svg class="w-[11px] h-[11px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3" />
          </svg>
          {{ forwarded.label === 'Forwarded' ? 'Forwarded message' : forwarded.label }}
        </div>

        <div v-if="showAlsoSent" class="mb-1 flex items-center gap-2 flex-wrap">
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-xl border border-teal-500/20 dark:border-teal-400/30 bg-teal-500/[0.08] dark:bg-teal-400/[0.12] text-[11px] font-semibold text-teal-600 dark:text-teal-400">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M15 10l5 5-5 5M4 4v7a4 4 0 004 4h12" />
            </svg>
            {{ alsoSentText }}
          </span>
          <button
            type="button"
            class="text-[11px] font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer"
            @click="$emit('view-thread', message)"
          >
            View thread
          </button>
        </div>

        <!-- Body -->
        <p v-if="message.isDeleted || message.is_deleted" class="text-sm italic text-slate-500 dark:text-slate-400">
          This message was deleted.
        </p>
        <div
          v-else-if="bodyText"
          class="text-sm leading-[21px] text-slate-800 dark:text-slate-100 break-words"
          @click="handleContentClick"
        >
          <div v-html="renderedMessageContent"></div>
        </div>

        <!-- Linked HR ticket card -->
        <div
          v-if="message.linkedTicket || message.linked_ticket_title"
          class="mt-2 flex items-center gap-2.5 max-w-[420px] px-2.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800"
        >
          <span class="w-9 h-9 rounded-[10px] shrink-0 flex items-center justify-center bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400">
            <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
            </svg>
          </span>
          <span class="min-w-0 flex-1">
            <span class="flex items-center gap-2">
              <span class="text-[13px] font-bold truncate">
                {{ message.linkedTicket?.title || message.linked_ticket_title }}
              </span>
              <span
                v-if="message.linkedTicket?.status"
                class="shrink-0 px-1.5 py-px rounded-full text-[10px] font-bold"
                :class="
                  String(message.linkedTicket.status).toLowerCase() === 'approved'
                    ? 'bg-emerald-50 text-[#047857] dark:bg-emerald-900/30 dark:text-emerald-300'
                    : 'bg-amber-50 text-[#B45309] dark:bg-amber-900/30 dark:text-amber-300'
                "
              >
                {{ message.linkedTicket.status }}
              </span>
            </span>
            <span class="block text-[11px] text-slate-500 dark:text-slate-400 truncate">
              ID: #{{ message.linkedTicket?.id }}
            </span>
          </span>
        </div>

        <!-- Attachments -->
        <div v-if="hasAttachments" class="mt-1 flex flex-col items-start gap-2">
          <template v-for="att in message.attachments" :key="att.id || att.name">
            <button
              v-if="isImageAttachment(att)"
              type="button"
              class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-900 max-w-[290px] max-h-[320px] cursor-pointer group/img"
              :title="att.name"
              @click="openImage(att)"
            >
              <img :src="att.url || att.path" :alt="att.name" class="block object-cover max-w-[290px] max-h-[320px]" />
              <span class="absolute inset-0 bg-black/20 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center text-white text-xs">
                View
              </span>
            </button>

            <a
              v-else
              :href="att.url || att.path || '#'"
              target="_blank"
              rel="noopener noreferrer"
              class="flex items-center gap-2.5 w-full max-w-[380px] px-2.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors"
            >
              <span
                class="w-9 h-9 rounded-[10px] shrink-0 flex items-center justify-center"
                :class="isSpreadsheet(att) ? 'bg-emerald-50 text-[#10B981] dark:bg-emerald-400/15' : 'bg-teal-50 text-teal-600 dark:bg-teal-900/30 dark:text-teal-300'"
              >
                <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </span>
              <span class="min-w-0 flex-1">
                <span class="block text-[13px] font-semibold truncate">{{ att.name }}</span>
                <span v-if="att.size" class="block text-[11px] text-slate-500 dark:text-slate-400">{{ att.size }}</span>
              </span>
              <span class="w-[30px] h-[30px] rounded-full shrink-0 flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
              </span>
            </a>
          </template>
        </div>

        <!-- Reactions -->
        <div v-if="hasReactions || canReact" class="mt-1 flex flex-wrap items-center gap-1.5">
          <button
            v-for="rx in message.reactions"
            :key="rx.emoji"
            type="button"
            :title="reactorsTitle(rx)"
            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full border text-[13px] cursor-pointer transition-colors"
            :class="
              rx.userReacted
                ? 'bg-teal-50 dark:bg-teal-900/30 border-teal-400 dark:border-teal-600'
                : 'bg-slate-100 dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:bg-slate-200/70 dark:hover:bg-slate-700'
            "
            @click="$emit('toggle-reaction', message.id, rx.emoji)"
          >
            <span>{{ rx.emoji }}</span>
            <span
              class="text-[11px]"
              :class="rx.userReacted ? 'font-bold text-teal-700 dark:text-teal-300' : 'font-medium text-slate-600 dark:text-slate-300'"
            >
              {{ rx.count }}
            </span>
          </button>

          <button
            v-if="canReact && (hasReactions || isThreadRootRow)"
            type="button"
            title="Add reaction"
            aria-label="Add reaction"
            class="rounded-full flex items-center justify-center text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-200/70 dark:hover:bg-slate-700 cursor-pointer"
            :class="isThreadRootRow ? 'w-8 h-8' : 'w-[26px] h-[26px]'"
            @mousedown.stop
            @click="openFromButton($event, 'reactions')"
          >
            <svg class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </button>
        </div>

        <!-- Thread card (root messages in the feed) -->
        <MessageThreadPreview
          v-if="!inThread && thread.count > 0"
          :count="thread.count"
          :participants="thread.participants"
          :last-reply-at="thread.lastReplyAt"
          :last-reply-user="thread.lastReplyUser"
          :last-reply-avatar="thread.lastReplyAvatar"
          @open="$emit('open-thread', message)"
        />

        <!-- Seen by -->
        <div
          v-if="seenAvatars.length > 0"
          class="mt-1 flex items-center justify-end"
          :title="`Seen by ${seenAvatars.map((r) => r.name).join(', ')}`"
        >
          <span class="flex items-center">
            <MessageAvatar
              v-for="(reader, index) in seenAvatars.slice(0, 4)"
              :key="reader.id"
              :name="reader.name"
              :src="reader.avatar"
              :size="15"
              class="ring-[1.5px] ring-white dark:ring-slate-900"
              :class="index > 0 ? '-ml-[5px]' : ''"
            />
            <span
              v-if="seenAvatars.length > 4"
              class="-ml-[5px] h-4 px-1 rounded-full bg-slate-200 dark:bg-slate-800 text-[9px] font-bold text-slate-600 dark:text-slate-300 flex items-center justify-center"
            >
              +{{ seenAvatars.length - 4 }}
            </span>
          </span>
        </div>
      </div>
    </div>

    <!-- Hover toolbar: the desktop form of the mobile long-press -->
    <div
      class="absolute right-3 -top-3 z-10 items-center gap-0.5 px-1 py-0.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 shadow-md"
      :class="menu ? 'flex' : 'hidden group-hover:flex'"
    >
      <button
        v-if="canReact"
        type="button"
        title="Add reaction"
        aria-label="Add reaction"
        class="p-1 rounded text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 cursor-pointer"
        @mousedown.stop
        @click="openFromButton($event, 'reactions')"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </button>
      <button
        v-if="canOpenThread"
        type="button"
        title="Reply in thread"
        aria-label="Reply in thread"
        class="p-1 rounded text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 cursor-pointer"
        @click="$emit('open-thread', message)"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
        </svg>
      </button>
      <button
        type="button"
        title="More actions"
        aria-label="More actions"
        class="p-1 rounded text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 cursor-pointer"
        @mousedown.stop
        @click="openFromButton($event, 'full')"
      >
        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
          <circle cx="5" cy="12" r="1.8" />
          <circle cx="12" cy="12" r="1.8" />
          <circle cx="19" cy="12" r="1.8" />
        </svg>
      </button>
    </div>

    <MessageActionMenu
      v-if="menu"
      :message="message"
      :anchor="{ x: menu.x, y: menu.y }"
      :mode="menu.mode"
      :actions="menuActions"
      :is-own="isOwnMessage"
      :in-thread="inThread"
      :is-thread-root="isThreadRootRow || (thread.count > 0 && !inThread)"
      :fetch-seen-by="fetchSeenBy"
      @close="menu = null"
      @react="(emoji: string) => $emit('toggle-reaction', message.id, emoji)"
      @reply="$emit('reply', message)"
      @thread="$emit('open-thread', message)"
      @copy="copyText"
      @pin="$emit('pin', message.id)"
      @forward="$emit('forward', message)"
      @edit="$emit('edit-message', message)"
      @copy_link="copyLink"
      @delete="$emit('delete-message', message.id)"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { useToast } from 'vue-toastification';
import MessageAvatar from './MessageAvatar.vue';
import MessageActionMenu from './MessageActionMenu.vue';
import MessageThreadPreview from './MessageThreadPreview.vue';
import SystemEventRow from './SystemEventRow.vue';
import { parseForwardedMessage, stripCodeBlocks, stripForwardedPrefix } from '../../utils/messages.utils';
import { renderFormattedMessageHtml } from '../../utils/markdown.utils';
import { buildMessageLink, isMessageLinkUuid } from '../../utils/messageLink.utils';
import {
  alsoSentLabel,
  formatMessageStamp,
  isMessagePinned,
  isOptimisticId,
  isSystemEventMessage,
  threadStatsOf,
} from '../../utils/conversation.utils';
import type { MessageAction, MessageItem, SeenByEntry } from '../../types/types.messages';

// One message as the mobile app draws it: a flat row (no bubble, own and others' messages alike) with a 36px avatar
// on the first row of a group, name and time above the text, and the quote, forwarded, thread, reaction and seen
// markers around it. `actions` lists what the host can really do; the hover toolbar and the menu offer only those.
const props = withDefaults(
  defineProps<{
    message: MessageItem;
    /** Grouped with the message above: no avatar and no header. */
    isGrouped?: boolean;
    /** The last row of its group (more space below). */
    isGroupEnd?: boolean;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    seenAvatars?: Array<{ id: number; name: string; avatar?: string | null }>;
    actions?: MessageAction[];
    /** Drawn inside the thread panel: no thread card, no "Thread" action. */
    inThread?: boolean;
    /** The root message card at the top of a thread. */
    isThreadRootRow?: boolean;
    conversationId?: number;
    conversationType?: string;
    conversationName?: string;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
  }>(),
  {
    isGrouped: false,
    isGroupEnd: true,
    currentUserId: null,
    currentUserName: '',
    seenAvatars: () => [],
    actions: () => ['react', 'thread', 'copy', 'edit', 'delete'] as MessageAction[],
    inThread: false,
    isThreadRootRow: false,
    conversationId: undefined,
    conversationType: '',
    conversationName: '',
    fetchSeenBy: null,
  }
);

defineEmits<{
  (e: 'toggle-reaction', messageId: number, emoji: string): void;
  (e: 'open-thread', message: MessageItem): void;
  (e: 'edit-message', message: MessageItem): void;
  (e: 'delete-message', messageId: number): void;
  (e: 'reply', message: MessageItem): void;
  (e: 'pin', messageId: number): void;
  (e: 'forward', message: MessageItem): void;
  (e: 'jump-to-message', messageId: number): void;
  (e: 'view-thread', message: MessageItem): void;
}>();

const toast = useToast();

const isSystemMsg = computed(() => isSystemEventMessage(props.message));

// The server sends the sender as a name; older payloads sent an object with the details
const senderObject = computed<Record<string, any> | null>(() => {
  const sender = props.message.sender as unknown;
  return sender && typeof sender === 'object' ? (sender as Record<string, any>) : null;
});

const isOwnMessage = computed(() => {
  if (props.message.isSent) return true;
  if (!props.currentUserId) return false;
  const sId = props.message.senderId ?? props.message.sender_id ?? senderObject.value?.id;
  return String(sId) === String(props.currentUserId);
});

const senderName = computed(() => {
  if (isOwnMessage.value && props.currentUserName) return props.currentUserName;
  if (isOwnMessage.value) return 'You';
  const named = typeof props.message.sender === 'string' ? props.message.sender : '';
  return senderObject.value?.name || props.message.sender_name || named || 'Colleague';
});

const avatarSrc = computed(() => senderObject.value?.avatar || props.message.senderAvatar || null);

const departmentOrRole = computed(
  () => senderObject.value?.department || props.message.department || props.message.senderRole || ''
);

const pinned = computed(() => isMessagePinned(props.message));
const thread = computed(() => threadStatsOf(props.message));

// ── Time and delivery state ──────────────────────────────────────────────────────────────────────────────────────
const stamp = computed(() => formatMessageStamp(props.message.created_at) || props.message.time || '');

const compactTime = computed(() => {
  if (props.message.created_at) {
    const date = new Date(props.message.created_at);
    if (!Number.isNaN(date.getTime())) {
      return date.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    }
  }
  return props.message.time || '';
});

const status = computed<'pending' | 'read' | 'sent'>(() => {
  if (isOptimisticId(props.message.id)) return 'pending';
  return props.message.read ? 'read' : 'sent';
});
const statusTitle = computed(() => ({ pending: 'Sending...', read: 'Seen', sent: 'Sent' })[status.value]);

// ── Quote, forwarded and also-sent ───────────────────────────────────────────────────────────────────────────────
// Inside a thread every reply answers the root, so only a quote of another reply needs the quote block.
const showQuote = computed(() => {
  if (!props.message.replyTo || props.message.isDeleted) return false;
  if (props.inThread) return props.message.replyToIsRoot === false;
  return true;
});
const quoteSender = computed(() => props.message.replyTo?.sender || 'Colleague');
const quotePreview = computed(() => {
  const text = stripCodeBlocks(props.message.replyTo?.text || '').replace(/\s+/g, ' ').trim();
  return text || 'Original message';
});

const forwarded = computed(() => parseForwardedMessage(props.message.text));
const bodyText = computed(() => (forwarded.value.isForwarded ? stripForwardedPrefix(props.message.text) : props.message.text || ''));

const showAlsoSent = computed(
  () => !props.inThread && Boolean(props.message.isThreadBroadcast || props.message.is_thread_broadcast) && Boolean(props.message.reply_to_id)
);
const alsoSentText = computed(() => alsoSentLabel(props.conversationType, props.conversationName));

const renderedMessageContent = computed(() =>
  renderFormattedMessageHtml(bodyText.value, props.currentUserName || 'You', props.currentUserId, props.message.mentions)
);

// ── Attachments and reactions ────────────────────────────────────────────────────────────────────────────────────
const hasAttachments = computed(() => Array.isArray(props.message.attachments) && props.message.attachments.length > 0);

const isImageAttachment = (att: any) => {
  const type = String(att?.type || '').toLowerCase();
  return type.includes('image') || type.includes('photo') || ['jpg', 'jpeg', 'png', 'webp', 'gif'].some((ext) => type.includes(ext));
};

const isSpreadsheet = (att: any) => /(xls|xlsx|csv|sheet|excel)/i.test(`${att?.type || ''} ${att?.name || ''}`);

const hasReactions = computed(() => Array.isArray(props.message.reactions) && props.message.reactions.length > 0);
const canReact = computed(() => props.actions.includes('react') && !isOptimisticId(props.message.id));
// A message that is still being sent has no thread yet
const canOpenThread = computed(() => props.actions.includes('thread') && !props.inThread && !isOptimisticId(props.message.id));
const reactorsTitle = (rx: { reactors?: string[] }) => (rx.reactors && rx.reactors.length > 0 ? rx.reactors.join(', ') : '');

// ── Actions menu ─────────────────────────────────────────────────────────────────────────────────────────────────
const menu = ref<{ x: number; y: number; mode: 'full' | 'reactions' } | null>(null);
const MENU_WIDTH = 300;

// "Copy link" needs the message's public id, which a message still being sent does not have yet
const menuActions = computed<MessageAction[]>(() =>
  props.conversationId && isMessageLinkUuid(props.message.uuid) ? props.actions : props.actions.filter((a) => a !== 'copy_link')
);

const openFromButton = (event: MouseEvent, mode: 'full' | 'reactions') => {
  if (menu.value) {
    menu.value = null;
    return;
  }
  const rect = (event.currentTarget as HTMLElement).getBoundingClientRect();
  menu.value = { x: rect.right - MENU_WIDTH, y: rect.bottom + 6, mode };
};

// Right-click opens the same menu, but the browser's own menu stays for a text selection, a link or an image.
const onContextMenu = (event: MouseEvent) => {
  if (window.getSelection()?.toString()) return;
  if ((event.target as HTMLElement).closest('a, img, button, pre, code')) return;
  event.preventDefault();
  menu.value = { x: event.clientX, y: event.clientY, mode: 'full' };
};

const copyText = async () => {
  try {
    await navigator.clipboard.writeText(bodyText.value);
    toast.success('Copied to clipboard', { timeout: 1500 });
  } catch {
    toast.error('Could not copy the message');
  }
};

// The link carries the message's random public id, never the conversation or message ids; the server decides who
// may follow it.
const copyLink = async () => {
  const link = buildMessageLink(props.message.uuid);
  if (!link) return;
  try {
    await navigator.clipboard.writeText(link);
    toast.success('Message link copied', { timeout: 1500 });
  } catch {
    toast.error('Could not copy the link');
  }
};

/** Copy-to-clipboard clicks from code blocks rendered in v-html. */
const handleContentClick = (e: MouseEvent) => {
  const target = (e.target as HTMLElement).closest('.copy-code-btn') as HTMLElement;
  if (!target) return;
  const rawCode = decodeURIComponent(target.dataset.code || '');
  if (rawCode) {
    navigator.clipboard.writeText(rawCode);
    const span = target.querySelector('span');
    if (span) {
      const prev = span.innerText;
      span.innerText = 'Copied!';
      target.classList.add('text-teal-400');
      setTimeout(() => {
        span.innerText = prev;
        target.classList.remove('text-teal-400');
      }, 2000);
    }
  }
};

const openImage = (att: any) => {
  if (att?.url || att?.path) {
    window.open(att.url || att.path, '_blank');
  }
};
</script>
