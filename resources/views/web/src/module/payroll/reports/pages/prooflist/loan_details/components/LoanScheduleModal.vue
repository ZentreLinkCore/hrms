<template>
  <Modal :show="show" dialog-class="max-w-4xl" @update:show="$emit('close')">
    <div v-if="loan" class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-cash-refund text-cyan-600 text-lg"></i>
          <span>Loan Amortization Schedule & Audit Log</span>
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Employee & Loan Header Info -->
      <div class="bg-slate-50 dark:bg-slate-900/60 p-4 rounded-xl border border-slate-200/60 dark:border-slate-700/80 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
          <h4 class="text-sm font-black text-slate-800 dark:text-slate-100 flex items-center gap-2">
            <span>{{ loan.fullname }}</span>
            <span class="font-mono text-xs font-semibold text-slate-500">({{ loan.empid }})</span>
          </h4>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            {{ loan.position }} — <span class="font-semibold text-slate-700 dark:text-slate-300">{{ loan.department }}</span>
          </p>
        </div>

        <div class="flex items-center gap-3">
          <div class="text-right">
            <span class="block text-[10px] font-black uppercase text-slate-400">Loan Reference</span>
            <span class="font-mono text-xs font-bold text-cyan-600 dark:text-cyan-400">{{ loan.loan_code }}</span>
          </div>
          <StatusBadge :status="loan.status === 'Active' ? 'Active' : 'Completed'" :custom-label="loan.status" />
        </div>
      </div>

      <!-- Financial KPI Highlights -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
          <span class="block text-[10px] font-black uppercase text-slate-400">Principal Amount</span>
          <span class="font-mono text-sm font-black text-slate-800 dark:text-white">{{ formatCurrency(loan.principal_amount) }}</span>
        </div>
        <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
          <span class="block text-[10px] font-black uppercase text-slate-400">Cutoff Amortization</span>
          <span class="font-mono text-sm font-black text-cyan-600 dark:text-cyan-400">{{ formatCurrency(loan.monthly_amortization) }}</span>
        </div>
        <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
          <span class="block text-[10px] font-black uppercase text-slate-400">Total Paid</span>
          <span class="font-mono text-sm font-black text-emerald-600 dark:text-emerald-400">{{ formatCurrency(loan.total_paid) }}</span>
        </div>
        <div class="p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
          <span class="block text-[10px] font-black uppercase text-slate-400">Remaining Balance</span>
          <span class="font-mono text-sm font-black text-amber-600 dark:text-amber-400">{{ formatCurrency(loan.remaining_balance) }}</span>
        </div>
      </div>

      <!-- Amortization Schedule Table -->
      <div>
        <h5 class="text-xs font-black text-slate-700 dark:text-slate-200 uppercase tracking-wider mb-3 flex items-center gap-2">
          <i class="mdi mdi-format-list-numbered text-cyan-600"></i>
          <span>Cutoff Amortization Schedule</span>
        </h5>

        <div v-if="loan.schedule && loan.schedule.length > 0" class="overflow-x-auto rounded-xl border border-slate-200/60 dark:border-slate-700">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="bg-slate-50 dark:bg-slate-900/50 text-[10px] font-black uppercase text-slate-400 border-b border-slate-200 dark:border-slate-700">
                <th class="py-2.5 px-3 w-16">Inst. #</th>
                <th class="py-2.5 px-3">Cutoff Period</th>
                <th class="py-2.5 px-3">Due Date</th>
                <th class="py-2.5 px-3 text-right">Amount Due</th>
                <th class="py-2.5 px-3 text-right">Amount Paid</th>
                <th class="py-2.5 px-3 text-right">Balance After</th>
                <th class="py-2.5 px-3 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
              <tr v-for="sch in loan.schedule" :key="sch.installment_no" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
                <td class="py-2 px-3 font-mono font-bold text-slate-500">#{{ sch.installment_no }}</td>
                <td class="py-2 px-3 font-mono text-slate-700 dark:text-slate-300 font-semibold">{{ sch.period_label }}</td>
                <td class="py-2 px-3 text-slate-600 dark:text-slate-400">{{ sch.due_date }}</td>
                <td class="py-2 px-3 text-right font-mono">{{ formatCurrency(sch.amount_due) }}</td>
                <td class="py-2 px-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ formatCurrency(sch.amount_paid) }}</td>
                <td class="py-2 px-3 text-right font-mono font-semibold text-slate-600 dark:text-slate-300">{{ formatCurrency(sch.balance_after) }}</td>
                <td class="py-2 px-3 text-center">
                  <span
                    class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                    :class="sch.status === 'Paid' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'"
                  >
                    {{ sch.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <EmptyState v-else title="No Amortization Schedule" description="No itemized schedule records generated for this loan." />
      </div>

      <!-- Footer Buttons -->
      <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end">
        <button
          type="button"
          class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { LoanItem } from '../types/types.loan_details';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  show: boolean;
  loan: LoanItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();
</script>
