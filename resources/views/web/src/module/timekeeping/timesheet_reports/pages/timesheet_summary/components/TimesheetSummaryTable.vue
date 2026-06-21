<template>
  <div class="overflow-x-auto min-w-full">
    <table class="min-w-full border-collapse text-left">
      <thead>
        <tr class="border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/20 text-[10px] md:text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
          <th class="py-3 px-5">Employee</th>
          <th class="py-3 px-4 text-center">Reg Hrs</th>
          <th class="py-3 px-4 text-center">Worked Hrs</th>
          <th class="py-3 px-4 text-center">OT Hrs</th>
          <th class="py-3 px-4 text-center text-amber-600 dark:text-amber-450">Late</th>
          <th class="py-3 px-4 text-center text-amber-600 dark:text-amber-450">Undertime</th>
          <th class="py-3 px-4 text-center text-emerald-600 dark:text-emerald-450">Leaves</th>
          <th class="py-3 px-4 text-center text-rose-600 dark:text-rose-455">Absent</th>
          <th class="py-3 px-4 text-center">Status</th>
          <th class="py-3 px-5 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 text-xs">
        <tr 
          v-for="emp in employees" 
          :key="emp.empid" 
          class="hover:bg-slate-50/50 dark:hover:bg-slate-800/25 transition-colors group"
        >
          <!-- Employee Details column -->
          <td class="py-3.5 px-5">
            <div class="flex items-center gap-3">
              <!-- Profile Avatar circle -->
              <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700 flex items-center justify-center font-bold text-slate-700 dark:text-slate-250 uppercase shadow-sm border border-slate-200/40 dark:border-slate-650 shrink-0">
                {{ emp.fullname.charAt(0) }}
              </div>
              <div class="min-w-0">
                <p class="font-bold text-slate-850 dark:text-slate-200 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors truncate">
                  {{ emp.fullname }}
                </p>
                <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-450 truncate">
                  <span>{{ emp.empid }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span>{{ emp.position }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span>{{ emp.unit }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Reg Hrs -->
          <td class="py-3.5 px-4 text-center font-mono font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.reg_hrs) }}
          </td>

          <!-- Worked Hrs -->
          <td class="py-3.5 px-4 text-center font-mono font-medium text-slate-850 dark:text-slate-200">
            {{ formatHours(emp.worked_hrs) }}
          </td>

          <!-- OT Hrs -->
          <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_hrs) }}
          </td>

          <!-- Late -->
          <td class="py-3.5 px-4 text-center font-mono font-semibold" :class="emp.late_hrs > 0 ? 'text-amber-600 dark:text-amber-450' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.late_hrs) }}
          </td>

          <!-- Undertime -->
          <td class="py-3.5 px-4 text-center font-mono font-semibold" :class="emp.ut_hrs > 0 ? 'text-amber-600 dark:text-amber-450' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.ut_hrs) }}
          </td>

          <!-- Leaves -->
          <td class="py-3.5 px-4 text-center font-mono font-semibold" :class="emp.leaves > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-600'">
            {{ formatDays(emp.leaves) }}
          </td>

          <!-- Absent -->
          <td class="py-3.5 px-4 text-center font-mono font-semibold" :class="emp.absents > 0 ? 'text-rose-600 dark:text-rose-455 font-bold' : 'text-slate-400 dark:text-slate-600'">
            {{ formatDays(emp.absents) }}
          </td>

          <!-- Status badge -->
          <td class="py-3.5 px-4 text-center">
            <span 
              class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border"
              :class="emp.processing_status === 'Locked' 
                ? 'bg-purple-500/10 border-purple-300/30 text-purple-650 dark:text-purple-400' 
                : 'bg-emerald-500/10 border-emerald-300/30 text-emerald-705 dark:text-emerald-450'"
            >
              {{ emp.processing_status }}
            </span>
          </td>

          <!-- Actions drill down -->
          <td class="py-3.5 px-5 text-right">
            <router-link 
              :to="{ 
                path: '/timekeeping/timesheet-reports/timesheet-details', 
                query: { 
                  empid: emp.empid, 
                  from: period.period_start, 
                  to: period.period_end 
                } 
              }"
              class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-50 hover:bg-slate-100 dark:bg-slate-900/30 dark:hover:bg-slate-900/70 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-teal-605 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
              title="Click to drill down and review detailed daily logs for this employee"
            >
              <i class="mdi mdi-text-search text-xs"></i>
              <span>Details</span>
            </router-link>
          </td>
        </tr>

        <!-- Empty state -->
        <tr v-if="employees.length === 0">
          <td colspan="10" class="py-14 text-center">
            <div class="max-w-md mx-auto flex flex-col items-center gap-2">
              <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mb-1">
                <i class="mdi mdi-file-outline text-2xl"></i>
              </div>
              <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No Processed Records Found</p>
              <p class="text-xs text-slate-450 leading-relaxed">
                There are no finalized or processed timesheets for the selected pay period cutoff. Run roster calculations in Timesheet Processing first.
              </p>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
defineProps({
  employees: {
    type: Array,
    required: true
  },
  period: {
    type: Object,
    required: true
  }
});

// Formatter helpers
const formatHours = (val) => {
  if (val === undefined || val === null || val === '-') return '-';
  const num = parseFloat(val);
  return isNaN(num) ? '-' : num.toFixed(2);
};

const formatDays = (val) => {
  if (val === undefined || val === null || val === '-') return '-';
  const num = parseFloat(val);
  if (isNaN(num)) return '-';
  return num === 0 ? '0' : num.toString();
};
</script>
