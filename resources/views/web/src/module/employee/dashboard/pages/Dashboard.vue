<template>
  <!-- Mobile View -->
  <DashboardMobile v-if="isMobile" />

  <!-- Desktop View -->
  <main
    v-else
    class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40"
  >
    <!-- Page header -->
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            My Dashboard
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Track your applications, leave credits, and company updates in one place.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs text-slate-400 dark:text-slate-500 hidden sm:inline">
            Last updated: {{ lastUpdatedLabel }}
          </span>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-[#E2A35A]/50 dark:hover:border-[#CB793A]/60 transition-all duration-200 disabled:opacity-50"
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
        portal="employee"
        :user="user"
        :default-badges="employeeBadges"
        :holiday="nextHoliday"
      />
    </section>

    <!-- KPI Cards -->
    <section aria-labelledby="kpi-heading" class="mb-6">
      <h2 id="kpi-heading" class="sr-only">Key Metrics</h2>
      <KpiCards
        :pending-count="totalStats.pending"
        :approved-count="totalStats.approved"
        :declined-count="totalStats.declined"
        :active-loan-balance="loansMetrics.activeBalance"
        :monthly-deduction="loansMetrics.nextDeductionAmount"
      />
    </section>

    <!-- Main grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
      <!-- Left column (2/3) -->
      <div class="xl:col-span-2 flex flex-col gap-6">
        <!-- Application analytics chart -->
        <section aria-labelledby="chart-heading">
          <h2 id="chart-heading" class="sr-only">Application Summary</h2>
          <ApplicationSummaryChart
            :pending="totalStats.pending"
            :approved="totalStats.approved"
            :declined="totalStats.declined"
            :loading="isLoadingTimekeeping"
          />
        </section>

        <!-- Recent Applications -->
        <section aria-labelledby="applications-heading">
          <h2 id="applications-heading" class="sr-only">Recent Applications</h2>
          <RecentApplications
            :applications="recentApplications"
            :loading="isLoadingTimekeeping"
            @view-details="viewAppDetails"
          />
        </section>

        <!-- Announcements -->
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
            :pending-count="totalStats.pending"
            :holidays="scheduleData.holidays"
          />
        </section>

        <section aria-labelledby="leave-credits-heading">
          <h2 id="leave-credits-heading" class="sr-only">Leave Credits</h2>
          <LeaveCredits
            :credits="scheduleData.leaveCredits?.data"
            :loading="isLoadingTimekeeping"
          />
        </section>

        <section aria-labelledby="holidays-heading">
          <h2 id="holidays-heading" class="sr-only">Upcoming Holidays</h2>
          <UpcomingHolidays
            :holidays="scheduleData.holidays"
            :loading="isLoadingTimekeeping"
          />
        </section>
      </div>
    </div>

    <!-- Application Details Modal -->
    <Modal :show="showAppModal" @update:show="showAppModal = $event" dialog-class="max-w-lg">
      <div v-if="selectedApp">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full" :class="getStatusDotClass(selectedApp.status)"></span>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">
              {{ selectedApp.str_type }} Details
            </h3>
          </div>
          <button
            @click="showAppModal = false"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800"
          >
            <i class="mdi mdi-close text-2xl"></i>
          </button>
        </div>

        <div class="px-6 py-6 space-y-5">
          <div v-if="isLoadingAppDetails" class="space-y-4 py-8 flex flex-col items-center justify-center">
            <LoadingState :loading="true" />
            <span class="text-xs text-slate-400 font-semibold">Retrieving request details…</span>
          </div>

          <div v-else class="grid grid-cols-2 gap-4 text-xs">
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Reference Number</p>
              <p class="text-slate-900 dark:text-white font-bold mt-1">#{{ appDetails.id }}</p>
            </div>
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Document Number</p>
              <p class="text-slate-900 dark:text-white font-bold mt-1">{{ appDetails.docnumber || '---' }}</p>
            </div>
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Filed / Applied</p>
              <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.date }}</p>
            </div>
            <div>
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Status</p>
              <p class="mt-1">
                <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider', getStatusClass(appDetails.status)]">
                  {{ getStatusText(appDetails.status) }}
                </span>
              </p>
            </div>

            <div class="col-span-2 border-t border-slate-100 dark:border-slate-800 pt-4 mt-2">
              <h5 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-[10px] uppercase tracking-wider">Request Information</h5>
              <div class="grid grid-cols-2 gap-4 bg-slate-50/50 dark:bg-slate-900/20 p-3 rounded-xl border border-slate-100 dark:border-slate-800/80">
                <template v-if="selectedApp.type === 'cs'">
                  <div>
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Original Shift</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.old_shift || '---' }}</p>
                  </div>
                  <div>
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Requested Shift</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1 text-teal-600 dark:text-teal-400">{{ appDetails.new_shift || '---' }}</p>
                  </div>
                </template>
                <template v-else>
                  <div v-if="appDetails.stime || appDetails.timein">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Start Time</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.stime || appDetails.timein }}</p>
                  </div>
                  <div v-if="appDetails.etime || appDetails.timeout">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">End Time</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.etime || appDetails.timeout }}</p>
                  </div>
                  <div v-if="appDetails.hrs || appDetails.planhrs">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Hours Claimed</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.hrs || appDetails.planhrs }} hrs</p>
                  </div>
                  <div v-if="appDetails.leave_type || appDetails.obt_type">
                    <p class="text-slate-400 font-bold tracking-wider text-[9px] uppercase">Category Detail</p>
                    <p class="text-slate-900 dark:text-white font-semibold mt-1 text-teal-600 dark:text-teal-400">{{ appDetails.leave_type || appDetails.obt_type }}</p>
                  </div>
                </template>
              </div>
            </div>

            <div class="col-span-2 border-t border-slate-100 dark:border-slate-800 pt-4">
              <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Employee Notes / Remarks</p>
              <p class="text-slate-700 dark:text-slate-300 font-medium mt-1.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800 leading-relaxed italic">
                "{{ appDetails.remarks || 'No remarks provided.' }}"
              </p>
            </div>

            <div v-if="appDetails.approver || appDetails.date_approve || appDetails.cancel_at" class="col-span-2 grid grid-cols-2 gap-4 border-t border-slate-100 dark:border-slate-800 pt-4">
              <div v-if="appDetails.approver">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Approver</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.approver }}</p>
              </div>
              <div v-if="appDetails.date_approve">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Approved</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.date_approve }}</p>
              </div>
              <div v-if="appDetails.cancel_at">
                <p class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Date Cancelled</p>
                <p class="text-slate-900 dark:text-white font-semibold mt-1">{{ appDetails.cancel_at }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/20">
          <button
            @click="showAppModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
          >
            Close
          </button>
          <button
            v-if="appDetails.status === 0"
            @click="handleCancelApplication"
            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl transition-colors shadow-sm"
          >
            Cancel Request
          </button>
        </div>
      </div>
    </Modal>

    <!-- Announcement Details Modal -->
    <Modal :show="showAnnouncementModal" @update:show="showAnnouncementModal = $event" dialog-class="max-w-2xl">
      <div v-if="selectedAnnouncement">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400">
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

          <div v-if="selectedAnnouncement.attachments && selectedAnnouncement.attachments.length > 0">
            <h5 class="text-xs font-bold text-slate-800 dark:text-slate-300 uppercase tracking-wider mb-2.5">Attachments</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
              <a
                v-for="(file, fIdx) in selectedAnnouncement.attachments"
                :key="fIdx"
                :href="file.url"
                download
                class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 hover:bg-teal-50/20 hover:border-teal-200 dark:hover:border-teal-900 transition-all text-xs font-bold group"
              >
                <div class="flex items-center gap-2 min-w-0">
                  <i class="mdi mdi-file-pdf-box text-xl text-rose-500 shrink-0"></i>
                  <span class="text-slate-700 dark:text-slate-300 truncate" :title="file.name">{{ file.name }}</span>
                </div>
                <span class="text-[10px] text-slate-400 shrink-0 ml-2 group-hover:text-teal-600">{{ file.size }}</span>
              </a>
            </div>
          </div>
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
import LeaveCredits from './LeaveCredits.vue';
import QuickActions from './QuickActions.vue';
import RecentApplications from './RecentApplications.vue';
import AnnouncementsFeed from './AnnouncementsFeed.vue';
import UpcomingHolidays from './UpcomingHolidays.vue';
import ApplicationSummaryChart from './ApplicationSummaryChart.vue';

const employeeBadges = computed(() => [
  { label: `ID: ${user.value?.empid || '---'}`, icon: 'user' },
  { label: `Cutoff: ${formattedPeriod.value || 'Loading…'}`, icon: 'calendar' },
  ...(totalStats.value.pending > 0 ? [{ label: `${totalStats.value.pending} pending request${totalStats.value.pending !== 1 ? 's' : ''}`, icon: 'calendar', type: 'amber' }] : [])
]);

import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import { useMobileTimekeeping } from '../../composables/useMobileTimekeeping';
import { useAnnouncement } from '../../announcement/composables/useAnnouncement';
import { useLoans } from '../../loans/composables/useLoans';
import { useTimekeepingApplicationsApi as useTimekeepingApi } from '../../timekeeping_applications/api/timekeeping_applications.api';

import DashboardMobile from '@mobile/src/module/employee/dashboard/pages/DashboardMobile.vue';

const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
const user = inject('user', ref({}));

const toast = useToast();
const timekeepingApi = useTimekeepingApi();
const isRefreshing = ref(false);
const lastUpdated = ref(new Date());

const {
  scheduleData,
  formattedPeriod,
  initialize: initTimekeeping,
  loadSchedule,
  isLoading: isLoadingTimekeeping
} = useMobileTimekeeping();

const {
  announcements,
  fetchAnnouncements,
  isLoading: isLoadingAnnouncements,
  markAsRead
} = useAnnouncement();

const {
  fetchLoans,
  metrics: loansMetrics
} = useLoans();

const showAppModal = ref(false);
const selectedApp = ref(null);
const isLoadingAppDetails = ref(false);
const appDetails = ref({});

const showAnnouncementModal = ref(false);
const selectedAnnouncement = ref(null);

const totalStats = computed(() => {
  const stats = { pending: 0, approved: 0, declined: 0 };
  if (scheduleData.appStatus) {
    scheduleData.appStatus.forEach(status => {
      stats.pending += parseInt(status.pending) || 0;
      stats.approved += parseInt(status.approved) || 0;
      stats.declined += parseInt(status.declined) || 0;
    });
  }
  return stats;
});

const recentApplications = computed(() => scheduleData.application_status?.data || []);

const nextHoliday = computed(() => {
  const holidays = scheduleData.holidays || [];
  return holidays.length > 0 ? holidays[0] : null;
});

const lastUpdatedLabel = computed(() => {
  return lastUpdated.value.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    hour12: true
  });
});

const viewAppDetails = async (app) => {
  selectedApp.value = app;
  showAppModal.value = true;
  isLoadingAppDetails.value = true;

  try {
    const details = await timekeepingApi.getApplicationDetails(app.id, app.type);
    const formatTime = (time) => (time ? time.substring(0, 5) : '');

    const buildDetails = {
      id: details.id,
      docnumber: details.docnumber,
      date: details.date || app.date,
      remarks: details.remarks,
      status: details.status,
      approver: details.approver,
      cancel_at: details.cancel_at,
      date_approve: details.date_approve
    };

    if (app.type === 'cs') {
      buildDetails.old_shift = details.oldshift_str || '---';
      buildDetails.new_shift = details.newshift_str || '---';
    } else if (app.type === 'aa') {
      buildDetails.timein = formatTime(details.stime);
      buildDetails.timeout = formatTime(details.etime);
      buildDetails.hrs = details.hrs;
    } else if (app.type === 'ot') {
      buildDetails.stime = formatTime(details.stime);
      buildDetails.etime = formatTime(details.etime);
      buildDetails.planhrs = details.planhrs;
    } else if (app.type === 'obt') {
      buildDetails.obt_type = details.obt_type;
      buildDetails.hrs = details.hrs;
    } else if (app.type === 'leave') {
      buildDetails.shift = details.shift_str;
      buildDetails.stime = formatTime(details.stime);
      buildDetails.etime = formatTime(details.etime);
      buildDetails.hrs = details.hrs;
      buildDetails.leave_type = details.leavetype_str || details.type || 'Leave';
    }

    appDetails.value = buildDetails;
  } catch (error) {
    console.error('Failed to load details:', error);
    appDetails.value = {
      id: app.id,
      docnumber: app.docnumber || '---',
      date: app.date,
      remarks: app.remarks || '---',
      status: app.status
    };
  } finally {
    isLoadingAppDetails.value = false;
  }
};

const handleCancelApplication = async () => {
  if (!selectedApp.value) return;

  if (confirm('Are you sure you want to cancel this application?')) {
    try {
      const res = await timekeepingApi.cancelApplication(selectedApp.value.id, selectedApp.value.type);
      toast.success(res?.message || 'Application cancelled successfully.');
      showAppModal.value = false;
      await loadSchedule();
    } catch (error) {
      toast.error(error.response?.data?.message || 'Failed to cancel application.');
    }
  }
};

const viewAnnouncement = async (announcement) => {
  selectedAnnouncement.value = announcement;
  showAnnouncementModal.value = true;

  if (!announcement.read) {
    try {
      announcement.read = true;
      await markAsRead(announcement.id);
    } catch (e) {
      console.error(e);
    }
  }
};

const handleRefresh = async () => {
  isRefreshing.value = true;
  try {
    await Promise.all([
      loadSchedule(),
      fetchAnnouncements(),
      fetchLoans()
    ]);
    lastUpdated.value = new Date();
    toast.success('Dashboard data refreshed.');
  } catch (err) {
    toast.error('Failed to refresh data.');
  } finally {
    isRefreshing.value = false;
  }
};

const getStatusText = (status) => {
  const statuses = { 0: 'Pending', 1: 'Approved', 2: 'Declined', 3: 'Cancelled' };
  return statuses[status] || 'Unknown';
};

const getStatusClass = (status) => {
  if (status === 0) return 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400';
  if (status === 1) return 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400';
  if (status === 2) return 'bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
};

const getStatusDotClass = (status) => {
  if (status === 0) return 'bg-amber-500 dark:bg-amber-400';
  if (status === 1) return 'bg-emerald-500 dark:bg-emerald-400';
  if (status === 2) return 'bg-rose-500 dark:bg-rose-400';
  return 'bg-slate-400 dark:bg-slate-500';
};

onMounted(async () => {
  if (!isMobile.value) {
    await Promise.all([
      initTimekeeping(),
      fetchAnnouncements(),
      fetchLoans()
    ]);
    lastUpdated.value = new Date();
  }
});
</script>
