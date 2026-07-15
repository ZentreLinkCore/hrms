<template>
  <div class="relative min-h-[400px]">
    <!-- Loader during details fetch -->
    <div v-if="isDetailsLoading" class="absolute inset-0 bg-white/50 dark:bg-slate-800/50 backdrop-blur-xs z-50 flex flex-col items-center justify-center rounded-2xl">
      <Spinner :isVisible="isDetailsLoading" />
      <p class="text-[10px] text-slate-400 uppercase tracking-widest font-black mt-2">Loading Profile...</p>
    </div>

    <div class="space-y-6">
      <!-- 1. Employee Separation Info header -->
      <EmployeeProfileSummary :employee="employee" />

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Main validation tabs panels (7 cols) -->
        <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-6">
          <!-- Tabs Menu -->
          <div class="flex gap-5 border-b border-slate-100 dark:border-slate-800 pb-px text-xs font-black uppercase tracking-wider">
            <button 
              @click="activeTab = 'attendance'"
              class="pb-3 cursor-pointer transition-colors relative focus:outline-none"
              :class="activeTab === 'attendance' ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-500' : 'text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'"
            >
              Attendance
            </button>
            <button 
              @click="activeTab = 'leaves'"
              class="pb-3 cursor-pointer transition-colors relative focus:outline-none"
              :class="activeTab === 'leaves' ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-500' : 'text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'"
            >
              Leaves
            </button>
            <button 
              @click="activeTab = 'logs'"
              class="pb-3 cursor-pointer transition-colors relative focus:outline-none"
              :class="activeTab === 'logs' ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-500' : 'text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'"
            >
              Audit Timeline
            </button>
          </div>

          <!-- Tab content -->
          <Transition name="fade" mode="out-in">
            <div v-if="activeTab === 'attendance'">
              <AttendanceValidationTab 
                v-if="employee.attendance"
                :attendance="employee.attendance" 
                :lwopDays="employee.payroll ? employee.payroll.lwopDays : 0" 
              />
            </div>
            <div v-else-if="activeTab === 'leaves'">
              <LeaveValidationTab 
                v-if="employee.leaves"
                :leaves="employee.leaves" 
                :preview="leaveEncashmentDetails" 
              />
            </div>
            <div v-else-if="activeTab === 'logs'">
              <WorkflowTimeline 
                v-if="employee.auditTrail"
                :auditTrail="employee.auditTrail" 
              />
            </div>
          </Transition>
        </div>

        <!-- Checklist validation checklist (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
          <ChecklistPanel 
            v-if="employee.checklist"
            :checklist="employee.checklist"
            @checklistChanged="$emit('checklistChanged', $event)"
          />
        </div>
      </div>

      <!-- Sticky Actions Footer Bar -->
      <FinalPayActionFooter 
        :status="employee.status"
        :totalCredits="leaveEncashmentDetails ? leaveEncashmentDetails.totalCredits : 0"
        :lwopDays="employee.payroll ? employee.payroll.lwopDays : 0"
        :isChecklistComplete="isChecklistComplete"
        @export="$emit('export')"
        @action="$emit('action', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import type { FinalpayProcessingItem } from "../types/types.finalpay_processing";
import EmployeeProfileSummary from "./EmployeeProfileSummary.vue";
import AttendanceValidationTab from "./AttendanceValidationTab.vue";
import LeaveValidationTab from "./LeaveValidationTab.vue";
import WorkflowTimeline from "./WorkflowTimeline.vue";
import ChecklistPanel from "./ChecklistPanel.vue";
import FinalPayActionFooter from "./FinalPayActionFooter.vue";

defineProps({
  employee: {
    type: Object as () => FinalpayProcessingItem,
    required: true
  },
  isDetailsLoading: {
    type: Boolean,
    default: false
  },
  leaveEncashmentDetails: {
    type: Object as () => any,
    required: true
  },
  isChecklistComplete: {
    type: Boolean,
    default: false
  }
});

defineEmits(["checklistChanged", "export", "action"]);

const activeTab = ref("attendance");
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
