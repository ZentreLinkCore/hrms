<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Toast Notification -->
    <Toast />

    <!-- Loading State Overlay -->
    <LoadingState :is-visible="isLoading" message="Loading temperature logs..." />

    <!-- Global Portal Header Banner -->
    <HeaderBanner
      portal="hr"
      title="Daily Temperature Monitoring"
      description="Monitor and audit daily health check-in temperature logs, track fever cases, and ensure workplace safety compliance."
      icon-class="mdi-thermometer"
      :breadcrumbs="breadcrumbs"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30"
          >
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            HR Health &amp; Safety
          </span>
          <div class="rounded-xl border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs text-slate-100 backdrop-blur-md">
            <span class="text-slate-300">Date Range:</span>
            <span class="ml-1.5 font-bold font-mono text-white">{{ filters.datefrom }} &rarr; {{ filters.dateto }}</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top KPI Metrics -->
    <DailyTemperatureStats :stats="stats" />

    <!-- Filter & Action Toolbar -->
    <DailyTemperatureToolbar
      :search-query="filters.search"
      :entries="filters.entries"
      :sort="filters.sort"
      :date-from="filters.datefrom"
      :date-to="filters.dateto"
      :status-filter="filters.statusFilter || 'all'"
      @update:search-query="onSearchInput"
      @clear-search="clearSearch"
      @update:entries="changeEntries"
      @update:sort="changeSort"
      @update:date-from="filters.datefrom = $event"
      @update:date-to="filters.dateto = $event"
      @apply-date-range="applyDateRange"
      @preset-date="setDatePreset"
      @update:status-filter="filters.statusFilter = $event"
      @print="handlePrint"
      @export="handleExport"
    />

    <!-- Interactive Table -->
    <DailyTemperatureTable :items="displayedItems" />

    <!-- Pagination Controls -->
    <Pagination
      v-if="paginatedData.data && paginatedData.data.length > 0"
      :data="paginatedData"
      :current-page="paginatedData.current_page ?? 1"
      :total-pages="paginatedData.last_page ?? 1"
      :is-loading="isLoading"
      @page-changed="changePage"
    />

    <!-- Hidden Container for Printing / Exporting -->
    <div id="printTable" class="print-only">
      <div style="font-family: Arial, sans-serif; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 12px;">
        <p style="text-align: center; font-size: 18px; font-weight: bold; margin: 0;">
          Start Up Builder Software Solutions Inc.
        </p>
        <p style="text-align: center; font-size: 12px; color: #555; margin: 2px 0 0 0;">
          Mandaue City, Cebu
        </p>
        <p style="font-weight: bold; font-size: 14px; text-align: center; margin: 10px 0 0 0; text-transform: uppercase;">
          Daily Temperature Monitoring Report
        </p>
        <p style="font-size: 11px; text-align: center; color: #666; margin: 4px 0 0 0;">
          Date Range: {{ filters.datefrom }} to {{ filters.dateto }}
        </p>
      </div>
      <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px;">
        <thead>
          <tr style="background-color: #f1f5f9;">
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: left;">Emp ID</th>
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: left;">Employee Name</th>
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: left;">Department</th>
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: center;">Log Date</th>
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: center;">Temperature</th>
            <th style="border: 1px solid #cbd5e1; padding: 6px; text-align: center;">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="emp in displayedItems" :key="emp.id || emp.empid">
            <td style="padding: 6px; border: 1px solid #cbd5e1;">{{ emp.empid }}</td>
            <td style="padding: 6px; border: 1px solid #cbd5e1;">{{ emp.fullname }}</td>
            <td style="padding: 6px; border: 1px solid #cbd5e1;">{{ emp.unit || '-' }}</td>
            <td style="padding: 6px; text-align: center; border: 1px solid #cbd5e1;">{{ emp.date }}</td>
            <td style="padding: 6px; text-align: center; border: 1px solid #cbd5e1; font-weight: bold;">{{ emp.temp }}°C</td>
            <td style="padding: 6px; text-align: center; border: 1px solid #cbd5e1;">
              {{ parseFloat(String(emp.temp)) >= 37.5 ? 'FEVER' : 'NORMAL' }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted, inject, getCurrentInstance } from "vue";
import Toast from "primevue/toast";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";
import DailyTemperatureStats from "../components/DailyTemperatureStats.vue";
import DailyTemperatureToolbar from "../components/DailyTemperatureToolbar.vue";
import DailyTemperatureTable from "../components/DailyTemperatureTable.vue";
import { useDailyTemperature } from "../composables/useDailyTemperature";

const breadcrumbs = [
  { label: "HR Access", to: "/hr/dashboard" },
  { label: "Daily Temperature" },
];

const {
  isLoading,
  filters,
  paginatedData,
  displayedItems,
  stats,
  fetchData,
  onSearchInput,
  clearSearch,
  changePage,
  changeEntries,
  changeSort,
  applyDateRange,
  setDatePreset,
} = useDailyTemperature();

const printContent = inject<any>("printContent", (id: string) => window.print());

function handlePrint() {
  if (typeof printContent === "function") {
    printContent("printTable");
  } else {
    window.print();
  }
}

const { proxy } = getCurrentInstance() || {};
function handleExport() {
  if (proxy?.$exportTable) {
    proxy.$exportTable("printTable", "Daily Temperature Report.xlsx", "daily_temp");
  }
}

onMounted(() => {
  fetchData();
});
</script>

<style scoped>
.print-only {
  display: none;
}
@media print {
  .print-only {
    display: block !important;
  }
}
</style>