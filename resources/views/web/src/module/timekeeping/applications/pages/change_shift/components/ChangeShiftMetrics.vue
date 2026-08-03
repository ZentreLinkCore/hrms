<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total Requests -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Applications</p>
          <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">{{ metrics.total }} Requests</h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
          <i class="mdi mdi-account-edit-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Shift adjustment filings</p>
    </div>

    <!-- Card 2: Pending Approval -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pending Review</p>
          <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">{{ metrics.pending }} Pending</h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
          <i class="mdi mdi-clock-alert-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs font-medium text-amber-600 dark:text-amber-400 flex items-center gap-1">
        <i class="mdi mdi-information-outline text-sm"></i> Awaiting supervisor action
      </p>
    </div>

    <!-- Card 3: Approved Shifts -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Approved Shifts</p>
          <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">{{ metrics.approved }} Approved</h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
          <i class="mdi mdi-check-circle-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Timesheet schedules synced</p>
    </div>

    <!-- Card 4: Disapproved -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Disapproved</p>
          <h3 class="mt-1 text-2xl font-black text-rose-600 dark:text-rose-400">{{ metrics.disapproved }} Disapproved</h3>
        </div>
        <div
          class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/50 dark:border-rose-800/40">
          <i class="mdi mdi-close-circle-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Not applied to timesheet</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ChangeShiftMetrics } from '../types/types.change_shift';

defineProps<{
  metrics: ChangeShiftMetrics;
}>();
</script>

<style scoped></style>
