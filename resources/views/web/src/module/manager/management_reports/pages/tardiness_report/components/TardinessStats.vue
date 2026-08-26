<template>
  <!-- Statistics & Metrics Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- 1. Total Late Incidents -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs transition-all duration-200 hover:scale-[1.01] hover:shadow-md">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            Late Incidents
          </p>
          <h3 class="text-3xl font-black text-slate-800 dark:text-white mt-1.5 tracking-tight">
            {{ statistics.total_late ?? 0 }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Total cutoff occurrences
          </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/40 flex items-center justify-center text-rose-600 dark:text-rose-400 shadow-inner shrink-0">
          <i class="mdi mdi-clock-alert text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-rose-500 to-red-600"></div>
    </div>

    <!-- 2. Average Late Duration -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs transition-all duration-200 hover:scale-[1.01] hover:shadow-md">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            Avg Late Duration
          </p>
          <h3 class="text-3xl font-black text-rose-600 dark:text-rose-400 mt-1.5 tracking-tight">
            {{ statistics.avg_minutes ?? 0 }}
            <span class="text-sm font-bold text-slate-500 dark:text-slate-400">mins</span>
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Average delay per case
          </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-100 dark:border-amber-900/40 flex items-center justify-center text-amber-600 dark:text-amber-400 shadow-inner shrink-0">
          <i class="mdi mdi-timer-sand text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-rose-500"></div>
    </div>

    <!-- 3. Pending Action / Review -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs transition-all duration-200 hover:scale-[1.01] hover:shadow-md">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            Pending Action
          </p>
          <h3 class="text-3xl font-black text-amber-600 dark:text-amber-400 mt-1.5 tracking-tight">
            {{ statistics.pending_count ?? 0 }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Awaiting review or waiver
          </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-100 dark:border-amber-900/40 flex items-center justify-center text-amber-600 dark:text-amber-400 shadow-inner shrink-0">
          <i class="mdi mdi-account-clock text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-amber-600"></div>
    </div>

    <!-- 4. Resolved / Excused -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-xs transition-all duration-200 hover:scale-[1.01] hover:shadow-md">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            Resolved / Excused
          </p>
          <h3 class="text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1.5 tracking-tight">
            {{ statistics.excused_count ?? 0 }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Approved or waived logs
          </p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-100 dark:border-emerald-900/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shadow-inner shrink-0">
          <i class="mdi mdi-check-decagram text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ReportStatistics } from '../../../types/types.management_reports';

defineProps<{
  statistics: ReportStatistics;
}>();
</script>
