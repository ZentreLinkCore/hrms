<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Prooflist', link: '/payroll/prooflist' },
        { label: 'Loan Detail' }
      ]"
      title="Loan Detail"
      description="Employee loan amortization schedule, amounts deducted, and outstanding balances per cutoff."
      icon-class="mdi-cash-refund"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <StatusBadge
            v-if="periodInfo.id"
            :status="periodInfo.pay_process_status === 1 ? 'Closed' : 'Draft'"
            :custom-label="periodInfo.pay_process_status === 1 ? 'Finalized' : 'Draft'"
          />
        </div>
      </template>
    </HeaderBanner>

    <!-- KPI Metrics Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Principal Amount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Principal Loans
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_principal) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Approved Loan Contracts
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>

      <!-- Current Cutoff Amortization Deductions -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Current Deductions
          </span>
          <span class="text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_current_deductions) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Deducted for Active Cutoff
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-[cash-minus]"></i>
        </div>
      </div>

      <!-- Total Remaining Outstanding Balance -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Outstanding Balance
          </span>
          <span class="text-lg font-black text-amber-600 dark:text-amber-400 font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_remaining_balance) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Remaining Collectible Total
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-scale-balance"></i>
        </div>
      </div>

      <!-- Active Borrower Headcount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Active Borrowers
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ summary.total_active_loans }} Employees
          </span>
          <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            {{ summary.total_completed_loans }} Fully Paid
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-group-outline"></i>
        </div>
      </div>
    </div>

    <!-- Filters Bar & Export Actions -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <!-- Search & Dropdown Filters -->
        <div class="flex flex-wrap items-center gap-2.5 grow">
          <!-- Text Search - Flexible Fit -->
          <div class="relative flex-1 min-w-[220px]">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="search"
              placeholder="Search employee, ID, loan code..."
              class="w-full pl-9 pr-3 h-10 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Period Dropdown Selector (Global Component) -->
          <div class="w-full sm:w-52">
            <CSelect
              v-model="selectedPeriodId"
              :options="periodsList"
              placeholder="-- Select Period --"
              :disabled="periodsList.length === 0"
              :searchable="false"
            />
          </div>

          <!-- Loan Type Dropdown Selector (Global Component) -->
          <div class="w-full sm:w-48">
            <CSelect
              v-model="selectedLoanType"
              :options="loanTypeOptions"
              placeholder="All Loan Types"
              clearable
            />
          </div>

          <!-- Department Dropdown Selector (Global Component) -->
          <div class="w-full sm:w-40">
            <CSelect
              v-model="selectedDepartment"
              :options="departmentOptions"
              placeholder="All Departments"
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

    <!-- Loan Details Data Table Component -->
    <LoanDetailsTable
      v-model:current-page="currentPage"
      :loans="loans"
      :summary="summary"
      :total="total"
      :is-loading="isLoading"
      :per-page="perPage"
      @viewSchedule="viewLoanSchedule"
    />

    <!-- Amortization Schedule & Audit Modal -->
    <LoanScheduleModal
      :show="isScheduleModalOpen"
      :loan="selectedLoanForModal"
      @close="isScheduleModalOpen = false"
    />

    <!-- Export Options Modal -->
    <LoanExportModal
      :show="isExportModalOpen"
      :period-label="periodInfo.description || 'All Pay Periods'"
      @close="isExportModalOpen = false"
      @export="onExport"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoanDetailsTable from './components/LoanDetailsTable.vue';
import LoanScheduleModal from './components/LoanScheduleModal.vue';
import LoanExportModal from './components/LoanExportModal.vue';
import { useLoanDetails } from './composables/useLoanDetails';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  loans,
  total,
  summary,
  periodInfo,
  periodsList,
  selectedPeriodId,
  searchQuery,
  selectedLoanType,
  selectedDepartment,
  loanTypeOptions,
  departmentOptions,
  currentPage,
  perPage,
  hasActiveFilters,
  isScheduleModalOpen,
  selectedLoanForModal,
  isExportModalOpen,
  resetFilters,
  viewLoanSchedule,
  openExportModal
} = useLoanDetails();

function onExport(format: 'excel' | 'pdf') {
  // Placeholder toast/notice for export action
  alert(`Exporting Loan Detail Prooflist in ${format.toUpperCase()} format...`);
}
</script>