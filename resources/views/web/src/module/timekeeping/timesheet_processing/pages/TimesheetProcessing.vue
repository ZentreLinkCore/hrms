<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header Breadcrumbs and Banner -->
    <timesheet-processing-header />

    <!-- 2. Integrated Control Toolbar (Search, Dropdown Filters, Bulk & Export Actions) -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and Basic Filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="processingStore.searchQuery.value" 
              type="text" 
              placeholder="Search employee name, ID..." 
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Department select filter -->
          <div class="w-full sm:w-48">
            <c-select 
              v-model="processingStore.selectedDepartment.value"
              :options="processingStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Status select filter -->
          <div class="w-full sm:w-40">
            <c-select 
              v-model="processingStore.selectedStatus.value"
              :options="['Pending', 'Processed', 'Locked']"
              placeholder="All Statuses"
              clearable
            />
          </div>

          <!-- Reset Filter Button (Only shows if active filters exist) -->
          <button 
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="processingStore.resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Bulk Operations and Exporter Controls -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <!-- Process All Button -->
          <button 
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="unlockedCount === 0"
            @click="handleProcessAll"
            title="Recalculate timesheets for all unlocked employees in batches of 10"
          >
            <i class="mdi mdi-cog-double-play-outline text-base"></i>
            <span>Process All ({{ unlockedCount }})</span>
          </button>

          <!-- Bulk Process Button -->
          <button 
            type="button"
            class="px-4 py-2 bg-teal-650 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-teal-650 disabled:cursor-not-allowed cursor-pointer"
            :disabled="processingStore.selectedEmpIds.value.length === 0"
            @click="handleBulkProcess"
            title="Recalculate selected timesheets"
          >
            <i class="mdi mdi-cog-play text-base animate-pulse-short" v-if="processingStore.selectedEmpIds.value.length > 0"></i>
            <i class="mdi mdi-cog-sync-outline text-base" v-else></i>
            <span>Process Selected ({{ processingStore.selectedEmpIds.value.length }})</span>
          </button>

          <!-- Bulk Lock Button -->
          <button 
            type="button"
            class="px-4 py-2 bg-blue-650 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-blue-650 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!canLockSelected"
            @click="handleBulkLock"
            title="Lock selected timesheets for payroll"
          >
            <i class="mdi mdi-lock text-base"></i>
            <span>Lock Selected</span>
          </button>

          <!-- Bulk Unlock Button -->
          <button 
            type="button"
            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-rose-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!canUnlockSelected"
            @click="handleBulkUnlock"
            title="Unlock selected locked timesheets"
          >
            <i class="mdi mdi-lock-open-variant text-base"></i>
            <span>Unlock Selected</span>
          </button>

          <!-- Divider -->
          <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1"></div>

          <!-- Export Excel Button -->
          <button 
            type="button"
            class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-300 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="processingStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-export-variant text-base text-teal-600"></i>
            <span>Export</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 3. Metrics Summary Dashboard (Dynamic counters for processed/pending statuses) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Employees -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ processingStore.stats.value.total }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Headcount</p>
        </div>
      </div>

      <!-- Pending Calculation -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-timer-sand text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ processingStore.stats.value.pending }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Pending Run</p>
        </div>
      </div>

      <!-- Processed/Completed -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-check-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ processingStore.stats.value.processed }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Calculated</p>
        </div>
      </div>

      <!-- Locked -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-purple-500/10 dark:bg-purple-500/20 text-purple-650 dark:text-purple-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-lock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ processingStore.stats.value.locked }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Locked Period</p>
        </div>
      </div>
    </div>

    <!-- 4. Main Table Sheet (Employees list) -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div 
        v-if="processingStore.isLoading.value" 
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-teal-500/20 border-t-teal-500 border-r-teal-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Fetching Statuses...</span>
        </div>
      </div>

      <!-- Table Period Selector Header row -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Calculation Roster
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ processingStore.filteredEmployees.value.length }} active rows
          </span>
        </div>

        <!-- Center: Period selector component -->
        <div class="flex justify-center w-full sm:w-auto">
          <period-component
            :change_period_flag="processingStore.period.value.check_period_flag" 
            :data="{
              period: processingStore.period.value,
              selectedCutoffPeriod: processingStore.selectedCutoffPeriod.value
            }" 
            @periodChanged="onPeriodChanged" 
          />
        </div>

        <!-- Right Side filler for alignment -->
        <div class="hidden sm:block w-32"></div>
      </div>

      <!-- Integrated Period Locking Banners inside Card -->
      <div v-if="processingStore.isPeriodLocked.value" class="px-5 py-3.5 bg-rose-500/5 dark:bg-rose-950/10 border-b border-rose-100 dark:border-rose-800/40 text-rose-700 dark:text-rose-455 text-xs font-semibold flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-lock text-base"></i>
          <span>Roster calculations are locked for this period. Go to Timesheet Closing to unlock.</span>
        </div>
        <router-link 
          :to="{ path: '/timekeeping/timesheet-closing', query: { from: processingStore.period.value.period_start, to: processingStore.period.value.period_end } }"
          class="px-2.5 py-1.5 border border-rose-300 dark:border-rose-800/50 hover:bg-rose-50 dark:hover:bg-rose-900/30 text-rose-700 dark:text-rose-350 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors cursor-pointer shrink-0"
        >
          Manage Lock
        </router-link>
      </div>

      <div v-else-if="processingStore.stats.value.pending === 0 && processingStore.filteredEmployees.value.length > 0" class="px-5 py-3.5 bg-emerald-500/5 dark:bg-emerald-950/10 border-b border-emerald-100 dark:border-emerald-800/40 text-emerald-705 dark:text-emerald-400 text-xs font-semibold flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-checkbox-marked-circle-outline text-base animate-pulse"></i>
          <span>All employee timesheets processed! Ready to lock this period roster.</span>
        </div>
        <router-link 
          :to="{ path: '/timekeeping/timesheet-closing', query: { from: processingStore.period.value.period_start, to: processingStore.period.value.period_end } }"
          class="px-2.5 py-1.5 border border-emerald-300 dark:border-emerald-800/50 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 text-emerald-700 dark:text-emerald-350 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors cursor-pointer shrink-0"
        >
          Close Period
        </router-link>
      </div>

      <!-- Main Status Roster Table -->
      <div class="grow flex flex-col">
        <simplebar style="max-height: 600px; overflow-y: auto;" class="grow">
          <timesheet-processing-table 
            :employees="processingStore.paginatedEmployees.value"
            v-model:selectedEmpIds="processingStore.selectedEmpIds.value"
            :period="processingStore.period.value"
            @singleProcess="handleSingleProcess"
            @singleLock="handleSingleLock"
          />
        </simplebar>
      </div>

      <!-- Pagination Footer -->
      <div v-if="processingStore.filteredEmployees.value.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Left Side: Rows selector -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select 
            v-model="processingStore.perPage.value" 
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
            :data="processingStore.paginationData.value"
            :current-page="processingStore.currentPage.value"
            :total-pages="processingStore.totalPages.value"
            :limit="3"
            :is-loading="processingStore.isLoading.value"
            @page-changed="(page) => processingStore.currentPage.value = page"
          />
        </div>
      </div>
    </div>

    <!-- 5. Recalculation Progress Console Modal -->
    <processing-progress-modal 
      :is-active="processingStore.isProcessingActive.value"
      :progress="processingStore.processingProgress.value"
      :logs="processingStore.processingLogs.value"
      :success="processingStore.processingSuccess.value"
      @close="processingStore.isProcessingActive.value = false"
    />
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetProcessing } from "../script/useTimesheetProcessing";
import * as XLSX from "xlsx";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TimesheetProcessingHeader from "../components/TimesheetProcessingHeader.vue";
import TimesheetProcessingTable from "../components/TimesheetProcessingTable.vue";
import ProcessingProgressModal from "../components/ProcessingProgressModal.vue";
import simplebar from "simplebar-vue";

// Init Composable and Toast
const processingStore = useTimesheetProcessing();
const toast = useToast();

// Computed states
const hasActiveFilters = computed(() => {
  return processingStore.searchQuery.value !== "" ||
         processingStore.selectedDepartment.value !== "" ||
         processingStore.selectedStatus.value !== "";
});

const unlockedCount = computed(() => {
  return processingStore.employees.value.filter(e => e.processing_status !== "Locked").length;
});

// Selection validations for locking
const canLockSelected = computed(() => {
  const ids = processingStore.selectedEmpIds.value;
  if (ids.length === 0) return false;
  // Can only lock employees that are NOT already locked and are processed (not pending)
  return ids.every(id => {
    const emp = processingStore.employees.value.find(e => e.empid === id);
    return emp && emp.processing_status === "Processed";
  });
});

const canUnlockSelected = computed(() => {
  const ids = processingStore.selectedEmpIds.value;
  // Since checkbox inputs are disabled for locked items in table, we need to allow locking/unlocking.
  // To lock/unlock in bulk, we evaluate the selected IDs:
  if (ids.length === 0) return false;
  return ids.every(id => {
    const emp = processingStore.employees.value.find(e => e.empid === id);
    return emp && emp.processing_status === "Locked";
  });
});

// Period change handler
const onPeriodChanged = async (params) => {
  processingStore.isLoading.value = true;
  if (params && params.period_start) {
    processingStore.period.value.period_start = params.period_start;
    processingStore.period.value.period_end = params.period_end;
  }
  await processingStore.fetchEmployeesList();
  processingStore.isLoading.value = false;
};

// Processing actions
const handleSingleProcess = async (empid) => {
  await processingStore.processSelectedTimesheets([empid]);
  toast.add({ 
    severity: 'success', 
    summary: 'Timesheet Processed', 
    detail: 'Recalculation successfully written.', 
    life: 3000 
  });
};

const handleProcessAll = async () => {
  const unlockedIds = processingStore.employees.value
    .filter(e => e.processing_status !== "Locked")
    .map(e => e.empid);
  
  if (unlockedIds.length === 0) {
    toast.add({ 
      severity: 'warn', 
      summary: 'Nothing to Process', 
      detail: 'All employees in this period are locked.', 
      life: 3000 
    });
    return;
  }

  await processingStore.processSelectedTimesheets(unlockedIds);
};

const handleBulkProcess = async () => {
  const ids = [...processingStore.selectedEmpIds.value];
  await processingStore.processSelectedTimesheets(ids);
  toast.add({ 
    severity: 'success', 
    summary: 'Batch Recalculation Complete', 
    detail: `Successfully processed ${ids.length} timesheets.`, 
    life: 3000 
  });
};

// Lock/Unlock triggers
const handleSingleLock = async ({ empid, lock }) => {
  await processingStore.toggleLockStatus([empid], lock);
  toast.add({ 
    severity: 'success', 
    summary: lock ? 'Period Locked' : 'Period Unlocked', 
    detail: lock ? 'Timesheet is locked from recalculation.' : 'Timesheet is open for modification.', 
    life: 3000 
  });
};

const handleBulkLock = async () => {
  const ids = [...processingStore.selectedEmpIds.value];
  await processingStore.toggleLockStatus(ids, true);
  toast.add({ 
    severity: 'success', 
    summary: 'Batch Locked', 
    detail: `Successfully locked ${ids.length} timesheets.`, 
    life: 3000 
  });
};

const handleBulkUnlock = async () => {
  const ids = [...processingStore.selectedEmpIds.value];
  await processingStore.toggleLockStatus(ids, false);
  toast.add({ 
    severity: 'success', 
    summary: 'Batch Unlocked', 
    detail: `Successfully unlocked ${ids.length} timesheets.`, 
    life: 3000 
  });
};

// Excel sheet exporting
const exportToExcel = () => {
  try {
    const list = processingStore.filteredEmployees.value;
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
      "Processing Status": emp.processing_status,
      "Last Processed": emp.last_processed || "N/A"
    }));

    const worksheet = XLSX.utils.json_to_sheet(formattedData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Roster Status");
    
    // Set column widths for neat output
    const max_width = formattedData.reduce((w, r) => Math.max(w, r["Employee Name"].length), 15);
    worksheet["!cols"] = [
      { wch: 12 }, // ID
      { wch: max_width }, // Name
      { wch: 22 }, // Position
      { wch: 15 }, // Dept
      { wch: 15 }, // Employment Type
      { wch: 12 }, // Reg Hrs
      { wch: 12 }, // Worked
      { wch: 12 }, // OT
      { wch: 10 }, // Late
      { wch: 10 }, // UT
      { wch: 12 }, // Leaves
      { wch: 12 }, // Absent
      // 30 breakdown columns
      ...Array(30).fill({ wch: 15 }),
      { wch: 15 }, // Status
      { wch: 20 }  // Last Processed
    ];

    const periodStr = `${processingStore.period.value.period_start}_to_${processingStore.period.value.period_end}`;
    XLSX.writeFile(workbook, `Timesheet_Processing_Status_${periodStr}.xlsx`);
    
    toast.add({ 
      severity: 'success', 
      summary: 'Export Complete', 
      detail: 'Roster status sheet downloaded.', 
      life: 3000 
    });
  } catch (err) {
    console.error("Exporting sheet error", err);
    toast.add({ 
      severity: 'error', 
      summary: 'Export Failed', 
      detail: 'An error occurred generating Excel file.', 
      life: 3000 
    });
  }
};
</script>

<style scoped>
@keyframes pulse-short {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.65;
  }
}
.animate-pulse-short {
  animation: pulse-short 2s infinite ease-in-out;
}
</style>