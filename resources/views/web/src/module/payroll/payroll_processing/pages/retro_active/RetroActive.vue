<template>
  <div :class="embedded
    ? 'flex flex-col space-y-6'
    : 'relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/70 dark:bg-slate-950/40'">
    <!-- In-page processing status banner — shown when a run is still going but the
         modal was minimized/closed early, so progress stays visible on the page
         itself (avoids the fixed chatbot bubble covering a floating indicator) -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <processing-status-banner v-if="isProcessingActive && !isProgressModalOpen" label="Retro-Active Processing"
        :progress="processingProgress" @view="isProgressModalOpen = true" />
    </Transition>

    <!-- Interrupted Task Resume Checkpoint Banner — shown when an unfinished process is detected -->
    <Transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 -translate-y-2"
      enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150"
      leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
      <resume-processing-banner v-if="hasActiveCheckpoint && !isProcessingActive" :checkpoint="activeCheckpoint"
        @resume="handleResumeCheckpoint" @discard="handleDiscardCheckpoint" />
    </Transition>

    <HeaderBanner v-if="!embedded" portal="payroll" :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Processing' },
      { label: 'Retro Active' }
    ]" title="Retro Active Processing"
      description="Compute retroactive back-pay differences from historical salary adjustments and post to payroll run entries."
      icon-class="mdi-calculator-variant-outline">
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calculator text-sm"></i>
              Cycle: Retro Pay
            </span>
            <span
              class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-checkbox-marked-circle-outline text-sm"></i>
              Salary History Diffs
            </span>
          </div>
          <div
            class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Processing details
            </div>
            <p class="mt-1 text-sm font-semibold">Processes back-pay differences per cutoff between effective date and
              current period.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Mock Simulation Toggle Panel (for Design-First Review) -->
    <div v-if="!embedded"
      class="bg-cyan-50 dark:bg-cyan-950/20 border border-cyan-200/50 dark:border-cyan-800/50 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h5 class="text-xs font-black text-cyan-800 dark:text-cyan-400 uppercase tracking-wider">
          <i class="mdi mdi-flask-outline mr-1"></i> Mock Simulation Console
        </h5>
        <p class="text-[10px] text-cyan-600 dark:text-cyan-500 mt-0.5">
          Toggle gates to preview the warning banners, disabled states, and status changes defined in the spec.
        </p>
      </div>
      <div class="flex items-center gap-4 text-xs font-semibold text-slate-700 dark:text-slate-300">
        <label class="flex items-center gap-1.5 cursor-pointer">
          <input type="checkbox" v-model="simulateTkOpen"
            class="rounded border-slate-300 dark:border-slate-700 text-cyan-650 focus:ring-cyan-500/20" />
          <span>Simulate Timekeeping Open (Open banner)</span>
        </label>
        <label class="flex items-center gap-1.5 cursor-pointer">
          <input type="checkbox" v-model="simulatePayClosed"
            class="rounded border-slate-300 dark:border-slate-700 text-cyan-650 focus:ring-cyan-500/20" />
          <span>Simulate Payroll Closed (Finalized read-only)</span>
        </label>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div
      class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and Filter dropdowns -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="searchQuery" type="text" placeholder="Search employee name, ID..."
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm" />
          </div>

          <div class="w-full sm:w-48">
            <c-select v-model="selectedDepartment" :options="uniqueDepartments" placeholder="All Departments"
              clearable />
          </div>

          <div class="w-full sm:w-48">
            <c-select v-model="selectedAdjustmentType" :options="uniqueAdjustmentTypes"
              placeholder="All Adjustment Types" clearable />
          </div>

          <div class="w-full sm:w-40">
            <c-select v-model="selectedStatus" :options="['Pending', 'Processed', 'Closed', 'No Rate']"
              placeholder="All Statuses" clearable />
          </div>

          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-660 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Processing action controls -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!gates.tk_closed || gates.pay_processed || (stats.pending + stats.processed) === 0"
            @click="handleProcessAll" title="Calculate retro differences for all eligible employees">
            <i class="mdi mdi-calculator text-base"></i>
            <span>Process All ({{ stats.pending + stats.processed }})</span>
          </button>

          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!gates.tk_closed || gates.pay_processed || selectedEmpIds.length === 0"
            @click="handleBulkProcess" title="Calculate retro differences for selected employees">
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Statistics Panel Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ stats.total }} <span class="text-xs font-normal text-slate-400">({{ stats.processed }} Processed)</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Adjustments
            Roster
          </p>
        </div>
      </div>

      <div
        class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div
          class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-timer-sand text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ stats.pending }} <span class="text-xs font-normal text-slate-450">Pending</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Calculations Queue
          </p>
        </div>
      </div>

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
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Gross Retro Pay
          </p>
        </div>
      </div>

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
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Net Retro Pay
          </p>
        </div>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-130">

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
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Retro Active Adjustment Roster
          </h5>
          <span
            class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} active rows
          </span>
        </div>

        <!-- Automatic Active Period Display Indicator -->
        <div class="flex items-center gap-2">
          <div v-if="period.period_start"
            class="flex items-center gap-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-xl shadow-xs">
            <i class="mdi mdi-calendar-clock text-cyan-600 dark:text-cyan-400 text-sm"></i>
            <div class="flex items-center gap-1.5 text-xs">
              <span class="font-semibold text-slate-500 dark:text-slate-400">Active Cutoff:</span>
              <span class="font-bold text-slate-800 dark:text-slate-100 font-mono">{{ period.period_start }} to {{
                period.period_end }}</span>
            </div>
            <span
              class="ml-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-wider">
              <i class="mdi mdi-lock-check text-xs"></i> Timekeeping Closed
            </span>
          </div>
          <div v-else
            class="flex items-center gap-2 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-800 px-3 py-1.5 rounded-xl text-xs font-semibold text-amber-700 dark:text-amber-400">
            <i class="mdi mdi-clock-alert-outline text-sm"></i>
            <span>No closed timekeeping period available</span>
          </div>
        </div>
      </div>

      <!-- Spec warning gate banner: Timekeeping not locked -->
      <div v-if="!gates.tk_closed"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>Timekeeping for this period is not yet closed. Retro-active payroll processing is disabled.</span>
      </div>

      <!-- Spec warning gate banner: Payroll already closed/finalized -->
      <div v-else-if="gates.pay_processed || stats.closed > 0"
        class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-lock text-base"></i>
        <span>Payroll has been closed and locked for this period. Calculations are read-only.</span>
      </div>

      <!-- Spec info banner: Ready to Lock -->
      <div v-else-if="stats.pending === 0 && filteredEmployees.length > 0"
        class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-450 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
        <span>All retro-active calculations completed! Roster is ready to be locked and finalized.</span>
      </div>

      <!-- simplebar Scroll wrapper around table -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 600px; overflow-y: auto;" class="grow">
          <retro-active-roster-table :employees="paginatedEmployees" v-model:selectedEmpIds="selectedEmpIds"
            :gates="gates" :has-active-filters="hasActiveFilters" @singleProcess="handleSingleProcess"
            @viewBreakdown="handleViewBreakdown" @resetFilters="resetFilters" />
        </simplebar>
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Page Sizes -->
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

        <!-- Right Side: Pagination selectors -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="paginationData" :current-page="currentPage" :total-pages="totalPages" :limit="3"
            :is-loading="isLoading" @page-changed="(page: number) => currentPage = page" />
        </div>
      </div>
    </div>

    <!-- 1. Retro Calculation Drilldown breakdown modal -->
    <retro-active-breakdown-modal :show="drilldownModal.show" :employee="drilldownModal.employee"
      @close="drilldownModal.show = false" />

    <!-- 2. Calculation Confirmation Prompt -->
    <process-confirm-modal :show="confirmModal.show" :title="confirmModal.title" :message="confirmModal.message"
      :count="confirmModal.count" :confirm-label="confirmModal.confirmLabel" @confirm="onProcessConfirmed"
      @cancel="confirmModal.show = false" />

    <!-- 3. Terminal Run Progress Modal — visibility is independent of the run itself,
         so dismissing it (backdrop/Escape) never interrupts the batch in progress -->
    <processing-progress-modal :is-active="isProgressModalOpen" :progress="processingProgress" :logs="processingLogs"
      :success="processingSuccess" @close="onProcessingModalClose" />

  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { useRetroActive } from "../../composables/useRetroActive";
import { formatCurrency } from "@/src/utils/currency";

// `embedded` = rendered as a tab inside Regular Cycle (shared header above), so this
// page hides its own HeaderBanner + mock console and drops the full-page wrapper.
defineProps({
  embedded: { type: Boolean, required: false, default: false }
});

// Components imports
import HeaderBannerImport from "@/src/components/HeaderBanner.vue";
const HeaderBanner = HeaderBannerImport as any;
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import RetroActiveRosterTable from "../../components/RetroActiveRosterTable.vue";
import RetroActiveBreakdownModal from "../../components/RetroActiveBreakdownModal.vue";
import ProcessConfirmModal from "../../components/ProcessConfirmModal.vue";
import ProcessingProgressModal from "../../components/ProcessingProgressModal.vue";
import ProcessingStatusBanner from "../../components/ProcessingStatusBanner.vue";
import ResumeProcessingBanner from "../../components/ResumeProcessingBanner.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const store = useRetroActive();
const toast = useToast();

const {
  employees,
  isLoading,
  period,
  gates,
  periodsList,
  selectedEmpIds,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  selectedAdjustmentType,
  isProcessingActive,
  isProgressModalOpen,
  processingProgress,
  processingLogs,
  processingSuccess,
  uniqueDepartments,
  uniqueAdjustmentTypes,
  filteredEmployees,
  stats,
  fetchRoster,
  resetFilters,
  processRetroPayroll,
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

// Simulation settings toggles for design review
const simulateTkOpen = ref(false);
const simulatePayClosed = ref(false);

watch([simulateTkOpen, simulatePayClosed], () => {
  fetchRoster({
    tk_open: simulateTkOpen.value,
    pay_closed: simulatePayClosed.value
  });
});

const hasActiveFilters = computed(() => {
  return searchQuery.value !== "" ||
    selectedDepartment.value !== "" ||
    selectedStatus.value !== "" ||
    selectedAdjustmentType.value !== "";
});

// Period dropdown state
const selectedPeriodId = ref<number | string | null>(15);
const periodsOptions = computed(() =>
  periodsList.value.map(p => ({
    value: p.id,
    label: `${p.period_start} to ${p.period_end}`
  }))
);

// Load roster when a period is picked from the dropdown
const onPeriodSelect = async (val: any) => {
  const periodId = val && typeof val === 'object' ? val.value : val;
  const selected = periodsList.value.find(p => String(p.id) === String(periodId));
  if (!selected) return;
  period.value.id = selected.id;
  period.value.period_start = selected.period_start;
  period.value.period_end = selected.period_end;
  await fetchRoster({
    idperiod: selected.id,
    from: selected.period_start,
    to: selected.period_end,
    tk_open: simulateTkOpen.value,
    pay_closed: simulatePayClosed.value
  });
};

// Confirmation modal states
const confirmModal = ref({
  show: false,
  title: "",
  message: "",
  count: 0,
  confirmLabel: "Yes, Compute"
});
let pendingAction: (() => Promise<void>) | null = null;

const requestProcessConfirm = ({ title, message, count, confirmLabel, action }: any) => {
  confirmModal.value = {
    show: true,
    title,
    message,
    count,
    confirmLabel: confirmLabel || "Yes, Process"
  };
  pendingAction = action;
};

const onProcessConfirmed = async () => {
  confirmModal.value.show = false;
  const action = pendingAction;
  pendingAction = null;
  if (action) {
    await action();
  }
};

// Drilldown details states
const drilldownModal = ref<{ show: boolean; employee: any }>({
  show: false,
  employee: null
});

const handleViewBreakdown = (emp: any) => {
  if (emp.payroll_status !== 'Processed') return;
  drilldownModal.value = {
    show: true,
    employee: emp
  };
};

// Actions triggers
const handleSingleProcess = (empid: string) => {
  const emp = employees.value.find(e => e.empid === empid);
  const name = emp ? emp.fullname : empid;
  requestProcessConfirm({
    title: "Process Retro-Active Payroll Calculation",
    message: `This will calculate retroactive basic pay differences and withholding taxes across ${emp?.affected_periods_count || 0} cutoffs for ${name}.`,
    count: 1,
    action: async () => {
      await processRetroPayroll([empid]);
      toast.add({
        severity: 'success',
        summary: 'Retro Pay Computed',
        detail: `Successfully processed retroactive pay calculations for ${name}.`,
        life: 3000
      });
    }
  });
};

const handleProcessAll = () => {
  const eligibleIds = employees.value
    .filter(e => e.payroll_status === 'Pending')
    .map(e => e.empid);

  if (eligibleIds.length === 0) {
    toast.add({
      severity: 'warn',
      summary: 'Nothing to Process',
      detail: 'No pending employees found in this cutoff period.',
      life: 3000
    });
    return;
  }

  requestProcessConfirm({
    title: "Process All Retro Pay Eligible Employees",
    message: "This will run batch retroactive computations for all pending employees matching this cutoff period.",
    count: eligibleIds.length,
    confirmLabel: "Compute All",
    action: async () => {
      await processRetroPayroll(eligibleIds);
      toast.add({
        severity: 'success',
        summary: 'Batch Run Complete',
        detail: `Retro-active payroll processed for ${eligibleIds.length} employees.`,
        life: 3000
      });
    }
  });
};

const handleBulkProcess = () => {
  const ids = [...selectedEmpIds.value];
  if (ids.length === 0) return;

  requestProcessConfirm({
    title: "Process Selected Roster Lines",
    message: "This will calculate retroactive differences for the selected employees.",
    count: ids.length,
    action: async () => {
      await processRetroPayroll(ids);
      toast.add({
        severity: 'success',
        summary: 'Selected Processing Complete',
        detail: `Successfully processed ${ids.length} retro-active employee records.`,
        life: 3000
      });
    }
  });
};

/**
 * Called when the user closes/minimizes the processing progress modal. This ONLY
 * toggles modal visibility — the batch run and its roster refetch live in
 * processRetroPayroll and keep running independently (surfaced via the background
 * progress pill instead). We still re-fetch here to reassert the mock simulation
 * toggles (tk_open/pay_closed), which the composable's own internal refetch doesn't
 * know about.
 */
const onProcessingModalClose = async () => {
  isProgressModalOpen.value = false;
  await fetchRoster({
    tk_open: simulateTkOpen.value,
    pay_closed: simulatePayClosed.value
  });
};
</script>