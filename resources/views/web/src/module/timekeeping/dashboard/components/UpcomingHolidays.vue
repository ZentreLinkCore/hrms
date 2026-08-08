<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-calendar-star text-xl text-blue-600 dark:text-blue-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Upcoming Holidays</h2>
      </div>

      <router-link :to="{ name: 'tk_holidays' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>Holidays Calendar</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
      Declared Philippine statutory holidays in the next 30 days
    </p>

    <!-- Holidays List -->
    <div v-if="holidays.length > 0" class="space-y-2.5">
      <div v-for="h in holidays" :key="h.name"
        class="p-2.5 rounded-xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/40 flex items-center justify-between gap-3">
        
        <div>
          <span class="font-bold text-xs text-slate-800 dark:text-slate-200 block">{{ h.name }}</span>
          <span class="text-[11px] text-blue-700 dark:text-blue-300 font-medium block">
            {{ formatDate(h.date) }} · {{ h.type }}
          </span>
        </div>

        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-100 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 shrink-0 uppercase tracking-wide">
          In {{ h.daysAway }}d
        </span>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else class="py-6 text-center">
      <EmptyState title="No upcoming holidays" description="No statutory holidays declared in the next 30 days." />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { HolidayItem } from '../types/types.dashboard';

defineProps<{
  holidays: HolidayItem[];
}>();

function formatDate(dateStr: string): string {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>
