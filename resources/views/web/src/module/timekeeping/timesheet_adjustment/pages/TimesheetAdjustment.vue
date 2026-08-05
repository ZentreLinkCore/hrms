<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading && records.length === 0" message="Loading Timesheet Adjustments..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="timekeeping"
      :breadcrumbs="breadcrumbs"
      title="Timesheet Adjustments Audit"
      description="Review, search, and audit all employee timekeeping adjustment claims including shift changes, logsheet punch corrections, overtime claims, official business trips, and leave applications across all approval statuses."
      icon-class="mdi-tune-vertical"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-blue-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-blue-300 backdrop-blur-sm border border-blue-500/30"
            >
              <i class="mdi mdi-clock-outline text-sm"></i>
              Unified Audit Mode
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-indigo-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-indigo-200 backdrop-blur-sm border border-indigo-500/30"
            >
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              5 Categories
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Total Records:</span>
            <span class="ml-1.5 font-bold text-white">{{ totalItems }} Adjustments</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Overview Metric Cards -->
    <TimesheetAdjustmentMetrics :metrics="metrics" />

    <!-- Search & Filters -->
    <TimesheetAdjustmentFilters
      v-model:searchQuery="searchQuery"
      v-model:selectedStatus="selectedStatus"
      v-model:selectedDepartment="selectedDepartment"
      v-model:selectedCategory="selectedCategory"
      :departments="departments"
      :payPeriods="payPeriods"
    />

    <!-- Wide Data Table with Drag-to-Scroll -->
    <TableSkeleton v-if="isLoading && records.length === 0" :columns="8" :rows="itemsPerPage" />
    <TimesheetAdjustmentTable
      v-else
      :records="records"
      :currentPage="currentPage"
      :totalItems="totalItems"
      :itemsPerPage="itemsPerPage"
      :isLoading="isLoading"
      @start-drag="startDrag"
      @view-details="viewRecordDetails"
      @page-changed="handlePageChange"
    />

    <!-- Read-only Details Modal -->
    <TimesheetAdjustmentDetailsModal
      :isOpen="isDetailsModalOpen"
      :record="selectedRecord"
      @close="closeDetailsModal"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import TimesheetAdjustmentMetrics from '../components/TimesheetAdjustmentMetrics.vue';
import TimesheetAdjustmentFilters from '../components/TimesheetAdjustmentFilters.vue';
import TimesheetAdjustmentTable from '../components/TimesheetAdjustmentTable.vue';
import TimesheetAdjustmentDetailsModal from '../components/TimesheetAdjustmentDetailsModal.vue';
import { useTimesheetAdjustment } from '../composables/useTimesheetAdjustment';

const breadcrumbs = [
  { label: "TIMEKEEPER'S ACCESS", link: "/timekeeping/dashboard" },
  { label: "Reports", link: "#" },
  { label: "Timesheet Adjustment", active: true },
];

const {
  isLoading,
  records,
  metrics,
  departments,
  payPeriods,
  searchQuery,
  selectedStatus,
  selectedDepartment,
  selectedCategory,
  currentPage,
  itemsPerPage,
  totalItems,
  isDetailsModalOpen,
  selectedRecord,
  handlePageChange,
  viewRecordDetails,
  closeDetailsModal,
  startDrag,
} = useTimesheetAdjustment();
</script>
