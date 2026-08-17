<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <!-- Fluid Loading Skeleton -->
    <DashboardSkeleton v-if="isLoading" />

    <!-- Loaded Dashboard Content -->
    <div v-else class="space-y-6">
      <!-- 1. Header Banner & Welcome Card -->
      <DashboardHeader
        :user="user"
        :cutoff-period="cutoffPeriod"
        :attendance="attendance"
        :next-holiday="nextUpcomingHoliday"
        :pending-count="metrics.pending_total"
        :is-refreshing="isRefreshing"
        :last-updated="lastUpdatedFormatted"
        @refresh="refreshDashboard"
      />

      <!-- 2. Executive 4x Top KPI Cards -->
      <ExecutiveKpiCards
        :metrics="metrics"
        :latest-payslip="latestPayslip"
      />

      <!-- 3. Asymmetric 12-Column Responsive Operational Grid -->
      <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 of 12 Columns on Desktop) -->
        <div class="xl:col-span-8 space-y-6">
          <!-- Live Attendance & Shift Tracker -->
          <AttendanceTrackerCard
            :attendance="attendance"
          />

          <!-- Recent Applications Approval Pipeline Feed -->
          <RecentApplicationsTable
            :applications="recentApplications"
            :pending-count="metrics.pending_total"
            :approved-count="metrics.approved_total"
            :declined-count="metrics.declined_total"
            @view-details="openApplicationDetails"
          />

          <!-- Earnings Breakdown & YTD Financial Snapshot -->
          <FinancialEarningsCard
            :latest-payslip="latestPayslip"
            :ytd-summary="ytdSummary"
          />
        </div>

        <!-- Right Column (4 of 12 Columns on Desktop) -->
        <aside class="xl:col-span-4 space-y-6">
          <!-- 1-Click Quick Action Launchpad (8 Action Tiles) -->
          <QuickActionsLaunchpad />

          <!-- 7-Day Work Schedule & Upcoming Philippine Holidays -->
          <SchedulePreviewWidget
            :schedule="schedulePreview"
            :holidays="upcomingHolidays"
            :next-holiday="nextUpcomingHoliday"
          />

          <!-- Company Announcements & Broadcasts Feed -->
          <AnnouncementsWidget
            :announcements="announcements"
            :unread-count="unreadAnnouncementsCount"
            @select-announcement="openAnnouncement"
          />
        </aside>
      </div>
    </div>

    <!-- Application Details & Cancellation Modal -->
    <ApplicationDetailModal
      :show="showAppModal"
      :application="selectedApp"
      :is-cancelling="isCancellingApp"
      @close="showAppModal = false"
      @cancel-application="handleCancelApplication"
    />

    <!-- Announcement Content Reader Modal -->
    <AnnouncementViewModal
      :show="showAnnouncementModal"
      :announcement="selectedAnnouncement"
      @close="showAnnouncementModal = false"
    />
  </main>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { useEmployeeDashboard } from '../composables/useEmployeeDashboard';

import DashboardSkeleton from './components/DashboardSkeleton.vue';
import DashboardHeader from './components/DashboardHeader.vue';
import ExecutiveKpiCards from './components/ExecutiveKpiCards.vue';
import AttendanceTrackerCard from './components/AttendanceTrackerCard.vue';
import RecentApplicationsTable from './components/RecentApplicationsTable.vue';
import FinancialEarningsCard from './components/FinancialEarningsCard.vue';
import QuickActionsLaunchpad from './components/QuickActionsLaunchpad.vue';
import SchedulePreviewWidget from './components/SchedulePreviewWidget.vue';
import AnnouncementsWidget from './components/AnnouncementsWidget.vue';
import ApplicationDetailModal from './components/ApplicationDetailModal.vue';
import AnnouncementViewModal from './modals/AnnouncementViewModal.vue';

const {
  isLoading,
  isRefreshing,
  lastUpdatedFormatted,
  user,
  cutoffPeriod,
  attendance,
  metrics,
  recentApplications,
  filteredApplications,
  applicationFilter,
  latestPayslip,
  ytdSummary,
  schedulePreview,
  upcomingHolidays,
  nextUpcomingHoliday,
  announcements,
  unreadAnnouncementsCount,
  showAppModal,
  selectedApp,
  isCancellingApp,
  openApplicationDetails,
  handleCancelApplication,
  showAnnouncementModal,
  selectedAnnouncement,
  openAnnouncement,
  loadDashboard,
  refreshDashboard,
} = useEmployeeDashboard();

onMounted(async () => {
  await loadDashboard();
});
</script>
