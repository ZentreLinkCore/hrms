<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Unified Header & Toolbar (Same layout & display as StaffSchedulerHeader.vue) -->
    <AbsencesHeader
      :searchQuery="searchQuery"
      :selectedDepartment="departmentFilter"
      :selectedType="typeFilter"
      :selectedPeriodId="selectedPeriodId"
      :entriesPerPage="entriesPerPage"
      :payPeriods="payPeriods"
      :departmentOptions="departmentOptions"
      :isLoading="isLoading"
      @update:searchQuery="searchQuery = $event"
      @update:selectedDepartment="departmentFilter = String($event)"
      @update:selectedType="typeFilter = $event"
      @update:selectedPeriodId="selectedPeriodId = $event"
      @update:entriesPerPage="entriesPerPage = $event"
      @refresh="refresh"
      @print="print"
      @export-excel="exportToExcel('absencesTable', 'Absences_Report.xlsx')"
      @export-pdf="exportToPDF('absencesTable', 'Absences Report', 'Absences_Report.pdf')"
      @reset="resetFilters"
    />

    <!-- 2. Statistics & KPI Grid Cards -->
    <AbsencesStats :statistics="(statistics as unknown as AbsenceStatistics)" />

    <!-- 3. Main Data Table Container (Drag-to-scroll, Skeleton, EmptyState, Pagination) -->
    <AbsencesTable
      :dataList="(dataList as unknown as AbsenceRecord[])"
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
import type { AbsenceRecord, AbsenceStatistics } from '../../types/types.management_reports';
import AbsencesHeader from './components/AbsencesHeader.vue';
import AbsencesStats from './components/AbsencesStats.vue';
import AbsencesTable from './components/AbsencesTable.vue';

const {
  isLoading,
  dataList,
  statistics,
  payPeriods,
  selectedPeriodId,
  departmentOptions,
  searchQuery,
  departmentFilter,
  typeFilter,
  entriesPerPage,
  currentPage,
  totalPages,
  paginationData,
  fetchPayPeriods,
  fetchDepartments,
  fetchAbsences,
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
    typeFilter.value !== 'all'
  );
});

function handlePageChange(newPage: number) {
  currentPage.value = newPage;
}

function refresh() {
  fetchAbsences();
}

// Lifecycle Hooks & Watchers
let isInitialMount = true;

onMounted(async () => {
  fetchDepartments();
  await fetchPayPeriods();
  await fetchAbsences();
  isInitialMount = false;
});

watch([searchQuery, departmentFilter, typeFilter, currentPage, selectedPeriodId, entriesPerPage], () => {
  if (!isInitialMount) {
    fetchAbsences();
  }
});
</script>