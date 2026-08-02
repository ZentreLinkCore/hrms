<template>
  <Modal :show="show" dialog-class="max-w-3xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="employee" class="flex flex-col max-h-[90vh] text-left">
      <!-- Fixed Header (Sticky Top) -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 shrink-0 bg-white dark:bg-slate-900 z-10">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center">
            <i class="mdi mdi-calculator-variant-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              13th Month Computation Drill-Down
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Detailed annual earnings, attendance deductions, BIR tax exemptions, and net disbursement
            </p>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Scrollable Body (modal-dialog-scrollable) -->
      <div class="p-6 space-y-6 overflow-y-auto grow custom-scrollbar">
        <!-- Employee Header Summary Card -->
        <div class="bg-slate-50 dark:bg-slate-900/70 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
          <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
              <img v-if="hasCustomProfile(employee.profile)" class="w-full h-full object-cover" :src="getProfileImage(employee.profile)" alt="" />
              <span v-else class="tracking-tight">
                {{ getInitials(employee.fullname) }}
              </span>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-sm font-black text-slate-900 dark:text-white">
                  {{ employee.fullname }}
                </h4>
                <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-200/60 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                  {{ employee.empid }}
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ employee.position }} — <span class="font-semibold text-slate-700 dark:text-slate-300">{{ employee.department }}</span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="text-right">
              <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Hire Date</span>
              <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300">{{ employee.hire_date || 'N/A' }}</span>
            </div>
            <StatusBadge :status="employee.status" />
          </div>
        </div>

        <!-- Main 2-Column Calculation Breakdown Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <!-- Earnings Section (Left Column) -->
          <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-700">
              <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <i class="mdi mdi-trending-up text-sm"></i>
              </div>
              <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                Annual Earnings Basis
              </h5>
            </div>

            <div class="space-y-2 text-xs">
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Basic Monthly Rate</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.basic_rate || 0) }}
                </span>
              </div>
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Pro-rated Salary Earned</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.pro_rate ?? employee.total_basic_ytd ?? 0) }}
                </span>
              </div>
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Retroactive Adjustments</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.retro || 0) }}
                </span>
              </div>
            </div>

            <div class="pt-2.5 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center font-bold text-xs">
              <span class="uppercase text-slate-700 dark:text-slate-300">Gross Salary Basis</span>
              <span class="font-mono text-sm text-emerald-600 dark:text-emerald-400">
                {{ formatCurrency((employee.pro_rate ?? employee.total_basic_ytd ?? 0) + (employee.retro || 0)) }}
              </span>
            </div>
          </div>

          <!-- Attendance Deductions Section (Right Column) -->
          <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-3">
            <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-700">
              <div class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                <i class="mdi mdi-trending-down text-sm"></i>
              </div>
              <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                Attendance Deductions
              </h5>
            </div>

            <div class="space-y-2 text-xs">
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Absence Deductions</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.absent_amount || 0) }}
                </span>
              </div>
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Undertime Deductions</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.undertime_amount || 0) }}
                </span>
              </div>
              <div class="flex justify-between items-center py-0.5">
                <span class="text-slate-500 dark:text-slate-400">Late Deductions</span>
                <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                  {{ formatCurrency(employee.late_amount || 0) }}
                </span>
              </div>
            </div>

            <div class="pt-2.5 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center font-bold text-xs">
              <span class="uppercase text-slate-700 dark:text-slate-300">Total Deductions</span>
              <span class="font-mono text-sm text-rose-600 dark:text-rose-400">
                {{ formatCurrency((employee.absent_amount || 0) + (employee.undertime_amount || 0) + (employee.late_amount || 0)) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Statutory Computation Card -->
        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-3">
          <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-700">
            <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
              <i class="mdi mdi-calculator text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
              13th Month Statutory Computation Details
            </h5>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-xs">
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-500 dark:text-slate-400">Total Net Annual Base</span>
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(employee.total_annual_salary ?? 0) }}
              </span>
            </div>

            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-500 dark:text-slate-400">Applicable Service Months</span>
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                {{ employee.months_worked ?? 12 }} Months
              </span>
            </div>

            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-500 dark:text-slate-400">Non-Taxable Allocation (BIR ₱90k Exemption)</span>
              <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">
                {{ formatCurrency(employee.non_taxable ?? 0) }}
              </span>
            </div>

            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-500 dark:text-slate-400">Taxable Portion (Exceeding ₱90k Limit)</span>
              <span class="font-mono font-bold" :class="(employee.taxable ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400'">
                {{ formatCurrency(employee.taxable ?? 0) }}
              </span>
            </div>

            <div class="flex justify-between items-center py-1 md:col-span-2 border-t border-slate-100 dark:border-slate-700/60 pt-2.5 mt-1">
              <span class="font-bold text-slate-700 dark:text-slate-300">Withholding Tax on Excess</span>
              <span class="font-mono font-bold" :class="(employee.tax_on_excess ?? 0) > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400'">
                {{ (employee.tax_on_excess ?? 0) > 0 ? `-${formatCurrency(employee.tax_on_excess ?? 0)}` : '₱0.00' }}
              </span>
            </div>
          </div>
        </div>

        <!-- Itemized Monthly Breakdown Table (if available) -->
        <div v-if="employee.breakdown && employee.breakdown.length > 0" class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm space-y-3">
          <div class="flex items-center gap-2 pb-2.5 border-b border-slate-100 dark:border-slate-700">
            <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
              <i class="mdi mdi-calendar-month-outline text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Monthly Base Salary Breakdown
            </h5>
          </div>

          <div
            ref="modalBreakdownContainer"
            class="overflow-x-auto rounded-xl border border-slate-200/70 dark:border-slate-700 cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
            @mouseleave="stopDrag"
            @mouseup="stopDrag"
            @mousemove="onDrag"
          >
            <table class="w-full text-left text-xs border-collapse min-w-[600px]">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-900/60 text-[10px] font-black uppercase text-slate-400 tracking-wider border-b border-slate-200 dark:border-slate-700">
                  <th class="py-2.5 px-3">Month</th>
                  <th class="py-2.5 px-3 text-right">Basic Pay</th>
                  <th class="py-2.5 px-3 text-right">Retro</th>
                  <th class="py-2.5 px-3 text-right">Absent</th>
                  <th class="py-2.5 px-3 text-right">Undertime/Late</th>
                  <th class="py-2.5 px-3 text-right">Net Monthly Basis</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr v-for="b in employee.breakdown" :key="b.month" class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40">
                  <td class="py-2 px-3 font-mono font-bold text-slate-700 dark:text-slate-300">{{ b.month }}</td>
                  <td class="py-2 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(b.basic_pay) }}</td>
                  <td class="py-2 px-3 text-right font-mono text-slate-700 dark:text-slate-300">{{ b.retro_pay > 0 ? formatCurrency(b.retro_pay) : '—' }}</td>
                  <td class="py-2 px-3 text-right font-mono text-rose-600 dark:text-rose-400">{{ b.absent_deduction > 0 ? `-${formatCurrency(b.absent_deduction)}` : '—' }}</td>
                  <td class="py-2 px-3 text-right font-mono text-rose-600 dark:text-rose-400">{{ (b.undertime_deduction + b.late_deduction) > 0 ? `-${formatCurrency(b.undertime_deduction + b.late_deduction)}` : '—' }}</td>
                  <td class="py-2 px-3 text-right font-mono font-black text-slate-900 dark:text-slate-100">{{ formatCurrency(b.net_monthly_basis) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Bottom Net Pay Summary Banner -->
        <div class="rounded-2xl bg-gradient-to-r from-cyan-600 via-teal-600 to-emerald-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
          <div>
            <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100">
              Final 13th Month Disbursement
            </h5>
            <p class="text-[11px] text-cyan-100/80 mt-1 leading-relaxed max-w-sm">
              Gross 13th-Month Pay (Total Annual Base ÷ 12) minus applicable withholding tax on excess over the statutory ₱90,000 BIR limit.
            </p>
          </div>
          <div class="text-center sm:text-right shrink-0">
            <span class="text-xs font-bold text-cyan-100/80 uppercase tracking-widest block mb-0.5">Net 13th Month Pay</span>
            <span class="text-2xl font-black font-mono tracking-tight leading-none">
              {{ formatCurrency(employee.net_pay ?? 0) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Fixed Footer (Sticky Bottom) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0 bg-slate-50 dark:bg-slate-900/90 z-10">
        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
          Calculated: {{ employee.last_processed || 'System Batch' }}
        </span>
        <button
          type="button"
          class="px-5 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-colors cursor-pointer border border-slate-200/80 dark:border-slate-700"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { ThirteenthMonthItem } from '../types/types.13th_month_details';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps<{
  show: boolean;
  employee: ThirteenthMonthItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

// Mouse Drag-to-Scroll State for modal table
const modalBreakdownContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!modalBreakdownContainer.value) return;
  isDragging = true;
  startX = e.pageX - modalBreakdownContainer.value.offsetLeft;
  scrollLeft = modalBreakdownContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging = false;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !modalBreakdownContainer.value) return;
  e.preventDefault();
  const x = e.pageX - modalBreakdownContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  modalBreakdownContainer.value.scrollLeft = scrollLeft - walk;
}
</script>
