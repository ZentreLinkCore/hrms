<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Teleported Export Loading Overlay -->
    <Teleport to="body">
      <LoadingState :is-visible="exporting" message="Generating and downloading full Payroll Register Excel..." />
    </Teleport>

    <!-- 1. Header Banner -->
    <HeaderBanner
      portal="payroll"
      title="Payroll Register (Prooflist)"
      description="Detailed prooflist register — comprehensive earnings, overtime, holiday premiums, statutory contributions, loans, and net pay breakdown per employee."
      icon-class="mdi-file-table-outline"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Reports', link: '/payroll/payroll-reports' },
        { label: 'Payroll Register' }
      ]"
    >
      <template #actions>
        <StatusBadge
          v-if="register.period.value.id"
          :status="register.period.value.pay_process_status === 1 ? 'Closed' : 'Draft'"
          :custom-label="register.period.value.pay_process_status === 1 ? 'Final' : 'Draft'"
        />
      </template>
    </HeaderBanner>

    <!-- 2. Filters & Export Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search Input -->
          <div class="relative flex-1 min-w-[220px] max-w-md">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="register.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Period Selector -->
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

          <!-- Department Filter -->
          <div class="w-full sm:w-48 shrink-0">
            <c-select
              v-model="register.selectedDepartment.value"
              :options="register.departments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Pay Group Filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="register.selectedPaygroup.value"
              :options="register.paygroups.value"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Employment Type Filter -->
          <div class="w-full sm:w-44 shrink-0">
            <c-select
              v-model="register.selectedEmployeeType.value"
              :options="register.employeeTypes.value"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
            @click="register.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export Action Button -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-teal-600 hover:from-cyan-700 hover:to-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer whitespace-nowrap"
            :disabled="register.total.value === 0 || exporting"
            title="Export full register prooflist to Excel"
            @click="exportToExcel"
          >
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline'"></i>
            <span>Export Register ({{ register.total.value }} rows)</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="m in metrics" :key="m.label" class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all duration-200 hover:shadow-md">
        <div :class="['w-11 h-11 rounded-xl flex items-center justify-center shrink-0', m.bg]">
          <i :class="['mdi text-2xl', m.icon]"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono truncate">{{ m.value }}</p>
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-450 uppercase tracking-wider truncate mt-0.5">{{ m.label }}</p>
        </div>
      </div>
    </div>

    <!-- 4. Main Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="register.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Prooflist Register...
          </span>
        </div>
      </div>

      <!-- Card Sub-header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Payroll Register Prooflist
          </h5>
          <span class="bg-slate-200/70 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ register.total.value }} rows
          </span>
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-drag-horizontal"></i> Shift + Scroll or Drag horizontally to inspect complete prooflist columns
        </p>
      </div>

      <!-- Main Report Content -->
      <div class="grow flex flex-col p-4 overflow-hidden">
        <PayrollRegisterTable
          v-if="register.employees.value.length > 0"
          :employees="register.employees.value"
          :leave-types="register.leaveTypes.value"
          :special-item-types="register.specialItemTypes.value"
        />

        <!-- Global Empty State Component -->
        <EmptyState
          v-else-if="!register.isLoading.value"
          :title="register.period.value.id ? 'No Payroll Records Found' : 'No Pay Period Selected'"
          :description="register.period.value.id
            ? 'There are no processed payroll records matching your current filter criteria for this period.'
            : 'Please select a payroll period from the toolbar dropdown above to load the register.'"
          icon="mdi mdi-file-table-outline"
          sub-icon="mdi mdi-calendar-search"
        />
      </div>

      <!-- Global Pagination Footer -->
      <div
        v-if="register.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <!-- Rows per page selector -->
        <div class="flex items-center gap-2 shrink-0 order-2 sm:order-1">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="register.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 transition-colors shadow-xs cursor-pointer"
          >
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Global Pagination Component -->
        <div class="w-full sm:w-auto order-1 sm:order-2">
          <Pagination
            :data="register.paginationData.value"
            :current-page="register.currentPage.value"
            :total-pages="register.totalPages.value"
            :is-loading="register.isLoading.value"
            @page-changed="(page: number) => register.goToPage(page)"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { usePayrollRegister } from "./composables/usePayrollRegister";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import HeaderBanner from "@/src/components/HeaderBanner.vue";
import PayrollRegisterTable from "./components/PayrollRegisterTable.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const register = usePayrollRegister();
const toast = useToast();

const hasActiveFilters = computed(() =>
  register.searchQuery.value !== "" ||
  register.selectedDepartment.value !== "" ||
  register.selectedPaygroup.value !== "" ||
  register.selectedEmployeeType.value !== ""
);

// Period dropdown state synced with register.period
const selectedPeriodId = computed({
  get: () => register.period.value.id || null,
  set: (val) => onPeriodSelect(val)
});

const periodsOptions = computed(() =>
  register.periodsList.value.map(p => ({ value: p.id, label: `${p.period_start} to ${p.period_end}` }))
);

const onPeriodSelect = async (val: any) => {
  const periodId = val && typeof val === "object" ? val.value : val;
  const selected = register.periodsList.value.find(p => String(p.id) === String(periodId));
  if (!selected) return;
  register.period.value.id = selected.id;
  register.period.value.period_start = selected.period_start;
  register.period.value.period_end = selected.period_end;
  register.currentPage.value = 1;
  await register.fetchRegister({ idperiod: selected.id, from: selected.period_start, to: selected.period_end });
};

const metrics = computed(() => [
  { label: "Headcount", value: register.totals.value.headcount, icon: "mdi-account-group-outline text-blue-600 dark:text-blue-400", bg: "bg-blue-500/10 dark:bg-blue-500/20" },
  { label: "Total Gross", value: formatCurrency(register.totals.value.gross), icon: "mdi-trending-up text-emerald-600 dark:text-emerald-400", bg: "bg-emerald-500/10 dark:bg-emerald-500/20" },
  { label: "Total Deductions", value: formatCurrency(register.totals.value.deductions), icon: "mdi-trending-down text-rose-600 dark:text-rose-400", bg: "bg-rose-500/10 dark:bg-rose-500/20" },
  { label: "Total Net Pay", value: formatCurrency(register.totals.value.net), icon: "mdi-wallet-outline text-cyan-600 dark:text-cyan-400", bg: "bg-cyan-500/10 dark:bg-cyan-500/20" },
]);

// Excel export — pulls the full filtered set from the server (all pages)
const exporting = ref(false);
const exportToExcel = async () => {
  exporting.value = true;
  try {
    const list = await register.fetchAllForExport();
    const leaveTypes = register.leaveTypes.value || [];
    const otCats = [["ot_reg", "Reg OT"], ["ot_rd", "RD OT"], ["ot_sh", "SH OT"], ["ot_shrd", "SH+RD OT"], ["ot_lh", "LH OT"], ["ot_lhrd", "LH+RD OT"], ["ot_lsh", "2xHol OT"], ["ot_lshrd", "2xHol+RD OT"]];
    const holCats = [["h_sh", "SH"], ["h_shrd", "SH+RD"], ["h_lh", "LH"], ["h_lhrd", "LH+RD"], ["h_lsh", "2xHol"], ["h_lshrd", "2xHol+RD"]];
    const nightCats = [["np_npreg", "NP Reg"], ["np_rd", "NP RD"], ["np_sh", "NP SH"], ["np_lh", "NP LH"], ["npot_npot", "NPOT Reg"], ["npot_rd", "NPOT RD"], ["npot_sh", "NPOT SH"], ["npot_lh", "NPOT LH"]];

    const data = list.map(e => {
      const row: Record<string, any> = {
        "Emp No": e.empid,
        "Employee Name": e.fullname,
        "Pay Group": e.paygroup || "General",
        "Department": e.unit,
        "Salary": e.salary,
        "Daily Rate": e.daily_rate,
        "Whrs": e.worked_hrs,
        "Whrs Amt": e.worked_amount,
        "Late": e.late_hrs,
        "Late Amt": e.late_amount,
        "UT": e.ut_hrs,
        "UT Amt": e.ut_amount,
        "Absent": e.absent_days,
        "Absent Amt": e.absent_amount,
      };
      leaveTypes.forEach(lt => {
        const b = e.leaves?.[lt.alias] || { days: 0, amount: 0 };
        row[`${lt.label} Days`] = b.days || 0;
        row[`${lt.label} Amt`] = b.amount || 0;
      });
      otCats.forEach(([k, l]) => { row[`${l} Hrs`] = e.ot?.[k]?.hrs || 0; row[`${l} Amt`] = e.ot?.[k]?.amt || 0; });
      holCats.forEach(([k, l]) => { row[`${l} Hrs`] = e.holiday?.[k]?.hrs || 0; row[`${l} Amt`] = e.holiday?.[k]?.amt || 0; });
      nightCats.forEach(([k, l]) => { row[`${l} Hrs`] = e.night?.[k]?.hrs || 0; row[`${l} Amt`] = e.night?.[k]?.amt || 0; });
      Object.assign(row, {
        "Service Charge": e.service_charge,
        "Incentives": e.incentives,
        "Retro": e.retro,
        "Adjustment": e.adjustment,
        "Gross Income": e.gross_pay,
        "SSS": e.sss,
        "WISP": e.sss_wisp,
        "HDMF": e.hdmf,
        "PHIC": e.phic,
        "Withholding Tax": e.withholding_tax,
        "Retro Withholding Tax (10%)": e.retro_withholding_tax,
        "HDMF Loan": e.hdmf_loan,
        "SSS Salary Loan": e.sss_loan,
        "Total Deduction": e.total_deductions,
        "Net Pay": e.net_pay,
      });
      return row;
    });

    const worksheet = XLSX.utils.json_to_sheet(data);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Payroll Register");
    const p = register.period.value;
    XLSX.writeFile(workbook, `Payroll_Register_${p.period_start}_to_${p.period_end}.xlsx`);
    toast.add({ severity: "success", summary: "Export Successful", detail: "Payroll register downloaded successfully.", life: 3000 });
  } catch (err) {
    console.error("Export register error", err);
    toast.add({ severity: "error", summary: "Export Failed", detail: "An error occurred during Excel generation.", life: 3000 });
  } finally {
    exporting.value = false;
  }
};
</script>
