<template>
  <div class="flex-1 flex flex-col relative h-full min-h-0 bg-slate-50/40 dark:bg-slate-900/10">
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6 overflow-y-auto">
      
      <!-- Loading indicator -->
      <LoadingState :isVisible="isLoading" message="Retrieving year-to-date summary..." :absolute="true" />

      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 select-none">
        <span class="font-medium">Employee</span>
        <i class="mdi mdi-chevron-right text-xs text-slate-400"></i>
        <span class="font-medium">Compensation</span>
        <i class="mdi mdi-chevron-right text-xs text-slate-400"></i>
        <span class="font-semibold text-slate-900 dark:text-white">Year to Date</span>
      </nav>

      <!-- Dashboard Title Toolbar -->
      <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 select-none">
        <div>
          <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Year to Date (YTD)</h1>
          <p class="text-slate-550 dark:text-slate-400 text-sm font-medium mt-0.5">
            View your cumulative earnings, tax withholdings, contributions, and Net pay trend.
          </p>
        </div>

        <!-- Controls Toolbar -->
        <div class="flex flex-wrap items-center gap-3">
          
          <!-- Year Selector dropdown -->
          <div class="flex items-center gap-2 shrink-0">
            <label class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Year:</label>
            <div class="relative">
              <select v-model="selectedYear"
                class="pl-3 pr-8 py-2 text-xs font-extrabold bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl outline-none appearance-none cursor-pointer text-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 shadow-sm transition-all">
                <option value="2026">2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
              </select>
              <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
                <i class="mdi mdi-chevron-down text-base"></i>
              </div>
            </div>
          </div>

          <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1 hidden sm:block"></div>

          <!-- Export & Action Buttons -->
          <div class="flex flex-wrap items-center gap-2">
            <!-- Excel button -->
            <button 
              @click="exportToExcel"
              class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-indigo-650 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-sm hover:shadow-md transition-all cursor-pointer"
            >
              <i class="mdi mdi-file-excel-outline text-base text-emerald-600 dark:text-emerald-500"></i>
              <span>Excel</span>
            </button>

            <!-- PDF button -->
            <button 
              @click="exportToPDF"
              class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-indigo-650 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-sm hover:shadow-md transition-all cursor-pointer"
            >
              <i class="mdi mdi-file-pdf-box text-base text-rose-500"></i>
              <span>PDF</span>
            </button>

            <!-- Print button -->
            <button 
              @click="printTable"
              class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-indigo-650 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-700 rounded-xl font-bold text-xs shadow-sm hover:shadow-md transition-all cursor-pointer"
            >
              <i class="mdi mdi-printer text-base text-indigo-500"></i>
              <span>Print</span>
            </button>
          </div>

        </div>
      </div>

      <!-- Main YTD Dashboard Content (v-if check to make sure content loads correctly) -->
      <template v-if="!isLoading || ytdData.monthly.length > 0">
        
        <!-- YTD summary metric cards -->
        <YtdSummaryCards :summary="ytdData.summary" />

        <!-- MoM trend chart -->
        <YtdChart :monthlyData="ytdData.monthly" />

        <!-- Breakdown details -->
        <YtdBreakdown 
          :earnings="ytdData.earningsBreakdown" 
          :deductions="ytdData.deductionsBreakdown" 
        />

        <!-- Detailed tabular monthly view -->
        <YtdMonthlyTable 
          :records="filteredMonthlyData"
          v-model:searchQuery="searchQuery"
          :sortBy="sortBy"
          :sortDesc="sortDesc"
          @toggle-sort="toggleSort"
        />

      </template>
    </div>
  </div>
</template>

<script setup>
import { useYearToDate } from '../composables/useYearToDate';
import YtdSummaryCards from '../components/YtdSummaryCards.vue';
import YtdChart from '../components/YtdChart.vue';
import YtdBreakdown from '../components/YtdBreakdown.vue';
import YtdMonthlyTable from '../components/YtdMonthlyTable.vue';

// Import existing global components
import LoadingState from "@/src/components/LoadingState.vue";

const {
  selectedYear,
  isLoading,
  searchQuery,
  sortBy,
  sortDesc,
  ytdData,
  filteredMonthlyData,
  toggleSort,
  printTable,
  exportToExcel,
  exportToPDF
} = useYearToDate();
</script>

<style scoped>
@media print {
  /* Hide headers, breadcrumbs, inputs, filters, charts, and buttons during print */
  nav, button, select, label, .h-px, .mdi-magnify, input, .xl\:flex-row, #ytdMonthlyTable td:last-child, #ytdMonthlyTable th:last-child {
    display: none !important;
  }
  
  body, .flex-1, .page-content, #ytdMonthlyTable {
    background: white !important;
    color: black !important;
    padding: 0 !important;
    margin: 0 !important;
  }

  #ytdMonthlyTable {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    border: 1px solid #000;
  }
}
</style>