<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Schedule 1 - Alphalist of Employees"
      description=" Roster of regular (non-minimum-wage) employees withheld with taxes for annual BIR electronic submission and validation."
      icon-class="mdi-chart-box-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Annual Return (1604-C)
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Schedule 1
            </span>
          </div>
          <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              TRAIN Law Compliant
            </div>
            <p class="mt-1 text-sm font-semibold">Excludes Minimum Wage Earners (reported separately under Schedule 2).</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Stat Cards: Headcount / Total Gross / Total Tax Due / Total Withheld -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-multiple-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ stats.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Headcount (Non-MWE)</p>
        </div>
      </div>

      <!-- Total Gross -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalGross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Gross Pay</p>
        </div>
      </div>

      <!-- Total Tax Due -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calculator text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalTaxDue) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Tax Due</p>
        </div>
      </div>

      <!-- Total Tax Withheld -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-check-decagram-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-emerald-650 dark:text-emerald-400 leading-tight font-mono">
            {{ formatCurrency(stats.totalTaxWithheld) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Tax Withheld</p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar -->
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Text search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search name, EMP ID or TIN..."
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedDepartment"
              :options="uniqueDepartments"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Adjustment filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedAdjustmentType"
              :options="['Refund', 'Collectible', 'Exempt']"
              placeholder="All Adjustments"
              clearable
            />
          </div>

          <!-- Reset Filters -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export Action -->
        <div class="flex items-center gap-2 justify-end">
          <button
            @click="triggerExport"
            :disabled="isExporting"
            class="inline-flex items-center gap-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 disabled:bg-cyan-600/60 disabled:cursor-not-allowed px-4 py-2.5 text-xs font-bold text-white shadow-md hover:shadow-lg transition-all cursor-pointer"
          >
            <i v-if="isExporting" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-file-excel-outline text-sm"></i>
            <span>{{ isExporting ? 'Generating Excel...' : 'Export to Excel' }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Export Alert Success Toast -->
    <div
      v-if="showExportSuccess"
      class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-600 dark:text-emerald-400 flex items-center justify-between"
    >
      <div class="flex items-center gap-2">
        <i class="mdi mdi-check-circle text-base"></i>
        <span><strong>Success!</strong> Alphalist Schedule 1 has been exported to Excel.</span>
      </div>
      <button @click="showExportSuccess = false" class="text-emerald-600 dark:text-emerald-400 hover:opacity-85 font-black uppercase text-[10px]">
        Close
      </button>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      
      <!-- Loading Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Alphalist...</span>
        </div>
      </div>

      <!-- Table Sub-Header -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Schedule 1 List
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} rows found
          </span>
        </div>

        <!-- Year selector -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tax Year:</span>
          <div class="w-44">
            <c-select
              v-model="selectedYear"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>
        </div>
      </div>

      <!-- Roster Table -->
      <div class="grow flex flex-col">
        <template v-if="filteredEmployees.length > 0">
          <alphalist-schedule-1-table
            :employees="paginatedEmployees"
            :totals="filteredTotals"
            class="grow"
          />
        </template>

        <!-- Empty State -->
        <div v-else class="flex min-h-[320px] items-center justify-center p-8">
          <div class="max-w-sm rounded-3xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-8 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
              <i class="mdi mdi-chart-box-outline text-2xl"></i>
            </div>
            <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-700 dark:text-slate-250">No records found</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
              Select a different calendar year, or adjust your filters to see regular employees with processed YTD data.
            </p>
          </div>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Rows per page -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="perPage"
            class="px-2.5 py-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-750 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
          >
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <span class="text-xs text-slate-455 font-bold tracking-wide uppercase ml-2">
            Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
          </span>
        </div>

        <!-- Pagination -->
        <div class="sm:order-2 order-1">
          <Pagination
            :data="paginationData"
            :current-page="currentPage"
            :total-pages="totalPages"
            :is-loading="isLoading"
            :limit="3"
            @page-changed="(page: number) => currentPage = page"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import AlphalistSchedule1Table from './components/AlphalistSchedule1Table.vue';
import { useAlphalistSchedule1 } from './composables/useAlphalistSchedule1';
import { formatCurrency } from '@/src/utils/currency';

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Government Routines' },
  { label: 'BIR', href: '/payroll/bir' },
  { label: 'Alphalist Schedule 1', active: true },
];

const {
  isLoading,
  selectedYear,
  yearsList,
  searchQuery,
  selectedDepartment,
  selectedAdjustmentType,
  filteredEmployees,
  paginatedEmployees,
  currentPage,
  perPage,
  totalPages,
  paginationData,
  filteredTotals,
  stats,
  hasActiveFilters,
  uniqueDepartments,
  resetFilters,
} = useAlphalistSchedule1();

// Map years list to CSelect options
const yearsOptions = computed(() =>
  yearsList.value.map((year) => ({
    label: `${year} Calendar Year`,
    value: year,
  }))
);

// Excel Export state & actions (Gate 1 mock, Excel download)
const isExporting = ref(false);
const showExportSuccess = ref(false);

function triggerExport() {
  isExporting.value = true;
  showExportSuccess.value = false;
  setTimeout(() => {
    isExporting.value = false;
    showExportSuccess.value = true;
    
    // Auto close alert after 5s
    setTimeout(() => {
      showExportSuccess.value = false;
    }, 5000);
  }, 1500);
}
</script>

<style scoped>
</style>