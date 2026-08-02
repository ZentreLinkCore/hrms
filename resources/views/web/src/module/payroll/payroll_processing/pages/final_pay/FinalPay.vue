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
        label="Final Pay Processing"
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
      title="Final Pay Processing"
      description="Compute last worked salary, pro-rated 13th month, unused leave conversion, and settlement deductions for separating employees."
      icon-class="mdi-briefcase-account-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-cyan-50">
              <i class="mdi mdi-briefcase-check-outline text-sm"></i>
              Cycle: Final
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-cyan-100/90">
              <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
              Clearance-Gated
            </span>
          </div>
          <div class="rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-1.5 text-[9px] font-black uppercase tracking-wider text-cyan-200">
              <i class="mdi mdi-information-outline"></i>
              Final Pay Workflow
            </div>
            <p class="mt-0.5 text-xs font-semibold">TK Clearance endorsed &rarr; Process &rarr; Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- ── 2. Filters & Action Bar Card ── -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        
        <!-- Search + Filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Text Search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search employee name, ID..."
              class="w-full h-10 pl-9 pr-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Department Filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedDepartment"
              :options="uniqueDepartments"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Separation Reason Filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedSeparationReason"
              :options="uniqueSeparationReasons"
              placeholder="All Reasons"
              clearable
            />
          </div>

          <!-- Clearance Status Filter -->
          <div class="w-full sm:w-44">
            <c-select
              v-model="selectedClearanceStatus"
              :options="['Cleared', 'With Accountability', 'Pending']"
              placeholder="All Clearances"
              clearable
            />
          </div>

          <!-- Status Filter -->
          <div class="w-full sm:w-40">
            <c-select
              v-model="selectedStatus"
              :options="['Pending', 'Processed', 'Closed', 'No Rate']"
              placeholder="All Statuses"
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

        <!-- Processing Actions -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <button
            type="button"
            class="px-4 py-2.5 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-2 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!activeGates.tk_closed || activeGates.pay_processed || stats.pending === 0"
            @click="handleProcessAll"
            title="Compute final pay for all cleared pending employees"
          >
            <i class="mdi mdi-calculator text-base"></i>
            <span>Process All ({{ stats.pending }})</span>
          </button>

          <button
            type="button"
            class="px-4 py-2.5 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-2 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!activeGates.tk_closed || activeGates.pay_processed || selectedEmpIds.length === 0"
            @click="handleBulkProcess"
            title="Compute final pay for selected employees"
          >
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- ── 3. KPI Metrics Summary Cards Grid ── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Separated -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Separated Employees
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ stats.total }} Roster
          </span>
          <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ stats.cleared }} Cleared
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-arrow-right"></i>
        </div>
      </div>

      <!-- With Accountability -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            With Accountabilities
          </span>
          <span class="text-lg font-black text-rose-600 dark:text-rose-400 font-mono mt-0.5 block">
            {{ stats.withAccountability }} Flagged
          </span>
          <span class="text-[10px] font-bold text-slate-400 mt-0.5 block">
            HR Clearance Blocked
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-alert"></i>
        </div>
      </div>

      <!-- Total Gross Final Pay -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Gross Final Pay Total
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(stats.totalGross) }}
          </span>
          <span class="text-[10px] font-bold text-slate-400 mt-0.5 block">
            Pre-Deductions Gross
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-trending-up"></i>
        </div>
      </div>

      <!-- Total Final Net -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Net Final Settlement
          </span>
          <span class="text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono mt-0.5 block">
            {{ formatCurrency(stats.totalNet) }}
          </span>
          <span class="text-[10px] font-bold text-teal-600 dark:text-teal-400 mt-0.5 block">
            Final Take-Home Total
          </span>
        </div>
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>
    </div>

    <!-- ── 4. Main Roster Table Container ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      
      <!-- Loading Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Final Pay Roster...
          </span>
        </div>
      </div>

      <!-- Table Sub-Header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Separated Employee Roster
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} rows
          </span>
        </div>
      </div>

      <!-- Gate Banners -->
      <div
        v-if="!activeGates.tk_closed"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2"
      >
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>Timekeeping final pay processing is not yet closed. Payroll computation is disabled until TK signs off.</span>
      </div>

      <div
        v-else-if="activeGates.pay_processed || stats.closed > 0"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2"
      >
        <i class="mdi mdi-lock text-base"></i>
        <span>Payroll has been closed and locked for this period. Final Pay records are read-only.</span>
      </div>

      <div
        v-else-if="stats.withAccountability > 0"
        class="px-5 py-3.5 bg-amber-500/5 dark:bg-amber-950/10 border-b border-amber-100 dark:border-amber-800/40 text-amber-700 dark:text-amber-400 text-xs font-semibold flex items-center gap-2"
      >
        <i class="mdi mdi-alert text-base"></i>
        <span>{{ stats.withAccountability }} employee(s) have open accountabilities from HR clearance and are blocked from final pay processing until cleared.</span>
      </div>

      <div
        v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
        class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-300 text-xs font-semibold flex items-center gap-2"
      >
        <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
        <span>All final pay computations completed! Roster is ready to be closed and sent to Payroll Closing.</span>
      </div>

      <!-- Table Content -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 600px; overflow-y: auto;" class="grow">
          <FinalPayRosterTable
            :employees="paginatedEmployees"
            v-model:selectedEmpIds="selectedEmpIds"
            :gates="activeGates"
            :has-active-filters="hasActiveFilters"
            @singleProcess="handleSingleProcess"
            @viewBreakdown="handleViewBreakdown"
            @resetFilters="resetFilters"
          />
        </simplebar>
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
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer font-bold"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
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
            @page-changed="(page) => currentPage = page"
          />
        </div>
      </div>
    </div>

    <!-- Modals -->
    <FinalPayBreakdownModal
      :show="drilldownModal.show"
      :employee="drilldownModal.employee"
      @close="drilldownModal.show = false"
    />

    <ProcessConfirmModal
      :show="confirmModal.show"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :count="confirmModal.count"
      :confirm-label="confirmModal.confirmLabel"
      @confirm="onProcessConfirmed"
      @cancel="confirmModal.show = false"
    />

    <ProcessingProgressModal
      :is-active="isProgressModalOpen"
      :progress="processingProgress"
      :logs="processingLogs"
      :success="processingSuccess"
      @close="isProgressModalOpen = false"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { useFinalPay } from '../../composables/useFinalPay';
import { formatCurrency } from '@/src/utils/currency';

// Component imports
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Pagination from '@/src/components/Pagination.vue';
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
  { label: 'Final Pay Processing' },
];

const activeGates = computed(() => ({
  tk_closed: gates.value.tk_closed,
  pay_processed: gates.value.pay_processed,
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