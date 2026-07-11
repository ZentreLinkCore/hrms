<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Timekeeping Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Real-time shift matching, roster logs, and pending adjustments in one place.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-blue-200 dark:hover:border-blue-800 transition-all duration-200 disabled:opacity-50"
            :disabled="isRefreshing" aria-label="Refresh dashboard data" @click="handleRefresh">
            <svg class="w-4 h-4" :class="{ 'animate-spin': isRefreshing }" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ isRefreshing ? 'Refreshing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>
    </header>

    <section aria-labelledby="welcome-heading" class="mb-6">
      <h2 id="welcome-heading" class="sr-only">Welcome</h2>
      <WelcomeBanner
        portal="timekeeping"
        :default-badges="timekeepingBadges"
        :stat="timekeepingStat"
      />
    </section>

    <section aria-labelledby="kpi-heading" class="mb-6">
      <h2 id="kpi-heading" class="sr-only">Key Metrics</h2>
      <KpiCards :metrics="enrichedMetrics" />
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
      <div class="xl:col-span-2 flex flex-col gap-6">
        <section aria-labelledby="chart-heading">
          <h2 id="chart-heading" class="sr-only">Operations Summary</h2>
          <OperationsSummaryChart :shift-swaps="queueBreakdown.shiftSwaps" :adjustments="queueBreakdown.adjustments"
            :overtime="queueBreakdown.overtime" :loading="isLoading" />
        </section>

        <section aria-labelledby="schedule-heading">
          <h2 id="schedule-heading" class="sr-only">Team Schedules</h2>
          <ShiftSchedule v-model:selected-date="selectedDate" :shifts="shifts" :loading="isLoading"
            @toast="showToast" />
        </section>

        <section aria-labelledby="queue-heading">
          <h2 id="queue-heading" class="sr-only">Approval Queue</h2>
          <ApprovalQueue :queue="filteredQueue" :loading="isLoading" @approve="handleApprove" @reject="handleReject" />
        </section>
      </div>

      <div class="flex flex-col gap-6">
        <section aria-labelledby="quick-actions-heading">
          <h2 id="quick-actions-heading" class="sr-only">Quick Actions</h2>
          <QuickActions :pending-total="pendingTotal" :alert-count="alerts.length"
            @assign-shift="showToast('Shift assignment modal is not implemented in this demo.', 'info')" />
        </section>

        <section aria-labelledby="clocked-in-heading">
          <h2 id="clocked-in-heading" class="sr-only">Clocked In</h2>
          <ClockedInPanel :employees="clockedIn" :loading="isLoading" />
        </section>

        <section aria-labelledby="alerts-heading">
          <h2 id="alerts-heading" class="sr-only">Urgent Alerts</h2>
          <UrgentAlerts :alerts="alerts" :loading="isLoading" @resolve="handleResolveAlert" />
        </section>
      </div>
    </div>
  </main>
</template>

<script setup>
import { computed } from 'vue';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import KpiCards from './KpiCards.vue';
import OperationsSummaryChart from './OperationsSummaryChart.vue';
import ShiftSchedule from './ShiftSchedule.vue';
import ApprovalQueue from './ApprovalQueue.vue';
import QuickActions from './QuickActions.vue';
import ClockedInPanel from './ClockedInPanel.vue';
import UrgentAlerts from './UrgentAlerts.vue';

const timekeepingBadges = computed(() => [
  { label: 'Live Operation', icon: 'live' },
  { label: `Cutoff: ${formattedPeriod.value || 'Loading…'}`, icon: 'calendar' },
  ...(pendingTotal.value > 0 ? [{ label: `${pendingTotal.value} item${pendingTotal.value !== 1 ? 's' : ''} in queue`, icon: 'calendar', type: 'amber' }] : [])
]);

const timekeepingStat = computed(() => ({
  title: 'Clocked In Now',
  value: String(enrichedMetrics.value.clockedIn || 0),
  subtitle: 'active on floor',
  icon: 'users'
}));

import { useDashboard } from '../composables/useDashboard';

const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  formattedPeriod,
  enrichedMetrics,
  filteredQueue,
  pendingTotal,
  queueBreakdown,
  clockedIn,
  alerts,
  shifts,
  selectedDate,
  refresh,
  approveRequest,
  rejectRequest,
  resolveAlert
} = useDashboard();

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  })
);

function showToast(message, type = 'success') {
  if (type === 'error') toast.error(message);
  else if (type === 'warning') toast.warning(message);
  else if (type === 'info') toast.info(message);
  else toast.success(message);
}

async function handleRefresh() {
  await refresh();
  showToast('Dashboard data refreshed.');
}

async function handleApprove(id) {
  const res = await approveRequest(id);
  if (res.success) {
    showToast(`Approved ${res.employeeName}'s request.`);
  } else {
    showToast('Failed to approve request.', 'error');
  }
}

async function handleReject(id) {
  const res = await rejectRequest(id);
  if (res.success) {
    showToast(`Rejected ${res.employeeName}'s request.`, 'warning');
  } else {
    showToast('Failed to reject request.', 'error');
  }
}

function handleResolveAlert(id) {
  resolveAlert(id);
  showToast('Alert marked as resolved.');
}
</script>
