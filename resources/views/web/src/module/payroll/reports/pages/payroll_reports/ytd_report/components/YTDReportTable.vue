<template>
  <div
    ref="scroller"
    class="overflow-x-auto overflow-y-auto max-h-[640px] border border-slate-200/80 dark:border-slate-700/80 rounded-xl bg-white dark:bg-slate-800 select-none transition-colors"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
    @mousedown="onDragStart"
  >
    <table class="min-w-[4300px] table-fixed divide-y divide-slate-200 dark:divide-slate-700 text-xs">
      <!-- 2-TIER STICKY HEADER -->
      <thead class="sticky top-0 z-30 shadow-xs">
        <!-- Tier 1: Top Level Grouped Headers -->
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-300">
          <th
            rowspan="2"
            class="sticky top-0 left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            Emp No
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[90px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            Employee Name
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[310px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r-2 border-b border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 130px; min-width: 130px;"
          >
            Department
          </th>

          <th colspan="1" class="px-3 py-2 text-right bg-slate-50 dark:bg-slate-900/50 border-r border-slate-200 dark:border-slate-700">Earnings</th>
          <th colspan="4" class="px-3 py-2 text-center bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border-r border-slate-200 dark:border-slate-700">Non-Taxable / Exempt Benefits</th>
          <th colspan="1" class="px-3 py-2 text-right bg-emerald-500/5 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-r border-slate-200 dark:border-slate-700">Exclusions</th>
          <th colspan="4" class="px-3 py-2 text-center bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border-r border-slate-200 dark:border-slate-700">Taxable Current Compensation</th>
          <th colspan="6" class="px-3 py-2 text-center bg-blue-500/10 dark:bg-blue-500/20 text-blue-800 dark:text-blue-300 border-r border-slate-200 dark:border-slate-700">Previous Employer Details</th>
          <th colspan="10" class="px-3 py-2 text-center bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 border-r border-slate-200 dark:border-slate-700">BIR Tax Annual Computation (Adjustments)</th>
          <th rowspan="2" class="px-3 py-2 text-center border-l border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50" style="width: 90px; min-width: 90px;">Control</th>
        </tr>

        <!-- Tier 2: Specific Column Headers -->
        <tr class="bg-slate-50 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black text-slate-600 dark:text-slate-300 uppercase tracking-wider">
          <!-- Earnings -->
          <th class="w-36 px-3 py-2 text-right border-r border-slate-200 dark:border-slate-700">Annual Gross</th>

          <!-- Non-taxable -->
          <th class="w-36 px-3 py-2 text-right">13th Month (90K)</th>
          <th class="w-36 px-3 py-2 text-right">De Minimis</th>
          <th class="w-36 px-3 py-2 text-right">Salaries &amp; Other</th>
          <th class="w-36 px-3 py-2 text-right font-black text-emerald-700 dark:text-emerald-300 bg-emerald-500/10 dark:bg-emerald-500/20 border-r border-slate-200 dark:border-slate-700">Total Non-Taxable</th>

          <!-- Exclusion -->
          <th class="w-36 px-3 py-2 text-right border-r border-slate-200 dark:border-slate-700">Gov't Contri + Dues</th>

          <!-- Taxable -->
          <th class="w-36 px-3 py-2 text-right">Taxable Basic</th>
          <th class="w-36 px-3 py-2 text-right">13th Month Taxable</th>
          <th class="w-36 px-3 py-2 text-right">Other Taxable</th>
          <th class="w-36 px-3 py-2 text-right font-black text-emerald-700 dark:text-emerald-300 bg-emerald-500/10 dark:bg-emerald-500/20 border-r border-slate-200 dark:border-slate-700">Gross Taxable</th>

          <!-- Previous Employer -->
          <th class="w-32 px-3 py-2 text-right bg-blue-500/5 dark:bg-blue-500/10">Taxable Comp</th>
          <th class="w-32 px-3 py-2 text-right bg-blue-500/5 dark:bg-blue-500/10">Non-Taxable</th>
          <th class="w-32 px-3 py-2 text-right bg-blue-500/5 dark:bg-blue-500/10">Add Exclusion</th>
          <th class="w-36 px-3 py-2 text-right bg-blue-500/5 dark:bg-blue-500/10">13th Month (90K)</th>
          <th class="w-32 px-3 py-2 text-right bg-blue-500/5 dark:bg-blue-500/10">De Minimis</th>
          <th class="w-32 px-3 py-2 text-right font-black text-blue-700 dark:text-blue-300 bg-blue-500/15 dark:bg-blue-500/25 border-r border-slate-200 dark:border-slate-700">Tax Withheld</th>

          <!-- BIR Annual Computation -->
          <th class="w-36 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Taxable Net Income</th>
          <th class="w-36 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Bracket Minimum</th>
          <th class="w-32 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Excess</th>
          <th class="w-20 px-3 py-2 text-center bg-cyan-500/5 dark:bg-cyan-500/10">Rate (%)</th>
          <th class="w-32 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Tax on Excess</th>
          <th class="w-32 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Fixed Tax</th>
          <th class="w-36 px-3 py-2 text-right font-black bg-cyan-500/10 dark:bg-cyan-500/20">Tax Due</th>
          <th class="w-36 px-3 py-2 text-right bg-cyan-500/5 dark:bg-cyan-500/10">Withholding Tax</th>
          <th class="w-36 px-3 py-2 text-right font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/10 dark:bg-emerald-500/20">Tax Refund</th>
          <th class="w-36 px-3 py-2 text-right font-black text-rose-700 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/20 border-r border-slate-200 dark:border-slate-700">Tax Payable</th>
        </tr>
      </thead>

      <!-- BODY ROWS -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 bg-white dark:bg-slate-800">
        <tr
          v-for="emp in employees"
          :key="emp.empid"
          class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
        >
          <!-- Emp No (Sticky Left 0) -->
          <td
            class="sticky left-0 z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 font-mono text-xs font-bold text-slate-700 dark:text-slate-200 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            {{ emp.empid }}
          </td>

          <!-- Employee Name + Avatar Initials (Sticky Left 90px) -->
          <td
            class="sticky left-[90px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <!-- Avatar Circle with Initial Profile Composable -->
              <div class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500/20 to-teal-500/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-black text-[10px] shrink-0 border border-cyan-500/30">
                {{ getInitials(emp.fullname) }}
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</span>
                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-450 uppercase truncate mt-0.5">
                  {{ emp.position || '—' }} &bull; <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.payroll_group || 'Regular' }}</span>
                </span>
              </div>
            </div>
          </td>

          <!-- Department (Sticky Left 310px) -->
          <td
            class="sticky left-[310px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 text-xs font-medium text-slate-600 dark:text-slate-300 border-r-2 border-slate-250 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.06)] truncate"
            style="width: 130px; min-width: 130px;"
          >
            {{ emp.unit || '-' }}
          </td>

          <!-- Annual Gross -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-700 dark:text-slate-300 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.annual_gross) }}
          </td>

          <!-- Non-taxable breakdown -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.non_tax_13th) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.non_tax_de_minimis) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.non_tax_salaries) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-bold font-mono text-emerald-700 dark:text-emerald-400 bg-emerald-500/5 dark:bg-emerald-500/10 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.non_tax_total) }}
          </td>

          <!-- Exclusion -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.gov_union_dues) }}
          </td>

          <!-- Taxable Current -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.taxable_basic) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.taxable_13th) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.taxable_salaries) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-bold font-mono text-emerald-700 dark:text-emerald-400 bg-emerald-500/5 dark:bg-emerald-500/10 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.taxable_gross) }}
          </td>

          <!-- Previous Employer -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 bg-blue-500/5 dark:bg-blue-500/10 tabular-nums">{{ formatCurrency(emp.prev_taxable) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 bg-blue-500/5 dark:bg-blue-500/10 tabular-nums">{{ formatCurrency(emp.prev_non_taxable) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 bg-blue-500/5 dark:bg-blue-500/10 tabular-nums">{{ formatCurrency(emp.prev_add_exclusion) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 bg-blue-500/5 dark:bg-blue-500/10 tabular-nums">{{ formatCurrency(emp.prev_13th_exempt) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 bg-blue-500/5 dark:bg-blue-500/10 tabular-nums">{{ formatCurrency(emp.prev_de_minimis) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-bold font-mono text-blue-700 dark:text-blue-400 bg-blue-500/10 dark:bg-blue-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.prev_tax_withheld) }}
          </td>

          <!-- BIR tax annual computation -->
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(emp.taxable_net_income) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.bracket_minimum) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.excess_over_minimum) }}</td>
          <td class="px-3 py-2.5 text-center text-xs font-mono font-semibold text-slate-700 dark:text-slate-300 tabular-nums">{{ emp.tax_rate }}%</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.tax_on_excess) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.fixed_tax) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-bold font-mono text-slate-900 dark:text-white bg-cyan-500/10 dark:bg-cyan-500/20 tabular-nums">{{ formatCurrency(emp.tax_due) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-mono font-medium text-slate-600 dark:text-slate-400 tabular-nums">{{ formatCurrency(emp.ytd_tax_withheld) }}</td>
          <td class="px-3 py-2.5 text-right text-xs font-black font-mono text-emerald-700 dark:text-emerald-400 bg-emerald-500/10 dark:bg-emerald-500/20 tabular-nums">
            {{ emp.tax_refund > 0 ? formatCurrency(emp.tax_refund) : '-' }}
          </td>
          <td class="px-3 py-2.5 text-right text-xs font-black font-mono text-rose-700 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ emp.tax_payable > 0 ? formatCurrency(emp.tax_payable) : '-' }}
          </td>

          <!-- Action -->
          <td class="px-3 py-2.5 text-center">
            <button
              type="button"
              class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700 hover:bg-cyan-500/10 hover:text-cyan-600 dark:hover:text-cyan-400 hover:border-cyan-500/20 text-slate-500 dark:text-slate-400 transition-colors mx-auto cursor-pointer"
              title="View Period Breakdown"
              @click="$emit('show-breakdown', emp)"
            >
              <i class="mdi mdi-calendar-text text-sm"></i>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- FOOTER TOTALS -->
      <tfoot class="sticky bottom-0 z-30 bg-slate-100 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-600 shadow-md">
        <tr class="font-black text-slate-800 dark:text-slate-100 text-xs">
          <td
            colspan="3"
            class="sticky left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-3 uppercase tracking-wider border-r-2 border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 440px; min-width: 440px;"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-black text-slate-800 dark:text-white">FILTERED TOTALS</span>
              <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                {{ totals.headcount }} Headcount
              </span>
            </div>
          </td>

          <!-- Annual Gross -->
          <td class="px-3 py-3 text-right font-mono text-xs font-bold text-slate-800 dark:text-slate-200 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.annual_gross) }}
          </td>

          <!-- Non-taxable -->
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.non_tax_13th) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.non_tax_de_minimis) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.non_tax_salaries) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/15 dark:bg-emerald-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.non_tax_total) }}
          </td>

          <!-- Exclusion -->
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.gov_union_dues) }}
          </td>

          <!-- Taxable -->
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.taxable_basic) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.taxable_13th) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.taxable_salaries) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/15 dark:bg-emerald-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.taxable_gross) }}
          </td>

          <!-- Prev Employer -->
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.prev_taxable) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.prev_non_taxable) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.prev_add_exclusion) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.prev_13th_exempt) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.prev_de_minimis) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-blue-700 dark:text-blue-400 bg-blue-500/15 dark:bg-blue-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.prev_tax_withheld) }}
          </td>

          <!-- BIR Annual Computation -->
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.taxable_net_income) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.bracket_minimum) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.excess_over_minimum) }}</td>
          <td class="px-3 py-3 text-center font-mono text-xs text-slate-700 dark:text-slate-300">-</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.tax_on_excess) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.fixed_tax) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-slate-900 dark:text-white bg-cyan-500/15 dark:bg-cyan-500/25 tabular-nums">{{ formatCurrency(totals.tax_due) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs text-slate-700 dark:text-slate-300 tabular-nums">{{ formatCurrency(totals.ytd_tax_withheld) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/15 dark:bg-emerald-500/25 tabular-nums">{{ formatCurrency(totals.tax_refund) }}</td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-rose-700 dark:text-rose-400 bg-rose-500/15 dark:bg-rose-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.tax_payable) }}
          </td>

          <!-- Control -->
          <td class="px-3 py-3 bg-slate-100 dark:bg-slate-900"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { YtdEmployeeRow, YtdReportTotals } from '../types/types.ytd_report';

defineProps<{
  employees: YtdEmployeeRow[];
  totals: YtdReportTotals;
}>();

defineEmits<{
  (e: 'show-breakdown', emp: YtdEmployeeRow): void;
}>();

const { getInitials } = useInitialProfile();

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
