<template>
  <div class="overflow-x-auto select-none border border-slate-100 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800">
    <table class="min-w-[900px] w-full divide-y divide-slate-100 dark:divide-slate-700">
      <thead>
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
          <th class="w-24 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Emp No</th>
          <th class="w-64 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Employee Name</th>
          <th class="w-44 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Department</th>
          <th class="w-32 px-4 py-3 text-left text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Hire Date</th>
          <th class="w-32 px-4 py-3 text-center text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">Months Worked</th>
          <th class="w-40 px-4 py-3 text-right text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-emerald-500/5 dark:bg-emerald-500/10">Total Basic (YTD)</th>
          <th class="w-44 px-4 py-3 text-right text-[10px] font-black text-cyan-700 dark:text-cyan-300 uppercase tracking-wider border-l border-slate-200 dark:border-slate-700 bg-cyan-500/10 dark:bg-cyan-500/20">13th Month (&divide;12)</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid" class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
          <td class="px-4 py-3 text-xs font-bold font-mono text-slate-700 dark:text-slate-200">{{ emp.empid }}</td>
          <td class="px-4 py-3">
            <span class="text-xs font-black text-slate-800 dark:text-slate-200 truncate">{{ emp.fullname }}</span>
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-600 dark:text-slate-300 truncate">{{ emp.unit || dash }}</td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-600 dark:text-slate-300">{{ formatHireDate(emp.hire_date) }}</td>
          <td class="px-4 py-3 text-center">
            <span
              class="inline-flex items-center justify-center min-w-[2.25rem] px-2 py-0.5 rounded-lg text-[11px] font-black font-mono"
              :class="emp.months_worked < 12
                ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400'
                : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200'"
              :title="emp.months_worked < 12 ? 'Pro-rated — fewer than 12 months worked' : 'Full year'"
            >
              {{ emp.months_worked }} / 12
            </span>
          </td>
          <td class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">{{ formatCurrency(emp.total_basic) }}</td>
          <td class="px-4 py-3 text-right text-sm font-black font-mono text-cyan-700 dark:text-cyan-300 border-l border-slate-100 dark:border-slate-700/60 bg-cyan-500/4 dark:bg-cyan-500/8">{{ formatCurrency(emp.thirteenth_month) }}</td>
        </tr>
      </tbody>

      <!-- Footer Totals (full filtered set) -->
      <tfoot>
        <tr class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-200 dark:border-slate-700">
          <td colspan="5" class="px-4 py-3 text-xs uppercase tracking-wider text-slate-700 dark:text-slate-300">
            Filtered Total <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400">({{ totals.headcount }} Headcount)</span>
          </td>
          <td class="px-4 py-3 text-right text-xs font-mono text-emerald-700 dark:text-emerald-400 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/5 dark:bg-emerald-500/10">{{ formatCurrency(totals.total_basic) }}</td>
          <td class="px-4 py-3 text-right text-xs font-mono text-cyan-700 dark:text-cyan-400 border-l border-slate-200 dark:border-slate-700 bg-cyan-500/5 dark:bg-cyan-500/10">{{ formatCurrency(totals.thirteenth_month) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { formatCurrency } from "@/src/utils/currency";

const dash = "—";

defineProps({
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

const formatHireDate = (val) => {
  if (!val) return dash;
  const d = new Date(val);
  if (Number.isNaN(d.getTime())) return val;
  return d.toLocaleDateString("en-US", { year: "numeric", month: "short", day: "numeric" });
};
</script>
