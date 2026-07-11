<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Spinner Loader -->
    <Spinner v-if="isLoading" :isVisible="isLoading" />

    <!-- Breadcrumb Header -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-xs md:text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-650 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-655">/</li>
          <li>
            <span class="text-slate-450 dark:text-slate-500 uppercase font-black tracking-wider text-[9.5px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-655">/</li>
          <li>
            <span class="text-slate-800 dark:text-slate-200 font-extrabold uppercase tracking-wider text-[9.5px]">Final Pay Processing</span>
          </li>
        </ol>
      </nav>

      <!-- Page title -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl md:text-2xl font-black text-slate-800 dark:text-white tracking-tight">Final Pay Timekeeping Audits</h1>
          <p class="text-xs text-slate-450 dark:text-slate-400 mt-1">Audit attendance exceptions, verify leave conversion payouts, and sign off clearances for separated employees.</p>
        </div>
      </div>
    </header>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
      <!-- Left Panel: Separated Employees Directory (4 Cols) -->
      <div class="xl:col-span-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm space-y-4">
        <!-- Search & Filters -->
        <div class="space-y-3">
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-2.5 text-slate-400 text-base"></i>
            <input 
              v-model="searchQuery" 
              type="text" 
              placeholder="Search Employee ID or Name..." 
              class="w-full pl-9 pr-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-teal-500"
            />
          </div>

          <div class="grid grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block text-[8.5px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Status</label>
              <select v-model="filters.status" class="w-full p-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none text-[11px]">
                <option value="All">All Statuses</option>
                <option value="Draft">Draft</option>
                <option value="Under Review">Under Review</option>
                <option value="Returned for Correction">Returned</option>
                <option value="Validated">Validated</option>
                <option value="Endorsed to Payroll">Endorsed</option>
                <option value="Completed">Completed</option>
              </select>
            </div>
            <div>
              <label class="block text-[8.5px] font-black uppercase text-slate-450 tracking-wider mb-1.5">Reason</label>
              <select v-model="filters.separationType" class="w-full p-2 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none text-[11px]">
                <option value="All">All Reasons</option>
                <option value="Resignation">Resignation</option>
                <option value="Termination">Termination</option>
                <option value="Retirement">Retirement</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Employees List -->
        <div class="space-y-2.5 max-h-[480px] overflow-y-auto pr-1 scrollbar">
          <div 
            v-for="emp in filteredEmployees" 
            :key="emp.empid"
            @click="selectEmployee(emp.empid)"
            class="p-3.5 rounded-xl border cursor-pointer transition-all duration-200 select-none flex justify-between items-start"
            :class="selectedEmpid === emp.empid 
              ? 'border-teal-500 bg-teal-500/4 dark:bg-teal-500/8' 
              : 'border-slate-100 hover:border-slate-300 dark:border-slate-800 dark:hover:border-slate-700 bg-slate-50/20 dark:bg-slate-900/10'"
          >
            <div class="space-y-1">
              <h4 class="font-extrabold text-slate-850 dark:text-slate-100 text-xs">{{ emp.fullname }}</h4>
              <p class="text-[10px] text-slate-450 dark:text-slate-500">{{ emp.empid }} • {{ emp.position }}</p>
              <p class="text-[9.5px] text-slate-500 italic mt-0.5">Last Working: {{ formatDate(emp.lastWorkingDate) }}</p>
            </div>

            <div class="flex flex-col items-end gap-1.5">
              <span class="px-1.5 py-0.2 rounded text-[8px] font-black uppercase tracking-wider bg-slate-100 dark:bg-slate-850 text-slate-655 dark:text-slate-400">
                {{ emp.separationType }}
              </span>
              <span class="px-2 py-0.5 rounded-full text-[8px] font-black uppercase tracking-wide border inline-flex items-center gap-1"
                    :class="getStatusBadgeClass(emp.status)">
                {{ emp.status }}
              </span>
            </div>
          </div>

          <!-- Empty list state -->
          <div v-if="filteredEmployees.length === 0" class="text-center py-12 text-slate-455">
            <i class="mdi mdi-account-search text-3xl opacity-35"></i>
            <p class="font-bold mt-1 uppercase text-[9px] tracking-wider">No matching employees</p>
          </div>
        </div>
      </div>

      <!-- Right Panel: Validation Audit Workspace (8 Cols) -->
      <div v-if="activeEmployee" class="xl:col-span-8 space-y-6">
        <!-- Loader during details fetch -->
        <Spinner v-if="isDetailsLoading" :isVisible="isDetailsLoading" />

        <!-- 1. Employee Separation Info header -->
        <EmployeeProfileSummary :employee="activeEmployee" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <!-- Main validation tabs panels (7 cols) -->
          <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-6">
            <!-- Tabs Menu -->
            <div class="flex gap-5 border-b border-slate-100 dark:border-slate-800 pb-px text-xs font-black uppercase tracking-wider">
              <button 
                @click="activeTab = 'attendance'"
                class="pb-3 cursor-pointer transition-colors relative"
                :class="activeTab === 'attendance' ? 'text-teal-600 dark:text-teal-400 border-b-2 border-teal-500' : 'text-slate-450 hover:text-slate-700 dark:hover:text-slate-300'"
              >
                Attendance
              </button>
              <button 
                @click="activeTab = 'leaves'"
                class="pb-3 cursor-pointer transition-colors relative"
                :class="activeTab === 'leaves' ? 'text-teal-600 dark:text-teal-400 border-b-2 border-teal-500' : 'text-slate-455 hover:text-slate-700 dark:hover:text-slate-300'"
              >
                Leaves
              </button>
              <button 
                @click="activeTab = 'logs'"
                class="pb-3 cursor-pointer transition-colors relative"
                :class="activeTab === 'logs' ? 'text-teal-600 dark:text-teal-400 border-b-2 border-teal-500' : 'text-slate-455 hover:text-slate-700 dark:hover:text-slate-300'"
              >
                Audit Timeline
              </button>
            </div>

            <!-- Tab content -->
            <Transition name="fade" mode="out-in">
              <div v-if="activeTab === 'attendance'">
                <AttendanceValidationTab 
                  :attendance="activeEmployee.attendance" 
                  :lwopDays="activeEmployee.payroll.lwopDays" 
                />
              </div>
              <div v-else-if="activeTab === 'leaves'">
                <LeaveValidationTab :leaves="activeEmployee.leaves" :preview="leaveEncashmentDetails" />
              </div>
              <div v-else-if="activeTab === 'logs'">
                <WorkflowTimeline :auditTrail="activeEmployee.auditTrail" />
              </div>
            </Transition>
          </div>

          <!-- Checklist validation checklist (5 cols) -->
          <div class="lg:col-span-5 space-y-6">
            <ChecklistPanel 
              :checklist="activeEmployee.checklist"
              @checklistChanged="({ field, value }) => handleChecklistToggle(field, value)"
            />
          </div>
        </div>

        <!-- Sticky Actions Footer Bar -->
        <div class="sticky bottom-4 z-40 bg-white/80 dark:bg-slate-800/80 backdrop-blur-md rounded-2xl border border-slate-200/50 dark:border-slate-750 p-4 shadow-lg flex items-center justify-between gap-4 flex-wrap">
          <!-- Info Details -->
          <div class="text-xs flex items-center gap-6">
            <div>
              <span class="text-slate-450 dark:text-slate-500 block uppercase font-bold text-[8.5px] tracking-wide">Total Encashable Credits</span>
              <span class="text-base font-black text-teal-650 dark:text-teal-400">
                {{ leaveEncashmentDetails ? leaveEncashmentDetails.totalCredits.toFixed(1) : '0.0' }} Days
              </span>
            </div>
            <div class="h-8 w-px bg-slate-200 dark:bg-slate-700"></div>
            <div>
              <span class="text-slate-450 dark:text-slate-500 block uppercase font-bold text-[8.5px] tracking-wide">LWOP Deductions</span>
              <span class="text-base font-black text-rose-500">
                {{ activeEmployee ? activeEmployee.payroll.lwopDays.toFixed(1) : '0.0' }} Days
              </span>
            </div>
          </div>

          <!-- Action buttons depending on state -->
          <div class="flex gap-3 items-center">
            <!-- Export xlsx -->
            <button 
              @click="triggerExport"
              class="px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-750 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5"
            >
              <i class="mdi mdi-file-excel text-teal-650 dark:text-teal-400 text-sm"></i> Export Data
            </button>

            <!-- State: Draft / Under Review / Returned -->
            <template v-if="activeEmployee.status === 'Draft' || activeEmployee.status === 'Under Review' || activeEmployee.status === 'Returned for Correction'">
              <button 
                @click="openActionModal('return')"
                class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-rose-650"
              >
                <i class="mdi mdi-close-circle-outline"></i> Return File
              </button>
              <button 
                @click="openActionModal('validate')"
                class="px-4 py-2 bg-teal-650 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-teal-700 shadow-xs"
                :disabled="!checklistCompleteness"
                :class="{ 'opacity-50 cursor-not-allowed': !checklistCompleteness }"
                :title="!checklistCompleteness ? 'Complete all checklist items to Validate' : ''"
              >
                <i class="mdi mdi-shield-check-outline"></i> Validate File
              </button>
            </template>

            <!-- State: Validated -->
            <template v-else-if="activeEmployee.status === 'Validated'">
              <button 
                @click="openActionModal('return')"
                class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-rose-650"
              >
                <i class="mdi mdi-close-circle-outline"></i> Return File
              </button>
              <button 
                @click="openActionModal('endorse')"
                class="px-4 py-2 bg-purple-650 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-purple-700 shadow-xs"
              >
                <i class="mdi mdi-send-check"></i> Endorse to Payroll
              </button>
            </template>

            <!-- State: Endorsed to Payroll -->
            <template v-else-if="activeEmployee.status === 'Endorsed to Payroll'">
              <button 
                @click="openActionModal('complete')"
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all cursor-pointer border border-emerald-650 shadow-xs"
              >
                <i class="mdi mdi-check-decagram-outline"></i> Complete Process
              </button>
            </template>

            <!-- State: Completed -->
            <template v-else-if="activeEmployee.status === 'Completed'">
              <span class="px-4 py-2 bg-emerald-500/10 text-emerald-600 dark:text-emerald-450 border border-emerald-500/20 rounded-xl text-xs font-bold inline-flex items-center gap-1">
                <i class="mdi mdi-shield-check"></i> Processing Completed
              </span>
            </template>
          </div>
        </div>
      </div>
    </div>

    <!-- Administrative Action Remarks Modal -->
    <Modal :show="isActionModalOpen" @update:show="isActionModalOpen = $event" dialogClass="max-w-md">
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-briefcase-check-outline text-teal-650"></i>
          HR Workflow Evaluation Remarks
        </h3>
        <button @click="isActionModalOpen = false" class="text-slate-400 hover:text-slate-655 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="px-6 py-5 space-y-4 text-xs">
        <p class="text-slate-500 dark:text-slate-400 leading-normal">
          You are changing the workflow evaluation status to **{{ getTargetStatusLabel(actionType) }}**. Please supply validation remarks or audit findings.
        </p>

        <div>
          <label class="block text-[9.5px] font-black uppercase text-slate-500 dark:text-slate-450 tracking-wider mb-1.5">
            Remarks / Remarks Comment
          </label>
          <textarea
            v-model="actionRemarks"
            rows="3"
            placeholder="Type verification notes or correction requirements here..."
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
          ></textarea>
        </div>
      </div>

      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button 
          @click="isActionModalOpen = false"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
          :disabled="isActionLoading"
        >
          Cancel
        </button>
        <button 
          @click="submitWorkflowAction"
          class="px-4 py-2 text-xs font-bold bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors border border-teal-650 cursor-pointer disabled:opacity-50"
          :disabled="isActionLoading"
        >
          <span v-if="isActionLoading"><i class="mdi mdi-loading mdi-spin"></i> Processing...</span>
          <span v-else>Confirm Action</span>
        </button>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useFinalpayProcessing } from "../composables/useFinalpayProcessing";
import Modal from "@/src/components/Modal.vue";
import EmployeeProfileSummary from "../components/EmployeeProfileSummary.vue";
import AttendanceValidationTab from "../components/AttendanceValidationTab.vue";
import LeaveValidationTab from "../components/LeaveValidationTab.vue";
import ChecklistPanel from "../components/ChecklistPanel.vue";
import WorkflowTimeline from "../components/WorkflowTimeline.vue";

const {
  isLoading,
  isDetailsLoading,
  isActionLoading,
  activeEmployee,
  selectedEmpid,
  activeTab,
  searchQuery,
  filters,
  isActionModalOpen,
  actionType,
  actionRemarks,
  filteredEmployees,
  leaveEncashmentDetails,
  selectEmployee,
  handleChecklistToggle,
  openActionModal,
  submitWorkflowAction,
  triggerExport
} = useFinalpayProcessing();

// Checklist completeness computed helper
const checklistCompleteness = computed(() => {
  if (!activeEmployee.value || !activeEmployee.value.checklist) return false;
  const c = activeEmployee.value.checklist;
  return (
    c.attendanceVerified &&
    c.leaveBalancesVerified &&
    c.missingLogsResolved &&
    c.payrollAdjustmentsReviewed &&
    c.readyForEndorsement
  );
});

function formatDate(dateStr) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    year: "numeric"
  });
}


function getStatusBadgeClass(status) {
  switch (status) {
    case "Completed":
      return "bg-emerald-500/10 text-emerald-600 dark:text-emerald-450 border-emerald-500/20";
    case "Endorsed to Payroll":
      return "bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/20";
    case "Validated":
      return "bg-teal-500/10 text-teal-650 dark:text-teal-400 border-teal-500/20";
    case "Under Review":
      return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20";
    case "Returned for Correction":
      return "bg-rose-500/10 text-rose-600 dark:text-rose-455 border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-550/20";
  }
}

function getTargetStatusLabel(type) {
  switch (type) {
    case "validate": return "Validated";
    case "return": return "Returned for Correction";
    case "endorse": return "Endorsed to Payroll";
    case "complete": return "Completed";
    default: return "";
  }
}
</script>

<style scoped>
/* Custom animations */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.scrollbar::-webkit-scrollbar {
  width: 4px;
}
.scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}
[data-bs-theme="dark"] .scrollbar::-webkit-scrollbar-thumb {
  background: #334155;
}
</style>