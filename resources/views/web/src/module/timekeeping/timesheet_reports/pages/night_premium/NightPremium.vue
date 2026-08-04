<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <TimesheetReportHeader :config="config" />

    <TimesheetReportFilters :searchQuery="report.searchQuery.value"
      @update:searchQuery="report.searchQuery.value = $event" :selectedDepartment="report.selectedDepartment.value"
      @update:selectedDepartment="report.selectedDepartment.value = $event"
      :selectedEmployeeType="report.selectedEmployeeType.value"
      @update:selectedEmployeeType="report.selectedEmployeeType.value = $event"
      :toggleFilterValue="report.toggleFilterValue.value"
      @update:toggleFilterValue="report.toggleFilterValue.value = $event" :toggleLabel="config.toggleFilterLabel"
      :departments="report.uniqueDepartments.value" :employeeTypes="report.uniqueEmployeeTypes.value"
      :hasActiveFilters="hasActiveFilters" :resultCount="report.filteredEmployees.value.length"
      :exportLabel="config.exportButtonLabel" @reset="report.resetFilters" @export="report.exportToExcel" />

    <TimesheetReportMetrics :metrics="report.stats.value" />

    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <TimesheetReportPeriodBar :period="report.period.value" :payPeriodOptions="report.payPeriodOptions.value"
        :rowCount="report.filteredEmployees.value.length" :label="`${config.title} Logs`"
        @select-period="(id: string) => report.selectPeriod(id)" @reload="() => report.fetchSummaries()" />

      <TimesheetReportTable :rows="report.paginatedEmployees.value" :leadingColumns="report.visibleLeadingColumns.value"
        :groups="report.visibleGroups.value" :isLoading="report.isLoading.value" :currentPage="report.currentPage.value"
        :totalPages="report.totalPages.value" :perPage="report.perPage.value"
        @update:perPage="report.perPage.value = $event" :paginationData="report.paginationData.value"
        @page-changed="(page: number) => (report.currentPage.value = page)" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useTimesheetReport } from '../shared/composables/useTimesheetReport';
import TimesheetReportHeader from '../shared/components/TimesheetReportHeader.vue';
import TimesheetReportFilters from '../shared/components/TimesheetReportFilters.vue';
import TimesheetReportMetrics from '../shared/components/TimesheetReportMetrics.vue';
import TimesheetReportPeriodBar from '../shared/components/TimesheetReportPeriodBar.vue';
import TimesheetReportTable from '../shared/components/TimesheetReportTable.vue';
import { nightPremiumConfig } from './config/night_premium.config';

const config = nightPremiumConfig;
const report = useTimesheetReport(config);

const hasActiveFilters = computed(
  () =>
    report.searchQuery.value !== '' ||
    report.selectedDepartment.value !== '' ||
    report.selectedEmployeeType.value !== '' ||
    report.toggleFilterValue.value !== false
);
</script>

<style scoped></style>
