<template>
  <div v-if="hasAlerts" class="grid grid-cols-1 md:grid-cols-3 gap-4" aria-label="HR Operational Action Alerts">
    <!-- Overdue Pending Leaves Alert -->
    <div
      v-if="alerts?.overdueLeaveCount && alerts.overdueLeaveCount > 0"
      class="bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 rounded-2xl p-4.5 flex items-start gap-3.5 shadow-xs hover:border-amber-300 dark:hover:border-amber-700 transition-colors group"
    >
      <div class="p-2.5 rounded-xl bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 shrink-0 group-hover:scale-105 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-2">
          <h4 class="text-xs font-bold text-amber-900 dark:text-amber-200 uppercase tracking-wider">Leave Requests Awaiting Review</h4>
          <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200/80 dark:bg-amber-800 text-amber-900 dark:text-amber-100">
            Action Req.
          </span>
        </div>
        <p class="text-xs text-amber-800 dark:text-amber-300/90 mt-1 leading-relaxed">
          <span class="font-bold">{{ alerts.overdueLeaveCount }} application{{ alerts.overdueLeaveCount !== 1 ? 's' : '' }}</span> pending review for &gt;3 business days.
        </p>
      </div>
    </div>

    <!-- Upcoming Regularization / Probation End Alert -->
    <div
      v-if="alerts?.upcomingRegularizationCount && alerts.upcomingRegularizationCount > 0"
      class="bg-blue-50/80 dark:bg-blue-950/30 border border-blue-200/80 dark:border-blue-800/60 rounded-2xl p-4.5 flex items-start gap-3.5 shadow-xs hover:border-blue-300 dark:hover:border-blue-700 transition-colors group"
    >
      <div class="p-2.5 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300 shrink-0 group-hover:scale-105 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-2">
          <h4 class="text-xs font-bold text-blue-900 dark:text-blue-200 uppercase tracking-wider">Probationary Reviews Due</h4>
          <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-200/80 dark:bg-blue-800 text-blue-900 dark:text-blue-100">
            Next 7 Days
          </span>
        </div>
        <p class="text-xs text-blue-800 dark:text-blue-300/90 mt-1 leading-relaxed">
          <span class="font-bold">{{ alerts.upcomingRegularizationCount }} employee{{ alerts.upcomingRegularizationCount !== 1 ? 's' : '' }}</span> reaching regularization date soon.
        </p>
      </div>
    </div>

    <!-- Upcoming Company Events Alert -->
    <div
      v-if="alerts?.upcomingEventCount && alerts.upcomingEventCount > 0"
      class="bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200/80 dark:border-emerald-800/60 rounded-2xl p-4.5 flex items-start gap-3.5 shadow-xs hover:border-emerald-300 dark:hover:border-emerald-700 transition-colors group"
    >
      <div class="p-2.5 rounded-xl bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 shrink-0 group-hover:scale-105 transition-transform">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-2">
          <h4 class="text-xs font-bold text-emerald-900 dark:text-emerald-200 uppercase tracking-wider">Upcoming Company Events</h4>
          <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-200/80 dark:bg-emerald-800 text-emerald-900 dark:text-emerald-100">
            Next 48 Hrs
          </span>
        </div>
        <p class="text-xs text-emerald-800 dark:text-emerald-300/90 mt-1 leading-relaxed">
          <span class="font-bold">{{ alerts.upcomingEventCount }} event{{ alerts.upcomingEventCount !== 1 ? 's' : '' }}</span> scheduled within the next 48 hours.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { AlertsSummary } from '../types/types.dashboard';

const props = defineProps<{
  alerts?: AlertsSummary;
}>();

const hasAlerts = computed(() => {
  if (!props.alerts) return false;
  return Boolean(
    props.alerts.hasAlerts ||
    (props.alerts.overdueLeaveCount && props.alerts.overdueLeaveCount > 0) ||
    (props.alerts.upcomingRegularizationCount && props.alerts.upcomingRegularizationCount > 0) ||
    (props.alerts.upcomingEventCount && props.alerts.upcomingEventCount > 0)
  );
});
</script>
