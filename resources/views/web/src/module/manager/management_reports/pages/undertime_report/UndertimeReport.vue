<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Unified Header & Toolbar (Same layout & display as StaffSchedulerHeader.vue) -->
    <UndertimeHeader
      :searchQuery="searchQuery"
      :selectedDepartment="departmentFilter"
      :selectedStatus="statusFilter"
      :selectedPeriodId="selectedPeriodId"
      :entriesPerPage="entriesPerPage"
      :payPeriods="payPeriods"
      :departmentOptions="departmentOptions"
      :isLoading="isLoading"
      @update:searchQuery="searchQuery = $event"
      @update:selectedDepartment="departmentFilter = String($event)"
      @update:selectedStatus="statusFilter = $event"
      @update:selectedPeriodId="selectedPeriodId = $event"
      @update:entriesPerPage="entriesPerPage = $event"
      @refresh="refresh"
      @print="print"
      @export-excel="exportToExcel('undertimeTable', 'Undertime_Report.xlsx')"
      @export-pdf="exportToPDF('undertimeTable', 'Undertime Report', 'Undertime_Report.pdf')"
      @reset="resetFilters"
    />

    <!-- 2. Statistics & KPI Grid Cards -->
    <UndertimeStats :statistics="statistics" />

    <!-- 3. Main Data Table Container (Drag-to-scroll, Skeleton, EmptyState, Pagination) -->
    <UndertimeTable
      :dataList="dataList"
      :isLoading="isLoading"
      :hasActiveFilters="hasActiveFilters"
      :paginationData="paginationData"
      :currentPage="currentPage"
      :totalPages="totalPages"
      @reset="resetFilters"
      @page-changed="handlePageChange"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, watch } from 'vue';
import { useManagementReports } from '../../composables/useManagementReports';
import UndertimeHeader from './components/UndertimeHeader.vue';
import UndertimeStats from './components/UndertimeStats.vue';
import UndertimeTable from './components/UndertimeTable.vue';

const {
  isLoading,
  dataList,
  statistics,
  payPeriods,
  selectedPeriodId,
  departmentOptions,
  searchQuery,
  departmentFilter,
  statusFilter,
  entriesPerPage,
  currentPage,
  totalPages,
  paginationData,
  fetchPayPeriods,
  fetchDepartments,
  fetchUndertime,
  exportToExcel,
  exportToPDF,
  print,
  resetFilters
} = useManagementReports();

// Active filters condition
const hasActiveFilters = computed(() => {
  return (
    searchQuery.value !== '' ||
    departmentFilter.value !== '' ||
    statusFilter.value !== 'all'
  );
});

function handlePageChange(newPage: number) {
  currentPage.value = newPage;
}

function refresh() {
  fetchUndertime();
}

// Lifecycle Hooks & Watchers
let isInitialMount = true;

onMounted(async () => {
  fetchDepartments();
  await fetchPayPeriods();
  await fetchUndertime();
  isInitialMount = false;
});

watch([searchQuery, departmentFilter, statusFilter, currentPage, selectedPeriodId, entriesPerPage], () => {
  if (!isInitialMount) {
    fetchUndertime();
  }
});
</script>