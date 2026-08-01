<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-4xl"
    @update:show="$emit('close')"
  >
    <div class="p-6 space-y-6">
      <!-- Modal Header Bar -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-notebook-plus-outline text-cyan-600 dark:text-cyan-400 text-xl"></i>
          <span>Generate Journal Voucher (JV)</span>
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>
      <!-- 1. Info Banner -->
      <div class="bg-cyan-50 dark:bg-cyan-950/40 p-4 rounded-2xl border border-cyan-200/60 dark:border-cyan-800 text-xs space-y-1.5">
        <div class="flex items-center gap-2 font-bold text-cyan-800 dark:text-cyan-300">
          <i class="mdi mdi-information-outline text-base"></i>
          <span>Financial Posting Engine — Option A Double-Entry Balancing</span>
        </div>
        <p class="text-slate-600 dark:text-slate-300">
          Select a completed payroll cutoff run below. The engine will aggregate gross earnings to Debit Expense COAs and statutory deductions/net pay to Credit Liability COAs. Rounding cent variances will automatically balance to Clearing Account 2030-004.
        </p>
      </div>

      <!-- 2. Eligible Payroll Runs Selection Table -->
      <div class="space-y-2">
        <label class="block text-xs font-bold uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          Select Processed Payroll Cutoff Run
        </label>

        <div v-if="eligibleRuns.length === 0" class="p-6 bg-slate-50 dark:bg-slate-900 rounded-xl text-center text-xs text-slate-400">
          <i class="mdi mdi-check-decagram text-2xl text-emerald-500 mb-1"></i>
          <p class="font-bold text-slate-600 dark:text-slate-300">All Processed Payroll Runs Have Active JVs</p>
          <p class="text-slate-400 mt-0.5">No unposted payroll runs detected.</p>
        </div>

        <div v-else class="border border-slate-200/80 dark:border-slate-700 rounded-xl overflow-hidden shadow-xs">
          <div class="max-h-[220px] overflow-y-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
              <thead class="bg-slate-100 dark:bg-slate-900 text-[11px] font-black uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-10">
                <tr>
                  <th class="py-2.5 px-4 text-center w-12">Select</th>
                  <th class="py-2.5 px-4">Pay Period</th>
                  <th class="py-2.5 px-4 text-center">Headcount</th>
                  <th class="py-2.5 px-4 text-right">Total Gross</th>
                  <th class="py-2.5 px-4 text-right">Total Net</th>
                  <th class="py-2.5 px-4 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr
                  v-for="run in eligibleRuns"
                  :key="run.id"
                  :class="[
                    'cursor-pointer transition-all duration-150',
                    selectedPayRunId === run.id
                      ? 'bg-cyan-50/80 dark:bg-cyan-950/60 font-semibold ring-1 ring-cyan-500/30'
                      : 'hover:bg-slate-50 dark:hover:bg-slate-800/40'
                  ]"
                  @click="$emit('select-run', run.id)"
                >
                  <td class="py-3 px-4 text-center">
                    <input
                      type="radio"
                      name="selected_pay_run"
                      :value="run.id"
                      :checked="selectedPayRunId === run.id"
                      class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 cursor-pointer accent-cyan-600"
                    />
                  </td>
                  <td class="py-3 px-4">
                    <div>
                      <p class="font-bold text-slate-900 dark:text-white">
                        {{ run.pay_period_label }}
                      </p>
                      <p class="text-[11px] font-mono text-cyan-600 dark:text-cyan-400">
                        {{ run.pay_period_code }}
                      </p>
                    </div>
                  </td>
                  <td class="py-3 px-4 text-center font-mono font-bold text-slate-700 dark:text-slate-300">
                    {{ run.employee_count }}
                  </td>
                  <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                    {{ formatCurrency(run.total_gross) }}
                  </td>
                  <td class="py-3 px-4 text-right font-mono font-bold text-indigo-600 dark:text-indigo-400">
                    {{ formatCurrency(run.total_net) }}
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 text-[10px] font-extrabold border border-emerald-200 dark:border-emerald-800">
                      {{ run.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- 3. Form Configuration Options -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 text-xs">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
            Posting Date <span class="text-rose-500">*</span>
          </label>
          <v-date-picker
            v-model:value="form.posting_date"
            value-type="format"
            format="YYYY-MM-DD"
            placeholder="Select posting date"
            input-class="w-full h-9 px-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:border-cyan-500 shadow-xs cursor-pointer"
            class="w-full"
          />
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
            Document Date <span class="text-rose-500">*</span>
          </label>
          <v-date-picker
            v-model:value="form.document_date"
            value-type="format"
            format="YYYY-MM-DD"
            placeholder="Select document date"
            input-class="w-full h-9 px-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:border-cyan-500 shadow-xs cursor-pointer"
            class="w-full"
          />
        </div>

        <div class="sm:col-span-2">
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
            Header Reference / Line Description
          </label>
          <input
            v-model="form.reference"
            type="text"
            placeholder="e.g. August 16-31 Payroll Cutoff Posting"
            class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:border-cyan-500"
          />
        </div>

        <div class="sm:col-span-2 flex items-center gap-3 pt-2">
          <input
            id="auto_balance"
            v-model="form.auto_balance_rounding"
            type="checkbox"
            class="rounded text-cyan-600 focus:ring-cyan-500 cursor-pointer"
          />
          <label for="auto_balance" class="text-slate-700 dark:text-slate-300 font-medium cursor-pointer">
            Auto-balance 1-5 cent micro-rounding variances against Clearing Account (2030-004)
          </label>
        </div>
      </div>

      <!-- 4. Actions -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
        <button
          type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Cancel
        </button>

        <button
          type="button"
          class="px-5 py-2 bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shadow-sm disabled:opacity-40 disabled:cursor-not-allowed"
          :disabled="!selectedPayRunId || isGenerating"
          @click="$emit('submit')"
        >
          <i :class="['mdi text-base', isGenerating ? 'mdi-loading mdi-spin' : 'mdi-notebook-plus-outline']"></i>
          <span>{{ isGenerating ? 'Generating JV Entries...' : 'Generate Journal Voucher' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { EligiblePayRunRow } from '../types/types.journal_voucher';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  isOpen: boolean;
  isGenerating: boolean;
  eligibleRuns: EligiblePayRunRow[];
  selectedPayRunId: number | null;
  form: {
    posting_date: string;
    document_date: string;
    reference: string;
    auto_balance_rounding: boolean;
  };
}>();

defineEmits<{
  (e: 'close'): void;
  (e: 'select-run', runId: number): void;
  (e: 'submit'): void;
}>();
</script>
