<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Header & Breadcrumbs Banner -->
    <payroll-summary-header />

    <!-- 2. Filters & Export Toolbar -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="summaryStore.searchQuery.value" type="text"
              placeholder="Search employee name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm" />
          </div>

          <!-- Period selector filter -->
          <div class="w-full sm:w-56">
            <c-select v-model="selectedPeriodId" :options="periodsOptions" placeholder="-- Select Period --"
              :disabled="periodsOptions.length === 0" :searchable="false" @change="onPeriodSelect" />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select v-model="summaryStore.selectedDepartment.value" :options="summaryStore.departments.value"
              placeholder="All Departments" clearable />
          </div>

          <!-- Employee Type select filter -->
          <div class="w-full sm:w-44">
            <c-select v-model="summaryStore.selectedEmployeeType.value" :options="summaryStore.employeeTypes.value"
              placeholder="All Employment Types" clearable />
          </div>

          <!-- Reset Filter Button -->
          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="summaryStore.resetFilters">
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-650 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel" title="Export filtered records to Excel"
            :disabled="summaryStore.total.value === 0 || exporting">
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-export-variant'"></i>
            <span>Export Register ({{ summaryStore.total.value }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-650 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ summaryStore.totals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Headcount</p>
        </div>
      </div>

      <!-- Total Gross Earnings -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(summaryStore.totals.value.total_gross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Gross Pay</p>
        </div>
      </div>

      <!-- Total Deductions -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-down text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(summaryStore.totals.value.total_deductions) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Deductions</p>
        </div>
      </div>

      <!-- Total Net Pay -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ formatCurrency(summaryStore.totals.value.total_net) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Net Pay</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Summary table card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <!-- Loading Glass Overlay -->
      <div v-if="summaryStore.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
          </div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
            Register...</span>
        </div>
      </div>

      <!-- Cutoff Period selector row -->
      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Payroll Summary Register
          </h5>
          <span
            class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ summaryStore.total.value }} rows
          </span>
          <!-- Status Badge (Final vs Draft) -->
          <StatusBadge v-if="summaryStore.period.value.id"
            :status="summaryStore.period.value.pay_process_status === 1 ? 'Closed' : 'Draft'"
            :custom-label="summaryStore.period.value.pay_process_status === 1 ? 'Final' : 'Draft'" />
        </div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar v-if="summaryStore.employees.value.length > 0" style="max-height: 580px; overflow-y: auto;"
          class="grow">
          <payroll-summary-table :employees="summaryStore.employees.value" :totals="summaryStore.totals.value"
            @show-breakdown="openBreakdownModal" />
        </simplebar>

        <!-- Empty state -->
        <div v-else-if="!summaryStore.isLoading.value"
          class="flex-1 flex flex-col items-center justify-center py-20 px-6 text-center">
          <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center mb-4">
            <i
              :class="['mdi text-3xl text-slate-400 dark:text-slate-500', summaryStore.period.value.id ? 'mdi-file-search-outline' : 'mdi-calendar-clock']"></i>
          </div>
          <p class="text-sm font-black text-slate-700 dark:text-slate-300">
            {{ summaryStore.period.value.id ? 'No payroll records found' : 'No period selected' }}
          </p>
          <p class="text-xs font-semibold text-slate-450 mt-1 max-w-sm">
            {{ summaryStore.period.value.id
              ? 'This period has no processed payroll matching your filters.'
              : 'Select a payroll period above to load the summary.' }}
          </p>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="summaryStore.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="summaryStore.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-sm cursor-pointer">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Right Side: CenterPagination component -->
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="summaryStore.paginationData.value" :current-page="summaryStore.currentPage.value"
            :total-pages="summaryStore.totalPages.value" :limit="3" :is-loading="summaryStore.isLoading.value"
            @page-changed="(page) => summaryStore.goToPage(page)" />
        </div>
      </div>
    </div>

    <!-- Payslip Breakdown Modal -->
    <PayslipBreakdownModal :show="isBreakdownOpen" :employee="selectedEmployee" @close="closeBreakdownModal" />
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { usePayrollSummary } from "./composables/usePayrollSummary";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import PayrollSummaryHeader from "./components/PayrollSummaryHeader.vue";
import PayrollSummaryTable from "./components/PayrollSummaryTable.vue";
import PayslipBreakdownModal from "@/src/module/payroll/payroll_processing/components/PayslipBreakdownModal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const summaryStore = usePayrollSummary();
const toast = useToast();

// Payslip breakdown modal
const isBreakdownOpen = ref(false);
const selectedEmployee = ref(null);
const openBreakdownModal = (emp) => {
  selectedEmployee.value = emp;
  isBreakdownOpen.value = true;
};
const closeBreakdownModal = () => {
  selectedEmployee.value = null;
  isBreakdownOpen.value = false;
};

const hasActiveFilters = computed(() => {
  return summaryStore.searchQuery.value !== "" ||
    summaryStore.selectedDepartment.value !== "" ||
    summaryStore.selectedEmployeeType.value !== "";
});

// Period dropdown state synced with summaryStore.period
const selectedPeriodId = computed({
  get: () => summaryStore.period.value.id || null,
  set: (val) => onPeriodSelect(val)
});
const periodsOptions = computed(() =>
  summaryStore.periodsList.value.map(p => ({
    value: p.id,
    label: `${p.period_start} to ${p.period_end}`
  }))
);

// Load report summary when a period is picked from the dropdown
const onPeriodSelect = async (val) => {
  const periodId = val && typeof val === 'object' ? val.value : val;
  const selected = summaryStore.periodsList.value.find(p => String(p.id) === String(periodId));
  if (!selected) return;
  summaryStore.period.value.id = selected.id;
  summaryStore.period.value.period_start = selected.period_start;
  summaryStore.period.value.period_end = selected.period_end;
  summaryStore.currentPage.value = 1;
  await summaryStore.fetchSummary({
    idperiod: selected.id,
    from: selected.period_start,
    to: selected.period_end
  });
};

// Excel Sheet Exporting — pulls the full filtered set from the server (all pages)
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const list = await summaryStore.fetchAllForExport();
    const formattedData = list.map(emp => ({
      "Emp No": emp.empid,
      "Employee Name": emp.fullname,
      "Department": emp.unit,
      "Tax Status": emp.tax_status || "",
      "Basic Salary": emp.basic_pay,
      "Misc.": emp.misc,
      "Overtime": emp.ot_pay,
      "Total Taxable Income": emp.total_taxable,
      "Non-Taxable": emp.non_taxable,
      "Gross Income": emp.gross_pay,
      "SSS": emp.sss,
      "WISP": emp.sss_wisp,
      "HDMF": emp.pagibig,
      "PHIC": emp.philhealth,
      "Withholding Tax": emp.withholding_tax,
      "Loans": emp.loans,
      "Other Deductions": emp.other_deductions,
      "Total Deduction": emp.total_deductions,
      "Net Pay": emp.net_pay
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Payroll Summary");

    // Set column widths
    const max_width = formattedData.reduce((w, r) => Math.max(w, (r["Employee Name"] || "").length), 15);
    const headerKeys = formattedData.length ? Object.keys(formattedData[0]) : [];
    worksheet["!cols"] = headerKeys.map(key => {
      if (key === "Employee Name") return { wch: max_width };
      if (key === "Total Taxable Income") return { wch: 18 };
      if (key === "Department" || key === "Section" || key === "Remarks" || key === "Withholding Tax") return { wch: 16 };
      return { wch: 13 };
    });

    const periodStr = `${summaryStore.period.value.period_start}_to_${summaryStore.period.value.period_end}`;
    XLSX.writeFile(workbook, `Payroll_Summary_Report_${periodStr}.xlsx`);

    toast.add({
      severity: 'success',
      summary: 'Export Successful',
      detail: 'Payroll summary report downloaded.',
      life: 3000
    });
  } catch (err) {
    console.error("Export summary report error", err);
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