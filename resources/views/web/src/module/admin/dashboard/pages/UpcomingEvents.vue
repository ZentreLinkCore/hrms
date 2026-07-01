<script setup>
import { computed } from 'vue';

const props = defineProps({
  events: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const safeEvents = computed(() => (Array.isArray(props.events) ? props.events : []).slice(0, 5));

const formatType = (type) => {
  if (type === 'event') return 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400';
  if (type === 'deadline') return 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400';
  if (type === 'training') return 'bg-violet-100 dark:bg-violet-900/30 text-violet-700 dark:text-violet-400';
  if (type === 'holiday') return 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600';
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Upcoming Events</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Company calendar and deadlines</p>
    </div>

    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[320px]">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex gap-3 p-2">
          <div class="w-12 h-12 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2 mt-1">
            <div class="h-3.5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-1/2 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="safeEvents.length === 0" class="flex flex-col items-center justify-center py-10 text-center">
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No upcoming events</p>
      </div>

      <div
        v-else
        v-for="(event, index) in safeEvents"
        :key="event.id"
        class="flex items-center gap-3.5 p-3 rounded-xl border transition-all duration-200"
        :class="index === 0
          ? 'border-rose-200 dark:border-rose-900/50 bg-rose-50/40 dark:bg-rose-950/20'
          : 'border-slate-200 dark:border-slate-700 bg-slate-50/30 dark:bg-slate-900/10'"
      >
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
          :class="index === 0 ? 'bg-rose-600 text-white' : 'bg-white dark:bg-slate-800 text-rose-600 border border-slate-200 dark:border-slate-700'"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
        <div class="min-w-0 flex-1">
          <h4 class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ event.title }}</h4>
          <div class="flex flex-wrap items-center gap-2 mt-1">
            <span :class="['inline-block text-[10px] font-semibold px-2 py-0.5 rounded-md capitalize', formatType(event.type)]">
              {{ event.type }}
            </span>
            <span class="text-[10px] text-slate-400">{{ event.time }}</span>
          </div>
        </div>
        <span v-if="index === 0" class="shrink-0 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase bg-rose-600 text-white">Next</span>
      </div>
    </div>
  </div>
</template>
