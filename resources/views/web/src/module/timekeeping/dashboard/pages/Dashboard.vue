<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 max-w-7xl mx-auto w-full">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="mb-3">
      <ol class="flex items-center space-x-2 text-xs text-slate-500 dark:text-slate-400">
        <li>
          <span class="font-semibold text-slate-700 dark:text-slate-300">Timekeeping</span>
        </li>
        <li>
          <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </li>
        <li>
          <span class="font-bold text-blue-600 dark:text-blue-400" aria-current="page">Dashboard</span>
        </li>
      </ol>
    </nav>

    <!-- Header Banner & Refresh Controls -->
    <header class="mb-5">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            Timekeeping Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Real-time shift matching, cutoff processing, and pending adjustment roll-ups.
          </p>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 disabled:opacity-50 shadow-sm"
            :disabled="isRefreshing || isLoading" aria-label="Refresh dashboard data" @click="handleRefresh">
            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" :class="{ 'animate-spin': isRefreshing }" fill="none" stroke="currentColor"
              viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ isRefreshing ? 'Refreshing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>

      <!-- Fallback Date Notice Banner (Rule 5 / Spec §2.5) -->
      <div v-if="asOf?.isFallback" class="mt-3 p-3 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800/60 flex items-center gap-2.5 text-xs text-amber-800 dark:text-amber-300">
        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span>
          <strong>Notice:</strong> Showing data for <strong>{{ asOf.date }}</strong> (latest available attendance log sheet).
        </span>
      </div>
    </header>

    <!-- Initial Loading State -->
    <DashboardSkeleton v-if="isLoading && !summary" />

    <!-- Loaded Dashboard Content -->
    <div v-else class="space-y-6">
      <!-- Welcome Banner -->
      <section aria-labelledby="welcome-heading">
        <h2 id="welcome-heading" class="sr-only">Welcome</h2>
        <WelcomeBanner
          portal="timekeeping"
          :default-badges="timekeepingBadges"
          :stat="timekeepingStat"
        />
      </section>

      <!-- Cutoff Status Processing Card -->
      <section aria-labelledby="cutoff-heading">
        <h2 id="cutoff-heading" class="sr-only">Cutoff Status</h2>
        <CutoffStatusCard :period="period" :closing="closing" />
      </section>

      <!-- KPI Attendance Cards -->
      <section aria-labelledby="kpi-heading">
        <h2 id="kpi-heading" class="sr-only">Key Attendance Metrics</h2>
        <KpiCards :attendance="attendance" />
      </section>

      <!-- 3-Column Main Operational Layout -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Main Left Column (2 Cols on XL) -->
        <div class="xl:col-span-2 space-y-6">
          <section aria-labelledby="chart-heading">
            <h2 id="chart-heading" class="sr-only">Operations Summary</h2>
            <OperationsSummaryChart :queue-counts="queueCounts" />
          </section>

          <section aria-labelledby="schedule-heading">
            <h2 id="schedule-heading" class="sr-only">Weekly Roster & Shift Schedule</h2>
            <ShiftSchedule :roster="roster" />
          </section>

          <section aria-labelledby="queue-heading">
            <h2 id="queue-heading" class="sr-only">Pending Approval Queue</h2>
            <ApprovalQueue
              :items="filteredApprovalQueue"
              v-model:category-filter="queueCategoryFilter"
              v-model:search-query="queueSearchQuery"
            />
          </section>

          <section aria-labelledby="activity-heading">
            <h2 id="activity-heading" class="sr-only">Recent Audit Activity</h2>
            <RecentActivity :activities="activity" />
          </section>
        </div>

        <!-- Sidebar Right Column (1 Col on XL) -->
        <div class="space-y-6">
          <section aria-labelledby="quick-actions-heading">
            <h2 id="quick-actions-heading" class="sr-only">Quick Actions</h2>
            <QuickActions :pending-total="pendingTotal" :alert-count="alerts?.unresolvedExceptions ?? 0" />
          </section>

          <section aria-labelledby="clocked-in-heading">
            <h2 id="clocked-in-heading" class="sr-only">Clocked In Employees</h2>
            <ClockedInPanel :employees="clockedIn" />
          </section>

          <section aria-labelledby="alerts-heading">
            <h2 id="alerts-heading" class="sr-only">Urgent Resolution Alerts</h2>
            <UrgentAlerts :alerts="alerts" />
          </section>

          <section aria-labelledby="holidays-heading">
            <h2 id="holidays-heading" class="sr-only">Upcoming Holidays</h2>
            <UpcomingHolidays :holidays="holidays" />
          </section>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import DashboardSkeleton from '../components/DashboardSkeleton.vue';
import CutoffStatusCard from '../components/CutoffStatusCard.vue';
import KpiCards from '../components/KpiCards.vue';
import OperationsSummaryChart from '../components/OperationsSummaryChart.vue';
import ShiftSchedule from '../components/ShiftSchedule.vue';
import ApprovalQueue from '../components/ApprovalQueue.vue';
import ClockedInPanel from '../components/ClockedInPanel.vue';
import UrgentAlerts from '../components/UrgentAlerts.vue';
import UpcomingHolidays from '../components/UpcomingHolidays.vue';
import RecentActivity from '../components/RecentActivity.vue';
import QuickActions from '../components/QuickActions.vue';

import { useDashboard } from '../composables/useDashboard';

const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  summary,
  period,
  asOf,
  closing,
  attendance,
  queueCounts,
  filteredApprovalQueue,
  pendingTotal,
  clockedIn,
  alerts,
  roster,
  holidays,
  activity,
  formattedPeriodLabel,
  queueCategoryFilter,
  queueSearchQuery,
  refresh
} = useDashboard();

const timekeepingBadges = computed(() => [
  { label: 'Live Operation', icon: 'live' },
  { label: `Cutoff: ${formattedPeriodLabel.value}`, icon: 'calendar' },
  ...(pendingTotal.value > 0
    ? [{ label: `${pendingTotal.value} pending in queue`, icon: 'calendar', type: 'amber' as const }]
    : [])
]);

const timekeepingStat = computed(() => ({
  title: 'Clocked In Today',
  value: String(attendance.value?.present ?? clockedIn.value.length ?? 0),
  subtitle: 'active on floor',
  icon: 'users'
}));

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  })
);

async function handleRefresh() {
  await refresh();
  toast.success('Dashboard summary refreshed.');
}
</script>
