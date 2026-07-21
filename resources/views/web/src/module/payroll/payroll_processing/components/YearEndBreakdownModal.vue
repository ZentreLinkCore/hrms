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
            <i class="mdi mdi-scale-balance text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Tax Annualization Breakdown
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

      <!-- Main Columns Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- YTD Income Section (Left Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              YTD Income
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">YTD Gross Income</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.ytd_gross || 0) }}</span>
            </div>
            <div v-if="employee.thirteenth_pay" class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">13th Month Pay (Total)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.thirteenth_pay || 0) }}</span>
            </div>
            <div v-if="employee.max90k" class="flex justify-between items-center py-0.5 text-emerald-600 dark:text-emerald-400">
              <span class="font-medium">Exempt 13th Month (Max ₱90k)</span>
              <span class="font-mono font-bold">- {{ formatCurrency(employee.max90k || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">SSS / PH / Pag-IBIG Contri</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency((employee.ytd_sss || 0) + (employee.ytd_philhealth || 0) + (employee.ytd_pagibig || 0)) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5 pt-1.5 border-t border-slate-100 dark:border-slate-700/60 font-semibold">
              <span class="text-slate-600 dark:text-slate-350">Total Non-Taxable Income</span>
              <span class="font-mono text-emerald-650 dark:text-emerald-400">{{ formatCurrency(employee.nontaxincome || 0) }}</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 space-y-2 text-xs">
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Taxable Basic Salary</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.taxbasicsalary || employee.ytd_gross || 0) }}</span>
            </div>
            <div v-if="employee.excess90k" class="flex justify-between items-center py-0.5 text-rose-500">
              <span class="font-medium">Taxable 13th Month Excess</span>
              <span class="font-mono font-bold">+ {{ formatCurrency(employee.excess90k || 0) }}</span>
            </div>
            <div v-if="employee.taxsof" class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Taxable OT / Allowances</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">+ {{ formatCurrency(employee.taxsof || 0) }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/80 font-bold">
              <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Total Taxable Comp. Income</span>
              <span class="font-mono text-sm text-emerald-650 dark:text-emerald-400">{{ formatCurrency(employee.totaltaxcompincome || employee.ytd_taxable || 0) }}</span>
            </div>
          </div>
        </div>

        <!-- Tax Reconciliation Section (Right Column) -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 pb-2 border-b border-slate-100 dark:border-slate-700/80">
            <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
              <i class="mdi mdi-file-document-outline text-sm"></i>
            </div>
            <h5 class="text-xs font-black text-slate-800 dark:text-slate-250 uppercase tracking-wider">
              Tax Reconciliation
            </h5>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">Annual Tax Due (BIR Table)</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.annual_tax_due || 0) }}</span>
            </div>
            <div class="flex justify-between items-center py-0.5">
              <span class="text-slate-450 font-medium">YTD Tax Withheld</span>
              <span class="font-mono font-bold text-slate-750 dark:text-slate-200">{{ formatCurrency(employee.ytd_tax_withheld || 0) }}</span>
            </div>

            <div class="h-px bg-slate-100 dark:bg-slate-700/60 my-1"></div>

            <div class="flex justify-between items-center py-0.5">
              <span class="font-bold" :class="adjustmentColorClass">{{ adjustmentLabel }}</span>
              <span class="font-mono font-black" :class="adjustmentColorClass">
                {{ formatCurrency(Math.abs(employee.adjustment || 0)) }}
              </span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/80 flex justify-between items-center font-bold">
            <span class="text-xs uppercase text-slate-700 dark:text-slate-350">Adjustment</span>
            <span class="font-mono text-sm" :class="adjustmentColorClass">{{ formatCurrency(Math.abs(employee.adjustment || 0)) }}</span>
          </div>
        </div>
      </div>

      <!-- Bottom Net Effect Summary Card -->
      <div class="rounded-2xl p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md"
        :class="employee.resulting_net >= 0 ? 'bg-linear-to-r from-emerald-700 to-teal-600' : 'bg-linear-to-r from-rose-700 to-rose-600'">
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-white/90">
            Resulting Net Effect ({{ adjustmentLabel }})
          </h5>
          <p class="text-[10px] text-white/70 mt-1 leading-relaxed max-w-sm">
            {{ employee.resulting_net >= 0
              ? 'Over-withheld tax is refunded and added to the final period net pay.'
              : 'Under-withheld tax is collected and deducted from the final period net pay.' }}
          </p>
        </div>
        <div class="text-center sm:text-right shrink-0">
          <span class="text-xs font-bold text-white/80 uppercase tracking-widest block mb-0.5">Net Pay Effect</span>
          <span class="text-2xl font-black font-mono tracking-tight leading-none">
            {{ employee.resulting_net > 0 ? '+' : employee.resulting_net < 0 ? '-' : '' }}{{ formatCurrency(Math.abs(employee.resulting_net || 0)) }}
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
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { YearEndEmployee } from '../types/types.year_end';

const props = defineProps<{
  show: boolean;
  employee?: YearEndEmployee | null;
}>();

defineEmits(['close']);

const adjustmentLabel = computed(() => {
  const adj = props.employee?.adjustment ?? 0;
  return adj < 0 ? 'Refund' : adj > 0 ? 'Collectible' : 'Exempt';
});

const adjustmentColorClass = computed(() => {
  const adj = props.employee?.adjustment ?? 0;
  return adj < 0
    ? 'text-emerald-650 dark:text-emerald-400'
    : adj > 0
      ? 'text-rose-650 dark:text-rose-400'
      : 'text-slate-450 dark:text-slate-500';
});
</script>
