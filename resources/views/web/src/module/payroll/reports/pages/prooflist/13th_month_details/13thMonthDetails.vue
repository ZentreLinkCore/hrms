<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Reports', link: '/payroll/payroll-reports' },
        { label: 'Prooflist', link: '/payroll/prooflist' },
        { label: '13th Month Details' }
      ]"
      title="13th Month Pay — Details"
      description="Full annual computation breakdown per employee: basic rates, retro adjustments, attendance deductions, BIR tax-exempt allocations, and net disbursement."
      icon-class="mdi-table-large"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <router-link
            to="/payroll/prooflist"
            class="inline-flex items-center gap-1.5 rounded-xl bg-white/20 dark:bg-slate-900/40 backdrop-blur-md px-3.5 py-2 text-xs font-bold text-white border border-white/30 hover:bg-white/30 transition-all shadow-sm"
          >
            <i class="mdi mdi-arrow-left text-sm"></i>
            <span>Back to Prooflist</span>
          </router-link>
        </div>
      </template>
    </HeaderBanner>

    <!-- KPI Metrics Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Eligible Headcount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Eligible Headcount
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ summary.total_employees }} Employees
          </span>
          <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ summary.processed_count }} Processed in Batch
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-group-outline"></i>
        </div>
      </div>

      <!-- Gross 13th Month Liability -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Gross 13th Month Pay
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_gross_13th_month) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Total Annual Base ÷ 12
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-currency-usd"></i>
        </div>
      </div>

      <!-- Tax Exempt Allocation (BIR ₱90k) -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            BIR Tax-Exempt Total
          </span>
          <span class="text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_tax_exempt) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Within ₱90,000 BIR Limit
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-shield-check-outline"></i>
        </div>
      </div>

      <!-- Total Net Disbursement -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Net Disbursement
          </span>
          <span class="text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_net_disbursement) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Net Payable to Bank Accounts
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <!-- Filters Group -->
        <div class="flex flex-wrap items-center gap-2.5 grow">
          <!-- Text Search - Flexible Fit -->
          <div class="relative flex-1 min-w-[220px]">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="search"
              placeholder="Search employee, ID, department..."
              class="w-full pl-9 pr-3 h-10 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Processing Year Selector (Global CSelect) -->
          <div class="w-full sm:w-52">
            <CSelect
              v-model="selectedYear"
              :options="yearsList"
              placeholder="-- Select Year --"
              :disabled="yearsList.length === 0"
              :searchable="false"
            />
          </div>

          <!-- Pay Group Selector (Global CSelect) -->
          <div class="w-full sm:w-48">
            <CSelect
              v-model="selectedPayGroup"
              :options="payGroupOptions"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Department Selector (Global CSelect) -->
          <div class="w-full sm:w-48">
            <CSelect
              v-model="selectedDepartment"
              :options="departmentOptions"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Status Selector (Global CSelect) -->
          <div class="w-full sm:w-40">
            <CSelect
              v-model="selectedStatus"
              :options="statusOptions"
              placeholder="All Statuses"
              clearable
            />
          </div>

          <!-- Reset Filters Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="h-10 px-3.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 inline-flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export Action Button -->
        <div class="shrink-0 flex items-center gap-2">
          <button
            type="button"
            class="h-10 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow inline-flex items-center gap-2 cursor-pointer"
            @click="openExportModal"
          >
            <i class="mdi mdi-download text-base"></i>
            <span>Export Prooflist</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Data Table Container Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[520px]">
      <!-- Table Sub-Header Banner -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
          <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
            13th Month Pay Calculation Breakdown
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60 px-2.5 py-0.5 rounded-full text-[11px] font-black font-mono">
            {{ filteredRecords.length }} record(s)
          </span>
        </div>

        <div class="flex items-center gap-2 text-xs font-bold text-slate-500 dark:text-slate-400">
          <span>Calendar Year: <strong class="text-slate-800 dark:text-slate-200 font-mono">{{ selectedYear }}</strong></span>
        </div>
      </div>

      <!-- Data Table or Empty State -->
      <div class="grow flex flex-col relative">
        <!-- Loading State -->
        <div v-if="isLoading" class="p-12 flex flex-col items-center justify-center space-y-3">
          <div class="w-10 h-10 border-4 border-cyan-500/20 border-t-cyan-500 rounded-full animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading 13th Month Prooflist...</span>
        </div>

        <!-- Table View -->
        <template v-else-if="filteredRecords.length > 0">
          <ThirteenthMonthDetailsTable
            :employees="paginatedRecords"
            @view-breakdown="viewRecordDetail"
          />
        </template>

        <!-- Empty State -->
        <EmptyState
          v-else
          title="No 13th Month Records Found"
          :description="`No calculated 13th-month pay records matched your search parameters for ${selectedYear}. Try clearing your filters or select a different processing year.`"
          icon="mdi mdi-calculator-variant-outline"
          sub-icon="mdi mdi-magnify"
          :show-action="hasActiveFilters"
          action-text="Clear Active Filters"
          action-icon="mdi mdi-restore"
          @action="resetFilters"
        />
      </div>

      <!-- Pagination Footer -->
      <div
        v-if="filteredRecords.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div class="flex items-center gap-2 shrink-0">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="perPage"
            class="px-2.5 py-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 cursor-pointer"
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

        <div>
          <Pagination
            :data="paginationData"
            :current-page="currentPage"
            :total-pages="totalPages"
            :is-loading="isLoading"
            :limit="3"
            @page-changed="(p: number) => currentPage = p"
          />
        </div>
      </div>
    </div>

    <!-- Drilldown Audit Breakdown Modal -->
    <ThirteenthMonthBreakdownModal
      :show="isDetailModalOpen"
      :employee="selectedRecordForModal"
      @close="isDetailModalOpen = false"
    />

    <!-- Export Modal -->
    <ThirteenthMonthExportModal
      :show="isExportModalOpen"
      :year-label="periodInfo.year_label || `${selectedYear} Calendar Year`"
      @close="isExportModalOpen = false"
      @export="onExport"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import Pagination from '@/src/components/Pagination.vue';
import ThirteenthMonthDetailsTable from './components/ThirteenthMonthDetailsTable.vue';
import ThirteenthMonthBreakdownModal from './components/ThirteenthMonthBreakdownModal.vue';
import ThirteenthMonthExportModal from './components/ThirteenthMonthExportModal.vue';
import { use13thMonthDetails } from './composables/use13thMonthDetails';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  filteredRecords,
  paginatedRecords,
  summary,
  periodInfo,
  yearsList,
  selectedYear,
  selectedPayGroup,
  payGroupOptions,
  searchQuery,
  selectedDepartment,
  selectedStatus,
  departmentOptions,
  statusOptions,
  currentPage,
  perPage,
  totalPages,
  paginationData,
  hasActiveFilters,
  isDetailModalOpen,
  selectedRecordForModal,
  isExportModalOpen,
  resetFilters,
  viewRecordDetail,
  openExportModal,
} = use13thMonthDetails();

function onExport(format: 'excel' | 'pdf') {
  alert(`Exporting 13th Month Pay Prooflist in ${format.toUpperCase()} format...`);
}
</script>
