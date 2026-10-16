<template>
  <div :id="'message-' + message.id" :data-message-id="message.id" class="flex justify-center px-4 py-1.5">
    <div
      class="inline-flex items-center gap-2 max-w-[96%] px-3 py-[5px] rounded-full border border-black/[0.08] dark:border-white/10 bg-black/[0.03] dark:bg-white/[0.05]"
    >
      <span class="w-[18px] h-[18px] rounded-full shrink-0 flex items-center justify-center" :class="tone.disc">
        <component :is="tone.icon" :size="10" :stroke-width="2.4" class="shrink-0" />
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
import {
  Archive,
  Edit3,
  FileText,
  Info,
  LogIn,
  LogOut,
  Pin,
  PinOff,
  RotateCcw,
  ShieldCheck,
  ShieldOff,
  Sparkles,
  UserMinus,
  UserPlus,
} from 'lucide-vue-next';
import { formatClockTime } from '../../utils/conversation.utils';
import type { MessageItem } from '../../types/types.messages';

// A channel or membership event (joined, renamed, pinned a message, ...) as a centred capsule, like the mobile
// SystemEventRow. Renders dynamically formatted system notifications with matching Lucide icons.
const props = defineProps<{ message: MessageItem }>();
defineEmits<{ (e: 'jump-to-message', messageId: number): void }>();

const eventType = computed<string>(() => {
  let event = props.message.system_event as any;
  if (typeof event === 'string') {
    try {
      event = JSON.parse(event);
    } catch {
      event = null;
    }
  }

  let type = typeof event === 'object' && event ? String(event.event_type || '') : '';
  const KNOWN_TYPES = [
    'channel_created',
    'channel_renamed',
    'channel_description_changed',
    'channel_archived',
    'channel_unarchived',
    'member_added',
    'member_joined',
    'member_left',
    'member_removed',
    'member_promoted',
    'member_demoted',
    'lead_admin_changed',
    'message_pinned',
    'message_unpinned',
  ];

  if ((!type || !KNOWN_TYPES.includes(type) || type === 'system_event') && props.message.text) {
    const txt = props.message.text.toLowerCase();
    if (txt.includes('created #') || txt.includes('created channel') || /\bcreated\b/i.test(txt)) {
      type = 'channel_created';
    } else if (txt.includes('renamed the channel')) {
      type = 'channel_renamed';
    } else if (txt.includes('changed the channel description')) {
      type = 'channel_description_changed';
    } else if (txt.includes('archived #') || txt.includes('archived channel') || /\barchived\b/i.test(txt)) {
      type = 'channel_archived';
    } else if (txt.includes('unarchived #') || txt.includes('unarchived channel') || /\bunarchived\b/i.test(txt)) {
      type = 'channel_unarchived';
    } else if (txt.includes('was added to') || txt.includes('were added to') || txt.includes('added to')) {
      type = 'member_added';
    } else if (txt.includes('joined #') || txt.includes('joined channel') || /\bjoined\b/i.test(txt)) {
      type = 'member_joined';
    } else if (txt.includes('left #') || txt.includes('left channel') || /\bleft\b/i.test(txt)) {
      type = 'member_left';
    } else if (txt.includes('was removed from') || txt.includes('were removed from') || txt.includes('removed from')) {
      type = 'member_removed';
    } else if (txt.includes('promoted to') || txt.includes('lead admin')) {
      type = 'member_promoted';
    } else if (txt.includes('changed to member') || txt.includes('demoted to member')) {
      type = 'member_demoted';
    } else if (txt.includes('pinned a message')) {
      type = 'message_pinned';
    } else if (txt.includes('unpinned a message')) {
      type = 'message_unpinned';
    }
  }

  return type;
});

const tone = computed(() => {
  switch (eventType.value) {
    case 'member_added':
      return {
        icon: UserPlus,
        disc: 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400',
      };
    case 'member_joined':
      return {
        icon: LogIn,
        disc: 'bg-sky-500/10 text-sky-600 dark:bg-sky-400/15 dark:text-sky-400',
      };
    case 'member_left':
      return {
        icon: LogOut,
        disc: 'bg-amber-500/10 text-amber-600 dark:bg-amber-400/15 dark:text-amber-400',
      };
    case 'member_removed':
      return {
        icon: UserMinus,
        disc: 'bg-red-500/10 text-red-600 dark:bg-red-400/15 dark:text-red-400',
      };
    case 'member_promoted':
    case 'lead_admin_changed':
      return {
        icon: ShieldCheck,
        disc: 'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400',
      };
    case 'member_demoted':
      return {
        icon: ShieldOff,
        disc: 'bg-slate-500/10 text-slate-600 dark:bg-slate-400/15 dark:text-slate-400',
      };
    case 'channel_created':
      return {
        icon: Sparkles,
        disc: 'bg-violet-500/10 text-violet-600 dark:bg-violet-400/15 dark:text-violet-400',
      };
    case 'channel_renamed':
      return {
        icon: Edit3,
        disc: 'bg-blue-500/10 text-blue-600 dark:bg-blue-400/15 dark:text-blue-400',
      };
    case 'channel_description_changed':
      return {
        icon: FileText,
        disc: 'bg-slate-500/10 text-slate-600 dark:bg-slate-400/15 dark:text-slate-400',
      };
    case 'channel_archived':
      return {
        icon: Archive,
        disc: 'bg-orange-500/10 text-orange-600 dark:bg-orange-400/15 dark:text-orange-400',
      };
    case 'channel_unarchived':
      return {
        icon: RotateCcw,
        disc: 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-400/15 dark:text-emerald-400',
      };
    case 'message_pinned':
      return {
        icon: Pin,
        disc: 'bg-amber-500/15 text-amber-600 dark:bg-amber-400/20 dark:text-amber-400',
      };
    case 'message_unpinned':
      return {
        icon: PinOff,
        disc: 'bg-slate-500/10 text-slate-600 dark:bg-slate-400/15 dark:text-slate-400',
      };
    default:
      return {
        icon: Info,
        disc: 'bg-slate-500/10 text-slate-600 dark:bg-slate-400/15 dark:text-slate-400',
      };
  }
});

// "View Pin" scrolls to the message that was pinned
const pinnedMessageId = computed<number | null>(() => {
  if (eventType.value !== 'message_pinned') return null;
  const meta = (props.message.system_event as any)?.metadata || props.message.metadata;
  if (meta) {
    if (typeof meta === 'object' && meta.message_id) return Number(meta.message_id);
    if (typeof meta === 'string') {
      try {
        const parsed = JSON.parse(meta);
        if (parsed?.message_id) return Number(parsed.message_id);
      } catch {}
    }
  }
  if ((props.message as any).target_message_id) return Number((props.message as any).target_message_id);
  return null;
});

const time = computed(() => {
  if (props.message.created_at) {
    const date = new Date(props.message.created_at);
    if (!Number.isNaN(date.getTime())) return formatClockTime(date);
  }
  return props.message.time || '';
});
</script>
