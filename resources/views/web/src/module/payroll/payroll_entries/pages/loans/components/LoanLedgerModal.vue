<template>
  <Modal :show="show" dialog-class="max-w-3xl" @update:show="$emit('update:show', $event)">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-linear-to-r from-slate-700 to-slate-800 rounded-t-2xl">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-xl bg-white/15 flex items-center justify-center">
          <i class="mdi mdi-table-of-contents text-white text-lg"></i>
        </div>
        <div>
          <h3 class="text-sm font-black text-white">Amortization Ledger</h3>
          <p v-if="loan" class="text-[10px] text-slate-300">
            {{ loan.employee?.fullname }} · {{ loan.loan_type?.name }} · Ref: {{ loan.reference_no ?? '—' }}
          </p>
        </div>
      </div>
      <button @click="$emit('update:show', false)" class="text-white/60 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <!-- Loan summary strip -->
    <div v-if="loan" class="px-6 py-3.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/20 grid grid-cols-2 sm:grid-cols-4 gap-3">
      <div class="text-center">
        <p class="text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400 font-black mb-0.5">Principal</p>
        <p class="text-sm font-black text-slate-800 dark:text-white font-mono">{{ formatCurrency(loan.principal) }}</p>
      </div>
      <div class="text-center">
        <p class="text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400 font-black mb-0.5">Amort/Period</p>
        <p class="text-sm font-black text-slate-800 dark:text-white font-mono">{{ formatCurrency(loan.amort_amount) }}</p>
      </div>
      <div class="text-center">
        <p class="text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400 font-black mb-0.5">Terms</p>
        <p class="text-sm font-black text-slate-800 dark:text-white font-mono">{{ loan.paid_terms ?? 0 }} / {{ loan.term_count }}</p>
      </div>
      <div class="text-center">
        <p class="text-[10px] uppercase tracking-wider text-cyan-600 dark:text-cyan-400 font-black mb-0.5">Balance</p>
        <p
          class="text-sm font-black font-mono"
          :class="loan.balance <= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-cyan-600 dark:text-cyan-400'"
        >
          {{ formatCurrency(loan.balance) }}
        </p>
      </div>
    </div>

    <!-- Schedule table -->
    <div class="overflow-y-auto max-h-[55vh] bg-white dark:bg-slate-900">
      <div v-if="isLoading" class="flex items-center justify-center py-16">
        <div class="flex flex-col items-center gap-3">
          <i class="mdi mdi-loading mdi-spin text-3xl text-cyan-500"></i>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">Loading schedule...</p>
        </div>
      </div>

      <table v-else class="w-full text-xs">
        <thead class="sticky top-0 z-10">
          <tr class="bg-slate-50/90 dark:bg-slate-900 backdrop-blur border-b border-slate-100 dark:border-slate-800">
            <th class="text-center px-4 py-2.5 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400 w-12">#</th>
            <th class="text-left px-4 py-2.5 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Period Applied</th>
            <th class="text-right px-4 py-2.5 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Due Amount</th>
            <th class="text-right px-4 py-2.5 font-black text-[10px] uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Running Balance</th>
            <th class="text-center px-4 py-2.5 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="row in schedule"
            :key="row.id"
            class="border-b border-slate-100 dark:border-slate-800/70 transition-colors"
            :class="{
              'bg-emerald-50/40 dark:bg-emerald-900/5': row.status_key === 'paid',
              'bg-cyan-50/30 dark:bg-cyan-950/20': row.status_key === 'for_processing',
              'hover:bg-slate-50/60 dark:hover:bg-slate-700/10': !row.status_key || row.status_key === 'pending',
            }"
          >
            <td class="px-4 py-2.5 text-center font-black text-slate-400 dark:text-slate-600 font-mono text-[11px]">{{ row.seq }}</td>
            <td class="px-4 py-2.5 text-slate-600 dark:text-slate-400 font-semibold">{{ row.period_label ?? '—' }}</td>
            <td class="px-4 py-2.5 text-right font-mono font-semibold text-slate-700 dark:text-slate-300">{{ formatCurrency(row.due_amount) }}</td>
            <td class="px-4 py-2.5 text-right font-mono font-black" :class="(row.running_balance ?? 0) <= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-cyan-600 dark:text-cyan-400'">
              {{ formatCurrency(row.running_balance ?? 0) }}
            </td>
            <td class="px-4 py-2.5 text-center">
              <span
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide"
                :class="{
                  'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400': row.status_key === 'paid',
                  'bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 border border-cyan-300 dark:border-cyan-700/50': row.status_key === 'for_processing',
                  'bg-slate-100 dark:bg-slate-700/60 text-slate-500 dark:text-slate-400': !row.status_key || row.status_key === 'pending',
                }"
              >
                <i
                  :class="{
                    'mdi mdi-check-circle text-emerald-500': row.status_key === 'paid',
                    'mdi mdi-progress-clock text-cyan-500': row.status_key === 'for_processing',
                    'mdi mdi-clock-outline text-slate-400': !row.status_key || row.status_key === 'pending',
                  }"
                  class="text-xs"
                ></i>
                {{ row.status_label ?? (row.paid ? 'Paid' : 'Pending') }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Footer -->
    <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-800 flex justify-end bg-slate-50/80 dark:bg-slate-800/50 rounded-b-2xl">
      <button
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
      >
        Close
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { defineAsyncComponent } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { PayrollLoan, PayrollLoanSchedule } from '../types/types.loans';

const Modal = defineAsyncComponent(() => import('@/src/components/Modal.vue'));

defineProps<{
  show: boolean;
  isLoading: boolean;
  loan: PayrollLoan | null;
  schedule: PayrollLoanSchedule[];
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
}>();
</script>
