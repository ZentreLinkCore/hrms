<template>
  <div
    v-if="reason === 'announcement'"
    class="shrink-0 mx-3 mb-3 mt-1 flex items-center gap-2 px-3 py-2.5 rounded-xl border border-[#DBEAFE] dark:border-blue-500/20 bg-[#EFF6FF] dark:bg-blue-500/10"
    role="note"
  >
    <svg class="w-4 h-4 shrink-0 text-[#3B82F6]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <p class="text-xs font-semibold text-[#1D4ED8] dark:text-blue-300">
      {{ conversationName || 'Company Announcements' }} is broadcast-only. Only administrators can post here.
    </p>
  </div>

  <div
    v-else-if="reason === 'archived'"
    class="shrink-0 flex items-center justify-center gap-2 px-4 py-2 border-t border-black/[0.06] dark:border-white/[0.08] bg-slate-100 dark:bg-slate-800"
    role="note"
  >
    <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M5 7l1 12h12l1-12M10 11h4" />
    </svg>
    <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
      This channel is archived. Sending messages is disabled.
    </p>
  </div>
</template>

<script setup lang="ts">
// What replaces the composer when the viewer cannot post (mobile app wording): an archived conversation, or an
// announcement channel that only administrators post to.
defineProps<{
  reason: 'archived' | 'announcement' | null;
  conversationName?: string;
}>();
</script>
