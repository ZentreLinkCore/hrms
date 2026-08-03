<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <ApplicationReportHeader
      :title="config.title"
      :description="config.description"
      :iconClass="config.icon"
    />

    <!-- Overview Metric Cards -->
    <ApplicationReportMetrics
      :metrics="metrics"
      :metricLabels="config.metricLabels"
      :type="config.type"
    />

    <!-- Search & Filters -->
    <ApplicationReportFilters
      v-model:searchQuery="searchQuery"
      v-model:selectedStatus="selectedStatus"
      v-model:selectedDepartment="selectedDepartment"
      v-model:selectedPayPeriod="selectedPayPeriod"
      v-model:extraFilterValue="extraFilterValue"
      :departments="departments"
      :payPeriods="payPeriods"
      :extraFilterLabel="config.extraFilterLabel"
      :extraFilterOptions="config.extraFilterOptions"
      :type="config.type"
    />

    <!-- Wide Data Table with Drag-to-Scroll -->
    <TableSkeleton v-if="isLoading && records.length === 0" :columns="config.columns.length" :rows="itemsPerPage" />
    <ApplicationReportTable
      v-else
      :columns="config.columns"
      :records="records"
      :currentPage="currentPage"
      :totalItems="totalItems"
      :itemsPerPage="itemsPerPage"
      :isLoading="isLoading"
      :type="config.type"
      @start-drag="startDrag"
      @view-details="viewRecordDetails"
      @page-changed="handlePageChange"
    />

    <!-- Read-only Details Modal -->
    <ApplicationDetailsModal
      :isOpen="isDetailsModalOpen"
      :record="selectedRecord"
      :type="config.type"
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
import { cancelledConfig } from './config/cancelled.config';

const {
  config,
  isLoading,
  records,
  metrics,
  departments,
  payPeriods,
  searchQuery,
  selectedStatus,
  selectedDepartment,
  selectedPayPeriod,
  extraFilterValue,
  currentPage,
  itemsPerPage,
  totalItems,
  isDetailsModalOpen,
  selectedRecord,
  handlePageChange,
  viewRecordDetails,
  closeDetailsModal,
  startDrag,
} = useApplicationReport(cancelledConfig);
</script>