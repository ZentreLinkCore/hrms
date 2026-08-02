<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <!-- Header Area -->
    <header class="mb-5">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <!-- Breadcrumb navigation -->
          <nav aria-label="Breadcrumb" class="mb-2">
            <ol class="flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
              <li>
                <span class="text-cyan-600 dark:text-cyan-400">Payroll</span>
              </li>
              <li>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </li>
              <li class="text-slate-800 dark:text-slate-200">Dashboard</li>
            </ol>
          </nav>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Payroll Operations Dashboard
          </h1>
          <p class="mt-1 text-xs md:text-sm text-slate-500 dark:text-slate-400">
            Monitor active processing cycles, checkpoint progress, payroll exceptions & statutory deadlines.
          </p>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline font-mono">
            Last Sync: {{ lastUpdatedLabel }}
          </span>
          <button
            type="button"
            class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80 hover:border-cyan-300 dark:hover:border-cyan-700 transition-all duration-200 shadow-xs disabled:opacity-50"
            :disabled="isRefreshing || isLoading"
            aria-label="Refresh dashboard metrics"
            @click="handleRefresh"
          >
            <svg class="w-4 h-4 text-cyan-600 dark:text-cyan-400" :class="{ 'animate-spin': isRefreshing || isLoading }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>{{ isRefreshing ? 'Syncing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Skeleton Loading State (Displayed while fetching data) -->
    <DashboardSkeleton v-if="isLoading" />

    <!-- Loaded Dashboard Content -->
    <template v-else>
      <!-- Welcome Banner Section -->
      <section aria-label="Welcome Overview" class="mb-5">
        <WelcomeBanner
          portal="payroll"
          :user="user"
          :default-badges="payrollBadges"
          :stat="payrollStat"
        />
      </section>

      <!-- Compliance & Urgent Warning Banners -->
      <ComplianceAlertsBanner :metrics="metrics" />

      <!-- Checkpoint Resume Card (If active processing exists) -->
      <ProcessingStatusCard :checkpoint="checkpoint" @resume="handleResumeProcessing" />

      <!-- Overview KPI Cards Section -->
      <section aria-label="Key Performance Indicators" class="mb-5">
        <OverviewCards :active-period="activePeriod" :metrics="metrics" />
      </section>

      <!-- Main Content Layout Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        <!-- Left Column (2 Cols wide on Desktop): Quick Action Hub & Analytics Charts -->
        <div class="lg:col-span-2 space-y-5">
          <section aria-label="Quick Actions & Module Grid">
            <QuickActionHub
              v-model:search-query="searchQuery"
              v-model:selected-category="selectedCategory"
              :filtered-actions="filteredQuickActions"
              :categories="categories"
            />
          </section>

          <section aria-label="Payroll Analytics">
            <PayrollAnalyticsCharts
              :cost-trends="costTrends"
              :department-distribution="departmentDistribution"
            />
          </section>
        </div>

        <!-- Right Column (1 Col wide on Desktop): Calendar & Activities Stream -->
        <div class="space-y-5">
          <section aria-label="Payroll Calendar">
            <PayrollCalendarWidget :upcoming-events="upcomingEvents" />
          </section>

          <section aria-label="Recent Activities">
            <RecentActivitiesList :activities="recentActivities" />
          </section>
        </div>
      </div>
    </template>
  </main>
</template>

<script setup lang="ts">
import { computed, inject, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import DashboardSkeleton from '../components/DashboardSkeleton.vue';
import OverviewCards from '../components/OverviewCards.vue';
import ProcessingStatusCard from '../components/ProcessingStatusCard.vue';
import ComplianceAlertsBanner from '../components/ComplianceAlertsBanner.vue';
import QuickActionHub from '../components/QuickActionHub.vue';
import PayrollAnalyticsCharts from '../components/PayrollAnalyticsCharts.vue';
import PayrollCalendarWidget from '../components/PayrollCalendarWidget.vue';
import RecentActivitiesList from '../components/RecentActivitiesList.vue';

import { usePayrollDashboard } from '../composables/useDashboard';

const user = inject('user', ref({}));
const router = useRouter();
const toast = useToast();

const {
  isLoading,
  isRefreshing,
  lastUpdated,
  searchQuery,
  selectedCategory,
  activePeriod,
  checkpoint,
  metrics,
  costTrends,
  departmentDistribution,
  upcomingEvents,
  recentActivities,
  filteredQuickActions,
  categories,
  refresh
} = usePayrollDashboard();

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: true
  })
);

const payrollBadges = computed(() => [
  { label: `${metrics.value.totalActiveEmployees?.toLocaleString() || 0} active employees`, icon: 'users' },
  { label: `Period: ${activePeriod.value?.period || 'Jul 01 - Jul 15'}`, icon: 'calendar' },
  ...(metrics.value.pendingBatchesCount > 0
    ? [{ label: `${metrics.value.pendingBatchesCount} unposted batches`, icon: 'alert', type: 'amber' }]
    : [])
]);

const payrollStat = computed(() => ({
  title: 'Payroll Completion',
  value: `${metrics.value.totalActiveEmployees ? Math.round((metrics.value.employeesProcessed / metrics.value.totalActiveEmployees) * 100) : 0}%`,
  subtitle: activePeriod.value?.statusLabel || 'In Progress',
  icon: 'check'
}));

async function handleRefresh() {
  await refresh();
  toast.success('Payroll dashboard synced.');
}

function handleResumeProcessing() {
  router.push({ name: 'payroll_regular_cycle' });
}
</script>
