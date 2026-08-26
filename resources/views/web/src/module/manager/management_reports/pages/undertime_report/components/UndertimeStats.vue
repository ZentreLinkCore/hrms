<template>
  <!-- Statistics & KPI Grid Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    
    <!-- 1. Total Undertime Incidents -->
    <div class="group relative bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="flex items-center justify-between">
        <div class="space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">
            Undertime Cases
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">
              {{ formatNumber(statistics?.total_undertime) }}
            </h3>
            <span class="text-xs font-semibold text-slate-400">incidents</span>
          </div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 flex items-center justify-center shadow-inner shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-clock-out text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-rose-500 to-rose-400"></div>
    </div>

    <!-- 2. Total Hours Short (Hours Lost) -->
    <div class="group relative bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="flex items-center justify-between">
        <div class="space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">
            Total Hours Short
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl font-black text-rose-600 dark:text-rose-400 tracking-tight">
              {{ statistics?.total_hours || 0 }}
            </h3>
            <span class="text-xs font-bold text-rose-500/80">hrs</span>
          </div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 flex items-center justify-center shadow-inner shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-clock-minus text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-rose-500 to-rose-400"></div>
    </div>

    <!-- 3. Pending Review -->
    <div class="group relative bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="flex items-center justify-between">
        <div class="space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">
            Pending Action
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl font-black text-amber-600 dark:text-amber-400 tracking-tight">
              {{ formatNumber(statistics?.pending_count) }}
            </h3>
            <span class="text-xs font-semibold text-amber-500/80">pending</span>
          </div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shadow-inner shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-account-question-outline text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-amber-400"></div>
    </div>

    <!-- 4. Excused / Resolved -->
    <div class="group relative bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="flex items-center justify-between">
        <div class="space-y-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-400">
            Excused / Resolved
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl font-black text-emerald-600 dark:text-emerald-400 tracking-tight">
              {{ formatNumber(statistics?.excused_count) }}
            </h3>
            <span class="text-xs font-semibold text-emerald-500/80">cleared</span>
          </div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-inner shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-check-decagram-outline text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>
    </div>

  </div>
</template>

<script setup lang="ts">
import type { UndertimeStatistics, ReportStatistics } from '../../../types/types.management_reports';

defineProps<{
  statistics?: UndertimeStatistics | ReportStatistics;
}>();

function formatNumber(val?: number): string {
  if (val === undefined || val === null) return '0';
  return Number(val).toLocaleString();
}
</script>
