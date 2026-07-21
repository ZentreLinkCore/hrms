<template>
  <Modal
    :show="show"
    @update:show="$emit('close')"
    dialog-class="max-w-3xl"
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
              Retro Active Breakdown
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

      <!-- Adjustment Details Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Adjustment Type</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">{{ employee.adjustment_type }}</span>
        </div>
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Salary adjustment</span>
          <span class="text-xs font-bold text-slate-850 dark:text-slate-250 mt-1 flex items-center gap-1.5">
            <span class="text-slate-500 line-through">{{ formatCurrency(employee.old_rate) }}</span>
            <i class="mdi mdi-arrow-right text-cyan-600 dark:text-cyan-400 font-black"></i>
            <span class="font-black text-slate-800 dark:text-white">{{ formatCurrency(employee.new_rate) }}</span>
          </span>
        </div>
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Effective Date</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">{{ employee.effective_date }}</span>
        </div>
      </div>

      <!-- Breakdown Table -->
      <div class="border border-slate-200/60 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto w-full">
          <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700">
              <tr>
                <th class="p-3 text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-45">Affected Period</th>
                <th class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-24">Days Paid</th>
                <th class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Old Daily Rate</th>
                <th class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">New Daily Rate</th>
                <th class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Diff</th>
                <th class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Amount Owed</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
              <tr v-for="(row, idx) in employee.breakdown" :key="idx" class="hover:bg-slate-50/40 dark:hover:bg-slate-700/20 transition-colors">
                <td class="p-3 text-xs font-bold text-slate-750 dark:text-slate-350">{{ row.period_name }}</td>
                <td class="p-3 text-center text-xs font-mono font-bold text-slate-600 dark:text-slate-400">{{ row.days_paid }} days</td>
                <td class="p-3 text-right text-xs font-mono text-slate-500 dark:text-slate-400">{{ formatCurrency(row.old_daily_rate) }}</td>
                <td class="p-3 text-right text-xs font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(row.new_daily_rate) }}</td>
                <td class="p-3 text-right text-xs font-mono text-rose-600 dark:text-rose-450 font-bold">+{{ formatCurrency(row.daily_rate_diff) }}</td>
                <td class="p-3 text-right text-xs font-mono font-black text-slate-800 dark:text-slate-200">{{ formatCurrency(row.amount_owed) }}</td>
              </tr>
              <tr v-if="!employee.breakdown || employee.breakdown.length === 0">
                <td colspan="6" class="p-8 text-center text-xs text-slate-400">
                  No affected payroll period history details available.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Bottom Net Pay Summary Card -->
      <div class="rounded-2xl bg-linear-to-r from-cyan-700 to-teal-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
        <div class="space-y-1">
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">
            Calculated Diffs Summary
          </h5>
          <p class="text-[10px] text-cyan-100/70 leading-relaxed max-w-md">
            Calculations are step-based adjustments. Total Gross pay is the sum of daily differences across affected cutoffs. Tax withholding is applied at a flat 10% rate.
          </p>
        </div>
        <div class="flex items-center gap-6 shrink-0 font-mono">
          <div class="text-right border-r border-white/20 pr-6">
            <span class="text-[9px] font-black text-cyan-150 uppercase tracking-widest block opacity-75">Gross Retro</span>
            <span class="text-sm font-bold block">{{ formatCurrency(totalGross) }}</span>
          </div>
          <div class="text-right border-r border-white/20 pr-6">
            <span class="text-[9px] font-black text-cyan-150 uppercase tracking-widest block opacity-75">Withholding Tax (10%)</span>
            <span class="text-sm font-bold block text-rose-200">-{{ formatCurrency(totalTax) }}</span>
          </div>
          <div class="text-right">
            <span class="text-[9px] font-black text-cyan-100 uppercase tracking-widest block">Net Retro Pay</span>
            <span class="text-xl font-black text-emerald-300 block">{{ formatCurrency(totalNet) }}</span>
          </div>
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
import type { RetroActiveEmployee } from '../types/types.retro_active';

const props = defineProps<{
  show: boolean;
  employee?: RetroActiveEmployee | null;
}>();

defineEmits(['close']);

const totalGross = computed(() => {
  if (!props.employee?.breakdown) return 0;
  return props.employee.breakdown.reduce((sum, r) => sum + r.amount_owed, 0);
});

const totalTax = computed(() => {
  return parseFloat((totalGross.value * 0.10).toFixed(2));
});

const totalNet = computed(() => {
  return totalGross.value - totalTax.value;
});
</script>
