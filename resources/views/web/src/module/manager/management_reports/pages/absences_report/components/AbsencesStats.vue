<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
    <!-- 1. Total Absences Metric Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 sm:p-5 shadow-2xs relative overflow-hidden transition-all duration-200 hover:shadow-xs group">
      <div class="flex items-center justify-between gap-3">
        <div class="space-y-1">
          <p class="text-[11px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-wider">
            Total Absences
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl sm:text-3xl font-black text-slate-800 dark:text-white tracking-tight">
              {{ statistics.total_absences ?? 0 }}
            </h3>
            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">incidents</span>
          </div>
        </div>
        <div class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0 group-hover:scale-105 transition-transform duration-200">
          <i class="mdi mdi-account-off text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-linear-to-r from-slate-400 to-slate-500"></div>
    </div>

    <!-- 2. Unexcused / AWOL Metric Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 sm:p-5 shadow-2xs relative overflow-hidden transition-all duration-200 hover:shadow-xs group">
      <div class="flex items-center justify-between gap-3">
        <div class="space-y-1">
          <p class="text-[11px] font-black text-rose-500 dark:text-rose-400 uppercase tracking-wider">
            Unexcused / AWOL
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl sm:text-3xl font-black text-rose-600 dark:text-rose-400 tracking-tight">
              {{ statistics.unexcused_count ?? 0 }}
            </h3>
            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">records</span>
          </div>
        </div>
        <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-rose-950/40 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0 group-hover:scale-105 transition-transform duration-200">
          <i class="mdi mdi-account-alert text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-linear-to-r from-rose-500 to-rose-600"></div>
    </div>

    <!-- 3. Excused Absences Metric Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 sm:p-5 shadow-2xs relative overflow-hidden transition-all duration-200 hover:shadow-xs group">
      <div class="flex items-center justify-between gap-3">
        <div class="space-y-1">
          <p class="text-[11px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
            Excused Absences
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400 tracking-tight">
              {{ statistics.excused_count ?? 0 }}
            </h3>
            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">approved</span>
          </div>
        </div>
        <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 group-hover:scale-105 transition-transform duration-200">
          <i class="mdi mdi-account-check text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-linear-to-r from-emerald-500 to-teal-500"></div>
    </div>

    <!-- 4. Active AWOLs Metric Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 sm:p-5 shadow-2xs relative overflow-hidden transition-all duration-200 hover:shadow-xs group">
      <div class="flex items-center justify-between gap-3">
        <div class="space-y-1">
          <p class="text-[11px] font-black text-indigo-500 dark:text-indigo-400 uppercase tracking-wider">
            Active AWOLs
          </p>
          <div class="flex items-baseline gap-2">
            <h3 class="text-2xl sm:text-3xl font-black text-indigo-600 dark:text-indigo-400 tracking-tight">
              {{ statistics.awol_count ?? 0 }}
            </h3>
            <span class="text-xs font-bold text-slate-400 dark:text-slate-500">critical</span>
          </div>
        </div>
        <div class="w-11 h-11 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 flex items-center justify-center text-indigo-600 dark:text-indigo-400 shrink-0 group-hover:scale-105 transition-transform duration-200">
          <i class="mdi mdi-shield-alert-outline text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-linear-to-r from-indigo-500 to-purple-600"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { AbsenceStatistics } from '../../../types/types.management_reports';

defineProps<{
  statistics: AbsenceStatistics;
}>();
</script>
