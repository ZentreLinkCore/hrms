<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-4">
    <div class="pb-2 border-b border-slate-100 dark:border-slate-800">
      <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-1.5">
        <i class="mdi mdi-checkbox-marked-circle-outline text-blue-600 dark:text-blue-400"></i>
        Final Verification Checklist
      </h3>
      <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">Timekeeper must review and check off all elements before endorsement.</p>
    </div>

    <!-- Checklist switches list -->
    <div class="space-y-3.5">
      <!-- Item: Attendance Verified -->
      <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-200"
           :class="checklist.attendanceVerified 
             ? 'bg-blue-500/5 border-blue-500/10 dark:bg-blue-500/5 dark:border-blue-500/20' 
             : 'bg-slate-50/50 border-slate-200/60 dark:bg-slate-900/10 dark:border-slate-800'">
        <div class="flex items-start gap-3 w-[78%]">
          <i class="mdi text-base shrink-0 mt-0.5" 
             :class="checklist.attendanceVerified ? 'mdi-clock-check text-blue-500' : 'mdi-clock-outline text-slate-400'"></i>
          <div>
            <h4 class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100">Attendance Verified</h4>
            <p class="text-[9.5px] text-slate-400 dark:text-slate-500 mt-0.5">Confirm last log date & hours computation totals.</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" :checked="checklist.attendanceVerified" 
                 @change="toggleItem('attendanceVerified', !checklist.attendanceVerified)" class="sr-only peer"/>
          <div class="w-8 h-4 bg-slate-250 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-650 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <!-- Item: Leave Balances Verified -->
      <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-200"
           :class="checklist.leaveBalancesVerified 
             ? 'bg-blue-500/5 border-blue-500/10 dark:bg-blue-500/5 dark:border-blue-500/20' 
             : 'bg-slate-50/50 border-slate-200/60 dark:bg-slate-900/10 dark:border-slate-800'">
        <div class="flex items-start gap-3 w-[78%]">
          <i class="mdi text-base shrink-0 mt-0.5" 
             :class="checklist.leaveBalancesVerified ? 'mdi-calendar-check text-blue-500' : 'mdi-calendar-outline text-slate-400'"></i>
          <div>
            <h4 class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100">Leave Balances Audited</h4>
            <p class="text-[9.5px] text-slate-400 dark:text-slate-500 mt-0.5">Approve remaining credits and final pay encashments.</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" :checked="checklist.leaveBalancesVerified" 
                 @change="toggleItem('leaveBalancesVerified', !checklist.leaveBalancesVerified)" class="sr-only peer"/>
          <div class="w-8 h-4 bg-slate-250 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-650 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <!-- Item: Missing Logs Resolved -->
      <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-200"
           :class="checklist.missingLogsResolved 
             ? 'bg-blue-500/5 border-blue-500/10 dark:bg-blue-500/5 dark:border-blue-500/20' 
             : 'bg-slate-50/50 border-slate-200/60 dark:bg-slate-900/10 dark:border-slate-800'">
        <div class="flex items-start gap-3 w-[78%]">
          <i class="mdi text-base shrink-0 mt-0.5" 
             :class="checklist.missingLogsResolved ? 'mdi-alert-circle-check-outline text-blue-500' : 'mdi-alert-circle-outline text-slate-400'"></i>
          <div>
            <h4 class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100">Missing Logs Cleared</h4>
            <p class="text-[9.5px] text-slate-400 dark:text-slate-500 mt-0.5">Ensure all missing punches have approved filings.</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" :checked="checklist.missingLogsResolved" 
                 @change="toggleItem('missingLogsResolved', !checklist.missingLogsResolved)" class="sr-only peer"/>
          <div class="w-8 h-4 bg-slate-250 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-650 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <!-- Item: LWOP Days Confirmed -->
      <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-200"
           :class="checklist.payrollAdjustmentsReviewed 
             ? 'bg-blue-500/5 border-blue-500/10 dark:bg-blue-500/5 dark:border-blue-500/20' 
             : 'bg-slate-50/50 border-slate-200/60 dark:bg-slate-900/10 dark:border-slate-800'">
        <div class="flex items-start gap-3 w-[78%]">
          <i class="mdi text-base shrink-0 mt-0.5" 
             :class="checklist.payrollAdjustmentsReviewed ? 'mdi-account-minus text-blue-500' : 'mdi-account-minus text-slate-400'"></i>
          <div>
            <h4 class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100">LWOP Days Confirmed</h4>
            <p class="text-[9.5px] text-slate-400 dark:text-slate-500 mt-0.5">Audit and verify Leave Without Pay (LWOP) days count.</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" :checked="checklist.payrollAdjustmentsReviewed" 
                 @change="toggleItem('payrollAdjustmentsReviewed', !checklist.payrollAdjustmentsReviewed)" class="sr-only peer"/>
          <div class="w-8 h-4 bg-slate-250 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-650 peer-checked:bg-blue-600"></div>
        </label>
      </div>

      <!-- Item: Ready for Payroll Endorsement -->
      <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-200"
           :class="checklist.readyForEndorsement 
             ? 'bg-blue-500/5 border-blue-500/10 dark:bg-blue-500/5 dark:border-blue-500/20' 
             : 'bg-slate-50/50 border-slate-200/60 dark:bg-slate-900/10 dark:border-slate-800'">
        <div class="flex items-start gap-3 w-[78%]">
          <i class="mdi text-base shrink-0 mt-0.5" 
             :class="checklist.readyForEndorsement ? 'mdi-send-check text-blue-500' : 'mdi-send-outline text-slate-400'"></i>
          <div>
            <h4 class="text-[11.5px] font-bold text-slate-800 dark:text-slate-100">Endorsement Ready</h4>
            <p class="text-[9.5px] text-slate-400 dark:text-slate-500 mt-0.5">Final approval validation for payroll department release.</p>
          </div>
        </div>
        <label class="relative inline-flex items-center cursor-pointer shrink-0">
          <input type="checkbox" :checked="checklist.readyForEndorsement" 
                 @change="toggleItem('readyForEndorsement', !checklist.readyForEndorsement)" class="sr-only peer"/>
          <div class="w-8 h-4 bg-slate-250 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all dark:border-slate-650 peer-checked:bg-blue-600"></div>
        </label>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ChecklistInfo } from "../types/types.finalpay_processing";

defineProps({
  checklist: {
    type: Object as () => ChecklistInfo,
    required: true
  }
});

const emit = defineEmits(["checklistChanged"]);

function toggleItem(field: string, value: boolean) {
  emit("checklistChanged", { field, value });
}
</script>
