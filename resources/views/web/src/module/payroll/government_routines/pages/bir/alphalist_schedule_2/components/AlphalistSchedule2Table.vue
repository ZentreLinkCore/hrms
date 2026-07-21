<template>
  <div class="w-full overflow-x-auto scrollbar-thin scrollbar-thumb-slate-350 dark:scrollbar-thumb-slate-600">
    <table class="w-full text-left border-collapse min-w-[3600px] text-[10px] border border-slate-200 dark:border-slate-700">
      <thead>
        <!-- Row 1: High Level Grouping -->
        <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-900/60 text-center">
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Seq.</th>
          <th rowspan="3" colspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Employee Name</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">TIN</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Status</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Region Assigned</th>
          <th colspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Period of Employment</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Reason of Separation</th>
          <th colspan="18" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400 bg-teal-50/20 dark:bg-teal-950/10">PRESENT EMPLOYER (MWE EXEMPTIONS)</th>
          <th colspan="13" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400 bg-blue-50/20 dark:bg-blue-950/10">PREVIOUS EMPLOYER</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400 bg-indigo-50/20 dark:bg-indigo-950/10">Total Taxable Combined</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Tax Due (Jan-Dec)</th>
          <th rowspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400">Tax Withheld (Jan-Nov)</th>
          <th colspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-black uppercase text-slate-500 dark:text-slate-400 bg-rose-50/20 dark:bg-rose-950/10">Year-End Adjustment</th>
          <th rowspan="3" class="p-2 font-black uppercase text-slate-500 dark:text-slate-400">Adjusted Tax Withheld</th>
        </tr>

        <!-- Row 2: Secondary Grouping -->
        <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/45 text-center text-[9px]">
          <!-- Period -->
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700">From (MM/DD)</th>
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700">To (MM/DD)</th>

          <!-- Present Employer -->
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-teal-50/10 dark:bg-teal-950/5">Gross Comp</th>
          <th colspan="14" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-teal-50/5">NON-TAXABLE / EXEMPT COMPENSATIONS (RA 9504)</th>
          <th colspan="3" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-teal-50/5">TAXABLE COMPENSATION</th>

          <!-- Previous Employer -->
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/10 dark:bg-blue-950/5">TIN</th>
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/10 dark:bg-blue-950/5">Status</th>
          <th colspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/5">Period of Employment</th>
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/10 dark:bg-blue-950/5">Reason Sep</th>
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/10 dark:bg-blue-950/5">Gross Comp</th>
          <th colspan="5" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/5">NON-TAXABLE</th>
          <th colspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-blue-50/5 border-r">TAXABLE</th>

          <!-- Adjustments -->
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-rose-50/10 dark:bg-rose-950/5">Payable / Dec</th>
          <th rowspan="2" class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold bg-rose-50/10 dark:bg-rose-950/5 border-r">Refunded</th>
        </tr>

        <!-- Row 3: Column Labels -->
        <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 text-[9px] text-center">
          <!-- Present MWE Exempt items -->
          <th class="p-1.5 font-semibold text-slate-400">SMW / Day</th>
          <th class="p-1.5 font-semibold text-slate-400">SMW / Month</th>
          <th class="p-1.5 font-semibold text-slate-400">SMW / Year</th>
          <th class="p-1.5 font-semibold text-slate-400">Factor Used</th>
          <th class="p-1.5 font-semibold text-slate-500 bg-teal-50/10 font-bold">SMW (Actual)</th>
          <th class="p-1.5 font-semibold text-slate-400">Holiday Pay</th>
          <th class="p-1.5 font-semibold text-slate-400">Overtime Pay</th>
          <th class="p-1.5 font-semibold text-slate-400">Night Diff</th>
          <th class="p-1.5 font-semibold text-slate-400">Hazard Pay</th>
          <th class="p-1.5 font-semibold text-slate-400">13th Month</th>
          <th class="p-1.5 font-semibold text-slate-400">De Minimis</th>
          <th class="p-1.5 font-semibold text-slate-400">Gov Contri</th>
          <th class="p-1.5 font-semibold text-slate-400">Other Forms</th>
          <th class="p-1.5 font-semibold text-slate-500 border-r border-slate-200 dark:border-slate-700 bg-teal-50/10 font-bold">Total Exempt</th>

          <!-- Present Taxable items -->
          <th class="p-1.5 font-semibold text-slate-400">13th Month Excess</th>
          <th class="p-1.5 font-semibold text-slate-400">Other Taxable</th>
          <th class="p-1.5 font-semibold text-slate-500 border-r border-slate-200 dark:border-slate-700 font-bold">Total Taxable</th>

          <!-- Previous Employer -->
          <th class="p-1.5 font-semibold text-slate-400">From</th>
          <th class="p-1.5 font-semibold text-slate-400">To</th>
          <th class="p-1.5 font-semibold text-slate-400">Basic (Exempt)</th>
          <th class="p-1.5 font-semibold text-slate-400">Holiday/OT/ND/Hz</th>
          <th class="p-1.5 font-semibold text-slate-400">13th Month</th>
          <th class="p-1.5 font-semibold text-slate-400">SSS/Gov/Other</th>
          <th class="p-1.5 font-semibold text-slate-500 border-r border-slate-200 dark:border-slate-700 font-bold">Total Exempt</th>
          
          <th class="p-1.5 font-semibold text-slate-400">Taxable Pay</th>
          <th class="p-1.5 font-semibold text-slate-500 border-r border-slate-200 dark:border-slate-700 font-bold">Total Taxable</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
        <tr
          v-for="(emp, index) in employees"
          :key="emp.id"
          class="hover:bg-slate-50/40 dark:hover:bg-slate-900/10 transition-colors"
        >
          <!-- Seq -->
          <td class="p-2.5 text-center font-mono border-r border-slate-100 dark:border-slate-700/50">{{ index + 1 }}</td>

          <!-- Employee Name -->
          <td class="p-2.5 font-bold text-slate-800 dark:text-slate-200">{{ emp.fullname }}</td>
          <td class="p-2.5 font-mono text-[9px] text-slate-400">{{ emp.empid }}</td>
          <td class="p-2.5 text-slate-500 border-r border-slate-100 dark:border-slate-700/50">{{ emp.position }}</td>

          <!-- TIN -->
          <td class="p-2.5 font-mono border-r border-slate-100 dark:border-slate-700/50">{{ emp.tin_no || '—' }}</td>

          <!-- Status & Region -->
          <td class="p-2.5 text-center font-semibold border-r border-slate-100 dark:border-slate-700/50">{{ emp.emp_status }}</td>
          <td class="p-2.5 text-center border-r border-slate-100 dark:border-slate-700/50 text-slate-550 dark:text-slate-400">NCR (Metro Manila)</td>

          <!-- Period -->
          <td class="p-2.5 text-center font-mono">{{ formatMMDD(emp.sdate) }}</td>
          <td class="p-2.5 text-center font-mono border-r border-slate-100 dark:border-slate-700/50">{{ formatMMDD(emp.edate) || '12/31' }}</td>
          
          <!-- Reason -->
          <td class="p-2.5 text-center border-r border-slate-100 dark:border-slate-700/50 text-slate-400">{{ emp.edate ? 'Resigned' : '—' }}</td>

          <!-- PRESENT EMPLOYER -->
          <td class="p-2 text-right font-mono font-bold">{{ formatCurrency(emp.gross_amount) }}</td>
          
          <!-- Rates -->
          <td class="p-2 text-right font-mono text-slate-455">{{ formatCurrency(emp.smw_day) }}</td>
          <td class="p-2 text-right font-mono text-slate-455">{{ formatCurrency(emp.smw_month) }}</td>
          <td class="p-2 text-right font-mono text-slate-455">{{ formatCurrency(emp.smw_year) }}</td>
          <td class="p-2 text-center font-mono text-slate-455">{{ emp.factor }}</td>
          
          <!-- Exempt components -->
          <td class="p-2 text-right font-mono font-bold bg-teal-50/5 dark:bg-teal-950/5">{{ formatCurrency(emp.basic_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.holiday_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.ot_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.night_diff_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.hazard_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.max90k) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.deminimis) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.gov_contri) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.nontaxsof) }}</td>
          <td class="p-2 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-teal-50/5 dark:bg-teal-950/5 text-teal-750 dark:text-teal-400">{{ formatCurrency(emp.nontaxincome) }}</td>

          <!-- Taxable components -->
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-400">{{ formatCurrency(emp.excess90k) }}</td>
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-400">{{ formatCurrency(emp.taxsof) }}</td>
          <td class="p-2 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-teal-50/5 dark:bg-teal-950/5">{{ formatCurrency(emp.totaltaxcompincome) }}</td>

          <!-- PREVIOUS EMPLOYER -->
          <td class="p-2 text-center font-mono">{{ emp.prev_tin || '—' }}</td>
          <td class="p-2 text-center text-slate-500">—</td>
          <td class="p-2 text-center font-mono">{{ formatMMDD(emp.sdate) }}</td>
          <td class="p-2 text-center font-mono border-r border-slate-100 dark:border-slate-700/50">12/31</td>
          <td class="p-2 text-center border-r border-slate-100 dark:border-slate-700/50 text-slate-400">—</td>
          
          <td class="p-2 text-right font-mono text-slate-750 dark:text-slate-350 bg-blue-50/5">{{ formatCurrency(emp.prev_gross_amount) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.prev_gross_amount - emp.prev_nontaxincome) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">0.00</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.prev_13th_month_pay ?? 0) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(emp.prev_wtax) }}</td>
          <td class="p-2 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/50 bg-blue-50/5 text-slate-750 dark:text-slate-350">{{ formatCurrency(emp.prev_nontaxincome) }}</td>
          
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-400">{{ formatCurrency(emp.prev_taxincome) }}</td>
          <td class="p-2 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-blue-50/5">{{ formatCurrency(emp.prev_taxincome) }}</td>

          <!-- Combined -->
          <td class="p-2.5 text-right font-mono font-black border-r border-slate-100 dark:border-slate-700/50 bg-indigo-50/5 dark:bg-indigo-950/5 text-indigo-650 dark:text-indigo-400">{{ formatCurrency(emp.total_taxable_combined) }}</td>

          <!-- Tax due / Withheld -->
          <td class="p-2.5 text-right font-mono font-bold border-r border-slate-100 dark:border-slate-700/50">{{ formatCurrency(emp.tax_due) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-100 dark:border-slate-700/50">{{ formatCurrency(emp.wtaxjannov) }}</td>

          <!-- Adjustments -->
          <td class="p-2 text-right font-mono text-rose-600 dark:text-rose-400 bg-rose-50/5">
            {{ emp.tax_payable > 0 ? formatCurrency(emp.tax_payable) : '0.00' }}
          </td>
          <td class="p-2 text-right font-mono text-emerald-600 dark:text-emerald-400 border-r border-slate-100 dark:border-slate-700/50 bg-rose-50/5">
            {{ emp.tax_refund > 0 ? formatCurrency(emp.tax_refund) : '0.00' }}
          </td>

          <!-- Adjusted tax -->
          <td class="p-2.5 text-right font-mono font-bold text-slate-800 dark:text-slate-200">{{ formatCurrency(emp.wtax) }}</td>
        </tr>
      </tbody>

      <!-- Table Footer (Totals) -->
      <tfoot>
        <tr class="border-t-2 border-slate-250 dark:border-slate-650 bg-slate-100 dark:bg-slate-900/40 font-black">
          <td colspan="9" class="p-2.5 text-xs font-black uppercase border-r border-slate-200 dark:border-slate-700">
            Total MWE Compensation
          </td>
          <!-- Present Employer -->
          <td class="p-2 text-right font-mono text-slate-800 dark:text-slate-200">{{ formatCurrency(totals.gross_amount) }}</td>
          <td colspan="4" class="bg-teal-50/5"></td>
          <td class="p-2 text-right font-mono text-teal-750 dark:text-teal-400 bg-teal-50/5 dark:bg-teal-950/5">{{ formatCurrency(totals.basic_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.holiday_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.ot_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.night_diff_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.hazard_pay_exempt) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.max90k) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.deminimis) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.gov_contri) }}</td>
          <td class="p-2 text-right font-mono text-slate-500">{{ formatCurrency(totals.nontaxsof) }}</td>
          <td class="p-2 text-right font-mono border-r border-slate-200 dark:border-slate-700 bg-teal-50/5 dark:bg-teal-950/5 text-teal-750 dark:text-teal-400">{{ formatCurrency(totals.nontaxincome) }}</td>
          
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.excess90k) }}</td>
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.taxsof) }}</td>
          <td class="p-2 text-right font-mono border-r border-slate-200 dark:border-slate-700 bg-teal-50/5 dark:bg-teal-950/5 text-slate-800 dark:text-slate-200">{{ formatCurrency(totals.totaltaxcompincome) }}</td>

          <!-- Previous Employer -->
          <td colspan="5" class="bg-blue-50/5"></td>
          <td class="p-2 text-right font-mono text-slate-700 dark:text-slate-350 bg-blue-50/5">{{ formatCurrency(totals.prev_gross_amount) }}</td>
          <td colspan="4" class="bg-blue-50/5"></td>
          <td class="p-2 text-right font-mono border-r border-slate-200 dark:border-slate-700 bg-blue-50/5 text-slate-750 dark:text-slate-350">{{ formatCurrency(totals.prev_nontaxincome) }}</td>
          
          <td class="p-2 text-right font-mono text-slate-650 dark:text-slate-455">{{ formatCurrency(totals.prev_taxincome) }}</td>
          <td class="p-2 text-right font-mono border-r border-slate-200 dark:border-slate-700 bg-blue-50/5 text-slate-800 dark:text-slate-200">{{ formatCurrency(totals.prev_taxincome) }}</td>

          <!-- Combined -->
          <td class="p-2.5 text-right font-mono text-indigo-650 dark:text-indigo-400 border-r border-slate-200 dark:border-slate-700 bg-indigo-50/5 dark:bg-indigo-950/5">{{ formatCurrency(totals.total_taxable_combined) }}</td>

          <!-- Adjustments -->
          <td class="p-2.5 text-right font-mono border-r border-slate-200 dark:border-slate-700">{{ formatCurrency(totals.tax_due) }}</td>
          <td class="p-2.5 text-right font-mono border-r border-slate-200 dark:border-slate-700">{{ formatCurrency(totals.wtaxjannov) }}</td>
          
          <td class="p-2 text-right font-mono text-rose-600 dark:text-rose-455 bg-rose-50/5">{{ formatCurrency(totals.tax_payable) }}</td>
          <td class="p-2 text-right font-mono border-r border-slate-200 dark:border-slate-700 bg-rose-50/5 text-emerald-600 dark:text-emerald-400">{{ formatCurrency(totals.tax_refund) }}</td>

          <!-- Adjusted tax -->
          <td class="p-2.5 text-right font-mono font-bold">{{ formatCurrency(totals.wtax) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { formatCurrency } from '@/src/utils/currency';
import type { AlphalistSchedule2Employee, AlphalistSchedule2Totals } from '../types/types.alphalist_schedule_2';

defineProps<{
  employees: AlphalistSchedule2Employee[];
  totals: AlphalistSchedule2Totals;
}>();

function formatMMDD(dStr: string | null) {
  if (!dStr) return '';
  const parts = dStr.split('-');
  if (parts.length < 3) return dStr;
  return `${parts[1]}/${parts[2]}`; // MM/DD
}
</script>

<style scoped>
</style>
