<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Payroll Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Monitor payroll costs, approvals, and processing status in one place.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-cyan-200 dark:hover:border-cyan-800 transition-all duration-200 disabled:opacity-50"
            :disabled="isRefreshing"
            aria-label="Refresh dashboard data"
            @click="handleRefresh"
          >
            <svg class="w-4 h-4" :class="{ 'animate-spin': isRefreshing }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ isRefreshing ? 'Refreshing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>
    </header>

    <section aria-labelledby="welcome-heading" class="mb-6">
      <h2 id="welcome-heading" class="sr-only">Welcome</h2>
      <WelcomeBanner
        portal="payroll"
        :user="user"
        :default-badges="payrollBadges"
        :stat="payrollStat"
      />
    </section>

    <section aria-labelledby="kpi-heading" class="mb-6">
      <h2 id="kpi-heading" class="sr-only">Key Metrics</h2>
      <KpiCards :metrics="metrics" />
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
      <div class="xl:col-span-2 flex flex-col gap-6">
        <section aria-labelledby="chart-heading">
          <h2 id="chart-heading" class="sr-only">Payroll Analytics</h2>
          <PayrollCostChart
            :chart-data="payrollChart"
            :gross-payroll="metrics.grossPayroll"
            :cost-change-mo-m="metrics.costChangeMoM"
            :employees-included="metrics.employeesIncluded"
            :loading="isLoading"
          />
        </section>

        <section aria-labelledby="approvals-heading">
          <h2 id="approvals-heading" class="sr-only">Pending Approvals</h2>
          <PendingApprovals
            :items="pendingApprovals"
            :loading="isLoading"
            @approve="handleApprove"
            @decline="handleDecline"
          />
        </section>

        <section aria-labelledby="activity-heading">
          <h2 id="activity-heading" class="sr-only">Recent Activity</h2>
          <RecentActivity :activities="activities" :loading="isLoading" />
        </section>
      </div>

      <div class="flex flex-col gap-6">
        <section aria-labelledby="quick-actions-heading">
          <h2 id="quick-actions-heading" class="sr-only">Quick Actions</h2>
          <QuickActions :pending-approvals="pendingApprovalCount" />
        </section>

        <section aria-labelledby="departments-heading">
          <h2 id="departments-heading" class="sr-only">Department Payroll</h2>
          <DepartmentSnapshot :departments="departments" :loading="isLoading" />
        </section>

        <section aria-labelledby="dates-heading">
          <h2 id="dates-heading" class="sr-only">Upcoming Dates</h2>
          <UpcomingDates :dates="upcomingDates" :loading="isLoading" />
        </section>
      </div>
    </div>
  </main>
</template>

<script setup>
import { computed, inject, ref } from 'vue';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import KpiCards from './KpiCards.vue';
import PayrollCostChart from './PayrollCostChart.vue';
import PendingApprovals from './PendingApprovals.vue';
import RecentActivity from './RecentActivity.vue';
import QuickActions from './QuickActions.vue';
import DepartmentSnapshot from './DepartmentSnapshot.vue';

const payrollBadges = computed(() => [
  { label: `${metrics.value.employeesIncluded?.toLocaleString() || 0} in payroll`, icon: 'users' },
  { label: `Period: ${formattedPeriod.value || 'Loading…'}`, icon: 'calendar' },
  ...(pendingApprovalCount.value > 0 ? [{ label: `${pendingApprovalCount.value} pending approval${pendingApprovalCount.value !== 1 ? 's' : ''}`, icon: 'user', type: 'amber' }] : [])
]);

const payrollStat = computed(() => ({
  title: 'Payroll Index',
  value: `${metrics.value.payrollProgress || 0}%`,
  subtitle: payrollStatus.value || 'Processing',
  icon: 'check'
}));
import UpcomingDates from './UpcomingDates.vue';

import { usePayrollDashboard } from '../script/usePayrollDashboard';

const user = inject('user', ref({}));
const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  formattedPeriod,
  payrollStatus,
  metrics,
  payrollChart,
  departments,
  pendingApprovals,
  activities,
  upcomingDates,
  pendingApprovalCount,
  refresh,
  approveItem,
  declineItem
} = usePayrollDashboard();

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  })
);

async function handleRefresh() {
  await refresh();
  toast.success('Dashboard data refreshed.');
}

async function handleApprove(item) {
  if (!confirm(`Approve ${item.requestType} for ${item.employeeName}?`)) return;
  const res = await approveItem(item.id);
  if (res.success) toast.success(`Approved for ${item.employeeName}.`);
  else toast.error('Failed to approve request.');
}

async function handleDecline(item) {
  if (!confirm(`Decline ${item.requestType} for ${item.employeeName}?`)) return;
  const res = await declineItem(item.id);
  if (res.success) toast.warning(`Declined for ${item.employeeName}.`);
  else toast.error('Failed to decline request.');
}
</script>
