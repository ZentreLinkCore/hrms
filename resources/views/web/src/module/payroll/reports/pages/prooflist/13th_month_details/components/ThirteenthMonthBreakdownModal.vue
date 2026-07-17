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
            <i class="mdi mdi-receipt-text-outline text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              13th Month Calculation Drill-down
            </h4>
            <p class="text-[11px] text-slate-455 font-bold uppercase tracking-wider mt-0.5">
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

      <!-- Main Columns Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Earnings Section (Left Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Annual Earnings Basis
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Basic Salary Rate (Monthly)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.basic_rate || 0) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Pro-rated Basic Salary Earned</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.pro_rate ?? employee.total_basic_ytd ?? 0) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-450 font-medium">Retro Adjustments</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.retro || 0) }}
              </span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Gross Salary Basis</span>
            <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">
              {{ formatCurrency((employee.pro_rate ?? employee.total_basic_ytd ?? 0) + (employee.retro || 0)) }}
            </span>
          </div>
        </div>

        <!-- Deductions Section (Right Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-455 flex items-center justify-center">
              <i class="mdi mdi-trending-down text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Attendance Deductions
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Absence Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.absent_amount || 0) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Undertime Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.undertime_amount || 0) }}
              </span>
            </div>
            <div class="flex justify-between items-center py-1">
              <span class="text-slate-455 font-medium">Late Deductions</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
                {{ formatCurrency(employee.late_amount || 0) }}
              </span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Total Deductions</span>
            <span class="font-mono text-sm text-rose-650 dark:text-rose-400">
              {{ formatCurrency((employee.absent_amount || 0) + (employee.undertime_amount || 0) + (employee.late_amount || 0)) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Statutory Allocation Section -->
      <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700/80">
        <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
          <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
            <i class="mdi mdi-calculator text-sm"></i>
          </div>
          <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
            13th Month Computation Details
          </h5>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2.5 text-xs">
          <div class="flex justify-between items-center py-0.5">
            <span class="text-slate-450 font-medium">Total Net Annual Salary</span>
            <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
              {{ formatCurrency(employee.total_annual_salary ?? 0) }}
            </span>
          </div>
          <div class="flex justify-between items-center py-0.5">
            <span class="text-slate-450 font-medium">Applicable Service Months</span>
            <span class="font-mono font-bold text-slate-750 dark:text-slate-200">
              {{ employee.months_worked ?? 12 }} Months
            </span>
          </div>
          <div class="flex justify-between items-center py-0.5">
            <span class="text-slate-450 font-medium">Non-Taxable Allocation (BIR Exemption)</span>
            <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">
              {{ formatCurrency(employee.non_taxable ?? 0) }}
            </span>
          </div>
          <div class="flex justify-between items-center py-0.5">
            <span class="text-slate-455 font-medium">Taxable Portion (Exceeds ₱90k Limit)</span>
            <span class="font-mono font-bold text-rose-600 dark:text-rose-455">
              {{ formatCurrency(employee.taxable ?? 0) }}
            </span>
          </div>
          <div class="flex justify-between items-center py-0.5 md:col-span-2 border-t border-slate-100 dark:border-slate-700/60 pt-2.5 mt-1">
            <span class="text-slate-455 font-bold">Withholding Tax on Excess (12% Rate)</span>
            <span class="font-mono font-bold text-rose-600 dark:text-rose-455">
              {{ formatCurrency(employee.tax_on_excess ?? 0) }}
            </span>
          </div>
        </div>
      </div>

      <!-- Bottom Net Pay Summary Card -->
      <div class="rounded-2xl bg-linear-to-r from-cyan-700 to-teal-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">
            Final 13th Month Pay
          </h5>
          <p class="text-[10px] text-cyan-100/70 mt-1 leading-relaxed max-w-sm">
            Gross Amount (Total Annual Salary ÷ 12) minus 12% withholding tax on the amount exceeding the statutory ₱90,000 threshold.
          </p>
        </div>
        <div class="text-center sm:text-right shrink-0">
          <span class="text-xs font-bold text-cyan-100 opacity-80 uppercase tracking-widest block mb-0.5">Net 13th Month Pay</span>
          <span class="text-2xl font-black font-mono tracking-tight leading-none">
            {{ formatCurrency(employee.net_pay ?? 0) }}
          </span>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/80 text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
        <span>Calculated: {{ employee.last_processed || 'N/A' }}</span>
        <button 
          type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-650 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Close View
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from "@/src/components/Modal.vue";
import { formatCurrency } from "@/src/utils/currency";
import type { ThirteenthMonthPayItem } from "../../../../../payroll_processing/types/types.13th_month_pay";

defineProps<{
  show: boolean;
  employee: ThirteenthMonthPayItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();
</script>
