<template>
  <div class="overflow-x-auto select-none border border-slate-100 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800">
    <table class="min-w-[1800px] table-fixed divide-y divide-slate-100 dark:divide-slate-700">
      <thead>
        <!-- Group Headers -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-250 dark:border-slate-700">
          <th rowspan="2" class="w-72 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">Employee</th>
          <th rowspan="2" class="w-40 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider">Department</th>
          <th rowspan="2" class="w-36 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider">Emp. Type</th>
          <th rowspan="2" class="w-32 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider">Daily Rate</th>
          
          <!-- Earnings Group -->
          <th colspan="7" class="px-4 py-2 text-center text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-emerald-500/5 dark:bg-emerald-500/10">Earnings</th>
          
          <!-- Deductions Group -->
          <th colspan="10" class="px-4 py-2 text-center text-[10px] font-black text-rose-600 dark:text-rose-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-rose-500/5 dark:bg-rose-500/10">Deductions</th>
          
          <th rowspan="2" class="w-36 px-4 py-3 text-right text-[10px] font-black text-cyan-600 dark:text-cyan-400 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700">Net Pay</th>
          <th rowspan="2" class="w-24 px-4 py-3 text-center text-[10px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">Actions</th>
        </tr>
        
        <!-- Individual Column Headers -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
          <th class="w-28 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-emerald-500/5 dark:bg-emerald-500/10">Basic</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">OT</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">Night Diff</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">Holiday</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">Leave</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-emerald-500/5 dark:bg-emerald-500/10">Adj</th>
          <th class="w-28 px-4 py-2 text-right text-[9px] font-black text-emerald-700 dark:text-emerald-300 uppercase tracking-wider bg-emerald-500/10 dark:bg-emerald-500/20">Gross</th>
          
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-rose-500/5 dark:bg-rose-500/10">Late</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">UT</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">Absent</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">SSS</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">PhilHealth</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">Pag-IBIG</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">Tax</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">Loans</th>
          <th class="w-24 px-4 py-2 text-right text-[9px] font-black text-slate-500 dark:text-slate-455 uppercase tracking-wider bg-rose-500/5 dark:bg-rose-500/10">Other</th>
          <th class="w-28 px-4 py-2 text-right text-[9px] font-black text-rose-700 dark:text-rose-300 uppercase tracking-wider bg-rose-500/10 dark:bg-rose-500/20">Total Ded</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid" class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
          <!-- Identity Info -->
          <td class="px-4 py-3">
            <div class="flex flex-col min-w-0">
              <span class="text-xs font-black text-slate-800 dark:text-slate-200 truncate">{{ emp.fullname }}</span>
              <span class="text-[9px] font-bold text-slate-450 uppercase tracking-wider mt-0.5">
                {{ emp.empid }} &middot; {{ emp.position }}
              </span>
            </div>
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-650 dark:text-slate-350 truncate">
            {{ emp.unit }}
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-650 dark:text-slate-350 truncate">
            {{ emp.employee_type }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-bold font-mono text-slate-750 dark:text-slate-250">
            {{ formatCurrency(emp.daily_rate) }}
          </td>

          <!-- Earnings -->
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">
            {{ formatCurrency(emp.basic_pay) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.ot_pay) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.night_diff_pay) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.holiday_pay) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.leave_pay) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.adjustments) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/4 dark:bg-emerald-500/8">
            {{ formatCurrency(emp.gross_pay) }}
          </td>

          <!-- Deductions -->
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-rose-500/1">
            {{ formatCurrency(emp.late_deduction) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.undertime_deduction) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.absent_deduction) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.sss) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.philhealth) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.pagibig) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.withholding_tax) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.loans) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-rose-500/1">
            {{ formatCurrency(emp.other_deductions) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-bold font-mono text-rose-650 dark:text-rose-400 bg-rose-500/4 dark:bg-rose-500/8">
            {{ formatCurrency(emp.total_deductions) }}
          </td>

          <!-- Result -->
          <td class="px-4 py-3 text-right text-xs font-black font-mono text-cyan-650 dark:text-cyan-400 border-l border-slate-100 dark:border-slate-700/60">
            {{ formatCurrency(emp.net_pay) }}
          </td>

          <!-- Actions -->
          <td class="px-4 py-3 text-center">
            <button 
              type="button" 
              class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700 hover:bg-cyan-500/10 hover:text-cyan-600 dark:hover:text-cyan-400 hover:border-cyan-500/20 text-slate-550 dark:text-slate-400 transition-colors mx-auto cursor-pointer"
              title="View Calculation Details"
              @click="$emit('show-breakdown', emp)"
            >
              <i class="mdi mdi-calculator text-sm"></i>
            </button>
          </td>
        </tr>
      </tbody>
      
      <!-- Footer Totals -->
      <tfoot>
        <tr class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-250 dark:border-slate-700">
          <td colspan="3" class="px-4 py-3 text-xs uppercase tracking-wider text-slate-700 dark:text-slate-350">
            Filtered Total <span class="text-[10px] font-bold text-slate-450">({{ employees.length }} Headcount)</span>
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-700 dark:text-slate-350">
            <!-- Blank for daily rate average -->
          </td>
          
          <!-- Earnings Sums -->
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/1">
            {{ formatCurrency(totalSum('basic_pay')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">
            {{ formatCurrency(totalSum('ot_pay')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">
            {{ formatCurrency(totalSum('night_diff_pay')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">
            {{ formatCurrency(totalSum('holiday_pay')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">
            {{ formatCurrency(totalSum('leave_pay')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">
            {{ formatCurrency(totalSum('adjustments')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-emerald-700 dark:text-emerald-455 bg-emerald-500/5 dark:bg-emerald-500/10">
            {{ formatCurrency(totals.total_gross) }}
          </td>

          <!-- Deductions Sums -->
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-rose-500/1">
            {{ formatCurrency(totalSum('late_deduction')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totalSum('undertime_deduction')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totalSum('absent_deduction')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totals.sss) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totals.philhealth) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totals.pagibig) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totals.withholding_tax) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-850 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totals.loans) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-slate-800 dark:text-slate-300 bg-rose-500/1">
            {{ formatCurrency(totalSum('other_deductions')) }}
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-rose-700 dark:text-rose-455 bg-rose-500/5 dark:bg-rose-500/10">
            {{ formatCurrency(totals.total_deductions) }}
          </td>

          <!-- Net Pay Sum -->
          <td class="px-4 py-3 text-right text-xs font-mono text-cyan-700 dark:text-cyan-400 border-l border-slate-200 dark:border-slate-700">
            {{ formatCurrency(totals.total_net) }}
          </td>
          
          <td class="px-4 py-3">
            <!-- Empty action cell -->
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { formatCurrency } from "@/src/utils/currency";

const props = defineProps({
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  totals: {
    type: Object,
    required: true,
    default: () => ({})
  }
});

defineEmits(['show-breakdown']);

const totalSum = (key) => {
  const sum = props.employees.reduce((acc, emp) => acc + (emp[key] || 0), 0);
  return Math.round(sum * 100) / 100;
};
</script>
