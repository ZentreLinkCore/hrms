<template>
  <div id="ytdReportContainer" class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Header & Actions Toolbar -->
    <YTDHeader
      :isLoading="isLoading"
      @refresh="refresh"
      @print="print"
      @export-pdf="exportToPDF('ytdReportContainer', 'YTD Attendance Statistics', 'YTD_Attendance_Statistics.pdf')"
    />

    <!-- Skeleton Loading Screen -->
    <div v-if="isLoading && !ytdData" class="space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div v-for="i in 4" :key="i" class="h-28 rounded-2xl bg-slate-100 dark:bg-slate-800 animate-pulse"></div>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="h-72 rounded-2xl bg-slate-100 dark:bg-slate-800 animate-pulse"></div>
        <div class="h-72 rounded-2xl bg-slate-100 dark:bg-slate-800 animate-pulse"></div>
      </div>
    </div>

    <!-- Data Loaded View -->
    <div v-else class="space-y-6">
      <!-- 2. Row 1: High-Impact KPI Statistics -->
      <YTDStats :ytdData="ytdData" />

      <!-- 3. Row 2: Charts & Department Metrics Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Trend Curve & Bar Chart -->
        <YTDMonthlyChart :trends="ytdData?.monthly_trends" />

        <!-- Department Head-to-Head Comparison -->
        <YTDDepartmentStats :departments="ytdData?.department_stats" />
      </div>

      <!-- 4. Row 3: Top Tardiness Offenders & Active Compliance Alerts -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Top Offenders (2 columns on large screens) -->
        <div class="lg:col-span-2">
          <YTDTopViolators :violators="ytdData?.top_violators" />
        </div>

        <!-- Compliance & Threshold Alerts (1 column) -->
        <div class="lg:col-span-1">
          <YTDComplianceAlerts :alerts="ytdData?.alerts" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { useManagementReports } from '../../composables/useManagementReports';
import YTDHeader from './components/YTDHeader.vue';
import YTDStats from './components/YTDStats.vue';
import YTDMonthlyChart from './components/YTDMonthlyChart.vue';
import YTDDepartmentStats from './components/YTDDepartmentStats.vue';
import YTDTopViolators from './components/YTDTopViolators.vue';
import YTDComplianceAlerts from './components/YTDComplianceAlerts.vue';

const {
  isLoading,
  ytdData,
  fetchYTD,
  exportToPDF,
  print
} = useManagementReports();

function refresh() {
  fetchYTD();
}

onMounted(() => {
  fetchYTD();
});
</script>