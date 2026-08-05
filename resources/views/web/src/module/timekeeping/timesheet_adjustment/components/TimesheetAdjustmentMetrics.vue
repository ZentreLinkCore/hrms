<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Total Adjustments -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Total Adjustments
          </p>
          <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">
            {{ metrics.total || 0 }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40"
        >
          <i class="mdi mdi-tune-vertical text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">All filed time adjustments</p>
    </div>

    <!-- Pending Review -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Pending Approval
          </p>
          <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">
            {{ metrics.pending || 0 }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40"
        >
          <i class="mdi mdi-clock-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs font-medium text-amber-600 dark:text-amber-400 flex items-center gap-1">
        <i class="mdi mdi-alert-circle-outline text-sm"></i> Awaiting manager action
      </p>
    </div>

    <!-- Approved Filings -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Approved Filings
          </p>
          <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">
            {{ metrics.approved || 0 }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40"
        >
          <i class="mdi mdi-check-circle-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Verified and posted</p>
    </div>

    <!-- Disapproved Filings -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Disapproved
          </p>
          <h3 class="mt-1 text-2xl font-black text-rose-600 dark:text-rose-400">
            {{ metrics.disapproved || 0 }}
          </h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/50 dark:border-rose-800/40"
        >
          <i class="mdi mdi-close-circle-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Rejected applications</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TimesheetAdjustmentMetrics } from '../types/types.timesheet_adjustment';

defineProps<{
  metrics: TimesheetAdjustmentMetrics;
}>();
</script>
