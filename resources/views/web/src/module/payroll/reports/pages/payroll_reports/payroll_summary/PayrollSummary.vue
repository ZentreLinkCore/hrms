<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Teleported Export Loading Overlay -->
    <Teleport to="body">
      <LoadingState :is-visible="exporting" message="Generating and downloading full Payroll Summary register Excel..." />
    </Teleport>

    <!-- 1. Header & Breadcrumbs Banner -->
    <PayrollSummaryHeader />

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative flex-1 min-w-[220px] max-w-md">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="summaryStore.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Period selector filter -->
          <div class="w-full sm:w-72 shrink-0">
            <c-select
              v-model="selectedPeriodId"
              :options="periodsOptions"
              placeholder="-- Select Pay Period --"
              :disabled="periodsOptions.length === 0"
              :searchable="true"
              @change="onPeriodSelect"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48 shrink-0">
            <c-select
              v-model="summaryStore.selectedDepartment.value"
              :options="summaryStore.departments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Pay Group select filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="summaryStore.selectedPaygroup.value"
              :options="summaryStore.paygroups.value"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Employee Type select filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="summaryStore.selectedEmployeeType.value"
              :options="summaryStore.employeeTypes.value"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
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
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer whitespace-nowrap"
            :disabled="summaryStore.total.value === 0 || exporting"
            title="Export filtered records to Excel"
            @click="exportToExcel"
          >
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-export-variant'"></i>
            <span>Export Register ({{ summaryStore.total.value }} rows)</span>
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
            {{ summaryStore.totals.value.headcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Active Headcount</p>
        </div>
      </div>

      <!-- Total Gross Earnings -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-up text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            {{ formatCurrency(summaryStore.totals.value.total_gross) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Gross Pay</p>
        </div>
      </div>

      <!-- Total Deductions -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-trending-down text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
            {{ formatCurrency(summaryStore.totals.value.total_deductions) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Deductions</p>
        </div>
      </div>

      <!-- Total Net Pay -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-cyan-600 dark:text-cyan-400 leading-tight font-mono truncate">
            {{ formatCurrency(summaryStore.totals.value.total_net) }}
          </p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Net Pay</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Summary Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="summaryStore.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Payroll Register...
          </span>
        </div>
      </div>

      <!-- Card Sub-header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Payroll Summary Register
          </h5>
          <span class="bg-slate-200/70 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ summaryStore.total.value }} rows
          </span>
          <!-- Status Badge (Closed vs Draft) -->
          <StatusBadge
            v-if="summaryStore.period.value.id"
            :status="summaryStore.period.value.pay_process_status === 1 ? 'Closed' : 'Draft'"
            :custom-label="summaryStore.period.value.pay_process_status === 1 ? 'Final' : 'Draft'"
          />
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-drag-horizontal"></i> Shift + Scroll or Drag horizontally to inspect complete register columns
        </p>
      </div>

      <!-- Main Report Content -->
      <div class="grow flex flex-col p-4 overflow-hidden">
        <PayrollSummaryTable
          v-if="summaryStore.employees.value.length > 0"
          :employees="summaryStore.employees.value"
          :totals="summaryStore.totals.value"
          @show-breakdown="openBreakdownModal"
        />

        <!-- Global Empty State Component -->
        <EmptyState
          v-else-if="!summaryStore.isLoading.value"
          :title="summaryStore.period.value.id ? 'No Payroll Records Found' : 'No Pay Period Selected'"
          :description="summaryStore.period.value.id
            ? 'There are no processed payroll records matching your current filter criteria for this period.'
            : 'Please select a payroll period from the toolbar dropdown above to load the summary register.'"
          icon="mdi mdi-calculator-variant-outline"
          sub-icon="mdi mdi-calendar-search"
        />
      </div>

      <!-- Global Pagination Footer -->
      <div
        v-if="summaryStore.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <!-- Rows per page selector -->
        <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="summaryStore.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Global Pagination Component -->
        <div class="w-full sm:w-auto order-1 sm:order-2">
          <Pagination
            :data="summaryStore.paginationData.value"
            :current-page="summaryStore.currentPage.value"
            :total-pages="summaryStore.totalPages.value"
            :is-loading="summaryStore.isLoading.value"
            @page-changed="(page: number) => summaryStore.goToPage(page)"
          />
        </div>
      </div>
    </div>

    <!-- Payslip Breakdown Modal -->
    <PayslipBreakdownModal
      :show="isBreakdownOpen"
      :employee="selectedEmployee"
      @close="closeBreakdownModal"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { usePayrollSummary } from "./composables/usePayrollSummary";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import PayrollSummaryHeader from "./components/PayrollSummaryHeader.vue";
import PayrollSummaryTable from "./components/PayrollSummaryTable.vue";
import PayslipBreakdownModal from "@/src/module/payroll/payroll_processing/components/PayslipBreakdownModal.vue";
import LoadingState from "@/src/components/LoadingState.vue";

// Init Composable and Toast
const summaryStore = usePayrollSummary();
const toast = useToast();

// Payslip breakdown modal state
const isBreakdownOpen = ref(false);
const selectedEmployee = ref<any>(null);

const openBreakdownModal = (emp: any) => {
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
    summaryStore.selectedPaygroup.value !== "" ||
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
const onPeriodSelect = async (val: any) => {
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

// Excel Sheet Exporting — pulls full filtered dataset from server
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const list = await summaryStore.fetchAllForExport();
    const formattedData = list.map(emp => ({
      "Emp No": emp.empid,
      "Employee Name": emp.fullname,
      "Pay Group": emp.paygroup || "General",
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
      if (key === "Department" || key === "Section" || key === "Remarks" || key === "Withholding Tax" || key === "Pay Group") return { wch: 16 };
      return { wch: 13 };
    });

    const periodStr = `${summaryStore.period.value.period_start}_to_${summaryStore.period.value.period_end}`;
    XLSX.writeFile(workbook, `Payroll_Summary_Report_${periodStr}.xlsx`);

    toast.add({
      severity: 'success',
      summary: 'Export Successful',
      detail: 'Payroll summary report downloaded successfully.',
      life: 3000
    });
  } catch (err) {
    console.error("Export summary report error", err);
    toast.add({
      severity: 'error',
      summary: 'Export Failed',
      detail: 'An error occurred during Excel generation.',
      life: 3000
    });
  } finally {
    exporting.value = false;
  }
};
</script>