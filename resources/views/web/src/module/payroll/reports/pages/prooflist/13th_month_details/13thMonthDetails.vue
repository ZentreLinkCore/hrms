<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">

    <!-- Header -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="13th Month Pay — Details"
      description="Full computation breakdown per employee: annual rate, retro adjustments, attendance deductions, and BIR tax-exempt allocations."
      icon-class="mdi-table-large"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <router-link
            to="/payroll/prooflist"
            class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 hover:bg-white/25 px-3.5 py-2 text-xs font-bold text-white transition-colors"
          >
            <i class="mdi mdi-arrow-left text-sm"></i>
            Back to Prooflist
          </router-link>
        </div>
      </template>
    </HeaderBanner>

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
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 backdrop-blur-sm">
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
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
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
            13th Month Pay Full Breakdown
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

      <!-- Data Table -->
      <div class="grow flex flex-col">
        <template v-if="filteredEmployees.length > 0">
          <thirteenth-month-details-table
            :employees="paginatedEmployees"
            @view-breakdown="handleViewBreakdown"
            class="grow"
          />
        </template>

        <!-- Empty State -->
        <div v-else class="flex min-h-[320px] items-center justify-center p-8">
          <div class="max-w-sm rounded-3xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-8 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
              <i class="mdi mdi-account-search-outline text-2xl"></i>
            </div>
            <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-700 dark:text-slate-250">No processed records</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
              No processed 13th-month calculations were found for {{ selectedYear || 'this year' }}. Calculate 13th-month pay in Payroll Processing to view prooflist details.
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

    <!-- 13th Month Breakdown drilldown modal -->
    <thirteenth-month-breakdown-modal
      :show="breakdownModal.show"
      :employee="breakdownModal.employee"
      @close="breakdownModal.show = false"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { use13thMonthPay } from '../../../../payroll_processing/composables/use13thMonthPay';
import ThirteenthMonthDetailsTable from './components/ThirteenthMonthDetailsTable.vue';
import ThirteenthMonthBreakdownModal from './components/ThirteenthMonthBreakdownModal.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { ThirteenthMonthPayItem } from '../../../../payroll_processing/types/types.13th_month_pay';

const route = useRoute();

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Reports', link: '/payroll/payroll-reports' },
  { label: 'Prooflist', link: '/payroll/prooflist' },
  { label: '13th Month Details' },
];

const {
  isLoading,
  selectedYear,
  yearsList,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  uniqueDepartments,
  filteredEmployees,
  stats,
  fetchRoster,
  resetFilters,
  currentPage,
  perPage,
  paginatedEmployees,
  totalPages,
  paginationData,
} = use13thMonthPay({ onlyProcessed: true });

// Jump straight to a specific employee when arriving from the Processing page's "View Details" action
onMounted(() => {
  const empidQuery = route.query.empid;
  if (typeof empidQuery === 'string' && empidQuery) {
    searchQuery.value = empidQuery;
  }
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

// Breakdown Modal Drilldown States
const breakdownModal = ref<{
  show: boolean;
  employee: ThirteenthMonthPayItem | null;
}>({
  show: false,
  employee: null,
});

function handleViewBreakdown(emp: ThirteenthMonthPayItem) {
  breakdownModal.value = {
    show: true,
    employee: emp,
  };
}
</script>
