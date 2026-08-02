<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto w-full grow cursor-grab active:cursor-grabbing select-none"
    @mousedown="startDrag"
    @mouseleave="stopDrag"
    @mouseup="stopDrag"
    @mousemove="onDrag"
  >
    <table class="w-full text-left border-collapse min-w-[1250px] text-xs">
      <!-- Table Header -->
      <thead>
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          <th rowspan="2" class="p-3.5 align-bottom min-w-[200px]">
            Employee
          </th>
          <th rowspan="2" class="p-3.5 align-bottom min-w-[110px]">
            Hire Date
          </th>
          <th colspan="2" class="p-2 text-center border-l border-slate-200 dark:border-slate-700">
            Annual Rate Basis
          </th>
          <th colspan="1" class="p-2 text-center border-l border-slate-200 dark:border-slate-700">
            Adjustment
          </th>
          <th colspan="3" class="p-2 text-center text-rose-700 dark:text-rose-400 bg-rose-500/5 dark:bg-rose-500/10 border-l border-slate-200 dark:border-slate-700">
            Attendance Deductions
          </th>
          <th colspan="7" class="p-2 text-center text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20 border-l border-slate-200 dark:border-slate-700">
            13th Month Pay Computation
          </th>
          <th rowspan="2" class="p-3.5 text-center align-bottom min-w-[100px]">
            Status
          </th>
          <th rowspan="2" class="p-3.5 text-center align-bottom min-w-[90px]">
            Actions
          </th>
        </tr>
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          <!-- Annual Rate -->
          <th class="p-2.5 text-right min-w-[120px] border-l border-slate-200 dark:border-slate-700">Basic Rate</th>
          <th class="p-2.5 text-right min-w-[120px]">Pro Rate</th>

          <!-- Adjustment -->
          <th class="p-2.5 text-right min-w-[120px] border-l border-slate-200 dark:border-slate-700">Retro</th>

          <!-- Deductions -->
          <th class="p-2.5 text-right min-w-[110px] text-rose-700 dark:text-rose-400 bg-rose-500/5 dark:bg-rose-500/10 border-l border-slate-200 dark:border-slate-700">Absent</th>
          <th class="p-2.5 text-right min-w-[110px] text-rose-700 dark:text-rose-400 bg-rose-500/5 dark:bg-rose-500/10">Undertime</th>
          <th class="p-2.5 text-right min-w-[110px] text-rose-700 dark:text-rose-400 bg-rose-500/5 dark:bg-rose-500/10">Late</th>

          <!-- 13th Month Pay -->
          <th class="p-2.5 text-right min-w-[130px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20 border-l border-slate-200 dark:border-slate-700">Total Salary</th>
          <th class="p-2.5 text-center min-w-[90px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Months</th>
          <th class="p-2.5 text-right min-w-[120px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Non-Taxable</th>
          <th class="p-2.5 text-right min-w-[110px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Taxable</th>
          <th class="p-2.5 text-right min-w-[120px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Gross 13th</th>
          <th class="p-2.5 text-right min-w-[120px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Tax W/H</th>
          <th class="p-2.5 text-right min-w-[120px] text-cyan-700 dark:text-cyan-300 bg-cyan-500/10 dark:bg-cyan-500/20">Net Pay</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
        <tr
          v-for="emp in employees"
          :key="emp.id"
          class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors"
        >
          <!-- Employee Profile -->
          <td class="py-3 px-3.5">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
                <img v-if="hasCustomProfile(emp.profile)" class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" alt="" />
                <span v-else class="tracking-tight">
                  {{ getInitials(emp.fullname) }}
                </span>
              </div>
              <div class="min-w-0">
                <h5 class="text-xs font-black text-slate-900 dark:text-white truncate">
                  {{ emp.fullname }}
                </h5>
                <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-semibold mt-0.5">
                  <span class="font-mono text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.empid }}</span>
                  <span>•</span>
                  <span class="truncate">{{ emp.department }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Hire Date -->
          <td class="py-3 px-3.5 font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">
            {{ emp.hire_date || '—' }}
          </td>

          <!-- Basic Rate -->
          <td class="py-3 px-3.5 text-right font-mono font-bold text-slate-800 dark:text-slate-200 border-l border-slate-100 dark:border-slate-700/60 whitespace-nowrap">
            {{ formatCurrency(emp.basic_rate) }}
          </td>

          <!-- Pro Rate -->
          <td class="py-3 px-3.5 text-right font-mono font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
            {{ formatCurrency(emp.pro_rate ?? emp.total_basic_ytd) }}
          </td>

          <!-- Retro -->
          <td class="py-3 px-3.5 text-right font-mono font-semibold text-slate-700 dark:text-slate-300 border-l border-slate-100 dark:border-slate-700/60 bg-slate-50/40 dark:bg-slate-900/10 whitespace-nowrap">
            {{ emp.retro > 0 ? formatCurrency(emp.retro) : '—' }}
          </td>

          <!-- Absent Amount -->
          <td class="py-3 px-3.5 text-right font-mono font-semibold border-l border-slate-100 dark:border-slate-700/60 bg-rose-500/5 dark:bg-rose-500/10 whitespace-nowrap" :class="emp.absent_amount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
            {{ emp.absent_amount > 0 ? `-${formatCurrency(emp.absent_amount)}` : '—' }}
          </td>

          <!-- Undertime Amount -->
          <td class="py-3 px-3.5 text-right font-mono font-semibold bg-rose-500/5 dark:bg-rose-500/10 whitespace-nowrap" :class="emp.undertime_amount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
            {{ emp.undertime_amount > 0 ? `-${formatCurrency(emp.undertime_amount)}` : '—' }}
          </td>

          <!-- Late Amount -->
          <td class="py-3 px-3.5 text-right font-mono font-semibold bg-rose-500/5 dark:bg-rose-500/10 whitespace-nowrap" :class="emp.late_amount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
            {{ emp.late_amount > 0 ? `-${formatCurrency(emp.late_amount)}` : '—' }}
          </td>

          <!-- Total Annual Salary -->
          <td class="py-3 px-3.5 text-right font-mono font-bold text-slate-900 dark:text-slate-100 border-l border-slate-100 dark:border-slate-700/60 bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap">
            {{ formatCurrency(emp.total_annual_salary) }}
          </td>

          <!-- Months Worked -->
          <td class="py-3 px-3.5 text-center font-mono font-bold text-slate-700 dark:text-slate-300 bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap">
            {{ emp.months_worked ?? 12 }} mos
          </td>

          <!-- Non-Taxable -->
          <td class="py-3 px-3.5 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap">
            {{ formatCurrency(emp.non_taxable) }}
          </td>

          <!-- Taxable -->
          <td class="py-3 px-3.5 text-right font-mono font-bold bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap" :class="emp.taxable > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400'">
            {{ emp.taxable > 0 ? formatCurrency(emp.taxable) : '—' }}
          </td>

          <!-- Gross 13th Month -->
          <td class="py-3 px-3.5 text-right font-mono font-black text-slate-900 dark:text-slate-100 bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap">
            {{ formatCurrency(emp.gross_13th_month) }}
          </td>

          <!-- Tax W/H -->
          <td class="py-3 px-3.5 text-right font-mono font-bold bg-cyan-500/5 dark:bg-cyan-500/10 whitespace-nowrap" :class="emp.tax_on_excess > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
            {{ emp.tax_on_excess > 0 ? `-${formatCurrency(emp.tax_on_excess)}` : '—' }}
          </td>

          <!-- Net Pay -->
          <td class="py-3 px-3.5 text-right font-mono font-black text-sm text-cyan-600 dark:text-cyan-400 bg-cyan-500/10 dark:bg-cyan-500/20 whitespace-nowrap">
            {{ formatCurrency(emp.net_pay) }}
          </td>

          <!-- Status -->
          <td class="py-3 px-3.5 text-center whitespace-nowrap">
            <StatusBadge :status="emp.status" />
          </td>

          <!-- Actions -->
          <td class="py-3 px-3.5 text-center whitespace-nowrap">
            <button
              type="button"
              class="px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-cyan-500/10 text-slate-600 dark:text-slate-300 hover:text-cyan-600 dark:hover:text-cyan-400 text-xs font-bold transition-all border border-slate-200/80 dark:border-slate-600/80 inline-flex items-center gap-1 cursor-pointer"
              title="View 13th Month Computation Breakdown"
              @click="$emit('viewBreakdown', emp)"
            >
              <i class="mdi mdi-eye-outline text-sm"></i>
              <span>Details</span>
            </button>
          </td>
        </tr>
      </tbody>

      <!-- Table Summary Footer -->
      <tfoot class="bg-slate-50/90 dark:bg-slate-900/80 border-t-2 border-slate-200 dark:border-slate-700 font-bold">
        <tr>
          <td colspan="12" class="py-3.5 px-3.5 text-slate-700 dark:text-slate-300">
            <div class="flex items-center gap-2">
              <i class="mdi mdi-calculator text-cyan-500 text-base"></i>
              <span>Total 13th Month Disbursement</span>
            </div>
          </td>
          <td class="py-3.5 px-3.5 text-right font-mono font-black text-slate-900 dark:text-white">
            {{ formatCurrency(summaryTotalGross) }}
          </td>
          <td class="py-3.5 px-3.5 text-right font-mono font-bold text-rose-600 dark:text-rose-400">
            {{ summaryTotalTax > 0 ? `-${formatCurrency(summaryTotalTax)}` : '—' }}
          </td>
          <td class="py-3.5 px-3.5 text-right font-mono font-black text-sm text-cyan-600 dark:text-cyan-400">
            {{ formatCurrency(summaryTotalNet) }}
          </td>
          <td colspan="2"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { ThirteenthMonthItem } from '../types/types.13th_month_details';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  employees: ThirteenthMonthItem[];
}>();

defineEmits<{
  (e: 'viewBreakdown', emp: ThirteenthMonthItem): void;
}>();

const summaryTotalGross = computed(() =>
  props.employees.reduce((sum, e) => sum + (e.gross_13th_month || 0), 0)
);

const summaryTotalTax = computed(() =>
  props.employees.reduce((sum, e) => sum + (e.tax_on_excess || 0), 0)
);

const summaryTotalNet = computed(() =>
  props.employees.reduce((sum, e) => sum + (e.net_pay || 0), 0)
);

// Mouse Drag-to-Scroll State
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging = false;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}
</script>
