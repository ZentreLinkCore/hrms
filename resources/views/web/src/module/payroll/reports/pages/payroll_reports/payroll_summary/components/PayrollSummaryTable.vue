<template>
  <div
    ref="scroller"
    class="overflow-x-auto overflow-y-auto max-h-[620px] border border-slate-200/80 dark:border-slate-700/80 rounded-xl bg-white dark:bg-slate-800 select-none transition-colors"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
    @mousedown="onDragStart"
  >
    <table class="min-w-[2455px] table-fixed divide-y divide-slate-200 dark:divide-slate-700 text-xs">
      <!-- 2-TIER ALIGNED HEADER -->
      <thead class="sticky top-0 z-20 shadow-xs">
        <!-- Tier 1: Category Group Banner -->
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-300">
          <th
            colspan="4"
            class="sticky left-0 z-30 bg-slate-100 dark:bg-slate-900 border-r border-slate-200 dark:border-slate-700 text-center py-2 px-3"
            style="width: 590px; min-width: 590px;"
          >
            <div class="flex items-center justify-center gap-1.5 text-slate-700 dark:text-slate-200">
              <i class="mdi mdi-account-box-outline text-sm"></i>
              <span>Employee Information</span>
            </div>
          </th>

          <th
            colspan="6"
            class="bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border-r border-slate-200 dark:border-slate-700 text-center py-2 px-3"
          >
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-cash-plus text-sm text-emerald-600 dark:text-emerald-400"></i>
              <span>Gross Earnings Breakdown</span>
            </div>
          </th>

          <th
            colspan="8"
            class="bg-rose-500/10 dark:bg-rose-500/20 text-rose-800 dark:text-rose-300 border-r border-slate-200 dark:border-slate-700 text-center py-2 px-3"
          >
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-cash-minus text-sm text-rose-600 dark:text-rose-400"></i>
              <span>Statutory & Other Deductions</span>
            </div>
          </th>

          <th
            colspan="2"
            class="bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-800 dark:text-cyan-300 text-center py-2 px-3"
          >
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-check-decagram-outline text-sm text-cyan-600 dark:text-cyan-400"></i>
              <span>Net Pay & Actions</span>
            </div>
          </th>
        </tr>

        <!-- Tier 2: Column Titles -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <!-- Identity Sticky Cols -->
          <th
            class="sticky left-0 z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2.5 text-left border-r border-slate-200 dark:border-slate-700"
            style="width: 100px; min-width: 100px;"
          >
            Emp No
          </th>
          <th
            class="sticky left-[100px] z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2.5 text-left border-r border-slate-200 dark:border-slate-700 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.06)]"
            style="width: 220px; min-width: 220px;"
          >
            Employee Name
          </th>
          <th class="px-3 py-2.5 text-left" style="width: 160px; min-width: 160px;">Department</th>
          <th class="px-3 py-2.5 text-center border-r border-slate-200 dark:border-slate-700" style="width: 110px; min-width: 110px;">Tax Status</th>

          <!-- Earnings -->
          <th class="px-3 py-2.5 text-right bg-emerald-500/5 dark:bg-emerald-500/10" style="width: 130px; min-width: 130px;">Basic Salary</th>
          <th class="px-3 py-2.5 text-right bg-emerald-500/5 dark:bg-emerald-500/10" style="width: 110px; min-width: 110px;">Misc.</th>
          <th class="px-3 py-2.5 text-right bg-emerald-500/5 dark:bg-emerald-500/10" style="width: 110px; min-width: 110px;">Overtime</th>
          <th class="px-3 py-2.5 text-right bg-emerald-500/5 dark:bg-emerald-500/10" style="width: 140px; min-width: 140px;">Total Taxable</th>
          <th class="px-3 py-2.5 text-right bg-emerald-500/5 dark:bg-emerald-500/10" style="width: 130px; min-width: 130px;">Non-Taxable</th>
          <th class="px-3 py-2.5 text-right bg-emerald-500/15 dark:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 font-black border-r border-slate-200 dark:border-slate-700" style="width: 145px; min-width: 145px;">
            Gross Income
          </th>

          <!-- Deductions -->
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 110px; min-width: 110px;">SSS</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 110px; min-width: 110px;">WISP</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 110px; min-width: 110px;">HDMF</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 110px; min-width: 110px;">PHIC</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 140px; min-width: 140px;">Withholding Tax</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 110px; min-width: 110px;">Loans</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/5 dark:bg-rose-500/10" style="width: 130px; min-width: 130px;">Other Ded.</th>
          <th class="px-3 py-2.5 text-right bg-rose-500/15 dark:bg-rose-500/25 text-rose-700 dark:text-rose-300 font-black border-r border-slate-200 dark:border-slate-700" style="width: 145px; min-width: 145px;">
            Total Deduction
          </th>

          <!-- Net & Actions -->
          <th class="px-3 py-2.5 text-right bg-cyan-500/15 dark:bg-cyan-500/25 text-cyan-700 dark:text-cyan-300 font-black border-r border-slate-200 dark:border-slate-700" style="width: 145px; min-width: 145px;">
            Net Pay
          </th>
          <th class="px-3 py-2.5 text-center" style="width: 90px; min-width: 90px;">Actions</th>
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
            class="sticky left-0 z-10 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 text-xs font-mono font-bold text-slate-700 dark:text-slate-200 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 100px; min-width: 100px;"
          >
            {{ emp.empid }}
          </td>

          <!-- Employee Name (Sticky Left 100px) -->
          <td
            class="sticky left-[100px] z-10 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 border-r border-slate-200/60 dark:border-slate-700 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.06)]"
            style="width: 220px; min-width: 220px;"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <img
                v-if="hasCustomProfile((emp as any).profile)"
                :src="getProfileImage((emp as any).profile)"
                :alt="emp.fullname"
                class="w-7 h-7 rounded-full object-cover shrink-0 border border-cyan-500/30 shadow-xs"
              />
              <div
                v-else
                class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500/20 to-teal-500/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-black text-[10px] shrink-0 border border-cyan-500/30"
              >
                {{ getInitials(emp.fullname) }}
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</span>
                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-450 uppercase truncate mt-0.5">
                  {{ emp.position || '—' }} &bull; <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.paygroup || 'General' }}</span>
                </span>
              </div>
            </div>
          </td>

          <!-- Department -->
          <td class="px-3 py-2.5 text-xs font-medium text-slate-600 dark:text-slate-300 truncate" style="width: 160px; min-width: 160px;">
            {{ emp.unit || '—' }}
          </td>

          <!-- Tax Status -->
          <td class="px-3 py-2.5 text-center text-xs font-medium text-slate-600 dark:text-slate-300 border-r border-slate-200/60 dark:border-slate-700" style="width: 110px; min-width: 110px;">
            <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-md text-[10px] font-mono font-bold">
              {{ emp.tax_status || 'Z' }}
            </span>
          </td>

          <!-- Earnings Amounts -->
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-emerald-500/2 dark:bg-emerald-500/5 tabular-nums">
            {{ formatCurrency(emp.basic_pay) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-emerald-500/2 dark:bg-emerald-500/5 tabular-nums">
            {{ formatCurrency(emp.misc) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-emerald-500/2 dark:bg-emerald-500/5 tabular-nums">
            {{ formatCurrency(emp.ot_pay) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-emerald-500/2 dark:bg-emerald-500/5 tabular-nums">
            {{ formatCurrency(emp.total_taxable) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-emerald-500/2 dark:bg-emerald-500/5 tabular-nums">
            {{ formatCurrency(emp.non_taxable) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-500/10 dark:bg-emerald-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.gross_pay) }}
          </td>

          <!-- Deductions Amounts -->
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.sss) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.sss_wisp) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.pagibig) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.philhealth) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.withholding_tax) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.loans) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs text-slate-700 dark:text-slate-300 bg-rose-500/2 dark:bg-rose-500/5 tabular-nums">
            {{ formatCurrency(emp.other_deductions) }}
          </td>
          <td class="px-3 py-2.5 text-right font-mono text-xs font-bold text-rose-700 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.total_deductions) }}
          </td>

          <!-- Net Pay Result -->
          <td class="px-3 py-2.5 text-right font-mono text-xs font-black text-cyan-700 dark:text-cyan-400 bg-cyan-500/10 dark:bg-cyan-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.net_pay) }}
          </td>

          <!-- Actions -->
          <td class="px-3 py-2.5 text-center">
            <button
              type="button"
              class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-cyan-50 dark:hover:bg-cyan-950/40 hover:text-cyan-600 dark:hover:text-cyan-400 text-slate-500 dark:text-slate-400 transition-colors cursor-pointer"
              title="View Payslip Breakdown"
              @click="$emit('show-breakdown', emp)"
            >
              <i class="mdi mdi-file-document-outline text-sm"></i>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- FOOTER TOTALS ROW -->
      <tfoot class="sticky bottom-0 z-20 bg-slate-100 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-600 shadow-md">
        <tr class="font-black text-slate-800 dark:text-slate-100 text-xs">
          <!-- Colspan 4 for sticky identity summary -->
          <td
            colspan="4"
            class="sticky left-0 z-30 bg-slate-100 dark:bg-slate-900 px-3 py-3 uppercase tracking-wider border-r border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 590px; min-width: 590px;"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-black text-slate-800 dark:text-white">FILTERED TOTALS</span>
              <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                {{ totals.headcount || employees.length }} Headcount
              </span>
            </div>
          </td>

          <!-- Earnings Totals -->
          <td class="px-3 py-3 text-right font-mono text-xs bg-emerald-500/5 dark:bg-emerald-500/10 tabular-nums">
            {{ formatCurrency(totals.basic_pay) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-emerald-500/5 dark:bg-emerald-500/10 tabular-nums">
            {{ formatCurrency(totals.misc) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-emerald-500/5 dark:bg-emerald-500/10 tabular-nums">
            {{ formatCurrency(totals.ot_pay) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-emerald-500/5 dark:bg-emerald-500/10 tabular-nums">
            {{ formatCurrency(totals.total_taxable) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-emerald-500/5 dark:bg-emerald-500/10 tabular-nums">
            {{ formatCurrency(totals.non_taxable) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/15 dark:bg-emerald-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.total_gross) }}
          </td>

          <!-- Deductions Totals -->
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.sss) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.sss_wisp) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.pagibig) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.philhealth) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.withholding_tax) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.loans) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs bg-rose-500/5 dark:bg-rose-500/10 tabular-nums">
            {{ formatCurrency(totals.other_deductions) }}
          </td>
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-rose-700 dark:text-rose-400 bg-rose-500/15 dark:bg-rose-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.total_deductions) }}
          </td>

          <!-- Net Pay Total -->
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-cyan-700 dark:text-cyan-400 bg-cyan-500/15 dark:bg-cyan-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(totals.total_net) }}
          </td>

          <!-- Actions Empty Cell -->
          <td class="px-3 py-3 text-center bg-slate-100 dark:bg-slate-900"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { PayrollSummaryRow, PayrollSummaryTotals } from '../types/types.payroll_summary';

defineProps<{
  employees: PayrollSummaryRow[];
  totals: PayrollSummaryTotals;
}>();

defineEmits<{
  (e: 'show-breakdown', employee: PayrollSummaryRow): void;
}>();

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

// --- Click-and-drag horizontal scrolling -----------------------------------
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
