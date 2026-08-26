<template>
  <div class="page-content p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Area (Breadcrumb + Manager Red Hero Banner) -->
    <HeaderBanner
      portal="manager"
      :breadcrumbs="breadcrumbs"
      title="My Team Attendance"
      description="Monitor your team members' real-time shifts, check-in statuses, and clock logs for today."
      icon-class="mdi-account-clock-outline"
    >
      <template #actions>
        <!-- Refresh Button -->
        <button
          type="button"
          :disabled="isLoading"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50"
          title="Sync attendance records"
          @click="refresh"
        >
          <i :class="['mdi mdi-refresh text-base', { 'animate-spin': isLoading }]"></i>
          <span>Refresh</span>
        </button>

        <!-- Print Button -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md"
          title="Print attendance report"
          @click="print"
        >
          <i class="mdi mdi-printer text-base"></i>
          <span>Print</span>
        </button>

        <div class="h-5 w-px bg-white/20 hidden sm:block"></div>

        <!-- Export Excel -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md"
          title="Export to Excel Spreadsheet"
          @click="exportToExcel('attendanceTable', 'MyTeamAttendance.xlsx')"
        >
          <i class="mdi mdi-file-excel-outline text-base"></i>
          <span class="hidden sm:inline">Export</span> Excel
        </button>

        <!-- Export PDF -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md"
          title="Export to PDF Document"
          @click="exportToPDF('attendanceTable', 'MyTeamAttendance.pdf')"
        >
          <i class="mdi mdi-file-pdf-box text-base"></i>
          <span class="hidden sm:inline">Export</span> PDF
        </button>
      </template>
    </HeaderBanner>

    <!-- KPI Statistics Cards -->
    <AttendanceMetrics :statistics="statistics" />

    <!-- Control Toolbar & Filter Panel -->
    <AttendanceToolbar
      v-model:search-query="searchQuery"
      v-model:status-filter="statusFilter"
      v-model:unit-filter="unitFilter"
      v-model:entries-per-page="entriesPerPage"
      :departments-list="departmentsList"
      :has-active-filters="hasActiveFilters"
      :total-items="totalItems"
      :is-loading="isLoading"
      @reset="resetFilters"
    />

    <!-- Attendance Data Table with Drag-to-Scroll & Pagination -->
    <AttendanceTable
      :records="attendanceList"
      :pagination-data="paginationData"
      :current-page="currentPage"
      :total-pages="totalPages"
      :entries-per-page="entriesPerPage"
      :is-loading="isLoading"
      :has-active-filters="hasActiveFilters"
      @page-changed="currentPage = $event"
      @reset-filters="resetFilters"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import AttendanceMetrics from './components/AttendanceMetrics.vue';
import AttendanceToolbar from './components/AttendanceToolbar.vue';
import AttendanceTable from './components/AttendanceTable.vue';
import { useMyTeamAttendance } from '../../composables/useMyTeamAttendance';

const breadcrumbs = [
  { label: 'Manager Access', to: '/manager/dashboard' },
  { label: 'My Team' },
  { label: 'Attendance' },
];

const {
  isLoading,
  attendanceList,
  totalItems,
  statistics,
  searchQuery,
  statusFilter,
  unitFilter,
  departmentsList,
  currentPage,
  entriesPerPage,
  totalPages,
  paginationData,
  hasActiveFilters,
  resetFilters,
  refresh,
  print,
  exportToExcel,
  exportToPDF,
} = useMyTeamAttendance();

function handleStatusFilter(status: string) {
  if (statusFilter.value === status && status !== 'all') {
    statusFilter.value = 'all';
  } else {
    statusFilter.value = status;
  }
}
</script>

<style scoped>
@media print {
  .page-content {
    padding: 0 !important;
  }
  :deep(nav),
  :deep(.no-print),
  :deep(button),
  :deep(input),
  :deep(select) {
    display: none !important;
  }
  :deep(#attendanceTable) {
    width: 100% !important;
    border-collapse: collapse !important;
  }
}
</style>