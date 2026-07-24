<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">
    <timesheet-processing-header />

    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 grow">
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input 
              v-model="processingStore.searchQuery.value" 
              type="search" 
              placeholder="Search employee name, ID..." 
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm search-input"
            />
          </div>

          <div class="w-full sm:w-48">
            <c-select 
              v-model="processingStore.selectedDepartment.value"
              :options="processingStore.uniqueDepartments.value"
              placeholder="All Departments"
              clearable
            />
          </div>

          <div class="w-full sm:w-40">
            <c-select 
              v-model="processingStore.selectedStatus.value"
              :options="['Pending', 'Processed', 'Locked']"
              placeholder="All Statuses"
              clearable
            />
          </div>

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

        <div class="flex flex-wrap items-center gap-2 shrink-0">
          <button 
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
            :disabled="unlockedCount === 0"
            @click="handleProcessAll"
            title="Recalculate timesheets for all unlocked employees in batches of 10"
          >
            <i class="mdi mdi-cog-double-play-outline text-base"></i>
            <span>Process All ({{ unlockedCount }})</span>
          </button>

          <button 
            type="button"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-blue-600 disabled:cursor-not-allowed cursor-pointer"
            :disabled="processingStore.selectedEmpIds.value.length === 0"
            @click="handleBulkProcess"
            title="Recalculate selected timesheets"
          >
            <i class="mdi mdi-cog-play text-base animate-pulse-short" v-if="processingStore.selectedEmpIds.value.length > 0"></i>
            <i class="mdi mdi-cog-sync-outline text-base" v-else></i>
            <span>Process Selected ({{ processingStore.selectedEmpIds.value.length }})</span>
          </button>

          <button 
            type="button"
            class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:hover:bg-slate-700 disabled:cursor-not-allowed cursor-pointer"
            :disabled="!canLockSelected"
            @click="handleBulkLock"
            title="Lock selected timesheets for payroll"
          >
            <i class="mdi mdi-lock text-base"></i>
            <span>Lock Selected</span>
          </button>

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

          <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1"></div>

          <button 
            type="button"
            class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-300 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
            @click="exportToExcel"
            title="Export filtered records to Excel"
            :disabled="processingStore.filteredEmployees.value.length === 0"
          >
            <i class="mdi mdi-export-variant text-base text-blue-600"></i>
            <span>Export</span>
          </button>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ processingStore.stats.value.total }}</p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Headcount</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-timer-sand text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ processingStore.stats.value.pending }}</p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Pending Run</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-check-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ processingStore.stats.value.processed }}</p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Calculated</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-violet-500/10 dark:bg-violet-500/20 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-lock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ processingStore.stats.value.locked }}</p>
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

      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Processing Queue
          </h5>
          <span class="bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ processingStore.filteredEmployees.value.length }} active rows
          </span>
        </div>

        <div class="flex w-full sm:w-auto justify-end ml-auto">
          <div class="flex justify-end">
            <period-component
              :change_period_flag="processingStore.period.value.check_period_flag" 
              :data="{
                period: processingStore.period.value,
                selectedCutoffPeriod: processingStore.selectedCutoffPeriod.value
              }" 
              @periodChanged="onPeriodChanged" 
            />
          </div>
        </div>
      </div>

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

      <div class="grow flex flex-col">
        <simplebar style="max-height: 600px; overflow-y: auto;" class="grow">
          <template v-if="processingStore.filteredEmployees.value.length > 0">
            <timesheet-processing-table 
              :employees="processingStore.paginatedEmployees.value"
              v-model:selectedEmpIds="processingStore.selectedEmpIds.value"
              :period="processingStore.period.value"
              @singleProcess="handleSingleProcess"
              @singleLock="handleSingleLock"
            />
          </template>
          <div v-else class="flex min-h-[320px] items-center justify-center p-8">
            <div class="max-w-sm rounded-3xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-8 text-center shadow-sm">
              <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-500/10 text-blue-600 dark:text-blue-400">
                <i class="mdi mdi-account-search-outline text-2xl"></i>
              </div>
              <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-700 dark:text-slate-200">No matching records</h3>
              <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Try resetting the filters or changing the selected period to see roster entries again.</p>
            </div>
          </div>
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

    <!-- 5. Processing Confirmation Modal -->
    <process-confirm-modal
      :show="processConfirm.show"
      :title="processConfirm.title"
      :message="processConfirm.message"
      :count="processConfirm.count"
      :confirm-label="processConfirm.confirmLabel"
      @confirm="onProcessConfirmed"
      @cancel="onProcessCancelled"
    />

    <!-- 6. Recalculation Progress Console Modal -->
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
import { computed, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { useTimesheetProcessing } from "../composables/useTimesheetProcessing";
import * as XLSX from "xlsx";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import TimesheetProcessingHeader from "../components/TimesheetProcessingHeader.vue";
import TimesheetProcessingTable from "../components/TimesheetProcessingTable.vue";
import ProcessingProgressModal from "../components/ProcessingProgressModal.vue";
import ProcessConfirmModal from "../components/ProcessConfirmModal.vue";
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

// Period change handler — PeriodComponent emits raw params (prev/next/period/reload/idperiod).
// fetchEmployeesList handles all param shapes and maps them to from/to for the backend.
const onPeriodChanged = async (params) => {
  await processingStore.fetchEmployeesList(params);
};

// Confirmation modal state. `pendingAction` holds the work to run once confirmed.
const processConfirm = ref({
  show: false,
  title: "",
  message: "",
  count: 0,
  confirmLabel: "Yes, Process"
});
let pendingAction = null;

const requestProcessConfirm = ({ title, message, count, confirmLabel, action }) => {
  processConfirm.value = {
    show: true,
    title,
    message,
    count,
    confirmLabel: confirmLabel || "Yes, Process"
  };
  pendingAction = action;
};

const onProcessConfirmed = async () => {
  processConfirm.value.show = false;
  const action = pendingAction;
  pendingAction = null;
  if (action) await action();
};

const onProcessCancelled = () => {
  processConfirm.value.show = false;
  pendingAction = null;
};

// Processing actions
const handleSingleProcess = (empid) => {
  requestProcessConfirm({
    title: "Process Timesheet",
    message: `This will recalculate and overwrite the timesheet totals for employee ${empid} for this period.`,
    count: 1,
    action: async () => {
      await processingStore.processSelectedTimesheets([empid]);
      toast.add({
        severity: 'success',
        summary: 'Timesheet Processed',
        detail: 'Recalculation successfully written.',
        life: 3000
      });
    }
  });
};

const handleProcessAll = () => {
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

  requestProcessConfirm({
    title: "Process All Timesheets",
    message: "This will recalculate and overwrite the totals for all unlocked employees in this period.",
    count: unlockedIds.length,
    confirmLabel: "Process All",
    action: async () => {
      await processingStore.processSelectedTimesheets(unlockedIds);
    }
  });
};

const handleBulkProcess = () => {
  const ids = [...processingStore.selectedEmpIds.value];

  if (ids.length === 0) {
    toast.add({
      severity: 'warn',
      summary: 'No Selection',
      detail: 'Select at least one employee to process.',
      life: 3000
    });
    return;
  }

  requestProcessConfirm({
    title: "Process Selected Timesheets",
    message: "This will recalculate and overwrite the totals for the selected employees for this period.",
    count: ids.length,
    action: async () => {
      await processingStore.processSelectedTimesheets(ids);
      toast.add({
        severity: 'success',
        summary: 'Batch Recalculation Complete',
        detail: `Successfully processed ${ids.length} timesheets.`,
        life: 3000
      });
    }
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
      // 46 breakdown columns (Holiday/OT/Adj/NP/NPOT)
      ...Array(46).fill({ wch: 15 }),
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