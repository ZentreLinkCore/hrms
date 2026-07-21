<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header & Breadcrumbs Banner -->
    <ytd-report-header />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="ytdStore.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Year Selector filter -->
          <div class="w-full sm:w-36">
            <c-select
              v-model="ytdStore.selectedYear.value"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="ytdStore.selectedDepartment.value"
              :options="ytdStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Include Drafts Toggle -->
          <label class="flex items-center gap-2 cursor-pointer py-1.5 px-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm text-xs font-semibold text-slate-650 dark:text-slate-350 select-none">
            <input
              type="checkbox"
              v-model="ytdStore.includeDrafts.value"
              class="rounded border-slate-300 dark:border-slate-700 text-cyan-600 focus:ring-cyan-500 focus:ring-offset-0 cursor-pointer h-4 w-4"
            />
            <span>Include Draft Periods</span>
          </label>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-205 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="ytdStore.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="ytdStore.filteredEmployees.value.length === 0 || exporting"
          >
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-export-variant'"></i>
            <span>Export Register ({{ ytdStore.filteredEmployees.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ ytdStore.filteredTotals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Headcount</p>
        </div>
      </div>

      <!-- Total Annual Gross Earnings -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(ytdStore.filteredTotals.value.annual_gross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Annual Gross Income</p>
        </div>
      </div>

      <!-- Total Annual Tax Due -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calculator text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(ytdStore.filteredTotals.value.tax_due) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Annual Tax Due</p>
        </div>
      </div>

      <!-- Total Annual Tax Refund -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(ytdStore.filteredTotals.value.tax_refund) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Tax Refunds</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Table card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <!-- Loading Glass Overlay -->
      <div v-if="ytdStore.isLoading.value" class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading YTD Report...</span>
        </div>
      </div>

      <!-- Table Header Title Row -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            BIR Tax Annualization Registry
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ ytdStore.filteredEmployees.value.length }} rows
          </span>
          <span v-if="ytdStore.isFiltered.value" class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-400 px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider">
            Filtered Totals Active
          </span>
        </div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar v-if="ytdStore.paginatedEmployees.value.length > 0" style="max-height: 580px; overflow-y: auto;" class="grow">
          <ytd-report-table
            :employees="ytdStore.paginatedEmployees.value"
            :totals="ytdStore.filteredTotals.value"
            @show-breakdown="openBreakdownModal"
          />
        </simplebar>

        <!-- Empty state -->
        <div v-else-if="!ytdStore.isLoading.value" class="flex-1 flex flex-col items-center justify-center py-20 px-6 text-center">
          <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center mb-4">
            <i class="mdi mdi-file-search-outline text-3xl text-slate-400 dark:text-slate-500"></i>
          </div>
          <p class="text-sm font-black text-slate-700 dark:text-slate-300">
            No YTD records found
          </p>
          <p class="text-xs font-semibold text-slate-450 mt-1 max-w-sm">
            Try adjusting your search keywords, year selection, or department filters.
          </p>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="ytdStore.filteredEmployees.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="ytdStore.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Right Side: CenterPagination component -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination
            :data="ytdStore.paginationData.value"
            :current-page="ytdStore.currentPage.value"
            :total-pages="ytdStore.totalPages.value"
            :limit="3"
            :is-loading="ytdStore.isLoading.value"
            @page-changed="ytdStore.goToPage"
          />
        </div>
      </div>
    </div>

    <!-- Period Breakdown Modal -->
    <ytd-breakdown-modal
      :show="isBreakdownOpen"
      :employee="selectedEmployee"
      @close="closeBreakdownModal"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useToast } from 'primevue/usetoast';
import { useYtdReport } from './composables/useYtdReport';
import { formatCurrency } from '@/src/utils/currency';
import * as XLSX from 'xlsx';

import CenterPagination from '@/src/components/custom/CenterPaginationComponent.vue';
import YtdReportHeader from './components/YTDReportHeader.vue';
import YtdReportTable from './components/YTDReportTable.vue';
import YtdBreakdownModal from './components/YTDBreakdownModal.vue';
import simplebar from 'simplebar-vue';
import type { YtdEmployeeRow } from './types/types.ytd_report';

const ytdStore = useYtdReport();
const toast = useToast();

// Breakdown modal state
const isBreakdownOpen = ref(false);
const selectedEmployee = ref<YtdEmployeeRow | null>(null);

const openBreakdownModal = (emp: YtdEmployeeRow) => {
  selectedEmployee.value = emp;
  isBreakdownOpen.value = true;
};

const closeBreakdownModal = () => {
  selectedEmployee.value = null;
  isBreakdownOpen.value = false;
};

const hasActiveFilters = computed(() => {
  return ytdStore.searchQuery.value !== '' || ytdStore.selectedDepartment.value !== '';
});

// Year dropdown list configuration
const yearsOptions = computed(() =>
  ytdStore.years.value.map(y => ({
    value: y,
    label: `Year ${y}`
  }))
);

// Excel spreadsheet exporter covering all 30 BIR columns
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const list = ytdStore.filteredEmployees.value;
    const formattedData = list.map(emp => ({
      'Payroll Group': emp.payroll_group,
      'Emp No': emp.empid,
      'Employee Name': emp.fullname,
      'Department': emp.unit,
      'Position': emp.position,
      'Employment Type': emp.employee_type,
      'Tax Status': emp.tax_status || '',
      'Annual Gross Income': emp.annual_gross,
      '13th Month And Other Benefits (90K)': emp.non_tax_13th,
      'De Minimis Benefits': emp.non_tax_de_minimis,
      'Salaries & Other Forms of Comp': emp.non_tax_salaries,
      'Total Non-taxable': emp.non_tax_total,
      "Gov't Contribution + Union Dues": emp.gov_union_dues,
      'Taxable Basic Salary': emp.taxable_basic,
      '13th Month & Other Benefits': emp.taxable_13th,
      'Salaries & Other Compensation': emp.taxable_salaries,
      'Gross Amount': emp.taxable_gross,
      'Prev Employer - Taxable': emp.prev_taxable,
      'Prev Employer - Non-taxable': emp.prev_non_taxable,
      'Prev Employer - Add Exclusion': emp.prev_add_exclusion,
      'Prev Employer - 13th Month (90k)': emp.prev_13th_exempt,
      'Prev Employer - De Minimis': emp.prev_de_minimis,
      'Prev Employer - Tax Withheld': emp.prev_tax_withheld,
      'Taxable Net Income': emp.taxable_net_income,
      'Bracket Minimum': emp.bracket_minimum,
      'Excess': emp.excess_over_minimum,
      'Rate (%)': emp.tax_rate,
      'Tax on Excess': emp.tax_on_excess,
      'Fixed Tax': emp.fixed_tax,
      'Tax Due': emp.fixed_tax + emp.tax_on_excess,
      'Withholding Tax': emp.ytd_tax_withheld,
      'Tax Refund': emp.tax_refund,
      'Tax Payable': emp.tax_payable
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'YTD Payroll Report');

    // Excel column width sizing for all columns
    const max_name_width = formattedData.reduce((w, r) => Math.max(w, (r['Employee Name'] || '').length), 15);
    const headerKeys = formattedData.length ? Object.keys(formattedData[0]) : [];
    worksheet['!cols'] = headerKeys.map(key => {
      if (key === 'Employee Name') return { wch: max_name_width };
      if (
        key === 'Annual Gross Income' ||
        key === '13th Month And Other Benefits (90K)' ||
        key === 'Total Non-taxable' ||
        key === "Gov't Contribution + Union Dues" ||
        key === 'Taxable Basic Salary' ||
        key === 'Gross Amount' ||
        key === 'Taxable Net Income' ||
        key === 'Tax Due' ||
        key === 'Withholding Tax' ||
        key === 'Tax Refund' ||
        key === 'Tax Payable'
      ) return { wch: 18 };
      if (key === 'Department' || key === 'Position' || key === 'Payroll Group') return { wch: 16 };
      return { wch: 13 };
    });

    const fileSuffix = `${ytdStore.selectedYear.value}${ytdStore.includeDrafts.value ? '_with_drafts' : ''}`;
    XLSX.writeFile(workbook, `YTD_Payroll_Report_${fileSuffix}.xlsx`);

    toast.add({
      severity: 'success',
      summary: 'Export Successful',
      detail: `YTD payroll registry for ${ytdStore.selectedYear.value} downloaded.`,
      life: 3000
    });
  } catch (err) {
    console.error('Export YTD report error', err);
    toast.add({
      severity: 'error',
      summary: 'Export Failed',
      detail: 'An error occurred during Excel generating.',
      life: 3000
    });
  } finally {
    exporting.value = false;
  }
};
</script>

<style scoped></style>