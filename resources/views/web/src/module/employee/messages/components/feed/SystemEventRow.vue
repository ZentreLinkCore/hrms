<template>
  <div :id="'message-' + message.id" :data-message-id="message.id" class="flex justify-center px-4 py-1.5">
    <div
      class="inline-flex items-center gap-2 max-w-[96%] px-3 py-[5px] rounded-full border border-black/[0.08] dark:border-white/10 bg-black/[0.03] dark:bg-white/[0.05]"
    >
      <span class="w-[18px] h-[18px] rounded-full shrink-0 flex items-center justify-center" :class="tone.disc">
        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" :d="tone.icon" />
        </svg>
      </span>
      <span class="text-[11.5px] leading-4 text-slate-600 dark:text-slate-300 min-w-0 break-words">{{ message.text }}</span>
      <button
        v-if="pinnedMessageId"
        type="button"
        class="shrink-0 text-[11px] font-bold underline text-[#D97706] dark:text-[#FBBF24] cursor-pointer"
        @click="$emit('jump-to-message', pinnedMessageId)"
      >
        View Pin
      </button>
      <span class="shrink-0 text-[9.5px] text-slate-500 dark:text-slate-400">{{ time }}</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { formatClockTime } from '../../utils/conversation.utils';
import type { MessageItem } from '../../types/types.messages';

// A channel or membership event (joined, renamed, pinned a message, ...) as a centred capsule, like the mobile
// SystemEventRow. The sentence itself is written by the server; the event type only picks the icon and colour.
const props = defineProps<{ message: MessageItem }>();
defineEmits<{ (e: 'jump-to-message', messageId: number): void }>();

const GREEN = 'bg-emerald-100 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-300';
const RED = 'bg-red-100 text-red-500 dark:bg-red-400/15 dark:text-red-300';
const PURPLE = 'bg-violet-100 text-violet-600 dark:bg-violet-400/15 dark:text-violet-300';
const BLUE = 'bg-sky-100 text-sky-600 dark:bg-sky-400/15 dark:text-sky-300';
const AMBER = 'bg-amber-100 text-amber-600 dark:bg-amber-400/15 dark:text-amber-300';

const PLUS = 'M12 5v14m-7-7h14';
const MINUS = 'M5 12h14';
const STAR = 'M12 3l2.7 5.5 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.8 1-6.1L3.2 9.4l6.1-.9L12 3z';
const PEN = 'M15.232 5.232l3.536 3.536M4 20l1-4L17 4l3 3L8 19l-4 1z';
const PIN = 'M12 17v5M9 3h6l-1 6 3 3v2H7v-2l3-3-1-6z';
const ARCHIVE = 'M4 7h16M5 7l1 12h12l1-12M10 11h4';

const eventType = computed<string>(() => {
  const event = props.message.system_event as any;
  return typeof event === 'object' && event ? String(event.event_type || '') : '';
});

const tone = computed(() => {
  switch (eventType.value) {
    case 'member_added':
    case 'member_joined':
    case 'channel_created':
      return { disc: GREEN, icon: PLUS };
    case 'member_left':
    case 'member_removed':
      return { disc: RED, icon: MINUS };
    case 'member_promoted':
    case 'member_demoted':
    case 'lead_admin_changed':
      return { disc: PURPLE, icon: STAR };
    case 'channel_renamed':
    case 'channel_description_changed':
      return { disc: BLUE, icon: PEN };
    case 'channel_archived':
    case 'channel_unarchived':
      return { disc: AMBER, icon: ARCHIVE };
    case 'message_pinned':
    case 'message_unpinned':
      return { disc: AMBER, icon: PIN };
    default:
      return { disc: 'bg-slate-200 text-slate-500 dark:bg-white/10 dark:text-slate-300', icon: STAR };
  }
});

// "View Pin" scrolls to the message that was pinned
const pinnedMessageId = computed<number | null>(() => {
  if (eventType.value !== 'message_pinned') return null;
  const id = Number((props.message.system_event as any)?.metadata?.message_id);
  return id > 0 ? id : null;
});

const time = computed(() => {
  if (props.message.created_at) {
    const date = new Date(props.message.created_at);
    if (!Number.isNaN(date.getTime())) return formatClockTime(date);
  }
  return props.message.time || '';
});
</script>
