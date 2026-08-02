<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/70 dark:bg-slate-950/40">

    <!-- In-page processing status banner — shown when a run is still going but the
         modal was minimized/closed early, so progress stays visible on the page
         itself (avoids the fixed chatbot bubble covering a floating indicator) -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <processing-status-banner v-if="isProcessingActive && !isProgressModalOpen" label="Final Pay Processing"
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
    <HeaderBanner portal="payroll" :breadcrumbs="breadcrumbs" title="Final Pay Processing"
      description="Compute last worked salary, pro-rated 13th month, unused leave conversion, and settlement deductions for separating employees."
      icon-class="mdi-briefcase-account-outline">
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-briefcase-check-outline text-sm"></i>
              Cycle: Final
            </span>
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
              Clearance-Gated
            </span>
          </div>
          <div
            class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Final Pay Workflow
            </div>
            <p class="mt-1 text-sm font-semibold">TK Clearance endorsed → Process → Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Mock Simulation Console (Design-First) -->
    <div
      class="bg-cyan-50 dark:bg-cyan-950/20 border border-cyan-200/50 dark:border-cyan-800/50 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h5 class="text-xs font-black text-cyan-800 dark:text-cyan-400 uppercase tracking-wider">
          <i class="mdi mdi-flask-outline mr-1"></i> Mock Simulation Console
        </h5>
        <p class="text-[10px] text-cyan-600 dark:text-cyan-500 mt-0.5">
          Toggle gates to preview clearance blocks, disabled states, and warning banners defined in the spec.
        </p>
      </div>
      <div class="flex items-center gap-4 text-xs font-semibold text-slate-700 dark:text-slate-300">
        <label class="flex items-center gap-1.5 cursor-pointer">
          <input type="checkbox" v-model="simulateTkOpen"
            class="rounded border-slate-300 dark:border-slate-700 text-cyan-650 focus:ring-cyan-500/20" />
          <span>Simulate TK Not Closed</span>
        </label>
        <label class="flex items-center gap-1.5 cursor-pointer">
          <input type="checkbox" v-model="simulatePayClosed"
            class="rounded border-slate-300 dark:border-slate-700 text-cyan-650 focus:ring-cyan-500/20" />
          <span>Simulate Pay Finalized</span>
        </label>
      </div>
    </div>

    <!-- Filters & Action Bar -->
    <div
      class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">

        <!-- Search + Filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search -->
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

          <!-- Separation Reason filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="selectedSeparationReason" :options="uniqueSeparationReasons" placeholder="All Reasons"
              clearable />
          </div>

          <!-- Clearance Status filter -->
          <div class="w-full sm:w-44">
            <c-select v-model="selectedClearanceStatus" :options="['Cleared', 'With Accountability', 'Pending']"
              placeholder="All Clearances" clearable />
          </div>

          <!-- Status filter -->
          <div class="w-full sm:w-40">
            <c-select v-model="selectedStatus" :options="['Pending', 'Processed', 'Closed', 'No Rate']"
              placeholder="All Statuses" clearable />
          </div>

          <!-- Reset filters -->
          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Processing Action Controls -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!activeGates.tk_closed || activeGates.pay_processed || stats.pending === 0"
            @click="handleProcessAll" title="Compute final pay for all cleared pending employees">
            <i class="mdi mdi-calculator text-base"></i>
            <span>Process All ({{ stats.pending }})</span>
          </button>

          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!activeGates.tk_closed || activeGates.pay_processed || selectedEmpIds.length === 0"
            @click="handleBulkProcess" title="Compute final pay for selected employees">
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Separated -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-arrow-right text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ stats.total }}
            <span class="text-xs font-normal text-slate-400">({{ stats.cleared }} Cleared)</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Separated Employees
          </p>
        </div>
      </div>

      <!-- With Accountability -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ stats.withAccountability }}
            <span class="text-xs font-normal text-slate-400">Flagged</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">With Accountabilities
          </p>
        </div>
      </div>

      <!-- Total Gross Final Pay -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalGross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Gross Final Pay
          </p>
        </div>
      </div>

      <!-- Total Final Net -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-655 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalNet) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Final Net Pay
          </p>
        </div>
      </div>
    </div>

    <!-- Main Table Container -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">

      <!-- Loading Overlay -->
      <div v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
          </div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
            Final Pay Roster...</span>
        </div>
      </div>

      <!-- Table Sub-Header -->
      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Separated Employee Roster
          </h5>
          <span
            class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} rows
          </span>
        </div>


      </div>

      <!-- Gate Banners -->
      <!-- TK Not Closed -->
      <div v-if="!activeGates.tk_closed"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>Timekeeping final pay processing is not yet closed. Payroll computation is disabled until TK signs
          off.</span>
      </div>

      <!-- Pay Already Finalized -->
      <div v-else-if="activeGates.pay_processed || stats.closed > 0"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-lock text-base"></i>
        <span>Payroll has been closed and locked for this period. Final Pay records are read-only.</span>
      </div>

      <!-- With Accountability Warning -->
      <div v-else-if="stats.withAccountability > 0"
        class="px-5 py-3.5 bg-amber-500/5 dark:bg-amber-950/10 border-b border-amber-100 dark:border-amber-800/40 text-amber-700 dark:text-amber-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-alert text-base"></i>
        <span>{{ stats.withAccountability }} employee(s) have open accountabilities from HR clearance and are blocked
          from
          final pay processing until cleared.</span>
      </div>

      <!-- All Cleared, Ready to Lock -->
      <div v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
        class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-450 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
        <span>All final pay computations completed! Roster is ready to be closed and sent to Payroll Closing.</span>
      </div>

      <!-- Table Content -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 600px; overflow-y: auto;" class="grow">
          <FinalPayRosterTable :employees="paginatedEmployees" v-model:selectedEmpIds="selectedEmpIds"
            :gates="activeGates" :has-active-filters="hasActiveFilters" @singleProcess="handleSingleProcess"
            @viewBreakdown="handleViewBreakdown" @resetFilters="resetFilters" />
        </simplebar>
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Rows per page -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="perPage"
            class="px-2.5 py-1 text-xs border border-slate-250 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Pagination -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages" :limit="3"
            :is-loading="isLoading" @page-changed="(page) => currentPage = page" />
        </div>
      </div>
    </div>

    <!-- Final Pay Breakdown Modal -->
    <FinalPayBreakdownModal :show="drilldownModal.show" :employee="drilldownModal.employee"
      @close="drilldownModal.show = false" />

    <!-- Process Confirmation Modal -->
    <ProcessConfirmModal :show="confirmModal.show" :title="confirmModal.title" :message="confirmModal.message"
      :count="confirmModal.count" :confirm-label="confirmModal.confirmLabel" @confirm="onProcessConfirmed"
      @cancel="confirmModal.show = false" />

    <!-- Processing Progress Modal — visibility is independent of the run itself, so
         dismissing it (backdrop/Escape) never interrupts the batch in progress -->
    <ProcessingProgressModal :is-active="isProgressModalOpen" :progress="processingProgress" :logs="processingLogs"
      :success="processingSuccess" @close="isProgressModalOpen = false" />

  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useToast } from 'primevue/usetoast';
import { useFinalPay } from '../../composables/useFinalPay';
import { formatCurrency } from '@/src/utils/currency';

// Component imports
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import CenterPagination from '@/src/components/custom/CenterPaginationComponent.vue';
import FinalPayRosterTable from '../../components/FinalPayRosterTable.vue';
import FinalPayBreakdownModal from '../../components/FinalPayBreakdownModal.vue';
import ProcessConfirmModal from '../../components/ProcessConfirmModal.vue';
import ProcessingProgressModal from '../../components/ProcessingProgressModal.vue';
import ProcessingStatusBanner from '../../components/ProcessingStatusBanner.vue';
import ResumeProcessingBanner from '../../components/ResumeProcessingBanner.vue';
import simplebar from 'simplebar-vue';

const store = useFinalPay();
const toast = useToast();

const {
  isLoading,
  gates,
  selectedEmpIds,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedSeparationReason,
  selectedClearanceStatus,
  isProcessingActive,
  isProgressModalOpen,
  processingProgress,
  processingLogs,
  processingSuccess,
  uniqueDepartments,
  uniqueSeparationReasons,
  filteredEmployees,
  employees,
  stats,
  fetchRoster,
  resetFilters,
  processFinalPayroll,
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

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Processing' },
  { label: 'Final Pay' },
];

// Simulation toggles (design-first review only)
const simulateTkOpen = ref(false);
const simulatePayClosed = ref(false);

watch([simulateTkOpen, simulatePayClosed], () => {
  fetchRoster({
    tk_open: simulateTkOpen.value,
    pay_closed: simulatePayClosed.value,
  });
});

// Override gates using simulation toggles
const activeGates = computed(() => ({
  tk_closed: !simulateTkOpen.value && gates.value.tk_closed,
  pay_processed: simulatePayClosed.value || gates.value.pay_processed,
  clearance_endorsed: gates.value.clearance_endorsed,
}));

const hasActiveFilters = computed(() =>
  searchQuery.value !== '' ||
  selectedDepartment.value !== '' ||
  selectedStatus.value !== '' ||
  selectedSeparationReason.value !== '' ||
  selectedClearanceStatus.value !== ''
);

// Confirmation modal
const confirmModal = ref({
  show: false,
  title: '',
  message: '',
  count: 0,
  confirmLabel: 'Yes, Process',
});
let pendingAction: (() => Promise<void>) | null = null;

const requestProcessConfirm = ({
  title,
  message,
  count,
  confirmLabel,
  action,
}: {
  title: string;
  message: string;
  count: number;
  confirmLabel?: string;
  action: () => Promise<void>;
}) => {
  confirmModal.value = { show: true, title, message, count, confirmLabel: confirmLabel || 'Yes, Process' };
  pendingAction = action;
};

const onProcessConfirmed = async () => {
  confirmModal.value.show = false;
  const action = pendingAction;
  pendingAction = null;
  if (action) await action();
};

// Drilldown modal
const drilldownModal = ref<{ show: boolean; employee: any }>({ show: false, employee: null });

const handleViewBreakdown = (emp: any) => {
  drilldownModal.value = { show: true, employee: emp };
};

// Single process
const handleSingleProcess = (empid: string) => {
  requestProcessConfirm({
    title: 'Compute Final Pay',
    message: `This will assemble the final pay components (last salary, 13th month pro-rate, leave conversion, separation pay, loan payoff, and accountabilities) for employee ${empid}.`,
    count: 1,
    action: async () => {
      await processFinalPayroll([empid]);
      toast.add({
        severity: 'success',
        summary: 'Final Pay Computed',
        detail: `Final pay entries generated for employee ${empid}.`,
        life: 3000,
      });
    },
  });
};

// Process All
const handleProcessAll = () => {
  const eligibleIds = employees.value
    .filter((e) => e.payroll_status === 'Pending' && e.clearance_status === 'Cleared')
    .map((e) => e.empid);

  if (eligibleIds.length === 0) {
    toast.add({
      severity: 'warn',
      summary: 'Nothing to Process',
      detail: 'No cleared & pending employees found in this period.',
      life: 3000,
    });
    return;
  }

  requestProcessConfirm({
    title: 'Process All Final Pay',
    message: 'This will compute final pay for all Cleared & Pending employees in this period. Employees with pending clearance or open accountabilities are excluded.',
    count: eligibleIds.length,
    confirmLabel: 'Compute All',
    action: async () => {
      await processFinalPayroll(eligibleIds);
      toast.add({
        severity: 'success',
        summary: 'Batch Run Complete',
        detail: `Final pay processed for ${eligibleIds.length} employees.`,
        life: 3000,
      });
    },
  });
};

// Bulk Process (selected)
const handleBulkProcess = () => {
  const ids = [...selectedEmpIds.value];
  if (ids.length === 0) return;

  requestProcessConfirm({
    title: 'Process Selected Final Pay',
    message: 'This will compute final pay components for the selected employees.',
    count: ids.length,
    action: async () => {
      await processFinalPayroll(ids);
      toast.add({
        severity: 'success',
        summary: 'Selected Processing Complete',
        detail: `Final pay processed for ${ids.length} employee record(s).`,
        life: 3000,
      });
    },
  });
};
</script>