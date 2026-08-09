<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <ApplicationReportHeader
      :title="config.title"
      :description="config.description"
      iconClass="mdi-swap-horizontal"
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
  type: 'changeshift',
  title: 'Change Shift Status',
  description: 'Tracks approval and processing of shift change schedule requests.',
  icon: 'mdi-swap-horizontal',
  apiEndpoint: 'api/employee/changeshift',
  dataKey: 'csstat',
  columns: [
    { key: 'docnumber', label: 'Doc #' },
    { key: 'date', label: 'Shift Date' },
    { key: 'old_shift', label: 'Previous Shift' },
    { key: 'new_shift', label: 'New Shift' },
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
