<template>
  <Modal :show="show" dialog-class="max-w-4xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="loan" class="flex flex-col max-h-[90vh] text-left">
      <!-- Fixed Header (Sticky Top) -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 shrink-0 bg-white dark:bg-slate-900 z-10">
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

      <!-- Scrollable Body (modal-dialog-scrollable) -->
      <div class="p-6 space-y-6 overflow-y-auto grow custom-scrollbar">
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
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <h5 class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">
              Amortization Schedule Details
            </h5>
            <span class="text-[10px] font-mono text-slate-400">
              Loan Start: {{ loan.start_date }}
            </span>
          </div>

          <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-100 dark:bg-slate-900 text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                  <th class="p-3 text-center">Inst #</th>
                  <th class="p-3">Due Date</th>
                  <th class="p-3">Pay Period</th>
                  <th class="p-3 text-right">Amount Due</th>
                  <th class="p-3 text-right">Amount Paid</th>
                  <th class="p-3 text-right">Ending Balance</th>
                  <th class="p-3 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
                <tr v-for="sch in formattedSchedule" :key="sch.installment_no" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
                  <td class="p-3 text-center font-mono font-bold text-slate-500">{{ sch.installment_no }}</td>
                  <td class="p-3 font-mono text-slate-700 dark:text-slate-300">{{ sch.due_date }}</td>
                  <td class="p-3 font-medium text-slate-600 dark:text-slate-300">{{ sch.period_label }}</td>
                  <td class="p-3 text-right font-mono font-bold text-slate-800 dark:text-slate-200">{{ formatCurrency(sch.amount_due) }}</td>
                  <td class="p-3 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ formatCurrency(sch.amount_paid) }}</td>
                  <td class="p-3 text-right font-mono text-slate-600 dark:text-slate-400">{{ formatCurrency(sch.balance_after) }}</td>
                  <td class="p-3 text-center">
                    <span
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold"
                      :class="sch.status === 'Paid' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'"
                    >
                      {{ sch.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Fixed Footer (Sticky Bottom) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end shrink-0 bg-slate-50 dark:bg-slate-900/90 z-10">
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
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { LoanItem } from '../types/types.loan_details';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  show: boolean;
  loan: LoanItem | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const formattedSchedule = computed(() => {
  if (!props.loan || !props.loan.schedule) return [];
  let runningBal = props.loan.principal_amount || 0;
  return props.loan.schedule.map((sch) => {
    let balAfter = sch.balance_after;
    if (
      balAfter === undefined ||
      balAfter === null ||
      (balAfter === 0 && runningBal > 0 && sch.amount_due > 0 && sch.amount_due < runningBal)
    ) {
      runningBal -= sch.amount_due || 0;
      balAfter = Math.max(0, Math.round(runningBal * 100) / 100);
    } else {
      runningBal = balAfter;
    }
    return {
      ...sch,
      balance_after: balAfter
    };
  });
});
</script>
