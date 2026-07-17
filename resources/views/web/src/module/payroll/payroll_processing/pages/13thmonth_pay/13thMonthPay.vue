<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">
    
    <!-- Header -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="13th Month Pay Processing"
      description="Review computed YTD basic salaries, calculate pro-rated 13th-month pay, and process BIR-compliant tax-exempt allocations."
      icon-class="mdi-calculator"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Cycle: Annual (13th)
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Statutory Run
            </span>
          </div>
          <router-link
            :to="{ name: 'payroll_prooflist_13th_month_details' }"
            class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 hover:bg-white/25 px-3.5 py-2 text-xs font-bold text-white transition-colors"
          >
            <i class="mdi mdi-table-large text-sm"></i>
            Full Details View
          </router-link>
          <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Processing Workflow
            </div>
            <p class="mt-1 text-sm font-semibold">Verify calendar year basics &rarr; Process allocations &rarr; Payroll Closing.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Mock Simulation Toggle Panel (for Design-First Review) -->
    <div class="bg-cyan-50 dark:bg-cyan-950/20 border border-cyan-200/50 dark:border-cyan-800/50 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h5 class="text-xs font-black text-cyan-800 dark:text-cyan-400 uppercase tracking-wider">
          <i class="mdi mdi-flask-outline mr-1"></i> Mock Simulation Console
        </h5>
        <p class="text-[10px] text-cyan-600 dark:text-cyan-500 mt-0.5">
          Toggle gates to preview warning banners, disabled states, and status changes defined in the spec.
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

    <!-- Statistics Panel Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ stats.total }} <span class="text-xs font-normal text-slate-400">({{ stats.processed }} Processed)</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Eligible Headcount</p>
        </div>
      </div>

      <!-- Total 13th Month Liability -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-currency-usd text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.total13thMonth) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total 13th-Month (Gross)</p>
        </div>
      </div>

      <!-- Total Net Disbursement -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-650 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(stats.totalNet) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Net Disbursement</p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and Filter dropdowns -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Text search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Search employee name, ID..." 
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

          <!-- Status filter -->
          <div class="w-full sm:w-40">
            <c-select 
              v-model="selectedStatus"
              :options="['Pending', 'Processed', 'Closed', 'No Rate', 'No Timesheet']"
              placeholder="All Statuses"
              clearable
            />
          </div>

          <!-- Reset Button -->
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

        <!-- Processing action controls -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button 
            type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!selectedYear || !gates.tk_closed || gates.pay_processed || (stats.pending + stats.processed) === 0"
            @click="confirmProcessAll"
            title="Calculate or re-process 13th month pay for all eligible employees in chunks of 10"
          >
            <i class="mdi mdi-calculator text-base"></i>
            <span>Process All ({{ stats.pending + stats.processed }})</span>
          </button>

          <button 
            type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-cyan-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!selectedYear || !gates.tk_closed || gates.pay_processed || selectedEmpIds.length === 0"
            @click="confirmProcessSelected"
            title="Calculate 13th month pay for selected employees"
          >
            <i class="mdi mdi-calculator-variant text-base" :class="{ 'animate-pulse': selectedEmpIds.length > 0 }"></i>
            <span>Process Selected ({{ selectedEmpIds.length }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      
      <!-- Loading Spinner Overlay -->
      <div 
        v-if="isLoading" 
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Roster...</span>
        </div>
      </div>

      <!-- Table Sub-Header Banner -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            13th Month Pay processing Roster
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} active rows
          </span>
        </div>

        <!-- Year selector filter -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Processing Year:</span>
          <div class="w-32">
            <c-select
              v-model="selectedYear"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>
        </div>
      </div>

      <!-- Spec warning gate banner: Timekeeping not locked -->
      <div v-if="!gates.tk_closed" class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>Timekeeping for this year is not yet closed. Payroll processing is disabled.</span>
      </div>

      <!-- Spec warning gate banner: Payroll already closed/finalized -->
      <div v-else-if="gates.pay_processed" class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-lock text-base"></i>
        <span>Payroll has been closed and locked for this year cycle. Calculations are read-only.</span>
      </div>

      <!-- Spec info banner: Ready to Lock -->
      <div v-else-if="stats.pending === 0 && filteredEmployees.length > 0" class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-700 dark:text-emerald-450 text-xs font-semibold flex items-center gap-2">
        <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
        <span>All employee calculations completed! Roster is ready to be locked and finalized.</span>
      </div>

      <!-- Data Table -->
      <div class="grow flex flex-col">
        <template v-if="filteredEmployees.length > 0">
          <thirteenth-month-roster-table
            :employees="paginatedEmployees"
            v-model:selected-emp-ids="selectedEmpIds"
            @single-process="handleSingleProcess"
            @view-details="handleViewDetails"
            class="grow"
          />
        </template>
        
        <!-- Empty State -->
        <div v-else class="flex min-h-[320px] items-center justify-center p-8">
          <div class="max-w-sm rounded-3xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-8 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
              <i class="mdi mdi-account-search-outline text-2xl"></i>
            </div>
            <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-700 dark:text-slate-250">No records found</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
              Adjust search queries, filter values, or change the selected year above to view payroll processing rows.
            </p>
          </div>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows per page -->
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

        <!-- Right Side: Pagination buttons -->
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

    <!-- Confirm Dialog -->
    <process-confirm-modal
      :show="isConfirmOpen"
      :title="confirmTitle"
      :message="confirmMessage"
      :count="processingTargetIds.length"
      confirm-label="Process Calculations"
      @confirm="executeCalculations"
      @cancel="isConfirmOpen = false"
    />

    <!-- Process Progress Dialog -->
    <processing-progress-modal
      :is-active="isProcessingActive"
      :progress="processingProgress"
      :logs="processingLogs"
      :success="processingSuccess"
      @close="closeProgressModal"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useRouter } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { use13thMonthPay } from '../../composables/use13thMonthPay';
import ThirteenthMonthRosterTable from '../../components/ThirteenthMonthRosterTable.vue';
import ProcessConfirmModal from '../../components/ProcessConfirmModal.vue';
import ProcessingProgressModal from '../../components/ProcessingProgressModal.vue';
import { formatCurrency } from '@/src/utils/currency';

const router = useRouter();

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Processing' },
  { label: '13th Month Pay' },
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
  processingProgress,
  processingLogs,
  processingSuccess,
  uniqueDepartments,
  filteredEmployees,
  stats,
  fetchRoster,
  resetFilters,
  process13thMonthPayroll,
  currentPage,
  perPage,
  paginatedEmployees,
  totalPages,
  paginationData,
} = use13thMonthPay();

// Simulation toggles
const simulateTkOpen = ref(false);
const simulatePayClosed = ref(false);

// Override gates based on simulation console
watch(simulateTkOpen, (newVal) => {
  gates.value.tk_closed = !newVal;
});
watch(simulatePayClosed, (newVal) => {
  gates.value.pay_processed = newVal;
});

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

function confirmProcessAll() {
  const eligibleIds = filteredEmployees.value
    .filter((e) => e.payroll_status === 'Pending' || e.payroll_status === 'Processed')
    .map((e) => e.empid);

  if (eligibleIds.length === 0) return;

  processingTargetIds.value = eligibleIds;
  confirmTitle.value = 'Calculate 13th Month for All';
  confirmMessage.value = 'This will execute or re-process 13th-month calculations for all eligible employees matching your filters for the active calendar year.';
  isConfirmOpen.value = true;
}

function confirmProcessSelected() {
  if (selectedEmpIds.value.length === 0) return;

  processingTargetIds.value = [...selectedEmpIds.value];
  confirmTitle.value = 'Calculate 13th Month for Selected';
  confirmMessage.value = 'This will compute 13th-month allocations for the selected employees.';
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
  isProcessingActive.value = false;
  fetchRoster();
}

function handleViewDetails(empid: string) {
  router.push({ name: 'payroll_prooflist_13th_month_details', query: { empid } });
}
</script>