<template>
  <div class="relative mt-1.5 mb-1.5 pl-5 max-w-[380px]">
    <!-- L-shaped connector from the message above -->
    <span
      class="absolute left-0 -top-1.5 w-4 h-5 border-l-2 border-b-2 rounded-bl-xl border-slate-400/40 dark:border-slate-500/50"
      aria-hidden="true"
    ></span>

    <button
      type="button"
      class="inline-flex max-w-full items-center gap-2 px-2 py-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 hover:border-teal-400/60 dark:hover:border-teal-500/60 transition-colors cursor-pointer"
      :aria-label="`${count} ${count === 1 ? 'reply' : 'replies'}, open thread`"
      @click="$emit('open')"
    >
      <span v-if="shown.length > 0" class="flex items-center shrink-0">
        <MessageAvatar
          v-for="(person, index) in shown"
          :key="person.id"
          :name="person.name"
          :src="person.avatar"
          :size="22"
          class="ring-[1.5px] ring-slate-100 dark:ring-slate-800"
          :class="index > 0 ? '-ml-[9px]' : ''"
        />
        <span
          v-if="overflow > 0"
          class="-ml-[9px] w-6 h-6 rounded-full bg-teal-600 dark:bg-teal-900 text-white dark:text-teal-200 text-[9px] font-bold flex items-center justify-center ring-[1.5px] ring-slate-100 dark:ring-slate-800"
        >
          {{ Math.min(overflow, 9) }}+
        </span>
      </span>

      <span class="text-[12.5px] font-bold text-teal-600 dark:text-teal-400 whitespace-nowrap">
        {{ count }} {{ count === 1 ? 'reply' : 'replies' }}
      </span>
      <span v-if="lastReplyLabel" class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
        • Last reply {{ lastReplyLabel }}
      </span>

      <svg class="w-3.5 h-3.5 shrink-0 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M9 5l7 7-7 7" />
      </svg>
    </button>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import MessageAvatar from './MessageAvatar.vue';
import { formatLastReplyTime } from '../../utils/conversation.utils';
import type { ThreadParticipant } from '../../types/types.messages';

// The "N replies" card under a thread root (mobapp MessageThreadPreview): up to 4 overlapping repliers' avatars,
// an overflow disc beyond 5 people, the count, the time of the last reply, and a chevron.
const props = withDefaults(
  defineProps<{
    count: number;
    participants?: ThreadParticipant[];
    lastReplyAt?: string | null;
    lastReplyUser?: string | null;
    lastReplyAvatar?: string | null;
  }>(),
  { participants: () => [], lastReplyAt: null, lastReplyUser: null, lastReplyAvatar: null }
);

defineEmits<{ (e: 'open'): void }>();

const people = computed<ThreadParticipant[]>(() => {
  if (props.participants.length > 0) return props.participants;
  // An older payload names only the last replier
  return props.lastReplyUser ? [{ id: 0, name: props.lastReplyUser, avatar: props.lastReplyAvatar }] : [];
});

const shown = computed(() => (people.value.length > 5 ? people.value.slice(0, 4) : people.value));
const overflow = computed(() => (people.value.length > 5 ? people.value.length - 4 : 0));
const lastReplyLabel = computed(() => formatLastReplyTime(props.lastReplyAt));
</script>
