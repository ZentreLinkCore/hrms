<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/70 dark:bg-slate-950/40">

    <!-- In-page processing status banner — shown when a run is still going but the
         modal was minimized/closed early, so progress stays visible on the page
         itself (avoids the fixed chatbot bubble covering a floating indicator) -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <processing-status-banner v-if="isProcessingActive && !isProgressModalOpen"
        label="Year-End Annualization Processing" :progress="processingProgress"
        @view="isProgressModalOpen = true" />
    </Transition>

    <!-- Interrupted Task Resume Checkpoint Banner — shown when an unfinished process is detected -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <resume-processing-banner v-if="hasActiveCheckpoint && !isProcessingActive" :checkpoint="activeCheckpoint"
        @resume="handleResumeCheckpoint" @discard="handleDiscardCheckpoint" />
    </Transition>

    <!-- Header -->
    <HeaderBanner portal="payroll" :breadcrumbs="breadcrumbs" title="Year End Processing"
      description="Reconcile year-to-date withholding tax against BIR annual tax due, and post the annualized refund or collectible."
      icon-class="mdi-scale-balance">
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Cycle: Annual (Year-End)
            </span>
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Statutory Run
            </span>
          </div>
          <div
            class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Processing Workflow
            </div>
            <p class="mt-1 text-sm font-semibold">Verify YTD basics &rarr; Annualize tax &rarr; Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>


    <!-- Statistics Panel Grid: Headcount / Total Refunds / Total Collectibles -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Headcount -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ stats.total }} <span class="text-xs font-normal text-slate-400">({{ stats.processed }} Processed)</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Headcount</p>
        </div>
      </div>

      <!-- Total Refunds -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-refund text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-emerald-650 dark:text-emerald-400 leading-tight font-mono">
            {{ formatCurrency(stats.totalRefunds) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Refunds</p>
        </div>
      </div>

      <!-- Total Collectibles -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-minus text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-rose-650 dark:text-rose-400 leading-tight font-mono">
            {{ formatCurrency(stats.totalCollectibles) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Collectibles
          </p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div
      class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and Filter dropdowns -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Text search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="searchQuery" type="text" placeholder="Search employee name, ID..."
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm" />
          </div>

          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="selectedDepartment" :options="uniqueDepartments" placeholder="All Departments"
              clearable />
          </div>

          <!-- Status filter -->
          <div class="w-full sm:w-40">
            <c-select v-model="selectedStatus" :options="['Pending', 'Processed', 'Closed']" placeholder="All Statuses"
              clearable />
          </div>

          <!-- Reset Button -->
          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Processing action controls -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!selectedYear || !gates.tk_closed || gates.pay_processed || (stats.pending + stats.processed) === 0"
            @click="confirmProcessAll"
            title="Calculate or re-process year end annualization for all eligible employees in chunks of 10">
            <i class="mdi mdi-scale-balance text-base"></i>
            <span>Process All ({{ stats.pending + stats.processed }})</span>
          </button>

          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!selectedYear || !gates.tk_closed || gates.pay_processed || selectedEmpIds.length === 0"
            @click="confirmProcessSelected" title="Calculate year end annualization for selected employees">
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">

      <!-- Loading Spinner Overlay -->
      <div v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
          </div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
            Roster...</span>
        </div>
      </div>

      <!-- Table Sub-Header Banner -->
      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Year End Annualization Roster
          </h5>
          <span
            class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} active rows
          </span>
        </div>

        <!-- Year selector filter -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Processing Year:</span>
          <div class="w-32">
            <c-select v-model="selectedYear" :options="yearsOptions" placeholder="-- Select Year --"
              :searchable="false" />
          </div>
        </div>
      </div>

      <!-- Spec warning gate banner: Timekeeping not locked -->
      <div v-if="!gates.tk_closed"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>Timekeeping for this year is not yet closed. Payroll processing is disabled.</span>
      </div>

      <!-- Spec warning gate banner: Payroll already closed/finalized -->
      <div v-else-if="gates.pay_processed"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-lock text-base"></i>
        <span>Payroll has been closed and locked for this year cycle. Calculations are read-only.</span>
      </div>

      <!-- Spec info banner: Ready to Lock -->
      <div v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
        class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-450 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
        <span>All employee annualizations completed! Roster is ready to be locked and finalized.</span>
      </div>

      <!-- Data Table -->
      <div class="grow flex flex-col">
        <year-end-roster-table :employees="paginatedEmployees" v-model:selected-emp-ids="selectedEmpIds" :gates="gates"
          :has-active-filters="hasActiveFilters" @single-process="handleSingleProcess"
          @view-breakdown="handleViewBreakdown" @reset-filters="resetFilters" class="grow" />
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows per page -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="perPage"
            class="px-2.5 py-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-750 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500/20">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <span class="text-xs text-slate-455 font-bold tracking-wide uppercase ml-2">
            Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
          </span>
        </div>

        <!-- Right Side: Pagination buttons -->
        <div class="sm:order-2 order-1">
          <Pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages"
            :is-loading="isLoading" :limit="3" @page-changed="(page: number) => currentPage = page" />
        </div>
      </div>
    </div>

    <!-- Breakdown Drill-down -->
    <year-end-breakdown-modal :show="drilldownModal.show" :employee="drilldownModal.employee"
      @close="drilldownModal.show = false" />

    <!-- Confirm Dialog -->
    <process-confirm-modal :show="isConfirmOpen" :title="confirmTitle" :message="confirmMessage"
      :count="processingTargetIds.length" confirm-label="Process Annualization" @confirm="executeCalculations"
      @cancel="isConfirmOpen = false" />

    <!-- Process Progress Dialog — visibility is independent of the run itself, so
         dismissing it (backdrop/Escape) never interrupts the batch in progress -->
    <processing-progress-modal :is-active="isProgressModalOpen" :progress="processingProgress" :logs="processingLogs"
      :success="processingSuccess" @close="closeProgressModal" />

  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { useYearEnd } from '../../composables/useYearEnd';
import YearEndRosterTable from '../../components/YearEndRosterTable.vue';
import YearEndBreakdownModal from '../../components/YearEndBreakdownModal.vue';
import ProcessConfirmModal from '../../components/ProcessConfirmModal.vue';
import ProcessingProgressModal from '../../components/ProcessingProgressModal.vue';
import ProcessingStatusBanner from '../../components/ProcessingStatusBanner.vue';
import ResumeProcessingBanner from '../../components/ResumeProcessingBanner.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { YearEndEmployee } from '../../types/types.year_end';

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Processing' },
  { label: 'Year End' },
];

const {
  employees,
  isLoading,
  selectedYear,
  yearsList,
  gates,
  selectedEmpIds,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  isProcessingActive,
  isProgressModalOpen,
  processingProgress,
  processingLogs,
  processingSuccess,
  uniqueDepartments,
  filteredEmployees,
  stats,
  resetFilters,
  processYearEndPayroll,
  currentPage,
  perPage,
  paginatedEmployees,
  totalPages,
  paginationData,
  activeCheckpoint,
  hasActiveCheckpoint,
  handleResumeCheckpoint,
  handleDiscardCheckpoint
} = useYearEnd();

// Simulation toggles removed — page is now backed by live API data (Gate 2).

// Dropdowns Options Mapper
const yearsOptions = computed(() =>
  yearsList.value.map((year) => ({
    label: `${year} Calendar Year`,
    value: year
  }))
);

const hasActiveFilters = computed(() => {
  return searchQuery.value !== '' || selectedDepartment.value !== '' || selectedStatus.value !== '';
});

// Modal Actions
const isConfirmOpen = ref(false);
const confirmTitle = ref('');
const confirmMessage = ref('');
const processingTargetIds = ref<(string | number)[]>([]);

const drilldownModal = ref<{ show: boolean; employee: YearEndEmployee | null }>({
  show: false,
  employee: null,
});

function confirmProcessAll() {
  const eligibleIds = filteredEmployees.value
    .filter((e) => e.payroll_status === 'Pending' || e.payroll_status === 'Processed')
    .map((e) => e.empid);

  if (eligibleIds.length === 0) return;

  processingTargetIds.value = eligibleIds;
  confirmTitle.value = 'Annualize Tax for All';
  confirmMessage.value = 'This will execute or re-process year-end tax annualization for all eligible employees matching your filters for the active calendar year.';
  isConfirmOpen.value = true;
}

function confirmProcessSelected() {
  if (selectedEmpIds.value.length === 0) return;

  processingTargetIds.value = [...selectedEmpIds.value];
  confirmTitle.value = 'Annualize Tax for Selected';
  confirmMessage.value = 'This will compute the annualized tax refund/collectible for the selected employees.';
  isConfirmOpen.value = true;
}

function handleSingleProcess(empid: string) {
  processingTargetIds.value = [empid];
  confirmTitle.value = 'Annualize Year End Tax';
  confirmMessage.value = `This will calculate the year-end tax annualization for employee ID ${empid}.`;
  isConfirmOpen.value = true;
}

async function executeCalculations() {
  isConfirmOpen.value = false;
  await processYearEndPayroll(processingTargetIds.value);
}

/**
 * Called when the user closes/minimizes the processing progress modal. This ONLY
 * toggles modal visibility — the batch run and its roster refetch live in
 * processYearEndPayroll and keep running independently (surfaced via the
 * background progress pill instead).
 */
function closeProgressModal() {
  isProgressModalOpen.value = false;
}

function handleViewBreakdown(employee: YearEndEmployee) {
  drilldownModal.value = { show: true, employee };
}
</script>
