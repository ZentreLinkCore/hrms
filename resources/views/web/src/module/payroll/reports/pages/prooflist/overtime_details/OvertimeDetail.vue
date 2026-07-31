<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Prooflist', link: '/payroll/prooflist' },
        { label: 'Overtime Detail' }
      ]"
      title="Overtime Detail"
      description="Employee overtime rendered vs approved hours, hourly rates, multipliers, and computed overtime pay per cutoff."
      icon-class="mdi-clock-outline"
    >
      <template #actions>
        <div
          v-if="periodInfo.id"
          class="flex items-center gap-2 bg-white/20 dark:bg-slate-900/40 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/30 text-white shadow-sm font-bold text-xs shrink-0 whitespace-nowrap"
        >
          <span class="w-2 h-2 rounded-full" :class="periodInfo.pay_process_status === 1 ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400'"></span>
          <span class="tracking-wide uppercase text-[11px]">
            {{ periodInfo.pay_process_status === 1 ? 'Finalized' : 'Draft' }}
          </span>
        </div>
      </template>
    </HeaderBanner>

    <!-- KPI Metrics Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Overtime Pay -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Overtime Pay
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(summary.total_ot_pay) }}
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Gross Overtime Premium
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>

      <!-- Approved Overtime Hours -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Approved Hours
          </span>
          <span class="text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono mt-0.5 block">
            {{ summary.total_approved_hours.toFixed(1) }} hrs
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Authorized Payable Overtime
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-clock-check-outline"></i>
        </div>
      </div>

      <!-- Rendered Overtime Hours -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Rendered Hours
          </span>
          <span class="text-lg font-black text-amber-600 dark:text-amber-400 font-mono mt-0.5 block">
            {{ summary.total_rendered_hours.toFixed(1) }} hrs
          </span>
          <span class="text-[10px] font-semibold text-slate-400 mt-0.5 block">
            Logged DTR Overtime
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-clock-fast"></i>
        </div>
      </div>

      <!-- Total Claimants Headcount -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex items-center justify-between">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Overtime Claimants
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ summary.total_employees }} Employees
          </span>
          <span class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 mt-0.5 block">
            With Approved OT Logs
          </span>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-account-group-outline"></i>
        </div>
      </div>
    </div>

    <!-- Filters Bar & Actions -->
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

          <!-- Period Dropdown Selector (Global CSelect) -->
          <div class="w-full sm:w-52">
            <CSelect
              v-model="selectedPeriodId"
              :options="periodsList"
              placeholder="-- Select Period --"
              :disabled="periodsList.length === 0"
              :searchable="false"
            />
          </div>

          <!-- OT Type Dropdown Selector (Global CSelect) -->
          <div class="w-full sm:w-48">
            <CSelect
              v-model="selectedOtType"
              :options="otTypeOptions"
              placeholder="All OT Types"
              clearable
            />
          </div>

          <!-- Department Dropdown Selector (Global CSelect) -->
          <div class="w-full sm:w-44">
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

    <!-- Data Table Component -->
    <OvertimeDetailsTable
      v-model:current-page="currentPage"
      :records="records"
      :summary="summary"
      :total="total"
      :is-loading="isLoading"
      :per-page="perPage"
      @viewDetail="viewRecordDetail"
    />

    <!-- Itemized Audit Modal -->
    <OvertimeDetailModal
      :show="isDetailModalOpen"
      :record="selectedRecordForModal"
      @close="isDetailModalOpen = false"
    />

    <!-- Export Modal -->
    <OvertimeExportModal
      :show="isExportModalOpen"
      :period-label="periodInfo.description || 'All Pay Periods'"
      @close="isExportModalOpen = false"
      @export="onExport"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import OvertimeDetailsTable from './components/OvertimeDetailsTable.vue';
import OvertimeDetailModal from './components/OvertimeDetailModal.vue';
import OvertimeExportModal from './components/OvertimeExportModal.vue';
import { useOvertimeDetails } from './composables/useOvertimeDetails';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  records,
  total,
  summary,
  periodInfo,
  periodsList,
  selectedPeriodId,
  searchQuery,
  selectedOtType,
  selectedDepartment,
  otTypeOptions,
  departmentOptions,
  currentPage,
  perPage,
  hasActiveFilters,
  isDetailModalOpen,
  selectedRecordForModal,
  isExportModalOpen,
  resetFilters,
  viewRecordDetail,
  openExportModal,
} = useOvertimeDetails();

function onExport(format: 'excel' | 'pdf') {
  alert(`Exporting Overtime Details Prooflist in ${format.toUpperCase()} format...`);
}
</script>