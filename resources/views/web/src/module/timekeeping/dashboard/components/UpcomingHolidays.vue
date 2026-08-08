<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M19 3v4M3 21h18M3 10h18M5 10v11M19 10v11" />
          </svg>
          Upcoming Holidays
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Declared Philippine statutory holidays in the next 30 days
        </p>
      </div>

      <router-link :to="{ name: 'tk_holidays' }"
        class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline">
        Holidays Calendar
      </router-link>
    </div>

    <!-- Holidays List -->
    <div v-if="holidays.length > 0" class="space-y-2.5">
      <div v-for="h in holidays" :key="h.name"
        class="p-2.5 rounded-lg bg-purple-50/50 dark:bg-purple-950/30 border border-purple-100 dark:border-purple-900/40 flex items-center justify-between gap-3">
        
        <div>
          <span class="font-semibold text-xs text-slate-800 dark:text-slate-200 block">{{ h.name }}</span>
          <span class="text-[11px] text-purple-700 dark:text-purple-300 font-medium block">
            {{ formatDate(h.date) }} · {{ h.type }}
          </span>
        </div>

        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800 shrink-0">
          In {{ h.daysAway }} day{{ h.daysAway !== 1 ? 's' : '' }}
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
