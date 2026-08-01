<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Teleported Export Loading Overlay -->
    <Teleport to="body">
      <LoadingState :is-visible="exporting" message="Generating and downloading BIR Tax YTD Annualization Report Excel..." />
    </Teleport>

    <!-- 1. Header & Breadcrumbs Banner -->
    <YtdReportHeader />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative flex-1 min-w-[220px] max-w-md">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="ytdStore.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Year Selector filter -->
          <div class="w-32 shrink-0">
            <c-select
              v-model="ytdStore.selectedYear.value"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48 shrink-0">
            <c-select
              v-model="ytdStore.selectedDepartment.value"
              :options="ytdStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Pay Group Filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="ytdStore.selectedPaygroup.value"
              :options="ytdStore.uniquePaygroups.value"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Include Drafts Toggle -->
          <label class="flex items-center gap-2 cursor-pointer py-1.5 px-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xs text-xs font-semibold text-slate-600 dark:text-slate-300 shrink-0">
            <input
              v-model="ytdStore.includeDrafts.value"
              type="checkbox"
              class="rounded border-slate-300 dark:border-slate-700 text-cyan-600 focus:ring-cyan-500 focus:ring-offset-0 cursor-pointer h-4 w-4"
            />
            <span>Include Draft Periods</span>
          </label>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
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
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer whitespace-nowrap"
            :disabled="ytdStore.filteredEmployees.value.length === 0 || exporting"
            title="Export filtered records to Excel"
            @click="exportToExcel"
          >
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline'"></i>
            <span>Export Register ({{ ytdStore.filteredEmployees.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ ytdStore.filteredTotals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Headcount</p>
        </div>
      </div>

      <!-- Total Annual Gross Earnings -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            {{ formatCurrency(ytdStore.filteredTotals.value.annual_gross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Annual Gross Income</p>
        </div>
      </div>

      <!-- Total Annual Tax Due -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calculator text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            {{ formatCurrency(ytdStore.filteredTotals.value.tax_due) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Annual Tax Due</p>
        </div>
      </div>

      <!-- Total Annual Tax Refund -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-cyan-600 dark:text-cyan-400 leading-tight font-mono truncate">
            {{ formatCurrency(ytdStore.filteredTotals.value.tax_refund) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Tax Refunds</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Table card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="ytdStore.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading YTD Annualization Report...
          </span>
        </div>
      </div>

      <!-- Table Header Title Row -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            BIR Tax Annualization Registry ({{ ytdStore.selectedYear.value }})
          </h5>
          <span class="bg-slate-200/70 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ ytdStore.filteredEmployees.value.length }} rows
          </span>
          <span
            v-if="ytdStore.isFiltered.value"
            class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-400 px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider"
          >
            Filtered Totals Active
          </span>
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-drag-horizontal"></i> Shift + Scroll or Drag horizontally to inspect complete BIR annualization tax breakdown
        </p>
      </div>

      <!-- Main report content -->
      <div class="grow flex flex-col p-4 overflow-hidden">
        <YtdReportTable
          v-if="ytdStore.paginatedEmployees.value.length > 0"
          :employees="ytdStore.paginatedEmployees.value"
          :totals="ytdStore.filteredTotals.value"
          @show-breakdown="openBreakdownModal"
        />

        <!-- Global Empty state component -->
        <EmptyState
          v-else-if="!ytdStore.isLoading.value"
          title="No YTD Records Found"
          description="There are no YTD annualization records matching your current filter criteria."
          icon="mdi mdi-file-search-outline"
          sub-icon="mdi mdi-calculator"
        />
      </div>

      <!-- Global Pagination Footer -->
      <div
        v-if="ytdStore.filteredEmployees.value.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <!-- Rows per page selector -->
        <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="ytdStore.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Global Pagination component -->
        <div class="w-full sm:w-auto order-1 sm:order-2">
          <Pagination
            :data="ytdStore.paginationData.value"
            :current-page="ytdStore.currentPage.value"
            :total-pages="ytdStore.totalPages.value"
            :is-loading="ytdStore.isLoading.value"
            @page-changed="(page: number) => ytdStore.goToPage(page)"
          />
        </div>
      </div>
    </div>

    <!-- Period Breakdown Modal -->
    <YtdBreakdownModal :show="isBreakdownOpen" :employee="selectedEmployee" @close="closeBreakdownModal" />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useYtdReport } from "./composables/useYtdReport";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import YtdReportHeader from "./components/YTDReportHeader.vue";
import YtdReportTable from "./components/YTDReportTable.vue";
import YtdBreakdownModal from "./components/YTDBreakdownModal.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import type { YtdEmployeeRow } from "./types/types.ytd_report";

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
  return ytdStore.searchQuery.value !== "" ||
    ytdStore.selectedDepartment.value !== "" ||
    ytdStore.selectedPaygroup.value !== "";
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
      "Payroll Group": emp.payroll_group,
      "Emp No": emp.empid,
      "Employee Name": emp.fullname,
      "Department": emp.unit,
      "Position": emp.position,
      "Employment Type": emp.employee_type,
      "Tax Status": emp.tax_status || "",
      "Annual Gross Income": emp.annual_gross,
      "13th Month And Other Benefits (90K)": emp.non_tax_13th,
      "De Minimis Benefits": emp.non_tax_de_minimis,
      "Salaries & Other Forms of Comp": emp.non_tax_salaries,
      "Total Non-taxable": emp.non_tax_total,
      "Gov't Contribution + Union Dues": emp.gov_union_dues,
      "Taxable Basic Salary": emp.taxable_basic,
      "13th Month & Other Benefits": emp.taxable_13th,
      "Salaries & Other Compensation": emp.taxable_salaries,
      "Gross Amount": emp.taxable_gross,
      "Prev Employer - Taxable": emp.prev_taxable,
      "Prev Employer - Non-taxable": emp.prev_non_taxable,
      "Prev Employer - Add Exclusion": emp.prev_add_exclusion,
      "Prev Employer - 13th Month (90k)": emp.prev_13th_exempt,
      "Prev Employer - De Minimis": emp.prev_de_minimis,
      "Prev Employer - Tax Withheld": emp.prev_tax_withheld,
      "Taxable Net Income": emp.taxable_net_income,
      "Bracket Minimum": emp.bracket_minimum,
      "Excess": emp.excess_over_minimum,
      "Rate (%)": emp.tax_rate,
      "Tax on Excess": emp.tax_on_excess,
      "Fixed Tax": emp.fixed_tax,
      "Tax Due": emp.fixed_tax + emp.tax_on_excess,
      "Withholding Tax": emp.ytd_tax_withheld,
      "Tax Refund": emp.tax_refund,
      "Tax Payable": emp.tax_payable
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "YTD Payroll Report");

    const max_name_width = formattedData.reduce((w, r) => Math.max(w, (r["Employee Name"] || "").length), 15);
    const headerKeys = formattedData.length ? Object.keys(formattedData[0]) : [];
    worksheet["!cols"] = headerKeys.map(key => {
      if (key === "Employee Name") return { wch: max_name_width };
      if (
        key === "Annual Gross Income" ||
        key === "13th Month And Other Benefits (90K)" ||
        key === "Total Non-taxable" ||
        key === "Gov't Contribution + Union Dues" ||
        key === "Taxable Basic Salary" ||
        key === "Gross Amount" ||
        key === "Taxable Net Income" ||
        key === "Tax Due" ||
        key === "Withholding Tax" ||
        key === "Tax Refund" ||
        key === "Tax Payable"
      ) return { wch: 18 };
      if (key === "Department" || key === "Position" || key === "Payroll Group") return { wch: 16 };
      return { wch: 13 };
    });

    const fileSuffix = `${ytdStore.selectedYear.value}${ytdStore.includeDrafts.value ? "_with_drafts" : ""}`;
    XLSX.writeFile(workbook, `YTD_Payroll_Report_${fileSuffix}.xlsx`);

    toast.add({
      severity: "success",
      summary: "Export Successful",
      detail: `YTD payroll registry for ${ytdStore.selectedYear.value} downloaded.`,
      life: 3000
    });
  } catch (err) {
    console.error("Export YTD report error", err);
    toast.add({
      severity: "error",
      summary: "Export Failed",
      detail: "An error occurred during Excel generation.",
      life: 3000
    });
  } finally {
    exporting.value = false;
  }
};
</script>