<template>
  <Modal :show="show" @update:show="$emit('close')" dialog-class="max-w-2xl">
    <div class="flex flex-col p-6 space-y-6" v-if="employee">
      <!-- Modal Header -->
      <div class="flex justify-between items-start">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-receipt-text-outline text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              13th Month Pay Breakdown
            </h4>
            <p class="text-[11px] text-slate-455 font-bold uppercase tracking-wider mt-0.5">
              {{ employee.fullname }}
              <span class="text-cyan-600 dark:text-cyan-400">({{ employee.empid }})</span>
            </p>
          </div>
        </div>
        <button type="button" @click="$emit('close')"
          class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200 transition-colors cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Employee Details Band -->
      <div class="rounded-2xl border border-slate-200/70 dark:border-slate-700/80 bg-slate-50/80 dark:bg-slate-900/30 px-5 py-3.5 grid grid-cols-3 gap-4 text-xs">
        <div>
          <p class="text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">Hire Date</p>
          <p class="font-black text-slate-800 dark:text-slate-200">{{ employee.hire_date || '—' }}</p>
        </div>
        <div>
          <p class="text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">Months Worked</p>
          <p class="font-black text-slate-800 dark:text-slate-200 font-mono">{{ employee.months_worked ?? '—' }} mo(s)</p>
        </div>
        <div>
          <p class="text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wide mb-0.5">YTD Basic Earned</p>
          <p class="font-black text-slate-800 dark:text-slate-200 font-mono">{{ formatCurrency(employee.total_basic_ytd) }}</p>
        </div>
      </div>

      <!-- Computation Drill-down Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Computation (Left Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-calculator-variant text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Statutory Formula
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Total Basic Salary (Jan–Dec)</span>
              <span class="font-mono font-bold text-slate-755 dark:text-slate-200">{{ formatCurrency(employee.total_basic_ytd) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Statutory Divisor (months)</span>
              <span class="font-mono font-bold text-slate-755 dark:text-slate-200">÷ 12</span>
            </div>
            <div class="p-2.5 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-800 flex justify-between items-center mt-2">
              <span class="text-slate-455 font-bold uppercase tracking-wide text-[10px]">Formula Result</span>
              <span class="font-mono font-black text-slate-900 dark:text-white">{{ formatCurrency(employee.total_basic_ytd / 12) }}</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Gross 13th Month Pay</span>
            <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">
              {{ formatCurrency(employee.thirteenth_month_pay ?? (employee.total_basic_ytd / 12)) }}
            </span>
          </div>
        </div>

        <!-- Tax & Exemption (Right Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-450 flex items-center justify-center">
              <i class="mdi mdi-scale-balance text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              BIR Tax Exemption
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Statutory Tax-exempt Ceiling</span>
              <span class="font-mono font-bold text-slate-755 dark:text-slate-200">{{ formatCurrency(90000) }}</span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Taxable Portion (Excess)</span>
              <span class="font-mono font-bold text-slate-755 dark:text-slate-200">
                {{ formatCurrency(Math.max(0, (employee.thirteenth_month_pay ?? (employee.total_basic_ytd / 12)) - 90000)) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Withholding Tax Rate</span>
              <span class="font-mono font-bold text-slate-755 dark:text-slate-200">12%</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Withholding Tax (BIR)</span>
            <span class="font-mono text-sm text-rose-650 dark:text-rose-400">
              {{ formatCurrency(employee.tax_on_excess ?? 0) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Bottom Net Pay Summary Card -->
      <div class="rounded-2xl bg-linear-to-r from-cyan-700 to-teal-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">
            Net 13th Month Disbursement
          </h5>
          <p class="text-[10px] text-cyan-100/70 mt-1 leading-relaxed max-w-sm">
            This is the final net amount that will be credited to the employee's bank account for the 13th Month cycle run.
          </p>
        </div>
        <div class="text-right shrink-0">
          <p class="text-2xl font-black font-mono">
            {{ formatCurrency(employee.net_pay ?? ((employee.thirteenth_month_pay ?? (employee.total_basic_ytd / 12)) - (employee.tax_on_excess ?? 0))) }}
          </p>
          <span class="inline-flex items-center gap-1 bg-cyan-600/40 text-cyan-100 px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider mt-1.5 border border-cyan-500/20">
            <i class="mdi mdi-checkbox-marked-circle-outline"></i> Computed
          </span>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { ThirteenthMonthPayItem } from '../types/types.13th_month_pay';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  show: boolean;
  employee: ThirteenthMonthPayItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();
</script>
