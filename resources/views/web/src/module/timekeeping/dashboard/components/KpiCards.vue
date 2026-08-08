<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    <!-- Present / On-Floor Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-emerald-300 dark:hover:border-emerald-700 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-account-check text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Present Today</p>
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ attendance?.present ?? 0 }}
            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 ml-1">{{ attendance?.checkedInRate ?? 0 }}%</span>
          </p>
        </div>
      </div>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2">Checked in for today</p>
    </router-link>

    <!-- Late Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-amber-300 dark:hover:border-amber-700 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-clock-alert-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Tardy / Late</p>
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">{{ attendance?.late ?? 0 }}</p>
        </div>
      </div>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2">Arrival after grace period</p>
    </router-link>

    <!-- Absent Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-account-remove-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Absent</p>
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">{{ attendance?.absent ?? 0 }}</p>
        </div>
      </div>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2">No time-in registered</p>
    </router-link>

    <!-- On Leave Card -->
    <router-link :to="{ name: 'tk_applications_leaves' }"
      class="group p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-calendar-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">On Leave</p>
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">{{ attendance?.leave ?? 0 }}</p>
        </div>
      </div>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2">VL, SL &amp; special leaves</p>
    </router-link>

    <!-- Under Review / Exceptions Card -->
    <router-link :to="{ name: 'resolution_center' }"
      class="group col-span-2 sm:col-span-1 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
          <i class="mdi mdi-alert-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Under Review</p>
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">{{ attendance?.underReview ?? 0 }}</p>
        </div>
      </div>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2">Missing log or dispute</p>
    </router-link>
  </div>
</template>

<script setup lang="ts">
import type { AttendanceInfo } from '../types/types.dashboard';

defineProps<{
  attendance: AttendanceInfo | null;
}>();
</script>
