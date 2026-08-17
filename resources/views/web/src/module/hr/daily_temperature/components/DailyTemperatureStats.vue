<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Total Scans -->
    <div
      class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 p-4.5 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Scans</p>
          <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
            {{ stats.totalScans }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40"
        >
          <i class="mdi mdi-clipboard-text-outline text-2xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
        <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
        <span>Filtered date range logs</span>
      </div>
    </div>

    <!-- Normal Readings -->
    <div
      class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 p-4.5 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Normal Range</p>
          <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
            {{ stats.normalCount }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40"
        >
          <i class="mdi mdi-thermometer-low text-2xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 font-mono">
        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold text-[10px]">
          &lt; 37.5°C
        </span>
        <span>Optimal baseline</span>
      </div>
    </div>

    <!-- Elevated / Fever -->
    <div
      class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 p-4.5 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Elevated / Fever</p>
          <h3 class="mt-1 text-2xl font-black text-rose-600 dark:text-rose-400">
            {{ stats.feverCount }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/50 dark:border-rose-800/40"
        >
          <i class="mdi mdi-thermometer-alert text-2xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 font-mono">
        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-rose-100 dark:bg-rose-900/40 text-rose-800 dark:text-rose-300 font-bold text-[10px]">
          &ge; 37.5°C
        </span>
        <span>Attention required</span>
      </div>
    </div>

    <!-- Average Temperature -->
    <div
      class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 p-4.5 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Average Temp</p>
          <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">
            {{ stats.avgTemp }}°C
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40"
        >
          <i class="mdi mdi-chart-line text-2xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
        <i class="mdi mdi-account-group-outline text-indigo-500"></i>
        <span>Recorded personnel mean</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DailyTemperatureStats } from "../types/types.daily_temperature";

defineProps<{
  stats: DailyTemperatureStats;
}>();
</script>
