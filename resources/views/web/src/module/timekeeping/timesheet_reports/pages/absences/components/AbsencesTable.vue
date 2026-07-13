<template>
  <div class="overflow-x-auto min-w-full scrollbar-thin">
    <table class="min-w-full border-collapse text-left select-none">
      <thead>
        <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 text-[10px] md:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
          <th class="py-3 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employee</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employment Type</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-rose-600 dark:text-rose-400 bg-rose-500/5" rowspan="2">Absent Days</th>
          <th class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 text-blue-600 dark:text-blue-400 bg-blue-500/5" rowspan="2">Total Leaves</th>
          <th 
            v-if="visibleLeavesColspan > 0"
            class="py-2.5 px-4 border-b border-slate-200 dark:border-slate-700 bg-blue-500/5 text-blue-605 dark:text-blue-400 text-center font-bold"
            :colspan="visibleLeavesColspan"
          >
            Leave Breakdown (Days)
          </th>
          <th class="py-3 px-4" rowspan="2">Status</th>
        </tr>
        <tr v-if="visibleLeavesColspan > 0" class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/20 text-[9px] md:text-[10px] font-bold text-slate-455 dark:text-slate-500 uppercase tracking-wider text-center">
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <th 
              v-if="isLeaveColVisible(lt)"
              class="py-2 px-3 border-r border-slate-100 dark:border-slate-800/50 bg-blue-500/5 text-blue-700 dark:text-blue-400"
              :title="lt.leave_type"
            >
              {{ lt.leave_alias }}
            </th>
          </template>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 text-xs">
        <tr 
          v-for="emp in employees" 
          :key="emp.empid" 
          class="hover:bg-slate-50/50 dark:hover:bg-slate-800/25 transition-colors group"
        >
          <!-- Employee details column -->
          <td class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 sticky left-0 bg-white dark:bg-slate-800 z-10">
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-slate-150 to-slate-200 dark:from-slate-800 dark:to-slate-700 flex items-center justify-center font-bold text-slate-700 dark:text-slate-250 uppercase shadow-sm border border-slate-200/40 dark:border-slate-650 shrink-0">
                {{ emp.fullname.charAt(0) }}
              </div>
              <div class="min-w-0">
                <p class="font-bold text-slate-850 dark:text-slate-200 group-hover:text-blue-600 dark:group-hover:text-blue-405 transition-colors truncate">
                  {{ emp.fullname }}
                </p>
                <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-450 truncate">
                  <span class="text-blue-600 dark:text-blue-400 font-semibold">{{ emp.empid }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span class="max-w-[120px] truncate">{{ emp.position }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span class="max-w-[100px] truncate">{{ emp.unit }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Employment Type -->
          <td class="py-3 px-4 border-r border-slate-100 dark:border-slate-800/30 text-slate-650 dark:text-slate-350">
            {{ emp.employee_type }}
          </td>

          <!-- Absent Days -->
          <td 
            class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30"
            :class="emp.absents > 0 ? 'text-rose-600 dark:text-rose-400 font-bold bg-rose-500/5' : 'text-slate-400 dark:text-slate-600'"
          >
            {{ formatDays(emp.absents) }}
          </td>

          <!-- Total Leaves -->
          <td 
            class="py-3 px-4 text-center font-mono border-r border-slate-100 dark:border-slate-800/30"
            :class="emp.leaves > 0 ? 'text-blue-600 dark:text-blue-400 font-bold bg-blue-500/5' : 'text-slate-400 dark:text-slate-600'"
          >
            {{ formatDays(emp.leaves) }}
          </td>

          <!-- Dynamic leave type values -->
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <td 
              v-if="isLeaveColVisible(lt)"
              class="py-3 px-3 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-blue-500/5/30"
              :class="getLeaveDays(emp, lt) > 0 ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'text-slate-355 dark:text-slate-600'"
            >
              {{ formatDays(getLeaveDays(emp, lt)) }}
            </td>
          </template>

          <!-- Status badge -->
          <td class="py-3 px-4 text-center">
            <span 
              class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider inline-flex items-center gap-1 shadow-sm"
              :class="emp.processing_status === 'Locked' 
                ? 'bg-slate-100 text-slate-605 dark:bg-slate-900 dark:text-slate-450 border border-slate-200 dark:border-slate-700/60'
                : 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-500/20'"
            >
              <i :class="emp.processing_status === 'Locked' ? 'mdi mdi-lock' : 'mdi mdi-lock-open-variant'" class="text-xs"></i>
              <span>{{ emp.processing_status }}</span>
            </span>
          </td>
        </tr>

        <!-- Empty State -->
        <tr v-if="employees.length === 0">
          <td :colspan="5 + visibleLeavesColspan" class="py-12 text-center text-slate-450">
            <div class="flex flex-col items-center gap-2">
              <i class="mdi mdi-account-question-outline text-4xl text-slate-300"></i>
              <span class="text-sm font-semibold">No records matches active filters</span>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  employees: {
    type: Array,
    required: true
  },
  leaveTypes: {
    type: Array,
    required: true
  },
  period: {
    type: Object,
    required: true
  }
});

function getLeaveDays(emp, lt) {
  const matchingLeave = (emp.leave_breakdown || []).find(
    (lb) => (lb.idleave && lb.idleave === lt.idleave) || (lb.leave_alias && lb.leave_alias === lt.leave_alias)
  );
  return matchingLeave ? matchingLeave.days : 0;
}

function formatDays(val) {
  if (!val || val === 0) return "-";
  return val.toFixed(2);
}

const isLeaveColVisible = (lt) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => getLeaveDays(emp, lt) > 0);
};

const visibleLeavesColspan = computed(() => {
  let count = 0;
  props.leaveTypes.forEach(lt => {
    if (isLeaveColVisible(lt)) count++;
  });
  return count;
});
</script>

<style scoped>
</style>
