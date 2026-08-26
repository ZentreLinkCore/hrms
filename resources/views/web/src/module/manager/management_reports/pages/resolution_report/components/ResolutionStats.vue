<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- 1. Total Tickets -->
    <div
      class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
            Total Tickets
          </p>
          <h3 class="text-2xl lg:text-3xl font-black text-slate-800 dark:text-white mt-1">
            {{ Number(statistics.total_tickets || 0).toLocaleString() }}
          </h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Submitted in cutoff
          </p>
        </div>
        <div
          class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-600 dark:text-slate-300 group-hover:scale-110 transition-transform duration-200 shadow-2xs"
        >
          <i class="mdi mdi-ticket-confirmation text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-400 dark:bg-slate-500"></div>
    </div>

    <!-- 2. Pending Review -->
    <div
      class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider">
            Pending Review
          </p>
          <h3 class="text-2xl lg:text-3xl font-black text-amber-600 dark:text-amber-400 mt-1">
            {{ Number(statistics.pending_count || 0).toLocaleString() }}
          </h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Awaiting manager action
          </p>
        </div>
        <div
          class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/40 flex items-center justify-center text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200 shadow-2xs"
        >
          <i class="mdi mdi-clock-alert text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
    </div>

    <!-- 3. Approved Disputes -->
    <div
      class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
            Approved
          </p>
          <h3 class="text-2xl lg:text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1">
            {{ Number(statistics.approved_count || 0).toLocaleString() }}
          </h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Applied to timekeeping
          </p>
        </div>
        <div
          class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200 shadow-2xs"
        >
          <i class="mdi mdi-check-decagram text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
    </div>

    <!-- 4. Rejected Disputes -->
    <div
      class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider">
            Rejected
          </p>
          <h3 class="text-2xl lg:text-3xl font-black text-rose-600 dark:text-rose-400 mt-1">
            {{ Number(statistics.rejected_count || 0).toLocaleString() }}
          </h3>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Disapproved adjustments
          </p>
        </div>
        <div
          class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-950/40 flex items-center justify-center text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform duration-200 shadow-2xs"
        >
          <i class="mdi mdi-close-octagon text-2xl"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ResolutionStatistics } from '../../../types/types.management_reports';

withDefaults(
  defineProps<{
    statistics: ResolutionStatistics;
  }>(),
  {
    statistics: () => ({
      total_tickets: 0,
      pending_count: 0,
      approved_count: 0,
      rejected_count: 0
    })
  }
);
</script>
