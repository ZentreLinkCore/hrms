<template>
  <div
    class="h-16 px-4 shrink-0 flex items-center justify-between gap-3 border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800"
  >
    <div class="flex items-center gap-2.5 min-w-0">
      <!-- Back to the chat list (small screens) -->
      <button
        type="button"
        aria-label="Go back"
        class="lg:hidden w-9 h-9 shrink-0 rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-200 cursor-pointer"
        @click="$emit('back')"
      >
        <svg class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M15 19l-7-7 7-7" />
        </svg>
      </button>

      <!-- Avatar: a person is a circle; a channel is a gradient square with its icon -->
      <MessageAvatar v-if="isDirect" :name="conversation.name" :src="conversation.avatar" :size="38" />
      <span
        v-else
        class="w-[38px] h-[38px] shrink-0 rounded-[11px] flex items-center justify-center text-white bg-linear-to-br"
        :class="channelGradient"
        aria-hidden="true"
      >
        <svg v-if="isAnnouncement" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
        </svg>
        <svg v-else-if="isPrivate" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
        <svg v-else class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
        </svg>
      </span>

      <div class="min-w-0">
        <h3 class="text-[15px] font-bold leading-tight text-slate-800 dark:text-white truncate">
          {{ conversation.name || 'Conversation' }}
        </h3>
        <p v-if="subtitle" class="mt-0.5 text-xs font-medium text-slate-500 dark:text-slate-400 truncate">{{ subtitle }}</p>
      </div>
    </div>

    <div class="flex items-center gap-1.5 shrink-0">
      <!-- Calls are placeholders in the mobile app too, and only for direct messages -->
      <template v-if="isDirect">
        <button
          type="button"
          title="Start voice call"
          aria-label="Start voice call"
          class="w-[34px] h-[34px] rounded-full flex items-center justify-center text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 cursor-pointer"
          @click="$emit('call', 'voice')"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
          </svg>
        </button>
        <button
          type="button"
          title="Start video call"
          aria-label="Start video call"
          class="w-[34px] h-[34px] rounded-full flex items-center justify-center text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 cursor-pointer"
          @click="$emit('call', 'video')"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
          </svg>
        </button>
      </template>

      <!-- Details: hidden until the channel is joined -->
      <button
        v-if="conversation.is_member !== false"
        type="button"
        title="Conversation details"
        aria-label="Conversation details"
        class="w-[34px] h-[34px] rounded-full flex items-center justify-center cursor-pointer transition-colors"
        :class="
          infoActive
            ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 ring-1 ring-teal-500/20'
            : 'text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60'
        "
        @click="$emit('toggle-info')"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import MessageAvatar from './feed/MessageAvatar.vue';
import type { MessageConversation } from '../types/types.messages';

// The conversation header as the mobile app draws it (ChatHeader): back, avatar, title and a type line, then the
// call placeholders (direct messages only) and the details button. It shows no member count, online dot or typing
// text: the mobile app has no presence either.
const props = defineProps<{
  conversation: MessageConversation;
  /** The details / thread panel is open. */
  infoActive?: boolean;
}>();

defineEmits<{
  (e: 'back'): void;
  (e: 'toggle-info'): void;
  (e: 'call', kind: 'voice' | 'video'): void;
}>();

const isDirect = computed(() => props.conversation.type === 'direct' || props.conversation.type === 'dm');
const isAnnouncement = computed(() => props.conversation.type === 'announcement');
const isPrivate = computed(() => Boolean(props.conversation.isPrivate || props.conversation.is_private));

const channelGradient = computed(() => {
  if (isAnnouncement.value) return 'from-[#F59E0B] to-[#D97706]';
  if (isPrivate.value) return 'from-[#6366F1] to-[#4338CA]';
  return 'from-[#3B82F6] to-[#1D4ED8]';
});

const subtitle = computed(() => {
  if (isAnnouncement.value) return 'Official Broadcast Channel';
  if (props.conversation.type === 'channel') return 'Team Discussion Channel';
  if (isDirect.value) return props.conversation.role && props.conversation.role !== 'all' ? String(props.conversation.role) : '';
  return '';
});
</script>
