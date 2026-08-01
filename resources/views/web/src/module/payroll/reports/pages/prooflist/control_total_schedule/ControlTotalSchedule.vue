<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Top Teleported Loading State -->
    <Teleport to="body">
      <LoadingState :is-visible="isExporting" message="Generating Control Total Schedule Excel..." />
    </Teleport>

    <!-- 1. Header Banner -->
    <ControlTotalScheduleHeader
      :period-code="activePeriod?.code"
      :period-name="activePeriod?.name"
      :period-status="activePeriod?.status"
    />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters List -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search department, code, lead..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Year selector -->
          <div class="w-full sm:w-32">
            <c-select
              v-model="selectedYear"
              :options="yearOptions"
              placeholder="Year"
              :searchable="false"
            />
          </div>

          <!-- Period selector -->
          <div class="w-full sm:w-64">
            <c-select
              v-model="selectedPeriodId"
              :options="periodOptions"
              placeholder="-- Select Payroll Period --"
              :searchable="false"
            />
          </div>

          <!-- Status select filter -->
          <div class="w-full sm:w-44">
            <c-select
              v-model="selectedStatus"
              :options="statusOptions"
              placeholder="All Statuses"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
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

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            :disabled="filteredScheduleItems.length === 0 || isExporting"
            @click="exportToExcel"
          >
            <i :class="['mdi text-base', isExporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline']"></i>
            <span>Export Schedule Excel ({{ filteredScheduleItems.length }} depts)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Overview Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
      <!-- Total Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ summaryTotals.total_headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Headcount</p>
        </div>
      </div>

      <!-- Total Gross Earnings -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(summaryTotals.total_gross_pay) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Gross Pay</p>
        </div>
      </div>

      <!-- Total Deductions -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-down text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(summaryTotals.total_deductions) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Deductions</p>
        </div>
      </div>

      <!-- Total Net Pay -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(summaryTotals.total_net_pay) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Net Pay</p>
        </div>
      </div>

      <!-- Bank vs Cash Payout -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md col-span-2 lg:col-span-1">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-bank-transfer text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xs font-black text-slate-900 dark:text-white leading-tight font-mono">
            Bank: {{ formatCurrency(summaryTotals.total_bank_payout) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 font-mono mt-0.5">
            Cash: {{ formatCurrency(summaryTotals.total_cash_payout) }}
          </p>
        </div>
      </div>
    </div>

    <!-- 4. Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Control Total Prooflist...
          </span>
        </div>
      </div>

      <!-- Card Sub-header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Departmental Control Total Schedule
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredScheduleItems.length }} departments
          </span>
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-information-outline"></i> Shift + Scroll or Drag horizontally to view full statutory & deduction columns
        </p>
      </div>

      <!-- Table Component -->
      <ControlTotalScheduleTable
        :items="filteredScheduleItems"
        :summary="summaryTotals"
        @view-detail="openDetailModal"
      />
    </div>

    <!-- 5. Department Detail Modal -->
    <ControlTotalScheduleDetailModal
      :is-open="isDetailModalOpen"
      :department="selectedDepartmentItem"
      :employees="departmentEmployees"
      :is-loading="isEmployeesLoading"
      :period-name="activePeriod?.name || activePeriod?.code"
      @close="closeDetailModal"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import LoadingState from '@/src/components/LoadingState.vue';
import ControlTotalScheduleHeader from './components/ControlTotalScheduleHeader.vue';
import ControlTotalScheduleTable from './components/ControlTotalScheduleTable.vue';
import ControlTotalScheduleDetailModal from './components/ControlTotalScheduleDetailModal.vue';

import { useControlTotalSchedule } from './composables/useControlTotalSchedule';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  selectedYear,
  yearOptions,
  payrollPeriods,
  selectedPeriodId,
  searchQuery,
  selectedStatus,
  filteredScheduleItems,
  summaryTotals,
  activePeriod,
  hasActiveFilters,

  isDetailModalOpen,
  selectedDepartmentItem,
  departmentEmployees,
  isEmployeesLoading,
  openDetailModal,
  closeDetailModal,

  resetFilters,
  isExporting,
  exportToExcel,
} = useControlTotalSchedule();

// Compute period options for CSelect
const periodOptions = computed(() => {
  return payrollPeriods.value.map((p) => ({
    value: p.id,
    label: p.name ? `${p.name} (${p.code})` : `${p.code} (${p.period_start} to ${p.period_end})`,
  }));
});

// Compute status filter options for CSelect
const statusOptions = [
  { value: 'Finalized', label: 'Finalized' },
  { value: 'Audited', label: 'Audited' },
  { value: 'Draft', label: 'Draft' },
];
</script>