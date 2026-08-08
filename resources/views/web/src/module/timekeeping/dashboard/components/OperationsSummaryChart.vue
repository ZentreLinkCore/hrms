<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
          Pending Applications by Category
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Breakdown of {{ queueCounts?.pending ?? 0 }} total pending employee applications awaiting timekeeping review
        </p>
      </div>

      <router-link :to="{ name: 'tk_timesheet_adjustment' }"
        class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
        View Adjustments
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <!-- Category Progress Bars -->
    <div class="space-y-3.5 mt-4">
      <div v-for="cat in categoryList" :key="cat.key" class="space-y-1">
        <div class="flex items-center justify-between text-xs">
          <span class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="cat.dotColor"></span>
            {{ cat.label }}
          </span>
          <span class="font-bold text-slate-900 dark:text-white">
            {{ cat.count }} <span class="text-slate-400 font-normal">({{ cat.percentage }}%)</span>
          </span>
        </div>
        <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2 overflow-hidden">
          <div class="h-2 rounded-full transition-all duration-500" :class="cat.barColor"
            :style="{ width: `${cat.percentage}%` }"></div>
        </div>
      </div>
    </div>

    <!-- Overview Stats Grid -->
    <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-slate-100 dark:border-slate-700/60">
      <div class="text-center p-2 rounded-lg bg-slate-50 dark:bg-slate-750/50">
        <span class="text-[11px] text-slate-400 dark:text-slate-500 block">Total Requests</span>
        <span class="text-sm font-black text-slate-800 dark:text-slate-200">{{ queueCounts?.total ?? 0 }}</span>
      </div>
      <div class="text-center p-2 rounded-lg bg-amber-50/60 dark:bg-amber-950/30">
        <span class="text-[11px] text-amber-600 dark:text-amber-400 block">Pending Review</span>
        <span class="text-sm font-black text-amber-700 dark:text-amber-300">{{ queueCounts?.pending ?? 0 }}</span>
      </div>
      <div class="text-center p-2 rounded-lg bg-emerald-50/60 dark:bg-emerald-950/30">
        <span class="text-[11px] text-emerald-600 dark:text-emerald-400 block">Processed Cutoff</span>
        <span class="text-sm font-black text-emerald-700 dark:text-emerald-300">{{ (queueCounts?.approved ?? 0) + (queueCounts?.rejected ?? 0) }}</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { QueueCounts } from '../types/types.dashboard';

const props = defineProps<{
  queueCounts: QueueCounts | null;
}>();

const categoryList = computed(() => {
  const counts = props.queueCounts?.byCategory ?? {
    logsheet: 0,
    'change-shift': 0,
    overtime: 0,
    obt: 0,
    leaves: 0
  };

  const totalPending = props.queueCounts?.pending || Object.values(counts).reduce((a, b) => a + b, 0) || 1;

  return [
    {
      key: 'logsheet',
      label: 'Logsheet & Missed Punch In',
      count: counts.logsheet ?? 0,
      percentage: Math.round(((counts.logsheet ?? 0) / totalPending) * 100) || 0,
      dotColor: 'bg-blue-500',
      barColor: 'bg-blue-500 dark:bg-blue-400'
    },
    {
      key: 'overtime',
      label: 'Overtime Requests',
      count: counts.overtime ?? 0,
      percentage: Math.round(((counts.overtime ?? 0) / totalPending) * 100) || 0,
      dotColor: 'bg-purple-500',
      barColor: 'bg-purple-500 dark:bg-purple-400'
    },
    {
      key: 'change-shift',
      label: 'Change Shift & Roster Swap',
      count: counts['change-shift'] ?? 0,
      percentage: Math.round(((counts['change-shift'] ?? 0) / totalPending) * 100) || 0,
      dotColor: 'bg-emerald-500',
      barColor: 'bg-emerald-500 dark:bg-emerald-400'
    },
    {
      key: 'leaves',
      label: 'Leave Applications',
      count: counts.leaves ?? 0,
      percentage: Math.round(((counts.leaves ?? 0) / totalPending) * 100) || 0,
      dotColor: 'bg-amber-500',
      barColor: 'bg-amber-500 dark:bg-amber-400'
    },
    {
      key: 'obt',
      label: 'Official Business Trips (OBT)',
      count: counts.obt ?? 0,
      percentage: Math.round(((counts.obt ?? 0) / totalPending) * 100) || 0,
      dotColor: 'bg-sky-500',
      barColor: 'bg-sky-500 dark:bg-sky-400'
    }
  ];
});
</script>
