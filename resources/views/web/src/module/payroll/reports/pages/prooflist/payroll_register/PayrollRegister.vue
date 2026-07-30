<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header -->
    <HeaderBanner portal="payroll" :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Prooflist', link: '/payroll/payroll-processing' },
      { label: 'Payroll Register' }
    ]" title="Payroll Register"
      description="Detailed prooflist — full earnings &amp; deductions breakdown per employee"
      icon-class="mdi-file-table-outline">
      <template #actions>
        <StatusBadge v-if="register.period.value.id"
          :status="register.period.value.pay_process_status === 1 ? 'Closed' : 'Draft'"
          :custom-label="register.period.value.pay_process_status === 1 ? 'Finalized' : 'Draft'" />
      </template>
    </HeaderBanner>

    <!-- Filters & Export -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 grow">
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input v-model="register.searchQuery.value" type="search" placeholder="Search name, ID, position..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm search-input" />
          </div>
          <div class="w-full sm:w-56">
            <c-select v-model="selectedPeriodId" :options="periodsOptions" placeholder="-- Select Period --"
              :disabled="periodsOptions.length === 0" :searchable="false" @change="onPeriodSelect" />
          </div>
          <div class="w-full sm:w-48">
            <c-select v-model="register.selectedDepartment.value" :options="register.departments.value"
              placeholder="All Departments" clearable />
          </div>
          <div class="w-full sm:w-44">
            <c-select v-model="register.selectedEmployeeType.value" :options="register.employeeTypes.value"
              placeholder="All Employment Types" clearable />
          </div>
          <button v-if="hasActiveFilters" type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="register.resetFilters">
            <i class="mdi mdi-restore text-sm"></i><span>Reset</span>
          </button>
        </div>
        <div class="shrink-0">
          <button type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel" :disabled="register.total.value === 0 || exporting">
            <i class="mdi text-base" :class="exporting ? 'mdi-loading mdi-spin' : 'mdi-file-excel-outline'"></i>
            <span>Export Excel ({{ register.total.value }})</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Metric cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="m in metrics" :key="m.label"
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
        <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0', m.bg]">
          <i :class="['mdi text-xl', m.icon]"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ m.value }}</p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">{{ m.label }}</p>
        </div>
      </div>
    </div>

    <!-- Table card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[500px]">
      <div v-if="register.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl">
        <div
          class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin">
        </div>
        <span
          class="mt-3 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading
          Register...</span>
      </div>

      <div
        class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center gap-3">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Payroll Register
          Prooflist
        </h5>
        <span
          class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
          {{ register.total.value }} rows
        </span>
      </div>

      <div class="grow flex flex-col">
        <!-- Data table -->
        <simplebar v-if="register.employees.value.length > 0" style="max-height: 620px;" class="grow">
          <payroll-register-table :employees="register.employees.value" :leave-types="register.leaveTypes.value"
            :special-item-types="register.specialItemTypes.value" />
        </simplebar>

        <!-- Empty state -->
        <div v-else-if="!register.isLoading.value"
          class="flex-1 flex flex-col items-center justify-center py-20 px-6 text-center">
          <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-900 flex items-center justify-center mb-4">
            <i
              :class="['mdi text-3xl text-slate-400 dark:text-slate-500', register.period.value.id ? 'mdi-file-search-outline' : 'mdi-calendar-clock']"></i>
          </div>
          <p class="text-sm font-black text-slate-700 dark:text-slate-300">
            {{ register.period.value.id ? 'No payroll records found' : 'No period selected' }}
          </p>
          <p class="text-xs font-semibold text-slate-450 mt-1 max-w-sm">
            {{ register.period.value.id
              ? 'This period has no processed payroll matching your filters.'
              : 'Select a payroll period above to load the register.' }}
          </p>
        </div>
      </div>

      <div v-if="register.total.value > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select v-model="register.perPage.value"
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 shadow-sm cursor-pointer">
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>
        <div class="flex-1 w-full sm:order-2 order-1">
          <center-pagination :data="register.paginationData.value" :current-page="register.currentPage.value"
            :total-pages="register.totalPages.value" :limit="3" :is-loading="register.isLoading.value"
            @page-changed="(page) => register.goToPage(page)" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { usePayrollRegister } from "./composables/usePayrollRegister";
import { formatCurrency } from "@/src/utils/currency";
import * as XLSX from "xlsx";

import HeaderBanner from "@/src/components/HeaderBanner.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import PayrollRegisterTable from "./components/PayrollRegisterTable.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import simplebar from "simplebar-vue";

const register = usePayrollRegister();
const toast = useToast();

const hasActiveFilters = computed(() =>
  register.searchQuery.value !== "" ||
  register.selectedDepartment.value !== "" ||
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

const onPeriodSelect = async (val) => {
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
  { label: "Headcount", value: register.totals.value.headcount, icon: "mdi-account-group text-blue-650 dark:text-blue-400", bg: "bg-blue-500/10 dark:bg-blue-500/20" },
  { label: "Total Gross", value: formatCurrency(register.totals.value.gross), icon: "mdi-trending-up text-emerald-600 dark:text-emerald-400", bg: "bg-emerald-500/10 dark:bg-emerald-500/20" },
  { label: "Total Deductions", value: formatCurrency(register.totals.value.deductions), icon: "mdi-trending-down text-rose-600 dark:text-rose-450", bg: "bg-rose-500/10 dark:bg-rose-500/20" },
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
      const row = {
        "Emp No": e.empid,
        "Employee Name": e.fullname,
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
    toast.add({ severity: "success", summary: "Export Successful", detail: "Payroll register downloaded.", life: 3000 });
  } catch (err) {
    console.error("Export register error", err);
    toast.add({ severity: "error", summary: "Export Failed", detail: "An error occurred during Excel generation.", life: 3000 });
  } finally {
    exporting.value = false;
  }
};
</script>

<style scoped></style>
