<template>
  <div v-if="hasAlerts" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
    <!-- Unposted Batches Alert -->
    <div
      v-if="metrics.pendingBatchesCount > 0"
      class="bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 rounded-xl p-4 flex items-start gap-3 shadow-sm hover:border-amber-300 dark:hover:border-amber-700 transition-colors"
    >
      <div class="p-2 rounded-lg bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <h4 class="text-xs font-bold text-amber-900 dark:text-amber-200 uppercase tracking-wider">Unposted Batch Entries</h4>
        <p class="text-xs text-amber-800 dark:text-amber-300/90 mt-0.5">
          <span class="font-bold">{{ metrics.pendingBatchesCount }} batch files</span> uploaded but not committed to current payroll.
        </p>
      </div>
    </div>

    <!-- Missing Statutory Requirements Alert -->
    <div
      v-if="metrics.missingRequirementsCount > 0"
      class="bg-rose-50/80 dark:bg-rose-950/30 border border-rose-200/80 dark:border-rose-800/60 rounded-xl p-4 flex items-start gap-3 shadow-sm hover:border-rose-300 dark:hover:border-rose-700 transition-colors"
    >
      <div class="p-2 rounded-lg bg-rose-100 dark:bg-rose-900/60 text-rose-700 dark:text-rose-300 shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3 3 0 00-3 3h6a3 3 0 00-3-3z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <h4 class="text-xs font-bold text-rose-900 dark:text-rose-200 uppercase tracking-wider">Missing Statutory IDs</h4>
        <p class="text-xs text-rose-800 dark:text-rose-300/90 mt-0.5">
          <span class="font-bold">{{ metrics.missingRequirementsCount }} active employees</span> missing TIN, SSS, PHIC, or Bank Account.
        </p>
      </div>
    </div>

    <!-- Negative Net Pay Exceptions Alert -->
    <div
      v-if="metrics.negativePayExceptionsCount > 0"
      class="bg-purple-50/80 dark:bg-purple-950/30 border border-purple-200/80 dark:border-purple-800/60 rounded-xl p-4 flex items-start gap-3 shadow-sm hover:border-purple-300 dark:hover:border-purple-700 transition-colors"
    >
      <div class="p-2 rounded-lg bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300 shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <h4 class="text-xs font-bold text-purple-900 dark:text-purple-200 uppercase tracking-wider">Negative Net Pay Flag</h4>
        <p class="text-xs text-purple-800 dark:text-purple-300/90 mt-0.5">
          <span class="font-bold">{{ metrics.negativePayExceptionsCount }} employees</span> computed with net pay &le; ₱0.00.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { DashboardMetrics } from '../types/types.dashboard';

const props = defineProps<{
  metrics: DashboardMetrics;
}>();

const hasAlerts = computed(() => {
  return (
    props.metrics.pendingBatchesCount > 0 ||
    props.metrics.missingRequirementsCount > 0 ||
    props.metrics.negativePayExceptionsCount > 0
  );
});
</script>
