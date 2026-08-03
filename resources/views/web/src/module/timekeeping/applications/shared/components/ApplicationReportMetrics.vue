<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Total Card -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          {{ metricLabels?.total || 'Total Filings' }}
        </span>
        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/50 flex items-center justify-center text-blue-600 dark:text-blue-400">
          <i class="mdi mdi-text-box-multiple-outline text-xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white">
          {{ metrics.total }}
        </span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">records</span>
      </div>
    </div>

    <!-- Pending Card -->
    <div class="rounded-2xl border border-amber-200/60 dark:border-amber-800/40 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">
          {{ metricLabels?.pending || 'Pending Review' }}
        </span>
        <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/50 flex items-center justify-center text-amber-600 dark:text-amber-400">
          <i class="mdi mdi-clock-outline text-xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl md:text-3xl font-black text-amber-600 dark:text-amber-400">
          {{ metrics.pending }}
        </span>
        <span class="text-xs text-amber-700/70 dark:text-amber-400/70 font-medium">awaiting action</span>
      </div>
    </div>

    <!-- Approved Card -->
    <div class="rounded-2xl border border-emerald-200/60 dark:border-emerald-800/40 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
          {{ metricLabels?.approved || 'Approved' }}
        </span>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
          <i class="mdi mdi-check-circle-outline text-xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl md:text-3xl font-black text-emerald-600 dark:text-emerald-400">
          {{ metrics.approved }}
        </span>
        <span class="text-xs text-emerald-700/70 dark:text-emerald-400/70 font-medium">processed</span>
      </div>
    </div>

    <!-- Disapproved / Cancelled Card -->
    <div v-if="isCancelledReport" class="rounded-2xl border border-slate-300/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
          {{ metricLabels?.cancelled || 'Cancelled Filings' }}
        </span>
        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-300">
          <i class="mdi mdi-cancel text-xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl md:text-3xl font-black text-slate-700 dark:text-slate-300">
          {{ metrics.cancelled || metrics.total }}
        </span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">cancelled</span>
      </div>
    </div>

    <div v-else class="rounded-2xl border border-rose-200/60 dark:border-rose-800/40 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-rose-700 dark:text-rose-400">
          {{ metricLabels?.disapproved || 'Disapproved' }}
        </span>
        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400">
          <i class="mdi mdi-close-circle-outline text-xl"></i>
        </div>
      </div>
      <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl md:text-3xl font-black text-rose-600 dark:text-rose-400">
          {{ metrics.disapproved }}
        </span>
        <span class="text-xs text-rose-700/70 dark:text-rose-400/70 font-medium">rejected</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { ApplicationMetrics } from '../types/types.applications';

const props = defineProps<{
  metrics: ApplicationMetrics;
  metricLabels?: {
    total?: string;
    pending?: string;
    approved?: string;
    disapproved?: string;
    cancelled?: string;
  };
  type?: string;
}>();

const isCancelledReport = computed(() => props.type === 'cancelled');
</script>
