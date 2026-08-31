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

      <!-- 3. Primary Operational Focus Row: Live Attendance Tracker + Highlights Banner Carousel (Side by Side) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Live Attendance & Shift Tracker (7 Cols on Large Screens) -->
        <div class="lg:col-span-7 xl:col-span-7">
          <AttendanceTrackerCard
            :attendance="attendance"
            class="h-full"
          />
        </div>

        <!-- Announcements & Highlights Banner Carousel (5 Cols on Large Screens) -->
        <div class="lg:col-span-5 xl:col-span-5">
          <AnnouncementsWidget
            :banners="resolvedBanners"
            :announcements="announcements"
            :unread-count="unreadAnnouncementsCount"
            @select-announcement="openAnnouncement"
            class="h-full"
          />
        </div>
      </div>

      <!-- 4. Lower Operational Grid (8 cols Left / 4 cols Right) -->
      <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 of 12 Columns on Desktop) -->
        <div class="xl:col-span-8 space-y-6">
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
  banners,
  resolvedBanners,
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
