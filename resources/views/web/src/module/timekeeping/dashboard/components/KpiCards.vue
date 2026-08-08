<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    <!-- Present / On-Floor Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 hover:border-emerald-300 dark:hover:border-emerald-700 shadow-sm rounded-xl p-4 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Present</span>
        <span class="p-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </span>
      </div>
      <div class="mt-3">
        <div class="flex items-baseline justify-between">
          <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ attendance?.present ?? 0 }}</span>
          <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ attendance?.checkedInRate ?? 0 }}% rate</span>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Checked in for today</p>
      </div>
    </router-link>

    <!-- Late Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 hover:border-amber-300 dark:hover:border-amber-700 shadow-sm rounded-xl p-4 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tardy / Late</span>
        <span class="p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </span>
      </div>
      <div class="mt-3">
        <div class="flex items-baseline justify-between">
          <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ attendance?.late ?? 0 }}</span>
          <span class="text-[11px] font-medium text-amber-600 dark:text-amber-400">Punctuality alert</span>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Arrival after grace period</p>
      </div>
    </router-link>

    <!-- Absent Card -->
    <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
      class="group bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 hover:border-red-300 dark:hover:border-red-700 shadow-sm rounded-xl p-4 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Absent</span>
        <span class="p-1.5 rounded-lg bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </span>
      </div>
      <div class="mt-3">
        <div class="flex items-baseline justify-between">
          <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ attendance?.absent ?? 0 }}</span>
          <span class="text-[11px] font-medium text-red-600 dark:text-red-400">Unexcused / AWOL</span>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">No time-in registered</p>
      </div>
    </router-link>

    <!-- On Leave Card -->
    <router-link :to="{ name: 'tk_applications_leaves' }"
      class="group bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 hover:border-blue-300 dark:hover:border-blue-700 shadow-sm rounded-xl p-4 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">On Leave</span>
        <span class="p-1.5 rounded-lg bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </span>
      </div>
      <div class="mt-3">
        <div class="flex items-baseline justify-between">
          <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ attendance?.leave ?? 0 }}</span>
          <span class="text-[11px] font-medium text-blue-600 dark:text-blue-400">Approved leave</span>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">VL, SL & special leaves</p>
      </div>
    </router-link>

    <!-- Under Review / Exceptions Card -->
    <router-link :to="{ name: 'resolution_center' }"
      class="group col-span-2 sm:col-span-1 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 shadow-sm rounded-xl p-4 transition-all duration-200 flex flex-col justify-between">
      <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Under Review</span>
        <span class="p-1.5 rounded-lg bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </span>
      </div>
      <div class="mt-3">
        <div class="flex items-baseline justify-between">
          <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ attendance?.underReview ?? 0 }}</span>
          <span class="text-[11px] font-medium text-purple-600 dark:text-purple-400">Action needed</span>
        </div>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Missing log or dispute</p>
      </div>
    </router-link>
  </div>
</template>

<script setup lang="ts">
import type { AttendanceInfo } from '../types/types.dashboard';

defineProps<{
  attendance: AttendanceInfo | null;
}>();
</script>
