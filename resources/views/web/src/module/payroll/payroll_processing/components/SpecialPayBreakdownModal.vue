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
              Special Pay Itemization Breakdown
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

      <!-- Summary Info Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Primary Source</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">{{ employee.entry_source }}</span>
        </div>
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Department / Unit</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-200 mt-1 block">{{ employee.unit }}</span>
        </div>
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-800">
          <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider block">Contributions Applicable</span>
          <span class="text-xs font-black mt-1 block" :class="employee.contribution_bearing ? 'text-cyan-600 dark:text-cyan-400' : 'text-slate-500'">
            {{ employee.contribution_bearing ? 'Yes (Statutory Deductions On)' : 'No (Off-Cycle / Pure Incentive)' }}
          </span>
        </div>
      </div>

      <!-- Itemized Table -->
      <div class="border border-slate-200/60 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto w-full">
          <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/60 dark:border-slate-700">
              <tr>
                <th class="p-3 text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[200px]">Description</th>
                <th class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-24">Kind</th>
                <th class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-28">Source</th>
                <th class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-24">Taxable</th>
                <th class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Amount</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
              <tr
                v-for="(item, idx) in employee.special_items"
                :key="idx"
                class="hover:bg-slate-50/40 dark:hover:bg-slate-700/20 transition-colors"
              >
                <td class="p-3 text-xs font-bold text-slate-800 dark:text-slate-200">{{ item.description }}</td>
                <td class="p-3 text-center">
                  <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase"
                    :class="item.kind === 'earning' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' : 'bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400'"
                  >
                    {{ item.kind }}
                  </span>
                </td>
                <td class="p-3 text-center text-xs font-semibold text-slate-600 dark:text-slate-400 capitalize">
                  {{ item.source }}
                </td>
                <td class="p-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">
                  {{ item.taxable ? 'Yes' : 'No' }}
                </td>
                <td
                  class="p-3 text-right text-xs font-mono font-black"
                  :class="item.kind === 'earning' ? 'text-slate-900 dark:text-white' : 'text-rose-600 dark:text-rose-400'"
                >
                  {{ item.kind === 'earning' ? formatCurrency(item.amount) : `-${formatCurrency(Math.abs(item.amount))}` }}
                </td>
              </tr>
              <tr v-if="!employee.special_items || employee.special_items.length === 0">
                <td colspan="5" class="p-8 text-center text-xs text-slate-400">
                  No special payroll items found for this employee in the selected period.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Net Special Pay Summary Banner -->
      <div class="rounded-2xl bg-linear-to-r from-cyan-700 via-cyan-600 to-sky-600 p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
        <div class="space-y-1">
          <h5 class="text-xs font-black uppercase tracking-wider text-cyan-100/90">
            Special Pay Summary
          </h5>
          <p class="text-[10px] text-cyan-100/70 leading-relaxed max-w-md">
            Special pay calculations aggregate all ad-hoc bonus, incentive, and manual payroll entries for this period. Statutory deductions apply only if contribution-bearing toggle is enabled.
          </p>
        </div>
        <div class="flex items-center gap-6 shrink-0 font-mono">
          <div class="text-right border-r border-white/20 pr-6">
            <span class="text-[9px] font-black text-cyan-150 uppercase tracking-widest block opacity-75">Gross Special</span>
            <span class="text-sm font-bold block">{{ formatCurrency(employee.gross_pay ?? 0) }}</span>
          </div>
          <div class="text-right border-r border-white/20 pr-6">
            <span class="text-[9px] font-black text-cyan-150 uppercase tracking-widest block opacity-75">Deductions</span>
            <span class="text-sm font-bold block text-rose-200">-{{ formatCurrency(employee.total_deductions ?? 0) }}</span>
          </div>
          <div class="text-right">
            <span class="text-[9px] font-black text-cyan-100 uppercase tracking-widest block">Net Special Pay</span>
            <span class="text-xl font-black text-emerald-300 block">{{ formatCurrency(employee.net_pay ?? 0) }}</span>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-slate-700/80 text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
        <span>Cycle: Special Pay</span>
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
import Modal from '@/src/components/Modal.vue';
import { formatCurrency } from '@/src/utils/currency';
import type { SpecialPayEmployee } from '../types/types.special_pay';

defineProps<{
  show: boolean;
  employee?: SpecialPayEmployee | null;
}>();

defineEmits(['close']);
</script>
