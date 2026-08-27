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
                <span class="text-red-600 dark:text-red-400">Manager</span>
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
            Manager Operations Dashboard
          </h1>
          <p class="mt-1 text-xs md:text-sm text-slate-500 dark:text-slate-400">
            Review team filings, monitor daily attendance, assess compliance metrics & company broadcasts.
          </p>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline font-mono">
            Last Sync: {{ lastUpdatedLabel }}
          </span>
          <button
            type="button"
            class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/80 hover:border-red-300 dark:hover:border-red-700 transition-all duration-200 shadow-2xs disabled:opacity-50 cursor-pointer"
            :disabled="isRefreshing || isLoading"
            aria-label="Refresh dashboard metrics"
            @click="handleRefresh"
          >
            <svg
              class="w-4 h-4 text-red-600 dark:text-red-400"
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

    <!-- Error Retry State (AC-20) -->
    <div
      v-if="summaryError && !isLoading"
      class="mb-6 bg-rose-50/90 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/70 rounded-2xl p-5 text-rose-800 dark:text-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs"
    >
      <div class="flex items-center gap-3">
        <div class="p-2 bg-rose-100 dark:bg-rose-900/60 text-rose-600 dark:text-rose-300 rounded-xl shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <div>
          <h4 class="text-xs font-bold uppercase tracking-wider">Failed to Load Dashboard Data</h4>
          <p class="text-xs text-rose-700 dark:text-rose-300/90 mt-0.5">{{ summaryError }}</p>
        </div>
      </div>
      <button
        @click="initialize"
        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition-all shadow-xs shrink-0 self-start sm:self-auto cursor-pointer"
      >
        Retry Sync
      </button>
    </div>

    <!-- Cutoff Period Notice (AC-13) -->
    <div
      v-if="!period && !isLoading && !summaryError"
      class="mb-6 bg-amber-50/90 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/70 rounded-2xl p-4.5 text-amber-800 dark:text-amber-200 flex items-center gap-3 shadow-xs"
    >
      <div class="p-2 bg-amber-100 dark:bg-amber-900/60 text-amber-600 dark:text-amber-300 rounded-xl shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider">No Active Payroll Cutoff Period</h4>
        <p class="text-xs text-amber-700 dark:text-amber-300/90 mt-0.5">
          Metrics reflect current calendar month. Cutoff-bound filing statistics will update once HR opens a new payroll period.
        </p>
      </div>
    </div>

    <!-- Skeleton Loading State (Displayed while fetching data) -->
    <DashboardSkeleton v-if="isLoading" />

    <!-- Loaded Dashboard Content (Single Paint) -->
    <div v-else class="space-y-6">
      <!-- Welcome Banner Section -->
      <section aria-label="Welcome Overview">
        <WelcomeBanner
          portal="manager"
          :user="user"
          :badges="managerBadges"
        />
      </section>

      <!-- Operational Action Alerts Banner -->
      <section v-if="alerts && alerts.length > 0" aria-label="Operational Alerts">
        <ComplianceAlertsBanner
          :alerts="alerts"
          :loading="isAnalyticsLoading"
        />
      </section>

      <!-- Overview KPI Cards Section -->
      <section aria-label="Key Performance Indicators">
        <KpiCards
          :pending-count="pendingActionCount"
          :approved-count="approvedCount"
          :declined-count="declinedCount"
          :team-present="attendanceStats.present"
          :team-size="teamSize"
        />
      </section>

      <!-- Main Operational Layout Grid -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left Column (2 Cols on Desktop XL): Approval Summary, Pending Approvals, Analytics Trends, Announcements -->
        <div class="xl:col-span-2 space-y-6">
          <!-- Cutoff Approval Summary Chart -->
          <section aria-label="Approval Summary">
            <ApprovalSummaryChart
              :pending="approvalStats.pending"
              :approved="approvalStats.approved"
              :declined="approvalStats.declined"
              :loading="isLoading"
            />
          </section>

          <!-- Pending Approvals Action Table -->
          <section aria-label="Pending Approvals">
            <PendingApprovals
              :approvals="pendingApprovals"
              :loading="isLoading"
              :is-submitting="isSubmitting"
              @approve="handleApprove"
              @decline="handleDecline"
              @view-details="openDetailsModal"
            />
          </section>

          <!-- Deferred Analytics Monthly Trends & Capacity Breakdown -->
          <section aria-label="Team Attendance Analytics">
            <TeamTrendCard
              :loading="isAnalyticsLoading"
              :error="analyticsError"
              :monthly-trends="analytics?.monthly_trends"
              :department-stats="analytics?.department_stats"
              :attendance-rate="analytics?.attendance_rate"
              :resolution-rate="analytics?.resolution_rate"
              @retry="fetchAnalytics"
            />
          </section>

          <!-- Company Announcements Feed -->
          <section aria-label="Company Announcements">
            <AnnouncementsFeed
              :announcements="announcements"
              :loading="isLoading"
              @select-announcement="openAnnouncementModal"
            />
          </section>
        </div>

        <!-- Right Column (1 Col on Desktop XL): Quick Actions Launchpad, Attendance Snapshot, Watchlist, Holidays -->
        <div class="space-y-6">
          <!-- Quick Actions Launchpad -->
          <section aria-label="Quick Actions">
            <QuickActions
              :pending-count="pendingActionCount"
              :holidays="holidays"
            />
          </section>

          <!-- Real-Time Team Attendance Breakdown -->
          <section aria-label="Team Attendance Snapshot">
            <TeamAttendanceSnapshot
              :stats="attendanceStats"
              :loading="isLoading"
            />
          </section>

          <!-- Attendance Compliance Watchlist -->
          <section aria-label="Attendance Compliance Watchlist">
            <TopViolatorsList
              :violators="analytics?.top_violators"
              :loading="isAnalyticsLoading"
            />
          </section>

          <!-- Upcoming Statutory & Company Holidays -->
          <section aria-label="Upcoming Holidays">
            <UpcomingHolidays
              :holidays="holidays"
              :loading="isLoading"
            />
          </section>
        </div>
      </div>
    </div>

    <!-- Filing Details Global Modal -->
    <Modal :show="showDetailsModal" @update:show="showDetailsModal = $event" dialogClass="max-w-lg">
      <div v-if="selectedApproval" class="p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
          <div>
            <span class="text-[10px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wider">{{ selectedApproval.type }} Filing</span>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ selectedApproval.name }}</h3>
          </div>
          <button @click="showDetailsModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>

        <div class="space-y-3 text-xs">
          <div class="grid grid-cols-2 gap-3 p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-700/60">
            <div>
              <p class="text-slate-400">Document No.</p>
              <p class="font-mono font-bold text-slate-700 dark:text-slate-200">{{ selectedApproval.docnumber || '—' }}</p>
            </div>
            <div>
              <p class="text-slate-400">Filing Date</p>
              <p class="font-bold text-slate-700 dark:text-slate-200">{{ selectedApproval.date }}</p>
            </div>
          </div>

          <div>
            <p class="text-slate-400 mb-1 font-semibold">Details / Reason</p>
            <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl text-slate-700 dark:text-slate-200 leading-relaxed border border-slate-100 dark:border-slate-700/60" v-html="selectedApproval.content" />
          </div>

          <div v-if="selectedApproval.pending !== 1" class="p-3 bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-200 rounded-xl border border-amber-200/60 dark:border-amber-800/60">
            <p class="font-bold">Approval Status:</p>
            <p class="mt-0.5">{{ selectedApproval.message || 'Waiting on prior approval level' }}</p>
          </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
          <button
            @click="showDetailsModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors"
          >
            Close
          </button>
          <template v-if="selectedApproval.pending === 1">
            <button
              :disabled="isSubmitting"
              @click="handleApproveFromModal"
              class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition-colors"
            >
              Approve Filing
            </button>
          </template>
        </div>
      </div>
    </Modal>

    <!-- Announcement Detail Global Modal (AC-15) -->
    <Modal :show="showAnnouncementModal" @update:show="showAnnouncementModal = $event" dialogClass="max-w-lg">
      <div v-if="selectedAnnouncement" class="p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
          <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-red-100 dark:bg-red-950/80 text-red-700 dark:text-red-300">
              {{ selectedAnnouncement.importance }}
            </span>
            <span class="text-xs text-slate-400 font-mono">{{ selectedAnnouncement.published_at }}</span>
          </div>
          <button @click="showAnnouncementModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>

        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug">{{ selectedAnnouncement.title }}</h3>
          <p class="text-xs text-slate-400 mt-1">Published by {{ selectedAnnouncement.author?.name || 'HR Management' }}</p>
        </div>

        <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl text-xs text-slate-700 dark:text-slate-200 leading-relaxed max-h-60 overflow-y-auto border border-slate-100 dark:border-slate-700/60" v-html="selectedAnnouncement.content" />

        <div class="flex items-center justify-end pt-3 border-t border-slate-100 dark:border-slate-800">
          <button
            @click="showAnnouncementModal = false"
            class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-xs transition-colors"
          >
            Got It
          </button>
        </div>
      </div>
    </Modal>
  </main>
</template>

<script setup lang="ts">
import { ref, computed, inject, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import { confirmAlert } from '@/src/utils/confirmAlert';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import Modal from '@/src/components/Modal.vue';
import DashboardSkeleton from '../components/DashboardSkeleton.vue';
import ComplianceAlertsBanner from '../components/ComplianceAlertsBanner.vue';
import KpiCards from '../components/KpiCards.vue';
import ApprovalSummaryChart from '../components/ApprovalSummaryChart.vue';
import PendingApprovals from '../components/PendingApprovals.vue';
import TeamTrendCard from '../components/TeamTrendCard.vue';
import AnnouncementsFeed from '../components/AnnouncementsFeed.vue';
import QuickActions from '../components/QuickActions.vue';
import TeamAttendanceSnapshot from '../components/TeamAttendanceSnapshot.vue';
import TopViolatorsList from '../components/TopViolatorsList.vue';
import UpcomingHolidays from '../components/UpcomingHolidays.vue';

import { useManagerDashboard } from '../composables/useManagerDashboard';
import type { PendingApproval, Announcement } from '../types/types.dashboard';

const user = inject('user', ref({}));
const toast = useToast();

const {
  isLoading,
  isRefreshing,
  isAnalyticsLoading,
  isSubmitting,
  summaryError,
  analyticsError,
  lastUpdated,
  period,
  teamSize,
  pendingActionCount,
  approvedCount,
  declinedCount,
  approvalStats,
  attendanceStats,
  pendingApprovals,
  holidays,
  announcements,
  analytics,
  alerts,
  formattedPeriod,
  nextHoliday,
  initialize,
  refresh,
  fetchAnalytics,
  submitApproval,
  markAnnouncementRead,
} = useManagerDashboard();



const lastUpdatedLabel = computed(() => {
  if (!lastUpdated.value) return 'Just now';
  const d = new Date(lastUpdated.value);
  if (isNaN(d.getTime())) {
    return String(lastUpdated.value);
  }
  return d.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: true,
  });
});

const managerBadges = computed(() => [
  { label: `Team: ${teamSize.value} members`, icon: 'users' },
  { label: `Cutoff: ${formattedPeriod.value || 'Current Month'}`, icon: 'calendar' },
  ...(pendingActionCount.value > 0
    ? [
        {
          label: `${pendingActionCount.value} awaiting action`,
          icon: 'alert',
          type: 'amber' as const,
        },
      ]
    : []),
  ...(nextHoliday.value
    ? [
        {
          label: `Next Holiday: ${nextHoliday.value.name} (${nextHoliday.value.days_away === 0 ? 'Today' : `${nextHoliday.value.days_away}d`})`,
          icon: 'calendar',
          type: 'blue' as const,
        },
      ]
    : []),
]);

async function handleRefresh() {
  await refresh();
  toast.success('Dashboard synchronized successfully.');
}

async function handleApprove(item: PendingApproval) {
  const confirmed = await confirmAlert({
    type: 'success',
    title: 'Approve Application',
    message: `Are you sure you want to approve the <strong>${item.type}</strong> application for <strong>${item.name}</strong>?`,
    confirmText: 'Approve',
    cancelText: 'Cancel',
  });
  if (!confirmed) return;

  const res = await submitApproval([{ id: item.id, alias: item.alias }], 1);
  if (res.success) {
    toast.success(`${item.type} application approved for ${item.name}.`);
  } else {
    toast.error(res.message || 'Failed to approve application.');
  }
}

async function handleDecline(item: PendingApproval, reason: string) {
  const res = await submitApproval([{ id: item.id, alias: item.alias }], 2, reason);
  if (res.success) {
    toast.warning(`${item.type} application declined for ${item.name}.`);
  } else {
    toast.error(res.message || 'Failed to decline application.');
  }
}

// Modal State
const showDetailsModal = ref(false);
const selectedApproval = ref<PendingApproval | null>(null);

const openDetailsModal = (approval: PendingApproval) => {
  selectedApproval.value = approval;
  showDetailsModal.value = true;
};

const handleApproveFromModal = async () => {
  if (selectedApproval.value) {
    const item = selectedApproval.value;
    showDetailsModal.value = false;
    await handleApprove(item);
  }
};

const showAnnouncementModal = ref(false);
const selectedAnnouncement = ref<Announcement | null>(null);

const openAnnouncementModal = async (announcement: Announcement) => {
  selectedAnnouncement.value = announcement;
  showAnnouncementModal.value = true;
  if (!announcement.read) {
    await markAnnouncementRead(announcement.id);
  }
};
</script>
