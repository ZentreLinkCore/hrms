<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- 1. Header & Breadcrumbs Banner -->
    <timesheet-summary-header />

    <!-- 2. Filters & Export Toolbar Card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4"
    >
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters list -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input - Flexible Fit -->
          <div class="relative flex-1 min-w-[220px]">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="summaryStore.searchQuery.value"
              type="text"
              placeholder="Search employee name, ID..."
              class="w-full pl-9 pr-8 h-10 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
            />
            <button
              v-if="summaryStore.searchQuery.value"
              @click="summaryStore.searchQuery.value = ''"
              class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            >
              <i class="mdi mdi-close-circle text-xs"></i>
            </button>
          </div>

          <!-- Period selector filter -->
          <div class="w-full sm:w-56">
            <c-select
              v-model="selectedPeriodId"
              :options="periodsOptions"
              placeholder="-- Select Period --"
              :disabled="periodsOptions.length === 0"
              :searchable="false"
              @change="onPeriodSelect"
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

          <!-- Pay Group select filter -->
          <div class="w-full sm:w-44">
            <c-select
              v-model="summaryStore.selectedPayGroup.value"
              :options="summaryStore.uniquePayGroups.value"
              placeholder="All Pay Groups"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="h-10 px-3.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 inline-flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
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
            class="h-10 px-4 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            @click="isExportModalOpen = true"
            title="Export Prooflist"
            :disabled="summaryStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-download text-base"></i>
            <span>Export Prooflist</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Active Headcount -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
      >
        <div
          class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 text-xl"
        >
          <i class="mdi mdi-account-group"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ summaryStore.stats.value.totalHeadcount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">
            Processed Headcount
          </p>
        </div>
      </div>

      <!-- Total Worked Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
      >
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 text-xl"
        >
          <i class="mdi mdi-clock-outline"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ summaryStore.stats.value.workedHrs }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">
            Total Worked Hours
          </p>
        </div>
      </div>

      <!-- Total OT Hours -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
      >
        <div
          class="w-10 h-10 rounded-xl bg-purple-500/10 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0 text-xl"
        >
          <i class="mdi mdi-clock-fast"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ summaryStore.stats.value.otHrs }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">
            Total Overtime Hours
          </p>
        </div>
      </div>

      <!-- Total Absents -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
      >
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 text-xl"
        >
          <i class="mdi mdi-alert-circle-outline"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ summaryStore.stats.value.absents }} <span class="text-xs text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Absents</p>
        </div>
      </div>
    </div>

    <!-- 4. Roster Summary Table Card -->
    <div
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]"
    >
      <!-- Loading Glass Overlay -->
      <div
        v-if="summaryStore.isLoading.value"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div
            class="w-10 h-10 rounded-full border-4 border-teal-500/20 border-t-teal-500 border-r-teal-500 animate-spin"
          ></div>
          <span
            class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse"
          >Loading Summaries...</span>
        </div>
      </div>

      <!-- Table Header Bar -->
      <div
        class="p-4 md:p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div class="flex items-center gap-2.5">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
            <i class="mdi mdi-table text-teal-600 dark:text-teal-400 text-sm"></i>
            Processed Timesheet Entries
          </h5>
          <span
            class="bg-teal-500/10 dark:bg-teal-500/20 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/40 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono"
          >
            {{ summaryStore.filteredEmployees.value.length }} records
          </span>
        </div>

        <div class="flex items-center gap-3 text-xs text-slate-400">
          <span class="inline-flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Processed
          </span>
          <span class="inline-flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-purple-500"></span> Locked
          </span>
        </div>
      </div>

      <!-- Main report table -->
      <div class="grow flex flex-col relative">
        <timesheet-summary-table
          :employees="summaryStore.paginatedEmployees.value"
          :period="summaryStore.period.value"
          :leave-types="summaryStore.leaveTypes.value"
          @view-breakdown="openBreakdownModal"
        />
      </div>

      <!-- Pagination Footer -->
      <div
        v-if="summaryStore.filteredEmployees.value.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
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
            @page-changed="(page) => (summaryStore.currentPage.value = page)"
          />
        </div>
      </div>
    </div>

    <!-- 5. Timesheet Breakdown Modal -->
    <timesheet-summary-breakdown-modal
      :show="isBreakdownOpen"
      :employee="selectedEmployee"
      :period="summaryStore.period.value"
      @close="closeBreakdownModal"
    />

    <!-- 6. Export Prooflist Modal -->
    <timesheet-summary-export-modal
      :show="isExportModalOpen"
      :period-label="periodLabel"
      @close="isExportModalOpen = false"
      @export="handleExport"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetSummary } from "./composables/useTimesheetSummary";
import * as XLSX from "xlsx";

import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TimesheetSummaryHeader from "./components/TimesheetSummaryHeader.vue";
import TimesheetSummaryTable from "./components/TimesheetSummaryTable.vue";
import TimesheetSummaryBreakdownModal from "./components/TimesheetSummaryBreakdownModal.vue";
import TimesheetSummaryExportModal from "./components/TimesheetSummaryExportModal.vue";

// Init Composable and Toast
const summaryStore = useTimesheetSummary();
const toast = useToast();

// Breakdown Modal State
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

// Export Modal State
const isExportModalOpen = ref(false);

const periodLabel = computed(() => {
  if (summaryStore.period.value.period_start && summaryStore.period.value.period_end) {
    return `${summaryStore.period.value.period_start} to ${summaryStore.period.value.period_end}`;
  }
  return "Selected Cutoff";
});

const handleExport = (format: 'excel' | 'pdf') => {
  if (format === 'excel') {
    exportToExcel();
  } else if (format === 'pdf') {
    window.print();
    toast.add({
      severity: "info",
      summary: "Print Document",
      detail: "Prepared PDF print document view.",
      life: 3000
    });
  }
};

const hasActiveFilters = computed(() => {
  return (
    summaryStore.searchQuery.value !== "" ||
    summaryStore.selectedDepartment.value !== "" ||
    summaryStore.selectedEmployeeType.value !== "" ||
    summaryStore.selectedPayGroup.value !== ""
  );
});

// Period dropdown state synced with summaryStore.period
const selectedPeriodId = computed({
  get: () => summaryStore.period.value.id || null,
  set: (val) => onPeriodSelect(val)
});

const periodsOptions = computed(() =>
  summaryStore.periodsList.value.map((p) => ({
    value: p.id,
    label: `${p.period_start} to ${p.period_end}`
  }))
);

// Load report summary when a period is picked from the dropdown
const onPeriodSelect = async (val: any) => {
  const periodId = val && typeof val === "object" ? val.value : val;
  const selected = summaryStore.periodsList.value.find((p) => String(p.id) === String(periodId));
  if (!selected) return;
  summaryStore.period.value.id = selected.id;
  summaryStore.period.value.period_start = selected.period_start;
  summaryStore.period.value.period_end = selected.period_end;
  summaryStore.currentPage.value = 1;
  await summaryStore.fetchSummaries({
    idperiod: selected.id,
    from: selected.period_start,
    to: selected.period_end
  });
};

// Excel Exporting
const exportToExcel = () => {
  try {
    const list = summaryStore.filteredEmployees.value;
    const formattedData = list.map((emp) => ({
      "Employee ID": emp.empid,
      "Employee Name": emp.fullname,
      Position: emp.position,
      Department: emp.unit,
      "Employment Type": emp.employee_type,
      "Pay Group": emp.paygroup || "General",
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
      Status: emp.processing_status,
      "Last Processed": emp.last_processed || "N/A"
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Timesheet Summary");

    const max_width = formattedData.reduce(
      (w, r) => Math.max(w, r["Employee Name"] ? r["Employee Name"].length : 15),
      15
    );
    worksheet["!cols"] = [
      { wch: 12 },
      { wch: max_width },
      { wch: 22 },
      { wch: 15 },
      { wch: 15 },
      { wch: 12 },
      { wch: 12 },
      { wch: 12 },
      { wch: 10 },
      { wch: 10 },
      { wch: 12 },
      { wch: 12 },
      ...Array(16).fill({ wch: 15 }),
      { wch: 15 },
      { wch: 20 }
    ];

    const periodStr = `${summaryStore.period.value.period_start || "current"}_to_${summaryStore.period.value.period_end || "period"}`;
    XLSX.writeFile(workbook, `Timesheet_Summary_${periodStr}.xlsx`);

    toast.add({
      severity: "success",
      summary: "Export Successful",
      detail: "Timesheet summary report downloaded.",
      life: 3000
    });
  } catch (err) {
    console.error("Export summary report error", err);
    toast.add({
      severity: "error",
      summary: "Export Failed",
      detail: "An error occurred during Excel generation.",
      life: 3000
    });
  }
};
</script>

<style scoped></style>