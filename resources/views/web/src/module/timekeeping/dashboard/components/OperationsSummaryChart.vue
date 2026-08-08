<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-chart-bar text-xl text-blue-600 dark:text-blue-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Pending Applications by Category</h2>
        <span class="px-2 py-0.5 bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 rounded-full text-[10px] font-black uppercase border border-amber-100 dark:border-amber-900/30">
          {{ queueCounts?.pending ?? 0 }} Pending
        </span>
      </div>

      <router-link :to="{ name: 'tk_timesheet_adjustment' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>View Adjustments</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <!-- Category Progress Bars -->
    <div class="space-y-3.5">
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
      <div class="text-center p-2 rounded-xl bg-slate-50 dark:bg-slate-750/50">
        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 block uppercase tracking-widest">Total</span>
        <span class="text-sm font-black text-slate-800 dark:text-slate-200">{{ queueCounts?.total ?? 0 }}</span>
      </div>
      <div class="text-center p-2 rounded-xl bg-amber-50/60 dark:bg-amber-950/30">
        <span class="text-[10px] font-black text-amber-600 dark:text-amber-400 block uppercase tracking-widest">Pending</span>
        <span class="text-sm font-black text-amber-700 dark:text-amber-300">{{ queueCounts?.pending ?? 0 }}</span>
      </div>
      <div class="text-center p-2 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/30">
        <span class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 block uppercase tracking-widest">Processed</span>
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
      dotColor: 'bg-indigo-500',
      barColor: 'bg-indigo-500 dark:bg-indigo-400'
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
