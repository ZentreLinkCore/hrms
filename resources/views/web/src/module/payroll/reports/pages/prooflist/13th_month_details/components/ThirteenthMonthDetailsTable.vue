<template>
  <div ref="tableContainer" class="overflow-x-auto w-full scrollbar-thin grow cursor-grab active:cursor-grabbing"
    @mousedown="handleMouseDown" @mouseleave="handleMouseLeave" @mouseup="handleMouseUp" @mousemove="handleMouseMove">
    <table class="w-full text-left border-collapse">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <th rowspan="2"
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px] align-bottom">
            Employee
          </th>
          <th rowspan="2"
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px] align-bottom">
            Hire Date
          </th>

          <th colspan="2"
            class="p-2 text-center text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 border-l border-slate-200 dark:border-slate-700">
            Annual Rate
          </th>
          <th colspan="1"
            class="p-2 text-center text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 border-l border-slate-200 dark:border-slate-700">
            Adjustment
          </th>
          <th colspan="3"
            class="p-2 text-center text-[10px] font-black uppercase text-rose-700 dark:text-rose-455 tracking-wider bg-rose-500/5 dark:bg-rose-500/10 border-l border-slate-200 dark:border-slate-700">
            Deductions
          </th>
          <th colspan="7"
            class="p-2 text-center text-[10px] font-black uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 border-l border-slate-200 dark:border-slate-700">
            13th Month Pay
          </th>

          <th rowspan="2"
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px] align-bottom">
            Status
          </th>
          <th rowspan="2"
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[100px] align-bottom">
            Actions
          </th>
        </tr>
        <tr>
          <!-- Annual Rate -->
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px] border-l border-slate-200 dark:border-slate-700">
            Basic Rate
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Pro Rate
          </th>

          <!-- Adjustment -->
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px] border-l border-slate-200 dark:border-slate-700">
            Retro
          </th>

          <!-- Deductions -->
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-rose-700 dark:text-rose-455 tracking-wider bg-rose-500/5 dark:bg-rose-500/10 min-w-[120px] border-l border-slate-200 dark:border-slate-700">
            Absent Amt.
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-rose-700 dark:text-rose-455 tracking-wider bg-rose-500/5 dark:bg-rose-500/10 min-w-[120px]">
            Undertime Amt.
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-rose-700 dark:text-rose-455 tracking-wider bg-rose-500/5 dark:bg-rose-500/10 min-w-[110px]">
            Late Amt.
          </th>

          <!-- 13th Month Pay -->
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[140px] border-l border-slate-200 dark:border-slate-700">
            Total Annual Salary
          </th>
          <th
            class="p-2.5 text-center text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[100px]">
            Applic. Months
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[120px]">
            Non-Taxable
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[110px]">
            Taxable
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[120px]">
            Gross Amount
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[130px]">
            Withholding Tax
          </th>
          <th
            class="p-2.5 text-right text-[10px] font-bold uppercase text-cyan-700 dark:text-cyan-300 tracking-wider bg-cyan-500/10 dark:bg-cyan-500/20 min-w-[120px]">
            Net Pay
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <template v-for="emp in employees" :key="emp.empid">
          <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors" :class="{
            'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed',
            'bg-red-500/5 dark:bg-red-950/10': emp.payroll_status === 'No Rate',
            'bg-amber-500/5 dark:bg-amber-950/10': emp.payroll_status === 'No Timesheet',
          }">

            <!-- Employee Profile -->
            <td class="p-3">
              <div class="flex items-center gap-2.5">
                <div
                  class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-650 dark:from-cyan-600 dark:to-teal-750 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                  <img v-if="emp.profile" class="w-full h-full object-cover" :src="emp.profile" alt="" />
                  <span v-else class="tracking-tight">
                    {{ emp.fullname.charAt(0) }}{{ emp.fullname.split(' ')[1]?.charAt(0) || '' }}
                  </span>
                </div>
                <div class="min-w-0">
                  <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                    {{ emp.fullname }}
                  </h5>
                  <div
                    class="flex items-center gap-1.5 text-[10px] text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wider">
                    <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.empid }}</span>
                    <span>•</span>
                    <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- Hire Date -->
            <td class="p-3">
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ emp.hire_date || '—' }}</span>
            </td>

            <!-- Basic Rate -->
            <td class="p-3 text-right border-l border-slate-100 dark:border-slate-700/60">
              <span class="text-xs font-mono font-bold text-slate-750 dark:text-slate-300">
                {{ formatCurrency(emp.basic_rate) }}
              </span>
            </td>

            <!-- Pro Rate -->
            <td class="p-3 text-right">
              <span class="text-xs font-mono font-bold text-slate-750 dark:text-slate-300">
                {{ formatCurrency(emp.pro_rate ?? emp.total_basic_ytd) }}
              </span>
            </td>

            <!-- Retro (Static Display) -->
            <td
              class="p-3 text-right border-l border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/10">
              <span v-if="emp.retro !== null && emp.retro !== undefined"
                class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300">
                {{ formatCurrency(emp.retro) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Absent Amount -->
            <td class="p-3 text-right bg-rose-500/1 border-l border-slate-100 dark:border-slate-700/60">
              <span class="text-xs font-mono font-semibold"
                :class="emp.absent_amount > 0 ? 'text-rose-600 dark:text-rose-455' : 'text-slate-455 dark:text-slate-500'">
                {{ emp.absent_amount > 0 ? '-' : '' }}{{ formatCurrency(emp.absent_amount) }}
              </span>
            </td>

            <!-- Undertime Amount -->
            <td class="p-3 text-right bg-rose-500/1">
              <span class="text-xs font-mono font-semibold"
                :class="emp.undertime_amount > 0 ? 'text-rose-600 dark:text-rose-455' : 'text-slate-455 dark:text-slate-500'">
                {{ emp.undertime_amount > 0 ? '-' : '' }}{{ formatCurrency(emp.undertime_amount) }}
              </span>
            </td>

            <!-- Late Amount -->
            <td class="p-3 text-right bg-rose-500/1">
              <span class="text-xs font-mono font-semibold"
                :class="emp.late_amount > 0 ? 'text-rose-600 dark:text-rose-455' : 'text-slate-455 dark:text-slate-500'">
                {{ emp.late_amount > 0 ? '-' : '' }}{{ formatCurrency(emp.late_amount) }}
              </span>
            </td>

            <!-- Total Annual Salary -->
            <td class="p-3 text-right bg-cyan-500/4 border-l border-slate-100 dark:border-slate-700/60">
              <span v-if="emp.total_annual_salary !== null && emp.total_annual_salary !== undefined"
                class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(emp.total_annual_salary) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Applicable Months -->
            <td class="p-3 text-center bg-cyan-500/4">
              <span class="text-xs font-bold text-slate-750 dark:text-slate-300 font-mono">{{ emp.months_worked ?? '—'
                }}</span>
            </td>

            <!-- Non-Taxable -->
            <td class="p-3 text-right bg-cyan-500/4">
              <span v-if="emp.non_taxable !== null && emp.non_taxable !== undefined"
                class="text-xs font-mono font-semibold text-slate-600 dark:text-slate-400">
                {{ formatCurrency(emp.non_taxable) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Taxable -->
            <td class="p-3 text-right bg-cyan-500/4">
              <span v-if="emp.taxable !== null && emp.taxable !== undefined"
                class="text-xs font-mono font-semibold text-slate-600 dark:text-slate-400">
                {{ formatCurrency(emp.taxable) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Gross Amount -->
            <td class="p-3 text-right bg-cyan-500/4">
              <span v-if="emp.gross_amount !== null && emp.gross_amount !== undefined"
                class="text-xs font-mono font-black text-slate-800 dark:text-slate-200">
                {{ formatCurrency(emp.gross_amount) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Withholding Tax -->
            <td class="p-3 text-right bg-cyan-500/4">
              <span v-if="emp.tax_on_excess !== null" class="text-xs font-mono font-bold"
                :class="emp.tax_on_excess > 0 ? 'text-rose-600 dark:text-rose-455' : 'text-slate-455 dark:text-slate-500'">
                {{ formatCurrency(emp.tax_on_excess) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Net Pay -->
            <td class="p-3 text-right bg-cyan-500/4">
              <span v-if="emp.net_pay !== null" class="text-xs font-mono font-black text-cyan-700 dark:text-cyan-300">
                {{ formatCurrency(emp.net_pay) }}
              </span>
              <span v-else class="text-[10px] text-slate-350 dark:text-slate-600 font-semibold">—</span>
            </td>

            <!-- Status -->
            <td class="p-3 text-center">
              <status-badge :status="emp.payroll_status" :map="{
                'Pending': 'warning',
                'Processed': 'success',
                'Closed': 'inactive',
                'No Rate': 'error',
                'No Timesheet': 'error',
              }" />
            </td>

            <!-- Actions (View Breakdown Only) -->
            <td class="p-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <button type="button" @click="$emit('viewBreakdown', emp)" title="View Calculation Drill-down"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer">
                  <i class="mdi mdi-receipt-text-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import type { ThirteenthMonthPayItem } from '../../../../../payroll_processing/types/types.13th_month_pay';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  employees: ThirteenthMonthPayItem[];
}>();

defineEmits<{
  (e: 'viewBreakdown', emp: ThirteenthMonthPayItem): void;
}>();

// Grab-to-scroll kinetic scrolling for wide table
const tableContainer = ref<HTMLDivElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function handleMouseDown(e: MouseEvent) {
  const target = e.target as HTMLElement;
  // Ignore clicks on buttons, icons, or inputs so they remain interactive
  if (target.closest('button, input, select, a, label, i')) {
    return;
  }
  const container = tableContainer.value;
  if (!container) return;
  isDown = true;
  container.style.userSelect = 'none';
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;
}

function handleMouseLeave() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseUp() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseMove(e: MouseEvent) {
  if (!isDown) return;
  const container = tableContainer.value;
  if (!container) return;
  e.preventDefault();
  const x = e.pageX - container.offsetLeft;
  const walk = (x - startX) * 1.5; // multiplier adjusts speed
  container.scrollLeft = scrollLeft - walk;
}
</script>
