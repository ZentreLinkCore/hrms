<template>
  <div class="w-full overflow-x-auto scrollbar-thin scrollbar-thumb-slate-350 dark:scrollbar-thumb-slate-600">
    <table class="w-full text-left border-collapse min-w-[2800px] text-[11px]">
      <thead>
        <!-- Row 1: High Level Grouping -->
        <tr class="border-b border-slate-200 dark:border-slate-700/60 bg-slate-100/60 dark:bg-slate-900/40 text-center">
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Seq.</th>
          <th rowspan="2" colspan="3" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Employee Information</th>
          <th rowspan="2" colspan="3" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Employment Status & Period</th>
          <th colspan="10" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60 bg-cyan-50/20 dark:bg-cyan-950/10">PRESENT EMPLOYER</th>
          <th colspan="6" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60 bg-blue-50/20 dark:bg-blue-950/10">PREVIOUS EMPLOYER</th>
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60 bg-indigo-50/20 dark:bg-indigo-950/10">Total Taxable Combined</th>
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Tax Due (Jan-Dec)</th>
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Tax Withheld (Jan-Nov)</th>
          <th colspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60 bg-rose-50/20 dark:bg-rose-950/10">Year-End Adjustment</th>
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-r border-slate-200 dark:border-slate-700/60">Adjusted Tax Withheld</th>
          <th rowspan="2" class="p-3 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">Substituted Filing?</th>
        </tr>

        <!-- Row 2: Sub Headers -->
        <tr class="border-b border-slate-200 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/20 text-center">
          <!-- Present Employer -->
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-cyan-50/10 dark:bg-cyan-950/5">Gross Comp</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">13th Month Pay</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">De Minimis</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">SSS/PHIC/HDMF</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">Salaries &le; P250k</th>
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-cyan-50/10 dark:bg-cyan-950/5 border-r border-slate-200 dark:border-slate-700/60">Total Non-Taxable</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">Basic Salary</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">13th Month Excess</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-cyan-50/5">Other Taxable</th>
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-cyan-50/10 dark:bg-cyan-950/5 border-r border-slate-200 dark:border-slate-700/60">Total Taxable</th>

          <!-- Previous Employer -->
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-blue-50/10 dark:bg-blue-950/5">Prev Employer</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-blue-50/5">Prev TIN</th>
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-blue-50/10 dark:bg-blue-950/5">Gross Comp</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-blue-50/5">Non-Taxable</th>
          <th class="p-2.5 font-bold text-slate-400 dark:text-slate-500 bg-blue-50/5">Taxable</th>
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-blue-50/10 dark:bg-blue-950/5 border-r border-slate-200 dark:border-slate-700/60">Tax Withheld</th>

          <!-- Adjustments -->
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-rose-50/10 dark:bg-rose-950/5">Tax Payable / Dec</th>
          <th class="p-2.5 font-bold text-slate-500 dark:text-slate-400 bg-rose-50/10 dark:bg-rose-950/5 border-r border-slate-200 dark:border-slate-700/60">Tax Refunded</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
        <tr
          v-for="(emp, index) in employees"
          :key="emp.id"
          class="hover:bg-slate-50/40 dark:hover:bg-slate-900/10 transition-colors"
        >
          <!-- Seq -->
          <td class="p-3 text-center font-mono border-r border-slate-100 dark:border-slate-700/50">{{ index + 1 }}</td>

          <!-- Employee Information -->
          <td class="p-3 font-bold text-slate-800 dark:text-slate-200">{{ emp.fullname }}</td>
          <td class="p-3 font-mono">{{ emp.empid }}</td>
          <td class="p-3 font-mono border-r border-slate-100 dark:border-slate-700/50">{{ emp.tin_no || '—' }}</td>

          <!-- Employment Status & Period -->
          <td class="p-3 text-center font-semibold">{{ emp.emp_status }}</td>
          <td class="p-3 text-center font-mono">{{ formatDateRange(emp.sdate, emp.edate) }}</td>
          <td class="p-3 text-center border-r border-slate-100 dark:border-slate-700/50 text-slate-400">{{ emp.edate ? 'Resigned' : '—' }}</td>

          <!-- PRESENT EMPLOYER -->
          <td class="p-2.5 text-right font-mono font-bold">{{ formatCurrency(emp.gross_amount) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(emp.max90k) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(emp.deminimis) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(emp.gov_contri) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(emp.bs250kbelow) }}</td>
          <td class="p-2.5 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/50 text-slate-700 dark:text-slate-350 bg-cyan-50/5 dark:bg-cyan-950/5">{{ formatCurrency(emp.nontaxincome) }}</td>
          
          <td class="p-2.5 text-right font-mono text-slate-600 dark:text-slate-400">{{ formatCurrency(emp.taxbasicsalary) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-600 dark:text-slate-400">{{ formatCurrency(emp.excess90k) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-600 dark:text-slate-400">{{ formatCurrency(emp.taxsof) }}</td>
          <td class="p-2.5 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-cyan-50/5 dark:bg-cyan-950/5">{{ formatCurrency(emp.totaltaxcompincome) }}</td>

          <!-- PREVIOUS EMPLOYER -->
          <td class="p-2.5 text-slate-700 dark:text-slate-300 max-w-[120px] truncate" :title="emp.prev_employername ?? ''">{{ emp.prev_employername || '—' }}</td>
          <td class="p-2.5 font-mono text-center">{{ emp.prev_tin || '—' }}</td>
          <td class="p-2.5 text-right font-mono text-slate-700 dark:text-slate-300 bg-blue-50/5">{{ formatCurrency(emp.prev_gross_amount) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(emp.prev_nontaxincome) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(emp.prev_taxincome) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-100 dark:border-slate-700/50 bg-blue-50/5">{{ formatCurrency(emp.prev_wtax) }}</td>

          <!-- Combined -->
          <td class="p-3 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-indigo-50/5 dark:bg-indigo-950/5 text-indigo-650 dark:text-indigo-400">{{ formatCurrency(emp.total_taxable_combined) }}</td>

          <!-- Tax Due -->
          <td class="p-3 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/50">{{ formatCurrency(emp.tax_due) }}</td>

          <!-- Tax Withheld -->
          <td class="p-3 text-right font-mono border-r border-slate-100 dark:border-slate-700/50">{{ formatCurrency(emp.wtaxjannov) }}</td>

          <!-- Year-End Adjustment -->
          <td class="p-2.5 text-right font-mono text-rose-600 dark:text-rose-400 bg-rose-50/5">
            {{ emp.tax_payable > 0 ? formatCurrency(emp.tax_payable) : '0.00' }}
          </td>
          <td class="p-2.5 text-right font-mono text-emerald-600 dark:text-emerald-400 border-r border-slate-100 dark:border-slate-700/50 bg-rose-50/5">
            {{ emp.tax_refund > 0 ? formatCurrency(emp.tax_refund) : '0.00' }}
          </td>

          <!-- Adjusted Tax -->
          <td class="p-3 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/50 text-slate-800 dark:text-slate-200">{{ formatCurrency(emp.wtax) }}</td>

          <!-- Substituted Filing -->
          <td class="p-3 text-center">
            <span
              :class="[
                'inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-black uppercase border',
                emp.substituted_filing === 'Yes'
                  ? 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20'
                  : 'bg-amber-500/10 text-amber-600 border-amber-500/20'
              ]"
            >
              {{ emp.substituted_filing }}
            </span>
          </td>
        </tr>
      </tbody>

      <!-- Table Footer (Totals) -->
      <tfoot>
        <tr class="border-t-2 border-slate-250 dark:border-slate-650 bg-slate-100/80 dark:bg-slate-900/40 font-black">
          <td colspan="7" class="p-3 text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200 border-r border-slate-200 dark:border-slate-700/60">
            Total for Selection
          </td>
          <!-- Present Employer -->
          <td class="p-2.5 text-right font-mono text-slate-800 dark:text-slate-200">{{ formatCurrency(totals.gross_amount) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(totals.max90k) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(totals.deminimis) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(totals.gov_contri) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(totals.bs250kbelow) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-200 dark:border-slate-700/60 bg-cyan-50/5 dark:bg-cyan-950/5">{{ formatCurrency(totals.nontaxincome) }}</td>
          
          <td class="p-2.5 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.taxbasicsalary) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.excess90k) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.taxsof) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-200 dark:border-slate-700/60 bg-cyan-50/5 dark:bg-cyan-950/5">{{ formatCurrency(totals.totaltaxcompincome) }}</td>

          <!-- Previous Employer -->
          <td colspan="2" class="bg-blue-50/5"></td>
          <td class="p-2.5 text-right font-mono text-slate-700 dark:text-slate-300 bg-blue-50/5">{{ formatCurrency(totals.prev_gross_amount) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-500">{{ formatCurrency(totals.prev_nontaxincome) }}</td>
          <td class="p-2.5 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(totals.prev_taxincome) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-200 dark:border-slate-700/60 bg-blue-50/5">{{ formatCurrency(totals.prev_wtax) }}</td>

          <!-- Combined -->
          <td class="p-3 text-right font-mono text-indigo-650 dark:text-indigo-400 border-r border-slate-200 dark:border-slate-700/60 bg-indigo-50/5 dark:bg-indigo-950/5">{{ formatCurrency(totals.total_taxable_combined) }}</td>

          <!-- Tax Due -->
          <td class="p-3 text-right font-mono border-r border-slate-200 dark:border-slate-700/60">{{ formatCurrency(totals.tax_due) }}</td>

          <!-- Tax Withheld -->
          <td class="p-3 text-right font-mono border-r border-slate-200 dark:border-slate-700/60">{{ formatCurrency(totals.wtaxjannov) }}</td>

          <!-- Adjustments -->
          <td class="p-2.5 text-right font-mono text-rose-600 dark:text-rose-455 bg-rose-50/5">{{ formatCurrency(totals.tax_payable) }}</td>
          <td class="p-2.5 text-right font-mono text-emerald-600 dark:text-emerald-400 border-r border-slate-200 dark:border-slate-700/60 bg-rose-50/5">{{ formatCurrency(totals.tax_refund) }}</td>

          <!-- Adjusted Tax -->
          <td class="p-3 text-right font-mono border-r border-slate-200 dark:border-slate-700/60">{{ formatCurrency(totals.wtax) }}</td>

          <!-- Substituted Filing -->
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { formatCurrency } from '@/src/utils/currency';
import type { AlphalistSchedule1Employee, AlphalistSchedule1Totals } from '../types/types.alphalist_schedule_1';

defineProps<{
  employees: AlphalistSchedule1Employee[];
  totals: AlphalistSchedule1Totals;
}>();

function formatDateRange(start: string | null, end: string | null) {
  if (!start) return '—';
  const formatMD = (dStr: string) => {
    const parts = dStr.split('-');
    if (parts.length < 3) return dStr;
    return `${parts[1]}/${parts[2]}`; // MM/DD
  };
  return `${formatMD(start)} - ${end ? formatMD(end) : '12/31'}`;
}
</script>

<style scoped>
</style>
