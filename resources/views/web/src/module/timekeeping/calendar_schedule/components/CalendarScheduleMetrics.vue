<template>
  <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <!-- Active Schedules -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Active schedules</p>
          <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ stats.activeSchedules }}</p>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
          <i class="mdi mdi-calendar-clock text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Working shifts today</p>
    </div>

    <!-- Coverage Rate -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Coverage rate</p>
          <p class="mt-2 text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ stats.coverageRate }}</p>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
          <i class="mdi mdi-percent text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Roster staffing level</p>
    </div>

    <!-- Pending Swaps -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Pending swaps</p>
          <p class="mt-2 text-2xl font-black text-amber-600 dark:text-amber-400">{{ stats.pendingSwaps }}</p>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
          <i class="mdi mdi-swap-horizontal text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Awaiting supervisor approval</p>
    </div>

    <!-- Next Publish -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Next publish</p>
          <p class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ stats.nextPublish }}</p>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
          <i class="mdi mdi-timer-sand text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Scheduled publish window</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { CalendarStats } from '../types/types.calendar_schedule';

defineProps<{
  stats: CalendarStats;
}>();
</script>
