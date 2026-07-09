<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header & Breadcrumbs Banner -->
    <timesheet-summary-header />

    <!-- 2. Filters & Bulk Export Toolbar -->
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
              placeholder="Search employee name, ID..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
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
            class="px-4 py-2 bg-gradient-to-r from-teal-650 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="summaryStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-export-variant text-base"></i>
            <span>Export Summary ({{ summaryStore.filteredEmployees.value.length }} rows)</span>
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
            {{ summaryStore.stats.value.totalHeadcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Processed Headcount</p>
        </div>
      </div>

      <!-- Total Worked Hours -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ summaryStore.stats.value.workedHrs }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Worked Hours</p>
        </div>
      </div>

      <!-- Total OT Hours -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-fast text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ summaryStore.stats.value.otHrs }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Overtime Hours</p>
        </div>
      </div>

      <!-- Total Absents -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ summaryStore.stats.value.absents }} <span class="text-xs text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Absents</p>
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
          <div class="w-10 h-10 rounded-full border-4 border-teal-500/20 border-t-teal-500 border-r-teal-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Summaries...</span>
        </div>
      </div>

      <!-- Cutoff Period selector row -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Processed Summary Entries
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ summaryStore.filteredEmployees.value.length }} rows
          </span>
        </div>

        <!-- Period selector component -->
        <div class="flex justify-center w-full sm:w-auto">
          <period-component
            :change_period_flag="summaryStore.period.value.check_period_flag" 
            :data="{
              period: summaryStore.period.value,
              selectedCutoffPeriod: summaryStore.selectedCutoffPeriod.value
            }" 
            @periodChanged="onPeriodChanged" 
          />
        </div>

        <div class="hidden sm:block w-32"></div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 580px; overflow-y: auto;" class="grow">
          <timesheet-summary-table 
            :employees="summaryStore.paginatedEmployees.value"
            :period="summaryStore.period.value"
            :leave-types="summaryStore.leaveTypes.value"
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
            class="px-2.5 py-1 text-xs border border-slate-205 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-teal-500 transition-colors shadow-sm cursor-pointer"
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
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetSummary } from "./script/useTimesheetSummary";
import * as XLSX from "xlsx";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TimesheetSummaryHeader from "./components/TimesheetSummaryHeader.vue";
import TimesheetSummaryTable from "./components/TimesheetSummaryTable.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const summaryStore = useTimesheetSummary();
const toast = useToast();

const hasActiveFilters = computed(() => {
  return summaryStore.searchQuery.value !== "" ||
         summaryStore.selectedDepartment.value !== "" ||
         summaryStore.selectedEmployeeType.value !== "";
});

// Period changed trigger
const onPeriodChanged = async (params) => {
  summaryStore.isLoading.value = true;
  if (params && params.period_start) {
    summaryStore.period.value.period_start = params.period_start;
    summaryStore.period.value.period_end = params.period_end;
  }
  await summaryStore.fetchSummaries();
  summaryStore.isLoading.value = false;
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
      "Regular Hours": emp.reg_hrs,
      "Worked Hours": emp.worked_hrs,
      "Overtime Hours": emp.ot_hrs,
      "Late Hours": emp.late_hrs,
      "Undertime Hours": emp.ut_hrs,
      "Leaves (Days)": emp.leaves,
      "Absent (Days)": emp.absents,
      "Special Holiday (h_sh)": emp.h_sh,
      "Special Holiday Rest Day (h_shrd)": emp.h_shrd,
      "Regular Holiday (h_lh)": emp.h_lh,
      "Regular Holiday Rest Day (h_lhrd)": emp.h_lhrd,
      "Double Holiday (h_lsh)": emp.h_lsh,
      "Double Holiday Rest Day (h_lshrd)": emp.h_lshrd,
      "Regular OT (ot_reg)": emp.ot_reg,
      "Rest Day OT (ot_rd)": emp.ot_rd,
      "Special Holiday OT (ot_sh)": emp.ot_sh,
      "Special Holiday Rest Day OT (ot_shrd)": emp.ot_shrd,
      "Regular Holiday OT (ot_lh)": emp.ot_lh,
      "Regular Holiday Rest Day OT (ot_lhrd)": emp.ot_lhrd,
      "Double Holiday OT (ot_lsh)": emp.ot_lsh,
      "Double Holiday Rest Day OT (ot_lshrd)": emp.ot_lshrd,
      "Adj AA Regular (adj_aa_reg)": emp.adj_aa_reg,
      "Adj AA Rest Day (adj_aa_rd)": emp.adj_aa_rd,
      "Adj AA Special Holiday (adj_aa_sh)": emp.adj_aa_sh,
      "Adj AA Special Holiday Rest Day (adj_aa_shrd)": emp.adj_aa_shrd,
      "Adj AA Legal Holiday (adj_aa_lh)": emp.adj_aa_lh,
      "Adj AA Legal Holiday Rest Day (adj_aa_lhrd)": emp.adj_aa_lhrd,
      "Adj AA Double Holiday (adj_aa_lsh)": emp.adj_aa_lsh,
      "Adj AA Double Holiday Rest Day (adj_aa_lshrd)": emp.adj_aa_lshrd,
      "Adj OT Regular (adj_ot_reg)": emp.adj_ot_reg,
      "Adj OT Rest Day (adj_ot_rd)": emp.adj_ot_rd,
      "Adj OT Special Holiday (adj_ot_sh)": emp.adj_ot_sh,
      "Adj OT Special Holiday Rest Day (adj_ot_shrd)": emp.adj_ot_shrd,
      "Adj OT Legal Holiday (adj_ot_lh)": emp.adj_ot_lh,
      "Adj OT Legal Holiday Rest Day (adj_ot_lhrd)": emp.adj_ot_lhrd,
      "Adj OT Double Holiday (adj_ot_lsh)": emp.adj_ot_lsh,
      "Adj OT Double Holiday Rest Day (adj_ot_lshrd)": emp.adj_ot_lshrd,
      "Adj NP Regular (adj_np_reg)": emp.adj_np_reg,
      "Adj NP Rest Day (adj_np_rd)": emp.adj_np_rd,
      "Adj NP Special Holiday (adj_np_sh)": emp.adj_np_sh,
      "Adj NP Special Holiday Rest Day (adj_np_shrd)": emp.adj_np_shrd,
      "Adj NP Legal Holiday (adj_np_lh)": emp.adj_np_lh,
      "Adj NP Legal Holiday Rest Day (adj_np_lhrd)": emp.adj_np_lhrd,
      "Adj NP Double Holiday (adj_np_lsh)": emp.adj_np_lsh,
      "Adj NP Double Holiday Rest Day (adj_np_lshrd)": emp.adj_np_lshrd,
      "Adj NPOT Regular (adj_npot_reg)": emp.adj_npot_reg,
      "Adj NPOT Rest Day (adj_npot_rd)": emp.adj_npot_rd,
      "Adj NPOT Special Holiday (adj_npot_sh)": emp.adj_npot_sh,
      "Adj NPOT Special Holiday Rest Day (adj_npot_shrd)": emp.adj_npot_shrd,
      "Adj NPOT Legal Holiday (adj_npot_lh)": emp.adj_npot_lh,
      "Adj NPOT Legal Holiday Rest Day (adj_npot_lhrd)": emp.adj_npot_lhrd,
      "Adj NPOT Double Holiday (adj_npot_lsh)": emp.adj_npot_lsh,
      "Adj NPOT Double Holiday Rest Day (adj_npot_lshrd)": emp.adj_npot_lshrd,
      "Regular Night Premium (np_npreg)": emp.np_npreg,
      "Rest Day Night Premium (np_rd)": emp.np_rd,
      "Special Holiday Night Premium (np_sh)": emp.np_sh,
      "Special Holiday Rest Day Night Premium (np_shrd)": emp.np_shrd,
      "Regular Holiday Night Premium (np_lh)": emp.np_lh,
      "Regular Holiday Rest Day Night Premium (np_lhrd)": emp.np_lhrd,
      "Double Holiday Night Premium (np_lsh)": emp.np_lsh,
      "Double Holiday Rest Day Night Premium (np_lshrd)": emp.np_lshrd,
      "Regular NPOT (npot_npot)": emp.npot_npot,
      "Rest Day NPOT (npot_rd)": emp.npot_rd,
      "Special Holiday NPOT (npot_sh)": emp.npot_sh,
      "Special Holiday Rest Day NPOT (npot_shrd)": emp.npot_shrd,
      "Regular Holiday NPOT (npot_lh)": emp.npot_lh,
      "Regular Holiday Rest Day NPOT (npot_lhrd)": emp.npot_lhrd,
      "Double Holiday NPOT (npot_lsh)": emp.npot_lsh,
      "Double Holiday Rest Day NPOT (npot_lshrd)": emp.npot_lshrd,
      "Status": emp.processing_status,
      "Last Processed": emp.last_processed || "N/A"
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Timesheet Summary");
    
    // Set columns width
    const max_width = formattedData.reduce((w, r) => Math.max(w, r["Employee Name"].length), 15);
    worksheet["!cols"] = [
      { wch: 12 }, // ID
      { wch: max_width }, // Name
      { wch: 22 }, // Position
      { wch: 15 }, // Dept
      { wch: 15 }, // Employment Type
      { wch: 12 }, // Reg
      { wch: 12 }, // Worked
      { wch: 12 }, // OT
      { wch: 10 }, // Late
      { wch: 10 }, // UT
      { wch: 12 }, // Leaves
      { wch: 12 }, // Absent
      // 46 breakdown columns (Holiday/OT/Adj/NP/NPOT)
      ...Array(46).fill({ wch: 15 }),
      { wch: 15 }, // Status
      { wch: 20 }  // Timestamp
    ];

    const periodStr = `${summaryStore.period.value.period_start}_to_${summaryStore.period.value.period_end}`;
    XLSX.writeFile(workbook, `Timesheet_Summary_Report_${periodStr}.xlsx`);
    
    toast.add({ 
      severity: 'success', 
      summary: 'Export Successful', 
      detail: 'Timesheet summary report downloaded.', 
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