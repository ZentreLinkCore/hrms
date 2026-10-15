<template>
  <div
    class="relative group px-4 py-1 hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors rounded-lg flex items-start gap-3 select-text"
    :class="{ 'mt-2.5': !isGrouped, 'mt-0.5': isGrouped }"
  >
    <!-- Left Gutter: Avatar or subtle hover timestamp when grouped -->
    <div class="w-9 shrink-0 flex items-start justify-center pt-0.5">
      <!-- Full Avatar if not grouped -->
      <template v-if="!isGrouped">
        <div
          v-if="message.sender?.avatar || message.senderAvatar"
          class="w-9 h-9 rounded-xl overflow-hidden shadow-xs ring-1 ring-slate-200/60 dark:ring-slate-700/60"
        >
          <img
            :src="message.sender?.avatar || message.senderAvatar"
            :alt="senderName"
            class="w-full h-full object-cover"
          />
        </div>
        <div
          v-else
          class="w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs text-white shadow-xs"
          :class="avatarBgClass"
        >
          {{ getInitials(senderName) }}
        </div>
      </template>

      <!-- Hover timestamp if grouped -->
      <template v-else>
        <span class="text-[9px] text-slate-400 dark:text-slate-500 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
          {{ compactTime }}
        </span>
      </template>
    </div>

    <!-- Main Message Content Body -->
    <div class="flex-1 min-w-0">
      <!-- Header line if not grouped -->
      <div v-if="!isGrouped" class="flex items-center gap-2 mb-0.5">
        <span class="font-semibold text-xs text-slate-900 dark:text-slate-100">
          {{ senderName }}
        </span>
        <span
          v-if="departmentOrRole"
          class="text-[9px] font-medium px-1.5 py-0.2 rounded-md bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-400"
        >
          {{ departmentOrRole }}
        </span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500">
          {{ formattedTime }}
        </span>
        <span v-if="message.edited" class="text-[9px] text-slate-400 italic">
          (edited)
        </span>
      </div>

      <!-- Deleted state -->
      <p v-if="message.isDeleted || message.is_deleted" class="text-xs italic text-slate-400 dark:text-slate-500">
        🗑️ This message was deleted.
      </p>

      <!-- Message text body with mentions parsed -->
      <div v-else class="text-xs text-slate-800 dark:text-slate-200 leading-relaxed break-words whitespace-pre-wrap">
        <span v-html="renderedMessageContent"></span>
      </div>

      <!-- Linked HR Ticket Card -->
      <div
        v-if="message.linkedTicket || message.linked_ticket_title"
        class="mt-2 p-2.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200 dark:border-slate-700/80 max-w-sm"
      >
        <div class="flex items-center justify-between text-[10px] mb-1">
          <span class="font-bold uppercase text-teal-600 dark:text-teal-400">
            {{ (message.linkedTicket?.type || 'HR Ticket').toUpperCase() }}
          </span>
          <span class="text-slate-400">{{ message.linkedTicket?.id }}</span>
        </div>
        <p class="font-semibold text-xs text-slate-800 dark:text-slate-200 truncate">
          {{ message.linkedTicket?.title || message.linked_ticket_title }}
        </p>
      </div>

      <!-- Attachments Gallery -->
      <div v-if="hasAttachments" class="mt-2 flex flex-wrap gap-2">
        <template v-for="att in message.attachments" :key="att.id || att.name">
          <!-- Image Attachment -->
          <div
            v-if="isImageAttachment(att)"
            class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 max-w-xs max-h-48 cursor-pointer group/img"
            @click="openImage(att)"
          >
            <img :src="att.url || att.path" :alt="att.name" class="object-cover w-full h-full" />
            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center text-white text-xs">
              View
            </div>
          </div>

          <!-- Document / Generic File -->
          <a
            v-else
            :href="att.url || '#'"
            target="_blank"
            class="flex items-center gap-2 px-3 py-2 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 border border-slate-200/60 dark:border-slate-600/60 transition-colors"
          >
            <svg class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="truncate max-w-[140px] font-medium">{{ att.name }}</span>
            <span v-if="att.size" class="text-[10px] text-slate-400">({{ att.size }})</span>
          </a>
        </template>
      </div>

      <!-- Emoji Reaction Pills -->
      <div v-if="hasReactions" class="mt-1.5 flex flex-wrap items-center gap-1">
        <button
          v-for="rx in message.reactions"
          :key="rx.emoji"
          type="button"
          @click="$emit('toggle-reaction', message.id, rx.emoji)"
          class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium border transition-colors cursor-pointer"
          :class="rx.userReacted
            ? 'bg-teal-50 dark:bg-teal-900/30 border-teal-400 dark:border-teal-600 text-teal-700 dark:text-teal-300 font-bold'
            : 'bg-slate-100 dark:bg-slate-700/60 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
        >
          <span>{{ rx.emoji }}</span>
          <span>{{ rx.count }}</span>
        </button>
      </div>

      <!-- Slack Thread Preview Pill -->
      <div v-if="replyCount > 0" class="mt-2">
        <button
          type="button"
          @click="$emit('open-thread', message)"
          class="inline-flex items-center gap-2 px-2.5 py-1 rounded-lg bg-teal-50/60 dark:bg-teal-950/30 hover:bg-teal-100/80 dark:hover:bg-teal-900/40 text-teal-700 dark:text-teal-300 transition-colors border border-teal-200/60 dark:border-teal-800/50 cursor-pointer group/thread"
        >
          <svg class="w-3.5 h-3.5 text-teal-600 dark:text-teal-400 group-hover/thread:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
          <span class="text-[11px] font-semibold">
            {{ replyCount }} {{ replyCount === 1 ? 'reply' : 'replies' }}
          </span>
          <span class="text-[10px] text-teal-600/70 dark:text-teal-400/70">
            View thread →
          </span>
        </button>
      </div>

      <!-- Messenger-Style Seen Avatars Receipts -->
      <div v-if="seenAvatars.length > 0" class="mt-1 flex items-center justify-end gap-1 px-1">
        <div
          v-for="reader in seenAvatars"
          :key="reader.id"
          class="relative w-4 h-4 rounded-full overflow-hidden border border-white dark:border-slate-800 shadow-2xs"
          :title="`Seen by ${reader.name}`"
        >
          <img v-if="reader.avatar" :src="reader.avatar" :alt="reader.name" class="w-full h-full object-cover" />
          <div v-else class="w-full h-full bg-slate-400 text-[8px] flex items-center justify-center font-bold text-white">
            {{ getInitials(reader.name) }}
          </div>
        </div>
      </div>
    </div>

    <!-- Floating Micro-Action Bar on Hover -->
    <div
      class="absolute right-3 -top-3 hidden group-hover:flex items-center gap-0.5 px-1 py-0.5 bg-white dark:bg-slate-700 rounded-lg shadow-md border border-slate-200 dark:border-slate-600 z-10 transition-all"
    >
      <button
        type="button"
        title="Thumbs up"
        @click="$emit('toggle-reaction', message.id, '👍')"
        class="p-1 hover:bg-slate-100 dark:hover:bg-slate-600 rounded text-xs transition-transform active:scale-125"
      >
        👍
      </button>
      <button
        type="button"
        title="Heart"
        @click="$emit('toggle-reaction', message.id, '❤️')"
        class="p-1 hover:bg-slate-100 dark:hover:bg-slate-600 rounded text-xs transition-transform active:scale-125"
      >
        ❤️
      </button>
      <button
        type="button"
        title="Fire"
        @click="$emit('toggle-reaction', message.id, '🔥')"
        class="p-1 hover:bg-slate-100 dark:hover:bg-slate-600 rounded text-xs transition-transform active:scale-125"
      >
        🔥
      </button>

      <div class="w-px h-3.5 bg-slate-200 dark:bg-slate-600 mx-0.5"></div>

      <!-- Reply in Thread -->
      <button
        type="button"
        title="Reply in thread"
        @click="$emit('open-thread', message)"
        class="p-1 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-600 rounded transition-colors"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
        </svg>
      </button>

      <!-- Edit (if own message) -->
      <button
        v-if="isOwnMessage"
        type="button"
        title="Edit message"
        @click="$emit('edit-message', message)"
        class="p-1 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-600 rounded transition-colors"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
        </svg>
      </button>

      <!-- Delete (if own message) -->
      <button
        v-if="isOwnMessage"
        type="button"
        title="Delete message"
        @click="$emit('delete-message', message.id)"
        class="p-1 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded transition-colors"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import type { MessageItem } from '../../types/types.messages';

const props = withDefaults(
  defineProps<{
    message: MessageItem;
    isGrouped?: boolean;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    seenAvatars?: Array<{ id: number; name: string; avatar?: string }>;
  }>(),
  {
    isGrouped: false,
    currentUserId: null,
    currentUserName: '',
    seenAvatars: () => [],
  }
);

const emit = defineEmits<{
  (e: 'toggle-reaction', messageId: number, emoji: string): void;
  (e: 'open-thread', message: MessageItem): void;
  (e: 'edit-message', message: MessageItem): void;
  (e: 'delete-message', messageId: number): void;
}>();

const getInitials = (name?: string) => getMessageInitials(name || '?');

const senderName = computed(() => {
  if (isOwnMessage.value) return 'You';
  return props.message.sender?.name || props.message.sender_name || props.message.sender || 'Colleague';
});

const isOwnMessage = computed(() => {
  if (props.message.isSent) return true;
  if (!props.currentUserId) return false;
  const sId = props.message.senderId ?? props.message.sender_id ?? props.message.sender?.id;
  return String(sId) === String(props.currentUserId);
});

const departmentOrRole = computed(() => {
  return props.message.sender?.department || props.message.department || props.message.senderRole || '';
});

const avatarBgClass = computed(() => {
  const id = props.message.senderId || props.message.sender_id || props.message.id || 0;
  const color = getMessageAvatarColor(id);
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
});

const formattedTime = computed(() => {
  if (props.message.time) return props.message.time;
  if (props.message.created_at) {
    return new Date(props.message.created_at).toLocaleTimeString('en-US', {
      hour: 'numeric',
      minute: '2-digit',
    });
  }
  return '';
});

const compactTime = computed(() => {
  if (props.message.time) return props.message.time.split(' ')[0];
  if (props.message.created_at) {
    return new Date(props.message.created_at).toLocaleTimeString('en-US', {
      hour: 'numeric',
      minute: '2-digit',
      hour12: false,
    });
  }
  return '';
});

const hasAttachments = computed(() => {
  return Array.isArray(props.message.attachments) && props.message.attachments.length > 0;
});

const isImageAttachment = (att: any) => {
  const type = String(att?.type || '').toLowerCase();
  return type.includes('image') || type.includes('photo') || ['jpg', 'jpeg', 'png', 'webp', 'gif'].some(ext => type.includes(ext));
};

const hasReactions = computed(() => {
  return Array.isArray(props.message.reactions) && props.message.reactions.length > 0;
});

const replyCount = computed(() => {
  return props.message.reply_count || props.message.thread_reply_count || 0;
});

/**
 * Dual-color mentions rendering:
 * @current_user -> golden chestnut accent token
 * @other_user -> slate blue token
 */
const renderedMessageContent = computed(() => {
  const text = props.message.text || '';
  if (!text) return '';

  // Escape basic HTML tags to prevent XSS
  const escaped = text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');

  // Match @Word or @"Full Name"
  const mentionRegex = /@([a-zA-Z0-9_\.\-]+)/g;
  const currentName = (props.currentUserName || 'You').toLowerCase();

  return escaped.replace(mentionRegex, (match, username) => {
    const isSelf = username.toLowerCase() === 'you' || username.toLowerCase() === currentName;
    if (isSelf) {
      return `<span class="inline-block px-1.5 py-0.5 rounded-md font-medium text-[11px] bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">@${username}</span>`;
    }
    return `<span class="inline-block px-1.5 py-0.5 rounded-md font-medium text-[11px] bg-slate-100 text-slate-800 dark:bg-slate-700/80 dark:text-slate-200 border border-slate-200/60 dark:border-slate-600/60">@${username}</span>`;
  });
});

const openImage = (att: any) => {
  if (att?.url || att?.path) {
    window.open(att.url || att.path, '_blank');
  }
};
</script>
