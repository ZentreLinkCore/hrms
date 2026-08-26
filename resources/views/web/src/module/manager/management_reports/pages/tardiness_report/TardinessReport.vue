<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Unified Header & Toolbar (Same layout & display as StaffSchedulerHeader.vue) -->
    <TardinessHeader
      :searchQuery="searchQuery"
      :selectedDepartment="departmentFilter"
      :selectedStatus="statusFilter"
      :selectedPeriodId="selectedPeriodId"
      :entriesPerPage="entriesPerPage"
      :payPeriods="payPeriods"
      :departmentOptions="departmentOptions"
      :isLoading="isLoading"
      @update:searchQuery="searchQuery = $event"
      @update:selectedDepartment="departmentFilter = $event"
      @update:selectedStatus="statusFilter = $event"
      @update:selectedPeriodId="selectedPeriodId = $event"
      @update:entriesPerPage="entriesPerPage = $event"
      @refresh="refresh"
      @print="print"
      @export-excel="exportToExcel('tardinessTable', 'Tardiness_Report.xlsx')"
      @export-pdf="exportToPDF('tardinessTable', 'Tardiness Report', 'Tardiness_Report.pdf')"
      @reset="resetFilters"
    />

    <!-- 2. Statistics & KPI Grid Cards -->
    <TardinessStats :statistics="statistics" />

    <!-- 3. Main Data Table Container (Drag-to-scroll, Skeleton, EmptyState, Pagination) -->
    <TardinessTable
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
import TardinessHeader from './components/TardinessHeader.vue';
import TardinessStats from './components/TardinessStats.vue';
import TardinessTable from './components/TardinessTable.vue';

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
  fetchTardiness,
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
  fetchTardiness();
}

// Lifecycle Hooks & Watchers
let isInitialMount = true;

onMounted(async () => {
  fetchDepartments();
  await fetchPayPeriods();
  await fetchTardiness();
  isInitialMount = false;
});

watch([searchQuery, departmentFilter, statusFilter, currentPage, selectedPeriodId, entriesPerPage], () => {
  if (!isInitialMount) {
    fetchTardiness();
  }
});
</script>