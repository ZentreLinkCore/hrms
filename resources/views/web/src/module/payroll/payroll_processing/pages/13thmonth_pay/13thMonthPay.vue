<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/70 dark:bg-slate-950/40">

    <!-- In-page processing status banner — shown when a run is still going but the
         modal was minimized/closed early, so progress stays visible on the page
         itself (avoids the fixed chatbot bubble covering a floating indicator) -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <processing-status-banner v-if="isProcessingActive && !isProgressModalOpen" label="13th Month Pay Processing"
        :progress="processingProgress" @view="isProgressModalOpen = true" />
    </Transition>

    <!-- Interrupted Task Resume Checkpoint Banner — shown when an unfinished process is detected -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <resume-processing-banner v-if="hasActiveCheckpoint && !isProcessingActive" :checkpoint="activeCheckpoint"
        @resume="handleResumeCheckpoint" @discard="handleDiscardCheckpoint" />
    </Transition>

    <!-- Header -->
    <HeaderBanner portal="payroll" :breadcrumbs="breadcrumbs" title="13th Month Pay Processing"
      description="Review computed YTD basic salaries, calculate pro-rated 13th-month pay, and process BIR-compliant tax-exempt allocations."
      icon-class="mdi-calculator">
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Cycle: Annual (13th)
            </span>
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Statutory Run
            </span>
          </div>
          <router-link :to="{ name: 'payroll_prooflist_13th_month_details' }"
            class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 hover:bg-white/25 px-3.5 py-2 text-xs font-bold text-white transition-colors">
            <i class="mdi mdi-table-large text-sm"></i>
            Full Details View
          </router-link>
          <div
            class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Processing Workflow
            </div>
            <p class="mt-1 text-sm font-semibold">Select pay group &rarr; Calculate allocations &rarr; Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>



    <!-- Statistics Panel Grid -->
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
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Eligible Headcount
          </p>
        </div>
      </div>

      <!-- Total 13th Month Liability -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-currency-usd text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.total13thMonth) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total 13th-Month
            (Gross)
          </p>
        </div>
      </div>

      <!-- Total Net Disbursement -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-650 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalNet) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Net
            Disbursement
          </p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card (Matching Regular Cycle Layout) -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">

      <!-- ── Row 1: Processing Scope (Pay Group) ─────────────────────────── -->
      <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center gap-3">
        <!-- Label -->
        <div class="flex items-center gap-1.5 shrink-0">
          <i class="mdi mdi-layers-outline text-cyan-600 dark:text-cyan-400 text-sm"></i>
          <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest whitespace-nowrap">Processing Scope</span>
        </div>

        <!-- Pay Group selector + spinner -->
        <div class="flex items-center gap-2 w-full sm:w-56 shrink-0">
          <div class="min-w-0 grow rounded-lg transition-all"
            :class="!isPayGroupSelected ? 'ring-2 ring-cyan-500/30' : ''">
            <c-select v-model="selectedPayGroup" :options="uniquePayGroups" placeholder="-- Select Pay Group --"
              :disabled="isLoading" clearable />
          </div>
          <div v-if="isLoading" class="shrink-0" title="Loading pay group roster...">
            <div class="w-4 h-4 rounded-full border-2 border-cyan-500/25 border-t-cyan-600 dark:border-t-cyan-400 animate-spin"></div>
          </div>
        </div>

        <!-- Calendar Year selector -->
        <div v-if="yearsOptions.length" class="w-full sm:w-44 shrink-0">
          <c-select v-model="selectedYear" :options="yearsOptions" placeholder="Select Year" />
        </div>

        <!-- Hint text when no group selected -->
        <p v-if="!isPayGroupSelected" class="text-[10px] text-slate-400 dark:text-slate-500 italic">
          Select a pay group to load the roster and enable processing controls.
        </p>

        <!-- Selected pay group badge -->
        <span v-else class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 text-[10px] font-black uppercase tracking-wider">
          <i class="mdi mdi-account-multiple-check text-xs"></i>
          {{ selectedPayGroupLabel }}
        </span>

        <!-- Action buttons pushed to right -->
        <div class="flex flex-wrap items-center gap-2 sm:ml-auto shrink-0">
          <button type="button"
            class="h-9 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-45 disabled:hover:bg-cyan-600 disabled:hover:shadow-sm disabled:cursor-not-allowed cursor-pointer"
            :disabled="!canProcess || (stats.pending + stats.processed) === 0"
            @click="confirmProcessAll"
            title="Calculate or re-process 13th month pay for all eligible employees in this pay group">
            <i class="mdi mdi-calculator text-sm"></i>
            <span>Process Group ({{ stats.pending + stats.processed }})</span>
          </button>

          <button type="button"
            class="h-9 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:hover:shadow-sm disabled:cursor-not-allowed cursor-pointer"
            :disabled="!canProcess || selectedEmpIds.length === 0"
            @click="confirmProcessSelected" title="Calculate 13th month pay for selected employees">
            <i class="mdi mdi-calculator-variant text-sm" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>

      <!-- ── Row 2: Filters & Search ────────────────────────────────────── -->
      <div class="p-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Text search -->
        <div class="relative w-full md:w-72 shrink-0">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input v-model="searchQuery" type="text" placeholder="Search employee name, ID..."
            class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/10 transition-all" />
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-2.5 grow">
          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="selectedDepartment" :options="uniqueDepartments" placeholder="All Departments" clearable />
          </div>

          <!-- Employee Status filter -->
          <div class="w-full sm:w-40">
            <c-select v-model="selectedStatus" :options="['Pending', 'Processed', 'Closed', 'No Rate', 'No Timesheet']"
              placeholder="All Statuses" clearable />
          </div>

          <!-- Employee Type filter -->
          <div class="w-full sm:w-40">
            <c-select v-model="selectedEmployeeType" :options="employeeTypeOptions" placeholder="All Employee Types" clearable />
          </div>

          <!-- Reset Button -->
          <button v-if="hasActiveFilters" type="button"
            class="h-9 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">

      <!-- Scope gate banner: a pay group must be picked before any run can be dispatched -->
      <div v-if="!isPayGroupSelected"
        class="px-4 py-3 bg-cyan-500/5 dark:bg-cyan-950/10 border-b border-cyan-100 dark:border-cyan-800/40 text-cyan-700 dark:text-cyan-400 text-xs font-semibold flex items-start gap-2 leading-relaxed">
        <i class="mdi mdi-account-multiple-check-outline text-base shrink-0"></i>
        <span>
          Select a <strong>Pay Group</strong> to enable 13th month pay processing. Runs are dispatched one group at a time,
          and only employees under the selected group will be computed.
        </span>
      </div>

      <!-- Loading Spinner Overlay -->
      <div v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-xl border-4 border-cyan-500/20 border-t-cyan-600 dark:border-t-cyan-400 animate-spin">
          </div>
          <span class="text-xs font-bold text-slate-600 dark:text-slate-300">Loading 13th month roster...</span>
        </div>
      </div>

      <!-- Table Component -->
      <div class="grow flex flex-col">
        <thirteenth-month-roster-table :employees="paginatedEmployees" v-model:selectedEmpIds="selectedEmpIds"
          :gates="gates" :has-active-filters="hasActiveFilters" :pay-group-selected="isPayGroupSelected"
          @singleProcess="handleSingleProcess" @viewBreakdown="handleViewBreakdown" @viewDetails="handleViewDetails" @resetFilters="resetFilters" />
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

    <!-- 13th Month Calculation Breakdown Modal -->
    <thirteenth-month-breakdown-modal :show="breakdownModal.show" :employee="breakdownModal.employee"
      @close="breakdownModal.show = false" />

    <!-- Confirm Dialog -->
    <process-confirm-modal :show="isConfirmOpen" :title="confirmTitle" :message="confirmMessage"
      :count="processingTargetIds.length" confirm-label="Process Calculations" @confirm="executeCalculations"
      @cancel="isConfirmOpen = false" />

    <!-- Process Progress Dialog -->
    <processing-progress-modal :is-active="isProgressModalOpen" :progress="processingProgress" :logs="processingLogs"
      :success="processingSuccess" @close="closeProgressModal" />

  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { use13thMonthPay } from '../../composables/use13thMonthPay';
import ThirteenthMonthRosterTable from '../../components/ThirteenthMonthRosterTable.vue';
import ThirteenthMonthBreakdownModal from '../../components/ThirteenthMonthBreakdownModal.vue';
import ProcessConfirmModal from '../../components/ProcessConfirmModal.vue';
import ProcessingProgressModal from '../../components/ProcessingProgressModal.vue';
import ProcessingStatusBanner from '../../components/ProcessingStatusBanner.vue';
import ResumeProcessingBanner from '../../components/ResumeProcessingBanner.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { ThirteenthMonthPayItem } from '../../types/types.13th_month_pay';

const router = useRouter();

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Processing' },
  { label: '13th Month Pay' },
];

const store = use13thMonthPay();

const {
  employees,
  isLoading,
  selectedYear,
  yearsList,
  payGroups,
  departmentOptions,
  employeeTypeOptions,
  selectedPayGroup,
  selectedEmployeeType,
  isPayGroupSelected,
  uniquePayGroups,
  selectedPayGroupLabel,
  canProcess,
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
  process13thMonthPayroll,
  currentPage,
  perPage,
  paginatedEmployees,
  totalPages,
  paginationData,
  activeCheckpoint,
  hasActiveCheckpoint,
  handleResumeCheckpoint,
  handleDiscardCheckpoint
} = store;

// Dropdowns Options Mapper
const yearsOptions = computed(() =>
  yearsList.value.map((year) => ({
    label: `${year} Calendar Year`,
    value: year
  }))
);

const hasActiveFilters = computed(() => {
  return searchQuery.value !== '' || selectedDepartment.value !== '' || selectedStatus.value !== '' || selectedEmployeeType.value !== '';
});

// Modal Actions
const isConfirmOpen = ref(false);
const confirmTitle = ref('');
const confirmMessage = ref('');
const processingTargetIds = ref<(string | number)[]>([]);

function confirmProcessAll() {
  const eligibleIds = filteredEmployees.value
    .filter((e) => e.payroll_status === 'Pending' || e.payroll_status === 'Processed')
    .map((e) => e.empid);

  if (eligibleIds.length === 0) return;

  processingTargetIds.value = eligibleIds;
  confirmTitle.value = `Calculate 13th Month (${selectedPayGroupLabel.value})`;
  confirmMessage.value = `This will execute or re-process 13th-month calculations for ${eligibleIds.length} eligible employee(s) in group "${selectedPayGroupLabel.value}".`;
  isConfirmOpen.value = true;
}

function confirmProcessSelected() {
  if (selectedEmpIds.value.length === 0) return;

  processingTargetIds.value = [...selectedEmpIds.value];
  confirmTitle.value = `Calculate 13th Month for Selected (${selectedPayGroupLabel.value})`;
  confirmMessage.value = `This will compute 13th-month allocations for the selected ${selectedEmpIds.value.length} employee(s) in group "${selectedPayGroupLabel.value}".`;
  isConfirmOpen.value = true;
}

function handleSingleProcess(empid: string) {
  processingTargetIds.value = [empid];
  confirmTitle.value = 'Calculate 13th Month Pay';
  confirmMessage.value = `This will calculate the 13th-month pay values for employee ID ${empid}.`;
  isConfirmOpen.value = true;
}

async function executeCalculations() {
  isConfirmOpen.value = false;
  await process13thMonthPayroll(processingTargetIds.value);
}

function closeProgressModal() {
  isProgressModalOpen.value = false;
}

// Breakdown Modal State
const breakdownModal = ref<{ show: boolean; employee: ThirteenthMonthPayItem | null }>({
  show: false,
  employee: null
});

function handleViewBreakdown(employee: ThirteenthMonthPayItem) {
  breakdownModal.value.employee = employee;
  breakdownModal.value.show = true;
}

function handleViewDetails(empid: string) {
  router.push({ name: 'payroll_prooflist_13th_month_details', query: { empid } });
}
</script>