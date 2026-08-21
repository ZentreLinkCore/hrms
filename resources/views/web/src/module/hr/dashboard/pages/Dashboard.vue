<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <!-- Header Area & Breadcrumb Navigation (AC-4) -->
    <header class="mb-5">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <!-- Breadcrumb navigation -->
          <nav aria-label="Breadcrumb" class="mb-2">
            <ol class="flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
              <li>
                <span class="text-emerald-600 dark:text-emerald-400">HR</span>
              </li>
              <li>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </li>
              <li class="text-slate-800 dark:text-slate-200">Dashboard</li>
            </ol>
          </nav>
          <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            HR Operations Dashboard
          </h1>
          <p class="mt-1 text-xs md:text-sm text-slate-500 dark:text-slate-400">
            Monitor workforce growth, pending leave applications, department capacity & organizational events.
          </p>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline font-mono">
            Last Sync: {{ lastUpdatedLabel }}
          </span>
          <button
            type="button"
            class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all duration-200 shadow-2xs disabled:opacity-50 cursor-pointer"
            :disabled="isRefreshing || isLoading"
            aria-label="Refresh dashboard metrics"
            @click="handleRefresh"
          >
            <svg
              class="w-4 h-4 text-emerald-600 dark:text-emerald-400"
              :class="{ 'animate-spin': isRefreshing || isLoading }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ isRefreshing ? 'Syncing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Skeleton Loading State (Displayed while fetching data - AC-2) -->
    <DashboardSkeleton v-if="isLoading" />

    <!-- Loaded Dashboard Content (Single Paint - AC-3) -->
    <div v-else class="space-y-6">
      <!-- Welcome Banner Section -->
      <section aria-label="Welcome Overview">
        <WelcomeBanner
          portal="hr"
          :user="user"
          :badges="hrBadges"
        />
      </section>

      <!-- HR Operational Action Alerts Banner (AC-5, AC-6) -->
      <section v-if="alerts?.hasAlerts" aria-label="Operational Alerts">
        <HrAlertsBanner :alerts="alerts" />
      </section>

      <!-- Overview KPI Cards Section (AC-14) -->
      <section aria-label="Key Performance Indicators">
        <KpiCards :metrics="metrics" />
      </section>

      <!-- Main Operational Layout Grid (AC-8, AC-9) -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left Column (2 Cols on Desktop XL): Headcount Chart, Pending Leaves, Recent Activity -->
        <div class="xl:col-span-2 space-y-6">
          <section aria-label="Headcount Analytics">
            <HeadcountChart
              :chart-data="headcountChart"
              :total-employees="metrics.totalEmployees"
              :growth-yoy="metrics.growthYoy"
              :new-hires-ytd="metrics.newHiresYtd"
              :selected-year="selectedYear"
              :available-years="availableYears"
              @change-year="handleYearChange"
            />
          </section>

          <section aria-label="Pending Leave Requests">
            <PendingLeaves
              :leaves="pendingLeaves"
              :in-flight-ids="inFlightLeaveIds"
              @approve="handleApproveLeave"
              @decline="handleDeclineLeave"
            />
          </section>

          <section aria-label="Recent Audit Activity">
            <RecentActivity :activities="activities" />
          </section>
        </div>

        <!-- Right Column (1 Col on Desktop XL): Quick Actions Launchpad, Department Snapshot, Upcoming Events -->
        <div class="space-y-6">
          <section aria-label="Quick Actions">
            <QuickActionsLaunchpad :pending-leaves="pendingLeaveCount" />
          </section>

          <section aria-label="Department Snapshot">
            <DepartmentSnapshot :departments="departments" />
          </section>

          <section aria-label="Upcoming Events">
            <UpcomingEvents :events="upcomingEvents" />
          </section>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup lang="ts">
import { computed, inject, ref } from 'vue';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import DashboardSkeleton from '../components/DashboardSkeleton.vue';
import HrAlertsBanner from '../components/HrAlertsBanner.vue';
import KpiCards from '../components/KpiCards.vue';
import HeadcountChart from '../components/HeadcountChart.vue';
import PendingLeaves from '../components/PendingLeaves.vue';
import RecentActivity from '../components/RecentActivity.vue';
import QuickActionsLaunchpad from '../components/QuickActionsLaunchpad.vue';
import DepartmentSnapshot from '../components/DepartmentSnapshot.vue';
import UpcomingEvents from '../components/UpcomingEvents.vue';

import { useHrDashboard } from '../composables/useDashboard';
import type { PendingLeave } from '../types/types.dashboard';

const user = inject('user', ref({}));
const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  formattedPeriod,
  selectedYear,
  availableYears,
  metrics,
  alerts,
  headcountChart,
  departments,
  pendingLeaves,
  activities,
  upcomingEvents,
  pendingLeaveCount,
  inFlightLeaveIds,
  setYear,
  refresh,
  approveLeave,
  declineLeave,
} = useHrDashboard();

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: true,
  })
);

const hrBadges = computed(() => [
  { label: `${metrics.value.totalEmployees?.toLocaleString() || 0} active employees`, icon: 'users' },
  { label: `Period: ${formattedPeriod.value || 'Current'}`, icon: 'calendar' },
  ...(pendingLeaveCount.value > 0
    ? [
        {
          label: `${pendingLeaveCount.value} pending leave request${pendingLeaveCount.value !== 1 ? 's' : ''}`,
          icon: 'alert',
          type: 'amber' as const,
        },
      ]
    : []),
]);

const hrStat = computed(() => ({
  title: 'Active Position Slots',
  value: String(metrics.value.activePositionSlots || 0),
  subtitle: 'defined in org structure',
  icon: 'briefcase',
}));

async function handleYearChange(year: number) {
  await setYear(year);
  toast.info(`Workforce analytics filtered to Year ${year}.`);
}

async function handleRefresh() {
  await refresh();
  toast.success('Dashboard data refreshed.');
}

async function handleApproveLeave(item: PendingLeave) {
  if (!confirm(`Approve leave application for ${item.employeeName}?`)) return;
  const res = await approveLeave(item.id);
  if (res.success) {
    toast.success(`Leave approved for ${item.employeeName}.`);
  } else {
    toast.error(res.message || 'Failed to approve leave application.');
  }
}

async function handleDeclineLeave(item: PendingLeave) {
  if (!confirm(`Decline leave application for ${item.employeeName}?`)) return;
  const res = await declineLeave(item.id);
  if (res.success) {
    toast.warning(`Leave declined for ${item.employeeName}.`);
  } else {
    toast.error(res.message || 'Failed to decline leave application.');
  }
}
</script>
