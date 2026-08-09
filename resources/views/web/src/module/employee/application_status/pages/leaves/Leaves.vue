<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <ApplicationReportHeader
      :title="config.title"
      :description="config.description"
      iconClass="mdi-calendar-minus"
    />

    <!-- Overview Metric Cards -->
    <ApplicationReportMetrics :metrics="metrics" />

    <!-- Search & Filters -->
    <ApplicationReportFilters
      v-model:searchQuery="searchQuery"
      v-model:selectedStatus="selectedStatus"
      v-model:selectedPeriod="selectedPeriod"
      v-model:entriesPerPage="itemsPerPage"
      :payPeriods="payPeriods"
      @print="printReport"
      @export="exportReport"
    />

    <!-- Wide Data Table with Drag-to-Scroll -->
    <ApplicationReportTable
      :columns="config.columns"
      :records="records"
      :currentPage="currentPage"
      :totalItems="totalItems"
      :from="from"
      :to="to"
      :lastPage="lastPage"
      :isLoading="isLoading"
      @start-drag="startDrag"
      @view-details="viewRecordDetails"
      @page-changed="handlePageChange"
    />

    <!-- Details Modal -->
    <ApplicationDetailsModal
      :isOpen="isDetailsModalOpen"
      :record="selectedRecord"
      @close="closeDetailsModal"
    />
  </div>
</template>

<script setup lang="ts">
import {
  ApplicationReportHeader,
  ApplicationReportMetrics,
  ApplicationReportFilters,
  ApplicationReportTable,
  ApplicationDetailsModal,
  useApplicationReport,
} from '../../shared';

const config = {
  type: 'leaves',
  title: 'Leave Application Status',
  description: 'Current stage of submitted annual, sick, and emergency leave requests.',
  icon: 'mdi-calendar-minus',
  apiEndpoint: 'api/employee/leaves',
  dataKey: 'leavestat',
  columns: [
    { key: 'docnumber', label: 'Doc #' },
    { key: 'leave_type', label: 'Leave Type' },
    { key: 'date', label: 'Work Date' },
    { key: 'day_type', label: 'Day Type' },
    { key: 'time_range', label: 'Time Window' },
    { key: 'hrs', label: 'Hrs / Days' },
    { key: 'status', label: 'Status' },
    { key: 'remarks', label: 'Remarks' },
    { key: 'actions', label: 'Actions', align: 'right' as const },
  ],
};

const {
  isLoading,
  records,
  payPeriods,
  metrics,
  totalItems,
  currentPage,
  itemsPerPage,
  from,
  to,
  lastPage,
  searchQuery,
  selectedStatus,
  selectedPeriod,
  isDetailsModalOpen,
  selectedRecord,
  handlePageChange,
  viewRecordDetails,
  closeDetailsModal,
  startDrag,
  printReport,
  exportReport,
} = useApplicationReport(config);
</script>

<style scoped></style>
