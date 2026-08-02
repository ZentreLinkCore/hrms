<template>
  <Modal
    :show="show"
    @update:show="$emit('close')"
    dialog-class="max-w-2xl"
  >
    <div class="flex flex-col p-6 space-y-6" v-if="employee">
      <!-- Modal Header -->
      <div class="flex justify-between items-start">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-calculator text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              13th Month Calculation Breakdown
            </h4>
            <p class="text-[11px] text-slate-450 font-bold uppercase tracking-wider mt-0.5">
              {{ employee.fullname }} <span class="text-cyan-600 dark:text-cyan-400">({{ employee.empid }})</span>
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Employee Summary Banner -->
      <div class="p-3.5 bg-slate-50 dark:bg-slate-900/60 rounded-2xl border border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm shrink-0">
            <img v-if="hasCustomProfile(employee.profile)" class="w-full h-full object-cover" :src="getProfileImage(employee.profile)" alt="" />
            <span v-else class="tracking-tight">
              {{ getInitials(employee.fullname) }}
            </span>
          </div>
          <div class="min-w-0">
            <h5 class="text-xs font-black text-slate-900 dark:text-white truncate">
              {{ employee.fullname }}
            </h5>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider truncate">
              {{ employee.position }} &bull; {{ employee.unit }}
            </p>
          </div>
        </div>
        <div class="text-right shrink-0">
          <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Months Worked</span>
          <span class="text-xs font-mono font-black text-slate-700 dark:text-slate-200">
            {{ employee.months_worked ?? 12 }} mo(s)
          </span>
        </div>
      </div>

      <!-- Main Columns Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- YTD Basic Accumulation (Left Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              YTD Basic Accumulation
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-455 font-medium">Monthly Salary Rate</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.salary || (employee.basic_rate ? employee.basic_rate / 12 : 0)) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Pro-rated Basic Salary</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.pro_rate || employee.total_basic_ytd || 0) }}</span>
            </div>
            <div v-if="employee.retro" class="flex justify-between items-center py-0.5 text-cyan-600 dark:text-cyan-400">
              <span class="font-medium">Retro Adjustments</span>
              <span class="font-mono font-bold">+ {{ formatCurrency(employee.retro || 0) }}</span>
            </div>

            <!-- Attendance Deductions -->
            <div v-if="employee.absent_amount" class="flex justify-between items-center py-0.5 text-rose-500">
              <span class="font-medium">Absent Deductions</span>
              <span class="font-mono font-bold">- {{ formatCurrency(employee.absent_amount || 0) }}</span>
            </div>
            <div v-if="employee.undertime_amount" class="flex justify-between items-center py-0.5 text-rose-500">
              <span class="font-medium">Undertime Deductions</span>
              <span class="font-mono font-bold">- {{ formatCurrency(employee.undertime_amount || 0) }}</span>
            </div>
            <div v-if="employee.late_amount" class="flex justify-between items-center py-0.5 text-rose-500">
              <span class="font-medium">Tardiness Deductions</span>
              <span class="font-mono font-bold">- {{ formatCurrency(employee.late_amount || 0) }}</span>
            </div>

            <div class="flex justify-between items-center py-2 border-t border-slate-100 dark:border-slate-700/80 font-bold">
              <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Total Annual Basic Salary</span>
              <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">
                {{ formatCurrency(employee.total_annual_salary || (employee.pro_rate || employee.total_basic_ytd || 0)) }}
              </span>
            </div>
          </div>
        </div>

        <!-- 13th Month Pay Allocation (Right Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
              <i class="mdi mdi-cash-multiple text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              13th Month Allocation
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-0.5 font-semibold">
              <span class="text-slate-600 dark:text-slate-300">Gross 13th Month Pay (Annual / 12)</span>
              <span class="font-mono font-bold text-slate-900 dark:text-white">{{ formatCurrency(employee.gross_amount || employee.thirteenth_month_pay || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5 text-emerald-600 dark:text-emerald-400">
              <span class="font-medium">BIR Statutory Exempt (Max ₱90k)</span>
              <span class="font-mono font-bold">{{ formatCurrency(employee.non_taxable || Math.min(employee.gross_amount || 0, 90000)) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Taxable Excess Portion</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.taxable || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5 text-rose-500">
              <span class="font-medium">Withholding Tax on Excess (12%)</span>
              <span class="font-mono font-bold">- {{ formatCurrency(employee.tax_on_excess || 0) }}</span>
            </div>

            <div class="flex justify-between items-center py-2.5 px-3 bg-cyan-500/10 dark:bg-cyan-500/20 rounded-xl border border-cyan-500/20 font-bold mt-3">
              <span class="text-xs uppercase text-cyan-800 dark:text-cyan-300">Net 13th Month Pay</span>
              <span class="font-mono text-base text-cyan-700 dark:text-cyan-300">
                {{ formatCurrency(employee.net_pay || (employee.gross_amount || 0) - (employee.tax_on_excess || 0)) }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-800">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-colors cursor-pointer"
        >
          Close Breakdown
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { ThirteenthMonthPayItem } from '../types/types.13th_month_pay';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

defineProps<{
  show: boolean;
  employee?: ThirteenthMonthPayItem | null;
}>();

defineEmits(['close']);
</script>
