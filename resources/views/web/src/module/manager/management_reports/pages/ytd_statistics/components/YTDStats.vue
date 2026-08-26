<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
    <!-- Card 1: Attendance Rate with Circular Radial Gauge -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex items-center justify-between gap-4 relative overflow-hidden group hover:border-teal-300 dark:hover:border-teal-700 transition-all duration-300">
      <div class="space-y-1 z-10 min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Attendance Rate
        </p>
        <h3 class="text-3xl font-black tracking-tight text-teal-600 dark:text-teal-400">
          {{ ytdData?.attendance_rate ?? 100 }}%
        </h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
          {{ ytdData?.total_absences ?? 0 }} total absences YTD
        </p>
      </div>

      <!-- Circular Radial SVG Indicator -->
      <div class="relative w-16 h-16 shrink-0">
        <svg class="w-full h-full transform -rotate-90">
          <circle
            cx="32"
            cy="32"
            r="26"
            stroke="currentColor"
            stroke-width="5"
            class="text-slate-100 dark:text-slate-700/60"
            fill="transparent"
          />
          <circle
            cx="32"
            cy="32"
            r="26"
            stroke="currentColor"
            stroke-width="5"
            class="text-teal-500 transition-all duration-1000 ease-out"
            fill="transparent"
            :stroke-dasharray="2 * Math.PI * 26"
            :stroke-dashoffset="2 * Math.PI * 26 * (1 - (ytdData?.attendance_rate ?? 100) / 100)"
            stroke-linecap="round"
          />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center text-[10px] font-black text-teal-600 dark:text-teal-400">
          {{ (ytdData?.attendance_rate ?? 100) >= 95 ? 'Good' : 'Alert' }}
        </div>
      </div>
    </div>

    <!-- Card 2: Tardiness Compliance -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex items-center justify-between gap-4 relative overflow-hidden group hover:border-amber-300 dark:hover:border-amber-700 transition-all duration-300">
      <div class="space-y-1 z-10 min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Tardiness Logs
        </p>
        <h3 class="text-3xl font-black tracking-tight text-amber-600 dark:text-amber-400">
          {{ ytdData?.total_late_instances ?? 0 }}
          <span class="text-xs font-semibold text-slate-400">cases</span>
        </h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
          Avg delay: <span class="font-bold text-rose-500">{{ ytdData?.avg_late_minutes ?? 0 }}m</span> / incident
        </p>
      </div>

      <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-200/60 dark:border-amber-800/40 group-hover:scale-110 transition-transform">
        <i class="mdi mdi-clock-alert-outline text-2xl"></i>
      </div>
    </div>

    <!-- Card 3: Undertime Lost Hours -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex items-center justify-between gap-4 relative overflow-hidden group hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-300">
      <div class="space-y-1 z-10 min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Undertime Lost
        </p>
        <h3 class="text-3xl font-black tracking-tight text-rose-600 dark:text-rose-400">
          {{ ytdData?.total_undertime_hours ?? 0 }}
          <span class="text-xs font-semibold text-slate-400">hrs</span>
        </h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
          Unrendered schedule duration
        </p>
      </div>

      <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 border border-rose-200/60 dark:border-rose-800/40 group-hover:scale-110 transition-transform">
        <i class="mdi mdi-timer-off-outline text-2xl"></i>
      </div>
    </div>

    <!-- Card 4: Resolution Efficiency -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex items-center justify-between gap-4 relative overflow-hidden group hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-300">
      <div class="space-y-1 z-10 min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Resolution Rate
        </p>
        <h3 class="text-3xl font-black tracking-tight text-indigo-600 dark:text-indigo-400">
          {{ ytdData?.resolution_rate ?? 100 }}%
        </h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
          Disputes resolved by management
        </p>
      </div>

      <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-200/60 dark:border-indigo-800/40 group-hover:scale-110 transition-transform">
        <i class="mdi mdi-check-decagram-outline text-2xl"></i>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { YTDData } from '../../../types/types.management_reports';

defineProps<{
  ytdData: YTDData | null;
}>();
</script>
