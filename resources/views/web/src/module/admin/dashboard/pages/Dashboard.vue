<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Admin Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Your command center for workforce, approvals, and organization health.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-slate-350 dark:hover:border-slate-700 transition-all duration-200 disabled:opacity-50"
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
        portal="admin"
        :user="user"
        :default-badges="adminBadges"
        :stat="adminStat"
      />
    </section>

    <section aria-labelledby="kpi-heading" class="mb-6">
      <h2 id="kpi-heading" class="sr-only">Key Metrics</h2>
      <KpiCards :metrics="metrics" />
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
      <div class="xl:col-span-2 flex flex-col gap-6">
        <section aria-labelledby="chart-heading">
          <h2 id="chart-heading" class="sr-only">Workforce Analytics</h2>
          <HeadcountChart
            :chart-data="headcountChart"
            :total-employees="metrics.totalEmployees"
            :new-hires="metrics.newHires"
            :loading="isLoading"
          />
        </section>

        <section aria-labelledby="approvals-heading">
          <h2 id="approvals-heading" class="sr-only">Approval Center</h2>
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

        <section aria-labelledby="ai-heading">
          <h2 id="ai-heading" class="sr-only">AI Insights</h2>
          <AiInsights :insights="insights" :loading="isLoading" @action="handleAiAction" />
        </section>

        <section aria-labelledby="departments-heading">
          <h2 id="departments-heading" class="sr-only">Department Headcount</h2>
          <DepartmentSnapshot :departments="departments" :loading="isLoading" />
        </section>

        <section aria-labelledby="events-heading">
          <h2 id="events-heading" class="sr-only">Upcoming Events</h2>
          <UpcomingEvents :events="upcomingEvents" :loading="isLoading" />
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
import HeadcountChart from './HeadcountChart.vue';
import PendingApprovals from './PendingApprovals.vue';
import RecentActivity from './RecentActivity.vue';
import QuickActions from './QuickActions.vue';
import AiInsights from './AiInsights.vue';
import DepartmentSnapshot from './DepartmentSnapshot.vue';
import UpcomingEvents from './UpcomingEvents.vue';

import { useAdminDashboard } from '../script/useAdminDashboard';

const adminBadges = computed(() => [
  { label: `${metrics.value.totalEmployees?.toLocaleString() || 0} employees`, icon: 'users' },
  { label: `Period: ${formattedPeriod.value || 'Loading…'}`, icon: 'calendar' },
  ...(pendingApprovalCount.value > 0 ? [{ label: `${pendingApprovalCount.value} pending approval${pendingApprovalCount.value !== 1 ? 's' : ''}`, icon: 'user', type: 'amber' }] : [])
]);

const adminStat = computed(() => ({
  title: 'Attendance Rate',
  value: `${metrics.value.attendanceRate || 0}%`,
  subtitle: 'company-wide',
  icon: 'check'
}));

const user = inject('user', ref({}));
const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  formattedPeriod,
  metrics,
  headcountChart,
  departments,
  pendingApprovals,
  activities,
  upcomingEvents,
  insights,
  pendingApprovalCount,
  refresh,
  approveItem,
  declineItem
} = useAdminDashboard();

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
  if (!confirm(`Reject ${item.requestType} for ${item.employeeName}?`)) return;
  const res = await declineItem(item.id);
  if (res.success) toast.warning(`Rejected for ${item.employeeName}.`);
  else toast.error('Failed to reject request.');
}

function handleAiAction(insight) {
  toast.info(`Action: ${insight.action}`);
}
</script>
