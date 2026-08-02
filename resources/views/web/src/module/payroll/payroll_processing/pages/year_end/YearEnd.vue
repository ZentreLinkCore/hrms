<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- PrimeVue Toast Component -->
    <Toast />

    <!-- In-page processing status banner -->
    <Transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <ProcessingStatusBanner
        v-if="isProcessingActive && !isProgressModalOpen"
        label="Year-End Annualization Processing"
        :progress="processingProgress"
        @view="isProgressModalOpen = true"
      />
    </Transition>

    <!-- Interrupted Task Resume Checkpoint Banner -->
    <Transition
      enter-active-class="transition ease-out duration-200"
      enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <ResumeProcessingBanner
        v-if="hasActiveCheckpoint && !isProcessingActive"
        :checkpoint="activeCheckpoint"
        @resume="handleResumeCheckpoint"
        @discard="handleDiscardCheckpoint"
      />
    </Transition>

    <!-- ── 1. Header Banner ── -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Year End Processing"
      description="Reconcile year-to-date withholding tax against BIR annual tax due, and post the annualized refund or collectible."
      icon-class="mdi-scale-balance"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Cycle: Annual (Year-End)
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Statutory Run
            </span>
          </div>
          <div class="rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-1.5 text-[9px] font-black uppercase tracking-wider text-cyan-200">
              <i class="mdi mdi-information-outline"></i>
              Processing Workflow
            </div>
            <p class="mt-0.5 text-xs font-semibold">Verify YTD basics &rarr; Annualize tax &rarr; Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- ── 2. Statistics Summary Cards Grid ── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Headcount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Annualization Headcount
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ stats.total }} Roster
          </span>
          <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ stats.processed }} Processed
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-group"></i>
        </div>
      </div>

      <!-- Total Refunds -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Tax Refunds
          </span>
          <span class="text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono mt-0.5 block">
            {{ formatCurrency(stats.totalRefunds) }}
          </span>
          <span class="text-[10px] font-bold text-slate-400 mt-0.5 block">
            Employee Refund Total
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-refund"></i>
        </div>
      </div>

      <!-- Total Collectibles -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Tax Collectibles
          </span>
          <span class="text-lg font-black text-rose-600 dark:text-rose-400 font-mono mt-0.5 block">
            {{ formatCurrency(stats.totalCollectibles) }}
          </span>
          <span class="text-[10px] font-bold text-slate-400 mt-0.5 block">
            Tax Payable Deficiency
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-minus"></i>
        </div>
      </div>
    </div>

    <!-- ── 3. Filters & Action Bar Card (Matching Regular Cycle Layout) ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
      
      <!-- Row 1: Processing Scope (Pay Group) Selection -->
      <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center gap-3">
        <div class="flex items-center gap-1.5 shrink-0">
          <i class="mdi mdi-layers-outline text-cyan-600 dark:text-cyan-400 text-sm"></i>
          <span class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest whitespace-nowrap">
            Processing Scope
          </span>
        </div>

        <div class="flex items-center gap-2 w-full sm:w-64 shrink-0">
          <div class="min-w-0 grow rounded-lg transition-all" :class="!isPayGroupSelected ? 'ring-2 ring-cyan-500/30' : ''">
            <c-select
              v-model="selectedPayGroup"
              :options="uniquePayGroups"
              placeholder="-- Select Pay Group --"
              :disabled="isLoading"
              clearable
            />
          </div>
          <div v-if="isLoading" class="shrink-0" title="Loading pay group roster...">
            <div class="w-4 h-4 rounded-full border-2 border-cyan-500/25 border-t-cyan-600 dark:border-t-cyan-400 animate-spin"></div>
          </div>
        </div>

        <p v-if="!isPayGroupSelected" class="text-[10px] text-slate-400 dark:text-slate-500 italic">
          Select a pay group to load the roster and enable processing controls.
        </p>

        <span v-else class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 text-[10px] font-black uppercase tracking-wider">
          <i class="mdi mdi-account-multiple-check text-xs"></i>
          {{ selectedPayGroup }}
        </span>

        <!-- Action Controls pushed to right -->
        <div class="flex flex-wrap items-center gap-2 sm:ml-auto shrink-0">
          <button
            type="button"
            class="h-9 px-4 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!isPayGroupSelected || !selectedYear || !gates.tk_closed || gates.pay_processed || (stats.pending + stats.processed) === 0"
            @click="confirmProcessAll"
            title="Calculate year end annualization for selected Pay Group"
          >
            <i class="mdi mdi-scale-balance text-base"></i>
            <span>Process All ({{ stats.pending + stats.processed }})</span>
          </button>

          <button
            type="button"
            class="h-9 px-4 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!isPayGroupSelected || !selectedYear || !gates.tk_closed || gates.pay_processed || selectedEmpIds.length === 0"
            @click="confirmProcessSelected"
            title="Calculate year end annualization for selected employees"
          >
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>

      <!-- Row 2: Secondary Roster Filters (Search, Department, Status) -->
      <div v-if="isPayGroupSelected" class="px-4 py-3 flex flex-wrap items-center gap-3">
        <div class="relative w-full sm:w-72">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search employee name, ID..."
            class="w-full h-9 pl-9 pr-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
          />
        </div>

        <div class="w-full sm:w-48">
          <c-select
            v-model="selectedDepartment"
            :options="uniqueDepartments"
            placeholder="All Departments"
            clearable
          />
        </div>

        <div class="w-full sm:w-40">
          <c-select
            v-model="selectedStatus"
            :options="['Pending', 'Processed', 'Closed']"
            placeholder="All Statuses"
            clearable
          />
        </div>

        <button
          v-if="hasActiveFilters"
          type="button"
          class="px-3.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
          @click="resetFilters"
        >
          <i class="mdi mdi-restore text-sm"></i>
          <span>Reset</span>
        </button>
      </div>
    </div>

    <!-- ── 4. Main Data Table Container Card ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      
      <!-- Loading Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Roster...
          </span>
        </div>
      </div>

      <!-- Table Sub-Header Banner -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Year End Annualization Roster
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} active rows
          </span>
        </div>

        <!-- Year Selector Filter -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Processing Year:</span>
          <div class="w-40">
            <c-select
              v-model="selectedYear"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>
        </div>
      </div>

      <!-- Prompt Banner when no Pay Group is selected -->
      <div
        v-if="!isPayGroupSelected"
        class="px-5 py-4 bg-cyan-500/5 dark:bg-cyan-950/20 border-b border-cyan-100 dark:border-cyan-800/40 text-cyan-800 dark:text-cyan-300 text-xs font-bold flex items-center justify-center gap-2"
      >
        <i class="mdi mdi-layers-outline text-lg text-cyan-600 dark:text-cyan-400"></i>
        <span>Please select a Pay Group above to load the roster and enable year-end processing.</span>
      </div>

      <!-- Spec Warning Gate Banners -->
      <template v-else>
        <div
          v-if="!gates.tk_closed"
          class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2"
        >
          <i class="mdi mdi-alert-circle text-base"></i>
          <span>Timekeeping for this year is not yet closed. Payroll processing is disabled.</span>
        </div>

        <div
          v-else-if="gates.pay_processed"
          class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2"
        >
          <i class="mdi mdi-lock text-base"></i>
          <span>Payroll has been closed and locked for this year cycle. Calculations are read-only.</span>
        </div>

        <div
          v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
          class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-300 text-xs font-semibold flex items-center gap-2"
        >
          <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
          <span>All employee annualizations completed! Roster is ready to be locked and finalized.</span>
        </div>
      </template>

      <!-- Data Table -->
      <div class="grow flex flex-col">
        <year-end-roster-table
          :employees="paginatedEmployees"
          v-model:selected-emp-ids="selectedEmpIds"
          :gates="gates"
          :has-active-filters="hasActiveFilters"
          @single-process="handleSingleProcess"
          @view-breakdown="handleViewBreakdown"
          @reset-filters="resetFilters"
          class="grow"
        />
      </div>

      <!-- ── Standard Pagination Footer ── -->
      <div
        v-if="filteredEmployees.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="perPage"
            class="px-2.5 py-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer"
          >
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <span class="text-xs text-slate-400 font-bold uppercase tracking-wider ml-2">
            Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
          </span>
        </div>

        <div class="sm:order-2 order-1">
          <Pagination
            :data="paginationData"
            :current-page="currentPage"
            :total-pages="totalPages"
            :limit="3"
            @page-changed="(page: number) => currentPage = page"
          />
        </div>
      </div>
    </div>

    <!-- Breakdown Drilldown -->
    <YearEndBreakdownModal
      :show="drilldownModal.show"
      :employee="drilldownModal.employee"
      @close="drilldownModal.show = false"
    />

    <!-- Confirm Dialog -->
    <ProcessConfirmModal
      :show="isConfirmOpen"
      :title="confirmTitle"
      :message="confirmMessage"
      :count="processingTargetIds.length"
      confirm-label="Process Annualization"
      @confirm="executeCalculations"
      @cancel="isConfirmOpen = false"
    />

    <!-- Process Progress Dialog -->
    <ProcessingProgressModal
      :is-active="isProgressModalOpen"
      :progress="processingProgress"
      :logs="processingLogs"
      :success="processingSuccess"
      @close="closeProgressModal"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Pagination from '@/src/components/Pagination.vue';
import { useYearEnd } from '../../composables/useYearEnd';
import YearEndRosterTable from '../../components/YearEndRosterTable.vue';
import YearEndBreakdownModal from '../../components/YearEndBreakdownModal.vue';
import ProcessConfirmModal from '../../components/ProcessConfirmModal.vue';
import ProcessingProgressModal from '../../components/ProcessingProgressModal.vue';
import ProcessingStatusBanner from '../../components/ProcessingStatusBanner.vue';
import ResumeProcessingBanner from '../../components/ResumeProcessingBanner.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { YearEndEmployee } from '../../types/types.year_end';

const toast = useToast();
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
  selectedPayGroup,
  selectedDepartment,
  selectedStatus,
  isPayGroupSelected,
  isProcessingActive,
  isProgressModalOpen,
  processingProgress,
  processingLogs,
  processingSuccess,
  uniquePayGroups,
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
  confirmMessage.value = `This will execute or re-process year-end tax annualization for all eligible employees in ${selectedPayGroup.value} for the active calendar year.`;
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
  toast.add({
    severity: 'success',
    summary: 'Annualization Executed',
    detail: `Tax annualization processed for selected employee(s).`,
    life: 3000
  });
}

function closeProgressModal() {
  isProgressModalOpen.value = false;
}

function handleViewBreakdown(employee: YearEndEmployee) {
  drilldownModal.value = { show: true, employee };
}
</script>
