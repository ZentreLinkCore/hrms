<template>
  <div class="space-y-6">
    <!-- DTR Selectors & Filters Card -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm no-print">
      <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
        <!-- Filters Area -->
        <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto lg:flex-1">
          <!-- Employee Selector (c-select) -->
          <div class="flex flex-col w-full sm:w-64">
            <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Select Employee</label>
            <c-select 
              v-model="store.selectedEmpId.value"
              :options="store.employeeOptions.value"
              placeholder="Search Employee..."
              searchable
            />
          </div>

          <!-- Cutoff Period Component -->
          <div class="flex flex-col w-full sm:w-auto">
            <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider mb-1">Cutoff Period</label>
            <PeriodComponent 
              :change_period_flag="true"
              :reload="true"
              :data="{
                period: { id: 1, check_period_flag: 1 },
                selectedCutoffPeriod: store.selectedCutoffPeriod.value
              }"
              @periodChanged="store.handlePeriodChanged"
            />
          </div>
        </div>

        <!-- Export & Print Actions -->
        <div class="flex items-center gap-3 w-full lg:w-auto justify-end pt-2 lg:pt-0">
          <button 
            type="button"
            class="flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-200 text-xs font-black uppercase shadow-xs hover:shadow-sm transition-all active:scale-[0.98] cursor-pointer"
            @click="exportCsv"
          >
            <i class="mdi mdi-export-variant text-base"></i>
            <span>Export CSV</span>
          </button>
          
          <button 
            type="button"
            class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase shadow-xs hover:shadow-sm transition-all active:scale-[0.98] cursor-pointer"
            @click="printDtr"
          >
            <i class="mdi mdi-printer text-base"></i>
            <span>Print DTR</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Empty/No Data state -->
    <div v-if="!store.selectedEmpId.value || store.dtrLogs.value.length === 0">
      <EmptyState 
        title="No DTR Logs Loadable"
        description="Select an employee and valid date range to load their Daily Time Record."
        icon="mdi mdi-calendar-blank-outline"
      />
    </div>

    <!-- Printable Wrapper -->
    <div v-else id="printable-dtr" class="space-y-6">
      <!-- Print-only Title Header -->
      <div class="hidden print-header flex-col border-b border-slate-300 pb-4 mb-4 text-center">
        <h1 class="text-lg font-black tracking-tight text-slate-900 uppercase">Daily Time Record (DTR)</h1>
        <p class="text-xs text-slate-500 font-bold mt-1">Period: {{ store.dtrStartDate.value }} to {{ store.dtrEndDate.value }}</p>
      </div>

      <!-- Employee DTR Summary Card Deck -->
      <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Present Days -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Days Present</p>
          <p class="text-xl font-black text-slate-900 dark:text-white mt-1">
            {{ store.dtrSummary.value.presentDays }} <span class="text-xs font-normal text-slate-400">days</span>
          </p>
        </div>

        <!-- Total Work Hours -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Worked Hours</p>
          <p class="text-xl font-black text-slate-900 dark:text-white mt-1">
            {{ store.dtrSummary.value.totalHours }} <span class="text-xs font-normal text-slate-400">hrs</span>
          </p>
        </div>

        <!-- Overtime Hours -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Overtime Approved</p>
          <p class="text-xl font-black text-blue-600 dark:text-blue-400 mt-1">
            {{ store.dtrSummary.value.totalOt }} <span class="text-xs font-normal text-slate-500 dark:text-slate-400">hrs</span>
          </p>
        </div>

        <!-- Late Tardy Minutes -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Late (Tardiness)</p>
          <p class="text-xl font-black text-slate-900 dark:text-white mt-1" :class="store.dtrSummary.value.totalLate > 0 ? 'text-amber-600' : ''">
            {{ store.dtrSummary.value.totalLate }} <span class="text-xs font-normal text-slate-400">min</span>
          </p>
        </div>

        <!-- Undertime Minutes -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
          <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Undertime Logs</p>
          <p class="text-xl font-black text-slate-900 dark:text-white mt-1" :class="store.dtrSummary.value.totalUt > 0 ? 'text-rose-600' : ''">
            {{ store.dtrSummary.value.totalUt }} <span class="text-xs font-normal text-slate-400">min</span>
          </p>
        </div>
      </div>

      <!-- Selected Employee Badge Details -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 px-4 py-3.5 bg-slate-50/50 dark:bg-slate-800/40 border border-slate-200/60 dark:border-slate-700 rounded-2xl">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 font-black flex items-center justify-center overflow-hidden shadow-xs shrink-0 border border-blue-500/20">
            <img 
              v-if="hasCustomProfile(getSelectedEmployeeObj()?.profile)" 
              class="w-full h-full object-cover" 
              :src="getProfileImage(getSelectedEmployeeObj()?.profile)" 
              :alt="getEmployeeName(store.selectedEmpId.value)" 
            />
            <span v-else class="text-xs font-black uppercase">{{ getInitials(getEmployeeName(store.selectedEmpId.value)) }}</span>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-850 dark:text-white leading-tight">{{ getEmployeeName(store.selectedEmpId.value) }}</h3>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold tracking-wide mt-0.5">{{ store.selectedEmpId.value }} • {{ getEmployeeDept(store.selectedEmpId.value) }} • {{ getEmployeePosition(store.selectedEmpId.value) }}</p>
          </div>
        </div>
        <div class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider bg-white dark:bg-slate-800 px-3 py-1.5 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-2xs">
          Filing Range: {{ formatDate(store.dtrStartDate.value) }} to {{ formatDate(store.dtrEndDate.value) }}
        </div>
      </div>

      <!-- DTR Logs Grid Table with Drag-to-Scroll -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <div 
          ref="tableContainerRef"
          class="overflow-x-auto w-full scrollbar-thin select-none cursor-grab active:cursor-grabbing"
          @mousedown="handleMouseDown"
          @mouseleave="handleMouseLeave"
          @mouseup="handleMouseUp"
          @mousemove="handleMouseMove"
        >
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/40 text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
                <th class="py-3.5 px-6">Date</th>
                <th class="py-3.5 px-4">Day</th>
                <th class="py-3.5 px-4">Scheduled Shift</th>
                <th class="py-3.5 px-4">Actual In</th>
                <th class="py-3.5 px-4">Actual Out</th>
                <th class="py-3.5 px-4">Work Hrs</th>
                <th class="py-3.5 px-4">OT Hrs</th>
                <th class="py-3.5 px-4">Late (min)</th>
                <th class="py-3.5 px-4">UT (min)</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-6 text-center no-print">Adjusted</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs font-semibold text-slate-700 dark:text-slate-200">
              <tr 
                v-for="log in store.dtrLogs.value" 
                :key="log.date" 
                class="hover:bg-slate-50/40 dark:hover:bg-slate-750/30 transition-colors"
                :class="{'bg-slate-50/20 dark:bg-slate-800/10 text-slate-400 dark:text-slate-500': log.status === 'Rest Day'}"
              >
                <!-- Date -->
                <td class="py-3 px-6 font-bold font-mono">{{ log.date }}</td>
                <!-- Day -->
                <td class="py-3 px-4 font-bold">{{ log.day }}</td>
                <!-- Shift -->
                <td class="py-3 px-4 font-medium text-slate-600 dark:text-slate-300">{{ log.shift }}</td>
                <!-- Actual In -->
                <td class="py-3 px-4 font-mono font-bold" :class="{'text-amber-500': log.status === 'Late'}">
                  {{ log.clock_in }}
                </td>
                <!-- Actual Out -->
                <td class="py-3 px-4 font-mono font-bold" :class="{'text-rose-500': log.ut_min > 0, 'text-slate-400 dark:text-slate-500': log.clock_out === '--:--'}">
                  {{ log.clock_out }}
                </td>
                <!-- Work Hrs -->
                <td class="py-3 px-4 font-bold">{{ log.clock_in !== '--:--' ? log.worked_hrs.toFixed(1) : '0.0' }}</td>
                <!-- OT Hrs -->
                <td class="py-3 px-4 font-bold" :class="{'text-blue-500': log.ot_hrs > 0}">{{ log.ot_hrs > 0 ? log.ot_hrs.toFixed(1) : '0.0' }}</td>
                <!-- Late min -->
                <td class="py-3 px-4 font-bold font-mono" :class="{'text-amber-500': log.late_min > 0}">
                  {{ log.late_min }}
                </td>
                <!-- UT min -->
                <td class="py-3 px-4 font-bold font-mono" :class="{'text-rose-500': log.ut_min > 0}">
                  {{ log.ut_min }}
                </td>
                <!-- Status Badge -->
                <td class="py-3 px-4">
                  <StatusBadge :status="getBadgeStatus(log.status)" :customLabel="log.status" />
                  <span v-if="log.remarks" class="block text-[9px] font-bold text-slate-400 dark:text-slate-400 mt-0.5 leading-tight">{{ log.remarks }}</span>
                </td>
                <!-- Read-Only Adjusted Indicator Badge -->
                <td class="py-3 px-6 text-center no-print">
                  <span 
                    v-if="log.has_adjustment" 
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/50 shadow-2xs"
                    title="Attendance Adjustment filed & auto-merged into daily totals"
                  >
                    <i class="mdi mdi-check-decagram text-xs"></i>
                    <span>Adjusted</span>
                  </span>
                  <span v-else class="text-slate-400 dark:text-slate-500 text-[10px] font-mono">-</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import EmptyState from "@/src/components/EmptyState.vue";
import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const getSelectedEmployeeObj = () => {
  const list = props.store.activeEmployees.value || [];
  return list.find(emp => emp.empid === props.store.selectedEmpId.value) || null;
};

// Table horizontal drag-to-scroll handlers
const tableContainerRef = ref(null);
const isMouseDown = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);

const handleMouseDown = (e) => {
  const target = e.target;
  if (target && target.closest && target.closest('button, input, a, select, label')) return;

  isMouseDown.value = true;
  if (!tableContainerRef.value) return;
  startX.value = e.pageX - tableContainerRef.value.offsetLeft;
  scrollLeft.value = tableContainerRef.value.scrollLeft;
};

const handleMouseLeave = () => {
  isMouseDown.value = false;
};

const handleMouseUp = () => {
  isMouseDown.value = false;
};

const handleMouseMove = (e) => {
  if (!isMouseDown.value || !tableContainerRef.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainerRef.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  tableContainerRef.value.scrollLeft = scrollLeft.value - walk;
};

const getEmployeeName = (empid) => {
  const list = props.store.activeEmployees.value || [];
  const e = list.find(emp => emp.empid === empid);
  return e ? e.fullname : "";
};

const getEmployeeDept = (empid) => {
  const list = props.store.activeEmployees.value || [];
  const e = list.find(emp => emp.empid === empid);
  return e ? e.unit : "";
};

const getEmployeePosition = (empid) => {
  const list = props.store.activeEmployees.value || [];
  const e = list.find(emp => emp.empid === empid);
  return e ? e.position : "";
};

const formatDate = (dateStr) => {
  if (!dateStr) return "";
  const d = new Date(dateStr);
  return d.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" });
};

const getBadgeStatus = (status) => {
  if (!status) return "info";
  const s = status.toLowerCase();
  if (s === "on time" || s === "present") return "success";
  if (s === "late") return "warning";
  if (s === "absent") return "rejected";
  if (s === "leave") return "ongoing";
  if (s === "rest day") return "inactive";
  return "info";
};

const printDtr = () => {
  window.print();
};

const exportCsv = () => {
  const employeeName = getEmployeeName(props.store.selectedEmpId.value);
  const employeeId = props.store.selectedEmpId.value;
  const unit = getEmployeeDept(employeeId);
  
  let csvContent = `Daily Time Record (DTR)\n`;
  csvContent += `Employee:,${employeeName} (${employeeId})\n`;
  csvContent += `Department:,${unit}\n`;
  csvContent += `Period:,${props.store.dtrStartDate.value} to ${props.store.dtrEndDate.value}\n\n`;
  
  csvContent += `Date,Day,Scheduled Shift,Actual In,Actual Out,Worked Hours,OT Hours,Late Minutes,UT Minutes,Status,Adjusted,Remarks\n`;
  
  props.store.dtrLogs.value.forEach(log => {
    const row = [
      log.date,
      log.day,
      `"${log.shift}"`,
      log.clock_in,
      log.clock_out,
      log.worked_hrs.toFixed(1),
      log.ot_hrs.toFixed(1),
      log.late_min,
      log.ut_min,
      log.status,
      log.has_adjustment ? "Yes" : "No",
      log.remarks ? `"${log.remarks}"` : ""
    ].join(",");
    csvContent += row + "\n";
  });

  const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const link = document.createElement("a");
  link.setAttribute("href", url);
  link.setAttribute("download", `DTR_${employeeId}_${props.store.dtrStartDate.value}_to_${props.store.dtrEndDate.value}.csv`);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};
</script>

<style>
@media print {
  body * {
    visibility: hidden;
  }
  #printable-dtr, #printable-dtr * {
    visibility: visible;
  }
  #printable-dtr {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
  .no-print {
    display: none !important;
  }
  .print-header {
    display: flex !important;
  }
}
</style>
