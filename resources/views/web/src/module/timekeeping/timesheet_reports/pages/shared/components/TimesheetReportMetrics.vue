<template>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div v-for="metric in metrics" :key="metric.key"
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border', getAccentClasses(metric.accent).icon]">
        <i :class="['mdi', metric.icon, 'text-xl']"></i>
      </div>
      <div class="min-w-0">
        <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
          {{ metric.total }}
          <span v-if="metric.suffix" class="text-xs text-slate-400 font-normal">{{ metric.suffix }}</span>
        </p>
        <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">{{ metric.label }}</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { getAccentClasses } from '../utils/timesheet_reports.utils';
import type { MetricConfig } from '../types/types.timesheet_reports';

defineProps<{
  metrics: (MetricConfig & { total: number })[];
}>();
</script>

<style scoped></style>
