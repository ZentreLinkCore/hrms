<template>
  <div class="flex-1 flex flex-col relative h-full min-h-0 bg-slate-50/50 dark:bg-slate-950/50">
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6 overflow-y-auto">

      <!-- Loading State Indicator -->
      <LoadingState :isVisible="isLoading && !hasLoaded" message="Retrieving year-to-date summary..." :absolute="true" />

      <!-- Global HeaderBanner Component -->
      <HeaderBanner
        portal="employee"
        :breadcrumbs="[
          { label: 'Compensation' },
          { label: 'Year to Date' }
        ]"
        title="Year to Date (YTD) Summary"
        description="Review your annual cumulative earnings, tax withholdings, statutory contributions, and net take-home pay progression."
        icon-class="mdi-calendar-clock-outline"
      />

      <!-- Controls & Filter Toolbar -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-4 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        
        <!-- Left Side: Year Selector & Scope Info -->
        <div class="flex items-center gap-3 w-full md:w-auto">
          <div class="w-36">
            <CSelect
              v-model="selectedYear"
              :options="yearOptions"
              placeholder="Select Year"
              :searchable="false"
              :clearable="false"
            />
          </div>

          <button
            type="button"
            @click="loadYtdData(selectedYear)"
            :disabled="isLoading"
            class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700/50 text-slate-600 dark:text-slate-300 hover:bg-[#CB793A]/10 hover:text-[#9C5A22] dark:hover:text-[#E2A35A] transition-all shrink-0 cursor-pointer disabled:opacity-50"
            title="Refresh Summary"
          >
            <i :class="['mdi mdi-refresh text-lg', { 'animate-spin': isLoading }]"></i>
          </button>
        </div>

        <!-- Right Side: Export and Print Actions -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-end">
          <!-- Excel Export -->
          <button 
            @click="exportToExcel"
            type="button"
            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#9C5A22] dark:hover:text-[#E2A35A] hover:bg-slate-50 dark:hover:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-xs hover:shadow-sm transition-all cursor-pointer"
          >
            <i class="mdi mdi-file-excel-outline text-base text-emerald-600 dark:text-emerald-500"></i>
            <span>Export Excel</span>
          </button>

          <!-- PDF Export -->
          <button 
            @click="exportToPDF"
            type="button"
            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#9C5A22] dark:hover:text-[#E2A35A] hover:bg-slate-50 dark:hover:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-xs hover:shadow-sm transition-all cursor-pointer"
          >
            <i class="mdi mdi-file-pdf-box text-base text-rose-500"></i>
            <span>Export PDF</span>
          </button>

          <!-- Print Table -->
          <button 
            @click="printTable"
            type="button"
            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#9C5A22] dark:hover:text-[#E2A35A] hover:bg-slate-50 dark:hover:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-xs hover:shadow-sm transition-all cursor-pointer"
          >
            <i class="mdi mdi-printer text-base text-[#CB793A]"></i>
            <span>Print</span>
          </button>
        </div>
      </div>

      <!-- Main YTD Dashboard Content -->
      <div class="flex flex-col gap-6">

        <!-- 1. YTD Summary Metric Cards -->
        <YtdSummaryCards :summary="ytdData.summary" />

        <!-- 2. Month-over-Month Progression Trend Chart -->
        <YtdChart :monthlyData="ytdData.monthly" />

        <!-- 3. Earnings & Deductions Distribution Breakdown -->
        <YtdBreakdown 
          :earnings="ytdData.earningsBreakdown" 
          :deductions="ytdData.deductionsBreakdown" 
        />

        <!-- 4. Detailed Tabular Pay Period View with Drag-to-Scroll -->
        <YtdMonthlyTable 
          :records="filteredMonthlyData" 
          v-model:searchQuery="searchQuery" 
          :sortBy="sortBy"
          :sortDesc="sortDesc" 
          @toggle-sort="toggleSort" 
        />

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useYearToDate } from '../composables/useYearToDate';
import YtdSummaryCards from '../components/YtdSummaryCards.vue';
import YtdChart from '../components/YtdChart.vue';
import YtdBreakdown from '../components/YtdBreakdown.vue';
import YtdMonthlyTable from '../components/YtdMonthlyTable.vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from "@/src/components/LoadingState.vue";

const {
  selectedYear,
  yearOptions,
  isLoading,
  hasLoaded,
  searchQuery,
  sortBy,
  sortDesc,
  ytdData,
  filteredMonthlyData,
  toggleSort,
  loadYtdData,
  printTable,
  exportToExcel,
  exportToPDF
} = useYearToDate();
</script>

<style scoped>
@media print {
  nav,
  button,
  input,
  .no-print {
    display: none !important;
  }

  body,
  .flex-1,
  #ytdMonthlyTable {
    background: white !important;
    color: black !important;
    padding: 0 !important;
    margin: 0 !important;
  }
}
</style>