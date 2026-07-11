<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <!-- Page header -->
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Manager Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Monitor team attendance, pending approvals, and company updates in one place.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-red-200 dark:hover:border-red-800 transition-all duration-200 disabled:opacity-50"
            :disabled="isRefreshing"
            aria-label="Refresh dashboard data"
            @click="handleRefresh"
          >
            <svg
              class="w-4 h-4"
              :class="{ 'animate-spin': isRefreshing }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
              />
            </svg>
            <span>{{ isRefreshing ? 'Refreshing…' : 'Refresh' }}</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Welcome Banner -->
    <section aria-labelledby="welcome-heading" class="mb-6">
      <h2 id="welcome-heading" class="sr-only">Welcome</h2>
      <WelcomeBanner
        portal="manager"
        :user="user"
        :default-badges="managerBadges"
        :holiday="nextHoliday"
      />
    </section>

    <!-- KPI Cards -->
    <section aria-labelledby="kpi-heading" class="mb-6">
      <h2 id="kpi-heading" class="sr-only">Key Metrics</h2>
      <KpiCards
        :pending-count="approvalStats.pending"
        :approved-count="approvalStats.approved"
        :declined-count="approvalStats.declined"
        :team-present="attendanceStats.present"
        :team-size="teamSize"
      />
    </section>

    <!-- Main grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
      <!-- Left column (2/3) -->
      <div class="xl:col-span-2 flex flex-col gap-6">
        <section aria-labelledby="chart-heading">
          <h2 id="chart-heading" class="sr-only">Approval Summary</h2>
          <ApprovalSummaryChart
            :pending="approvalStats.pending"
            :approved="approvalStats.approved"
            :declined="approvalStats.declined"
            :loading="isLoading"
          />
        </section>

        <section aria-labelledby="approvals-heading">
          <h2 id="approvals-heading" class="sr-only">Pending Approvals</h2>
          <PendingApprovals
            :approvals="pendingApprovals"
            :loading="isLoadingApprovals"
            @view-details="viewApprovalDetails"
            @approve="handleApprove"
            @decline="handleDecline"
          />
        </section>

        <section aria-labelledby="announcements-heading">
          <h2 id="announcements-heading" class="sr-only">Announcements</h2>
          <AnnouncementsFeed
            :announcements="announcements"
            :loading="isLoadingAnnouncements"
            @select-announcement="viewAnnouncement"
          />
        </section>
      </div>

      <!-- Right sidebar (1/3) -->
      <div class="flex flex-col gap-6">
        <section aria-labelledby="quick-actions-heading">
          <h2 id="quick-actions-heading" class="sr-only">Quick Actions</h2>
          <QuickActions
            :pending-count="approvalStats.pending"
            :holidays="holidays"
          />
        </section>

        <section aria-labelledby="attendance-heading">
          <h2 id="attendance-heading" class="sr-only">Team Attendance</h2>
          <TeamAttendanceSnapshot
            :stats="attendanceStats"
            :loading="isLoading"
          />
        </section>

        <section aria-labelledby="holidays-heading">
          <h2 id="holidays-heading" class="sr-only">Upcoming Holidays</h2>
          <UpcomingHolidays
            :holidays="holidays"
            :loading="isLoading"
          />
        </section>
      </div>
    </div>

    <!-- Approval Details Modal -->
    <Modal :show="showApprovalModal" @update:show="showApprovalModal = $event" dialog-class="max-w-lg">
      <div v-if="selectedApproval">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">
              {{ selectedApproval.str_type }} — {{ selectedApproval.employee_name }}
            </h3>
          </div>
          <button
            @click="showApprovalModal = false"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
          >
            <i class="mdi mdi-close text-2xl"></i>
          </button>
        </div>

        <div class="px-6 py-6 space-y-4 text-xs">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Reference</p>
              <p class="text-slate-900 dark:text-white font-bold mt-1">#{{ selectedApproval.id }}</p>
            </div>
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Employee ID</p>
              <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ selectedApproval.empid }}</p>
            </div>
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Filed</p>
              <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ selectedApproval.date }}</p>
            </div>
            <div v-if="selectedApproval.sub_text">
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Duration</p>
              <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ selectedApproval.sub_text }}</p>
            </div>
          </div>

          <div class="border-t border-slate-100 dark:border-slate-800 pt-4">
            <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Reason / Remarks</p>
            <p class="text-slate-700 dark:text-slate-300 font-medium mt-1.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 leading-relaxed italic">
              "{{ selectedApproval.reason || 'No remarks provided.' }}"
            </p>
          </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/20">
          <button
            @click="showApprovalModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
          >
            Close
          </button>
          <button
            v-if="selectedApproval.status === 0"
            @click="handleDecline(selectedApproval)"
            class="px-4 py-2 text-xs font-bold text-rose-600 border border-rose-200 dark:border-rose-800 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-xl transition-colors"
          >
            Decline
          </button>
          <button
            v-if="selectedApproval.status === 0"
            @click="handleApprove(selectedApproval)"
            class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors shadow-sm"
          >
            Approve
          </button>
        </div>
      </div>
    </Modal>

    <!-- Announcement Details Modal -->
    <Modal :show="showAnnouncementModal" @update:show="showAnnouncementModal = $event" dialog-class="max-w-2xl">
      <div v-if="selectedAnnouncement">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400">
              {{ selectedAnnouncement.category }}
            </span>
            <span class="text-xs text-slate-400 font-semibold">Published on {{ selectedAnnouncement.published_at }}</span>
          </div>
          <button
            @click="showAnnouncementModal = false"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
          >
            <i class="mdi mdi-close text-2xl"></i>
          </button>
        </div>

        <div class="px-6 py-6 space-y-6">
          <div>
            <h3 class="text-lg md:text-xl font-bold text-slate-900 dark:text-white leading-snug">
              {{ selectedAnnouncement.title }}
            </h3>
            <div class="flex items-center gap-2 mt-3 text-xs text-slate-500 dark:text-slate-400">
              <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 flex items-center justify-center shrink-0">
                <i class="mdi mdi-account text-xs"></i>
              </div>
              <div>
                <span class="font-bold text-slate-800 dark:text-slate-200">{{ selectedAnnouncement.author?.name }}</span>
                <span class="mx-1.5 text-slate-400">&middot;</span>
                <span class="font-medium text-slate-400">{{ selectedAnnouncement.author?.role }}</span>
              </div>
            </div>
          </div>

          <div
            class="prose prose-slate dark:prose-invert max-w-none text-xs leading-relaxed text-slate-600 dark:text-slate-300 border-t border-b border-slate-100 dark:border-slate-800 py-5 my-2"
            v-html="selectedAnnouncement.content"
          />
        </div>

        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/20">
          <button
            @click="showAnnouncementModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
          >
            Close
          </button>
        </div>
      </div>
    </Modal>
  </main>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue';
import { useToast } from 'vue-toastification';

import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import KpiCards from './KpiCards.vue';
import ApprovalSummaryChart from './ApprovalSummaryChart.vue';
import PendingApprovals from './PendingApprovals.vue';
import AnnouncementsFeed from './AnnouncementsFeed.vue';
import QuickActions from './QuickActions.vue';

const managerBadges = computed(() => [
  { label: `Team: ${teamSize.value} member${teamSize.value !== 1 ? 's' : ''}`, icon: 'users' },
  { label: `Cutoff: ${formattedPeriod.value || 'Loading…'}`, icon: 'calendar' },
  ...(approvalStats.value.pending > 0 ? [{ label: `${approvalStats.value.pending} awaiting approval`, icon: 'calendar', type: 'amber' }] : [])
]);
import TeamAttendanceSnapshot from './TeamAttendanceSnapshot.vue';
import UpcomingHolidays from './UpcomingHolidays.vue';

import Modal from '@/src/components/Modal.vue';

import { useManagerDashboard } from '../composables/useManagerDashboard';
import { useDashboardApi } from '../api/dashboard.api';

const user = inject('user', ref({}));
const toast = useToast();
const api = useDashboardApi();

const isRefreshing = ref(false);
const lastUpdated = ref(new Date());

const {
  isLoading,
  isLoadingApprovals,
  isLoadingAnnouncements,
  pendingApprovals,
  holidays,
  announcements,
  formattedPeriod,
  teamSize,
  approvalStats,
  attendanceStats,
  nextHoliday,
  initialize,
  refresh,
  fetchPendingApprovals,
  markAnnouncementRead
} = useManagerDashboard();

const showApprovalModal = ref(false);
const selectedApproval = ref(null);

const showAnnouncementModal = ref(false);
const selectedAnnouncement = ref(null);

const lastUpdatedLabel = computed(() =>
  lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  })
);

const viewApprovalDetails = (approval) => {
  selectedApproval.value = approval;
  showApprovalModal.value = true;
};

const handleApprove = async (approval) => {
  if (!approval) return;
  if (!confirm(`Approve ${approval.str_type} for ${approval.employee_name}?`)) return;

  try {
    await api.approveRequest(approval.id, approval.type);
    toast.success('Request approved successfully.');
    showApprovalModal.value = false;
    await fetchPendingApprovals();
  } catch (error) {
    toast.error(error.response?.data?.message || 'Failed to approve request.');
  }
};

const handleDecline = async (approval) => {
  if (!approval) return;
  const remarks = prompt('Reason for declining (optional):');
  if (remarks === null) return;

  try {
    await api.declineRequest(approval.id, approval.type, remarks);
    toast.success('Request declined.');
    showApprovalModal.value = false;
    await fetchPendingApprovals();
  } catch (error) {
    toast.error(error.response?.data?.message || 'Failed to decline request.');
  }
};

const viewAnnouncement = async (announcement) => {
  selectedAnnouncement.value = announcement;
  showAnnouncementModal.value = true;

  if (!announcement.read) {
    await markAnnouncementRead(announcement.id);
  }
};

const handleRefresh = async () => {
  isRefreshing.value = true;
  try {
    await refresh();
    lastUpdated.value = new Date();
    toast.success('Dashboard data refreshed.');
  } catch {
    toast.error('Failed to refresh data.');
  } finally {
    isRefreshing.value = false;
  }
};

onMounted(async () => {
  await initialize();
  lastUpdated.value = new Date();
});
</script>
