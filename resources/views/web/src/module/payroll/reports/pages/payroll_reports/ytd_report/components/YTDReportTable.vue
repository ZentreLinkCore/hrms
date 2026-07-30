<template>
  <div ref="scroller"
    class="overflow-x-auto border border-slate-200/60 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'" @mousedown="onDragStart">
    <table class="min-w-[4300px] table-fixed divide-y divide-slate-200 dark:divide-slate-700">
      <thead>
        <!-- Top Level Grouped Headers -->
        <tr
          class="bg-slate-100 dark:bg-slate-900 border-b border-slate-205 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <th colspan="4" class="px-4 py-2 text-left bg-slate-50 dark:bg-slate-900/50">Employee Information</th>
          <th colspan="1"
            class="px-4 py-2 text-right bg-slate-50 dark:bg-slate-900/50 border-l border-slate-200 dark:border-slate-700">
            Earnings</th>
          <th colspan="4"
            class="px-4 py-2 text-center bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border-l border-slate-200 dark:border-slate-700">
            Non-Taxable / Exempt Benefits</th>
          <th colspan="1"
            class="px-4 py-2 text-right bg-emerald-500/5 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-l border-slate-200 dark:border-slate-700">
            Exclusions</th>
          <th colspan="4"
            class="px-4 py-2 text-center bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border-l border-slate-200 dark:border-slate-700">
            Taxable Current Compensation</th>
          <th colspan="6"
            class="px-4 py-2 text-center bg-blue-500/10 dark:bg-blue-500/20 text-blue-800 dark:text-blue-300 border-l border-slate-200 dark:border-slate-700">
            Previous Employer Details</th>
          <th colspan="10"
            class="px-4 py-2 text-center bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border-l border-slate-200 dark:border-slate-700">
            BIR Tax Annual Computation (Adjustments)</th>
          <th colspan="1"
            class="px-4 py-2 text-center border-l border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
            Control</th>
        </tr>

        <!-- Specific Column Headers -->
        <tr
          class="bg-slate-50 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700 text-[9px] font-black text-slate-500 dark:text-slate-450 uppercase tracking-wider">
          <!-- Identity -->
          <th class="w-40 px-4 py-3 text-left">Payroll Group</th>
          <th class="w-28 px-4 py-3 text-left">Emp No</th>
          <th class="w-56 px-4 py-3 text-left">Employee Name</th>
          <th class="w-40 px-4 py-3 text-left">Department</th>

          <!-- Earnings -->
          <th class="w-36 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700">Annual Gross</th>

          <!-- Non-taxable -->
          <th class="w-36 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700">13th Month (90K)</th>
          <th class="w-36 px-4 py-3 text-right">De Minimis</th>
          <th class="w-36 px-4 py-3 text-right">Salaries & Other</th>
          <th
            class="w-36 px-4 py-3 text-right font-bold text-emerald-800 dark:text-emerald-300 bg-emerald-500/5 dark:bg-emerald-500/10">
            Total Non-Taxable</th>

          <!-- Exclusion -->
          <th class="w-36 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700">Gov't Contri + Dues</th>

          <!-- Taxable -->
          <th class="w-36 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700">Taxable Basic</th>
          <th class="w-36 px-4 py-3 text-right">13th Month Taxable</th>
          <th class="w-36 px-4 py-3 text-right">Other Taxable</th>
          <th
            class="w-36 px-4 py-3 text-right font-bold text-emerald-800 dark:text-emerald-300 bg-emerald-500/5 dark:bg-emerald-500/10">
            Gross Taxable</th>

          <!-- Previous Employer -->
          <th
            class="w-32 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700 bg-blue-500/5 dark:bg-blue-500/10">
            Taxable Comp</th>
          <th class="w-32 px-4 py-3 text-right bg-blue-500/5 dark:bg-blue-500/10">Non-Taxable</th>
          <th class="w-32 px-4 py-3 text-right bg-blue-500/5 dark:bg-blue-500/10">Add Exclusion</th>
          <th class="w-36 px-4 py-3 text-right bg-blue-500/5 dark:bg-blue-500/10">13th Month (90K)</th>
          <th class="w-32 px-4 py-3 text-right bg-blue-500/5 dark:bg-blue-500/10">De Minimis</th>
          <th
            class="w-32 px-4 py-3 text-right font-bold text-blue-800 dark:text-blue-300 bg-blue-500/10 dark:bg-blue-500/20">
            Tax Withheld</th>

          <!-- BIR Annual Computation -->
          <th
            class="w-36 px-4 py-3 text-right border-l border-slate-200 dark:border-slate-700 bg-cyan-500/5 dark:bg-cyan-500/10">
            Taxable Net Income</th>
          <th class="w-36 px-4 py-3 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Bracket Minimum</th>
          <th class="w-32 px-4 py-3 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Excess</th>
          <th class="w-20 px-4 py-3 text-center bg-cyan-500/5 dark:bg-cyan-500/10">Rate (%)</th>
          <th class="w-32 px-4 py-3 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Tax on Excess</th>
          <th class="w-32 px-4 py-3 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Fixed Tax</th>
          <th class="w-36 px-4 py-3 text-right font-bold bg-cyan-500/5 dark:bg-cyan-500/10">Tax Due</th>
          <th class="w-36 px-4 py-3 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Withholding Tax</th>
          <th
            class="w-36 px-4 py-3 text-right font-bold text-emerald-650 dark:text-emerald-400 bg-emerald-500/5 dark:bg-emerald-500/15">
            Tax Refund</th>
          <th
            class="w-36 px-4 py-3 text-right font-bold text-rose-650 dark:text-rose-455 bg-rose-500/5 dark:bg-rose-500/15">
            Tax Payable</th>

          <!-- Control -->
          <th class="w-24 px-4 py-3 text-center border-l border-slate-200 dark:border-slate-700">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors">
          <!-- Identity -->
          <td class="px-4 py-3 text-xs font-semibold text-slate-700 dark:text-slate-200 truncate">{{ emp.payroll_group
            }}</td>
          <td class="px-4 py-3 text-xs font-bold font-mono text-slate-700 dark:text-slate-200">{{ emp.empid }}</td>
          <td class="px-4 py-3">
            <div class="flex flex-col min-w-0">
              <span class="text-xs font-black text-slate-800 dark:text-slate-200 truncate">{{ emp.fullname }}</span>
              <span class="text-[9px] font-bold text-slate-450 uppercase tracking-wider mt-0.5 truncate">{{ emp.position
                }}</span>
            </div>
          </td>
          <td class="px-4 py-3 text-xs font-semibold text-slate-650 dark:text-slate-350 truncate">{{ emp.unit || '-' }}
          </td>

          <!-- Annual Gross -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-700 dark:text-slate-300 border-l border-slate-100 dark:border-slate-700/60 bg-slate-50/40 dark:bg-slate-900/10">
            {{ formatCurrency(emp.annual_gross) }}</td>

          <!-- Non-taxable breakdown -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">
            {{ formatCurrency(emp.non_tax_13th) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.non_tax_de_minimis) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.non_tax_salaries) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/3 dark:bg-emerald-500/8">
            {{ formatCurrency(emp.non_tax_total) }}</td>

          <!-- Exclusion -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">
            {{ formatCurrency(emp.gov_union_dues) }}</td>

          <!-- Taxable Current -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-emerald-500/1">
            {{ formatCurrency(emp.taxable_basic) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.taxable_13th) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-emerald-500/1">
            {{ formatCurrency(emp.taxable_salaries) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/3 dark:bg-emerald-500/8">
            {{ formatCurrency(emp.taxable_gross) }}</td>

          <!-- Previous Employer -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 border-l border-slate-100 dark:border-slate-700/60 bg-blue-500/1">
            {{ formatCurrency(emp.prev_taxable) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-blue-500/1">
            {{ formatCurrency(emp.prev_non_taxable) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-blue-500/1">
            {{ formatCurrency(emp.prev_add_exclusion) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-blue-500/1">
            {{ formatCurrency(emp.prev_13th_exempt) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-blue-500/1">
            {{ formatCurrency(emp.prev_de_minimis) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-blue-650 dark:text-blue-400 bg-blue-500/3 dark:bg-blue-500/8">
            {{ formatCurrency(emp.prev_tax_withheld) }}</td>

          <!-- BIR tax annual computation -->
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-700 dark:text-slate-300 border-l border-slate-100 dark:border-slate-700/60 bg-cyan-500/1">
            {{ formatCurrency(emp.taxable_net_income) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-cyan-500/1">
            {{ formatCurrency(emp.bracket_minimum) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-cyan-500/1">
            {{ formatCurrency(emp.excess_over_minimum) }}</td>
          <td
            class="px-4 py-3 text-center text-xs font-semibold font-mono text-slate-700 dark:text-slate-300 bg-cyan-500/1">
            {{ emp.tax_rate }}%</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-cyan-500/1">
            {{ formatCurrency(emp.tax_on_excess) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-cyan-500/1">
            {{ formatCurrency(emp.fixed_tax) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-bold font-mono text-slate-805 dark:text-slate-205 bg-cyan-500/2 dark:bg-cyan-500/6">
            {{ formatCurrency(emp.tax_due) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-medium font-mono text-slate-600 dark:text-slate-400 bg-cyan-500/1">
            {{ formatCurrency(emp.ytd_tax_withheld) }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-black font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/2 dark:bg-emerald-500/8">
            {{ emp.tax_refund > 0 ? formatCurrency(emp.tax_refund) : '-' }}</td>
          <td
            class="px-4 py-3 text-right text-xs font-black font-mono text-rose-650 dark:text-rose-455 bg-rose-500/2 dark:bg-rose-500/8">
            {{ emp.tax_payable > 0 ? formatCurrency(emp.tax_payable) : '-' }}</td>

          <!-- Action -->
          <td
            class="px-4 py-3 text-center border-l border-slate-100 dark:border-slate-700/60 bg-slate-50/20 dark:bg-slate-900/10">
            <button type="button"
              class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700 hover:bg-cyan-500/10 hover:text-cyan-600 dark:hover:text-cyan-400 hover:border-cyan-500/20 text-slate-550 dark:text-slate-400 transition-colors mx-auto cursor-pointer"
              title="View Period Breakdown" @click="$emit('show-breakdown', emp)">
              <i class="mdi mdi-calendar-text text-sm"></i>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- Footer Totals -->
      <tfoot>
        <tr
          class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-205 dark:border-slate-700 text-xs">
          <td colspan="4" class="px-4 py-3 uppercase tracking-wider text-slate-700 dark:text-slate-350">
            Total <span class="text-[10px] font-bold text-slate-450">({{ totals.headcount }} Headcount)</span>
          </td>

          <!-- Annual Gross -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
            {{ formatCurrency(totals.annual_gross) }}</td>

          <!-- Non-taxable -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/1">
            {{ formatCurrency(totals.non_tax_13th) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.non_tax_de_minimis) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.non_tax_salaries) }}</td>
          <td
            class="px-4 py-3 text-right font-mono text-emerald-800 dark:text-emerald-350 bg-emerald-500/5 dark:bg-emerald-500/10">
            {{ formatCurrency(totals.non_tax_total) }}</td>

          <!-- Exclusion -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/1">
            {{ formatCurrency(totals.gov_union_dues) }}</td>

          <!-- Taxable -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-emerald-500/1">
            {{ formatCurrency(totals.taxable_basic) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.taxable_13th) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-emerald-500/1">{{
            formatCurrency(totals.taxable_salaries) }}</td>
          <td
            class="px-4 py-3 text-right font-mono text-emerald-800 dark:text-emerald-350 bg-emerald-500/5 dark:bg-emerald-500/10">
            {{ formatCurrency(totals.taxable_gross) }}</td>

          <!-- Prev Employer -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-blue-500/1">
            {{ formatCurrency(totals.prev_taxable) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-blue-500/1">{{
            formatCurrency(totals.prev_non_taxable) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-blue-500/1">{{
            formatCurrency(totals.prev_add_exclusion) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-blue-500/1">{{
            formatCurrency(totals.prev_13th_exempt) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-blue-500/1">{{
            formatCurrency(totals.prev_de_minimis) }}</td>
          <td class="px-4 py-3 text-right font-mono text-blue-800 dark:text-blue-350 bg-blue-500/5 dark:bg-blue-500/10">
            {{ formatCurrency(totals.prev_tax_withheld) }}</td>

          <!-- BIR Annual Computation -->
          <td
            class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 border-l border-slate-200 dark:border-slate-700 bg-cyan-500/1">
            {{ formatCurrency(totals.taxable_net_income) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-cyan-500/1">{{
            formatCurrency(totals.bracket_minimum) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-cyan-500/1">{{
            formatCurrency(totals.excess_over_minimum) }}</td>
          <td class="px-4 py-3 text-center font-mono bg-cyan-500/1">-</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-cyan-500/1">{{
            formatCurrency(totals.tax_on_excess) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-cyan-500/1">{{
            formatCurrency(totals.fixed_tax) }}</td>
          <td
            class="px-4 py-3 text-right font-mono text-slate-850 dark:text-slate-200 bg-cyan-500/3 dark:bg-cyan-500/8">
            {{ formatCurrency(totals.tax_due) }}</td>
          <td class="px-4 py-3 text-right font-mono text-slate-800 dark:text-slate-300 bg-cyan-500/1">{{
            formatCurrency(totals.ytd_tax_withheld) }}</td>
          <td
            class="px-4 py-3 text-right font-mono text-emerald-700 dark:text-emerald-455 bg-emerald-500/4 dark:bg-emerald-500/10">
            {{ formatCurrency(totals.tax_refund) }}</td>
          <td class="px-4 py-3 text-right font-mono text-rose-700 dark:text-rose-455 bg-rose-500/4 dark:bg-rose-500/10">
            {{ formatCurrency(totals.tax_payable) }}</td>

          <!-- Control -->
          <td class="px-4 py-3 border-l border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
            <!-- empty action --></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { YtdEmployeeRow, YtdReportTotals } from '../types/types.ytd_report';

defineProps<{
  employees: YtdEmployeeRow[];
  totals: YtdReportTotals;
}>();

defineEmits<{
  (e: 'show-breakdown', emp: YtdEmployeeRow): void;
}>();

// --- Click-and-drag horizontal scrolling ---
const scroller = ref<HTMLElement | null>(null);
const dragging = ref(false);
let startX = 0;
let startLeft = 0;

const onDragStart = (e: MouseEvent) => {
  if (e.button !== 0 || (e.target as HTMLElement).closest('button, a, input, select, textarea')) return;
  dragging.value = true;
  startX = e.pageX;
  startLeft = scroller.value ? scroller.value.scrollLeft : 0;
  window.addEventListener('mousemove', onDragMove);
  window.addEventListener('mouseup', onDragEnd);
};

const onDragMove = (e: MouseEvent) => {
  if (!dragging.value || !scroller.value) return;
  e.preventDefault();
  scroller.value.scrollLeft = startLeft - (e.pageX - startX);
};

const onDragEnd = () => {
  dragging.value = false;
  window.removeEventListener('mousemove', onDragMove);
  window.removeEventListener('mouseup', onDragEnd);
};

onBeforeUnmount(onDragEnd);
</script>
