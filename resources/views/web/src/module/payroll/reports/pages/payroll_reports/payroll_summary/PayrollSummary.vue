<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header & Breadcrumbs Banner -->
    <payroll-summary-header />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="summaryStore.searchQuery.value" 
              type="text" 
              placeholder="Search employee name, ID, position..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select 
              v-model="summaryStore.selectedDepartment.value"
              :options="summaryStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Employee Type select filter -->
          <div class="w-full sm:w-44">
            <c-select 
              v-model="summaryStore.selectedEmployeeType.value"
              :options="summaryStore.uniqueEmployeeTypes.value"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button 
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="summaryStore.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export button -->
        <div class="flex items-center gap-2 shrink-0">
          <button 
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-650 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="summaryStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-export-variant text-base"></i>
            <span>Export Register ({{ summaryStore.filteredEmployees.value.length }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-650 dark:text-blue-400 flex items-center justify-center shrink-0">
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
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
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
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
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
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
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
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <!-- Loading Glass Overlay -->
      <div 
        v-if="summaryStore.isLoading.value" 
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Register...</span>
        </div>
      </div>

      <!-- Cutoff Period selector row -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Payroll Summary Register
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ summaryStore.filteredEmployees.value.length }} rows
          </span>
          <!-- Status Badge (Final vs Draft) -->
          <StatusBadge 
            :status="summaryStore.period.value.pay_process_status === 1 ? 'Closed' : 'Draft'"
            :custom-label="summaryStore.period.value.pay_process_status === 1 ? 'Final' : 'Draft'"
          />
        </div>

        <!-- Period selector component -->
        <div class="flex justify-end min-w-[220px]">
          <c-select
            v-model="selectedPeriodId"
            :options="periodsOptions"
            placeholder="-- Select Period --"
            :disabled="periodsOptions.length === 0"
            :searchable="false"
            @change="onPeriodSelect"
          />
        </div>

        <div class="hidden sm:block w-32"></div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 580px; overflow-y: auto;" class="grow">
          <payroll-summary-table 
            :employees="summaryStore.paginatedEmployees.value"
            :totals="summaryStore.totals.value"
            @show-breakdown="openBreakdownModal"
          />
        </simplebar>
      </div>

      <!-- Pagination Footer -->
      <div v-if="summaryStore.filteredEmployees.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select 
            v-model="summaryStore.perPage.value" 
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
            :data="summaryStore.paginationData.value"
            :current-page="summaryStore.currentPage.value"
            :total-pages="summaryStore.totalPages.value"
            :limit="3"
            :is-loading="summaryStore.isLoading.value"
            @page-changed="(page) => summaryStore.currentPage.value = page"
          />
        </div>
      </div>
    </div>

    <!-- 5. Calculation Drilldown Modal -->
    <PayslipBreakdownModal 
      :show="isBreakdownOpen"
      :employee="selectedEmployee"
      @close="closeBreakdownModal"
    />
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

const hasActiveFilters = computed(() => {
  return summaryStore.searchQuery.value !== "" ||
         summaryStore.selectedDepartment.value !== "" ||
         summaryStore.selectedEmployeeType.value !== "";
});

// Period dropdown state
const selectedPeriodId = ref(null);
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
  await summaryStore.fetchSummary({
    idperiod: selected.id,
    from: selected.period_start,
    to: selected.period_end
  });
};

// Modal handlers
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

// Excel Sheet Exporting
const exportToExcel = () => {
  try {
    const list = summaryStore.filteredEmployees.value;
    const formattedData = list.map(emp => ({
      "Employee ID": emp.empid,
      "Employee Name": emp.fullname,
      "Position": emp.position,
      "Department": emp.unit,
      "Employment Type": emp.employee_type,
      "Daily Rate": emp.daily_rate,
      "Basic Salary": emp.basic_pay,
      "Overtime Pay": emp.ot_pay,
      "Night Differential": emp.night_diff_pay,
      "Holiday Premium": emp.holiday_pay,
      "Paid Leaves": emp.leave_pay,
      "Adjustments": emp.adjustments,
      "Gross Earnings": emp.gross_pay,
      "Late Deductions": emp.late_deduction,
      "Undertime Deductions": emp.undertime_deduction,
      "Absence Deductions": emp.absent_deduction,
      "SSS Contribution": emp.sss,
      "PhilHealth Contribution": emp.philhealth,
      "Pag-IBIG Contribution": emp.pagibig,
      "Withholding Tax": emp.withholding_tax,
      "Loan Amortizations": emp.loans,
      "Other Deductions": emp.other_deductions,
      "Total Deductions": emp.total_deductions,
      "Net Pay": emp.net_pay,
      "Status": summaryStore.period.value.pay_process_status === 1 ? "Final" : "Draft",
      "Calculated At": emp.last_processed || "N/A"
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Payroll Summary");
    
    // Set columns width
    const max_width = formattedData.reduce((w, r) => Math.max(w, r["Employee Name"].length), 15);
    worksheet["!cols"] = [
      { wch: 12 }, // ID
      { wch: max_width }, // Name
      { wch: 22 }, // Position
      { wch: 15 }, // Dept
      { wch: 15 }, // Employment Type
      { wch: 12 }, // Daily Rate
      { wch: 12 }, // Basic
      { wch: 12 }, // OT
      { wch: 12 }, // Night Diff
      { wch: 12 }, // Holiday
      { wch: 12 }, // Leave
      { wch: 12 }, // Adjustments
      { wch: 12 }, // Gross
      { wch: 12 }, // Late
      { wch: 12 }, // UT
      { wch: 12 }, // Absent
      { wch: 12 }, // SSS
      { wch: 12 }, // PhilHealth
      { wch: 12 }, // Pag-IBIG
      { wch: 12 }, // Tax
      { wch: 12 }, // Loans
      { wch: 12 }, // Other
      { wch: 12 }, // Total Ded
      { wch: 12 }, // Net Pay
      { wch: 12 }, // Status
      { wch: 20 }  // Timestamp
    ];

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
  }
};
</script>

<style scoped>
</style>