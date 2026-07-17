<template>
  <Modal :show="show" dialog-class="max-w-2xl" @update:show="$emit('update:show', $event)">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-linear-to-r from-cyan-600 to-sky-600 rounded-t-2xl">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center">
          <i class="mdi mdi-bank-outline text-white text-lg"></i>
        </div>
        <div>
          <h3 class="text-sm font-black text-white">{{ isEditMode ? 'Edit Loan' : 'Issue New Loan' }}</h3>
          <p class="text-[10px] text-cyan-100">{{ isEditMode ? 'Update loan details or suspend.' : 'Record an employee loan and set up amortization.' }}</p>
        </div>
      </div>
      <button @click="$emit('update:show', false)" class="text-white/60 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <!-- Body -->
    <div class="px-6 py-5 space-y-5 max-h-[70vh] overflow-y-auto bg-white dark:bg-slate-900">
      <!-- Employee + Loan Type row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Employee <span class="text-red-500">*</span>
          </label>
          <CSelect
            v-model="form.idacct"
            placeholder="Select employee..."
            :options="[]"
            option-label="fullname"
            option-value="id"
            class="w-full"
          />
          <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Employee account ID (idacct)</p>
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Loan Type <span class="text-red-500">*</span>
          </label>
          <CSelect
            v-model="form.idloantype"
            placeholder="Select loan type..."
            :options="loanTypes"
            option-label="name"
            option-value="id"
            class="w-full"
          />
        </div>
      </div>

      <!-- Reference + Start Period -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Reference No.
          </label>
          <input
            v-model="form.reference_no"
            type="text"
            placeholder="e.g. SSS-2024-0001"
            class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 dark:focus:border-cyan-400 outline-none transition-all"
          />
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Start Period <span class="text-red-500">*</span>
          </label>
          <CSelect
            v-model="form.start_period"
            placeholder="Select period..."
            :options="periods"
            :option-label="(p) => `${p.period_start} to ${p.period_end}`"
            option-value="id"
            class="w-full"
          />
        </div>
      </div>

      <!-- Principal + Term + Amort -->
      <div class="grid grid-cols-3 gap-4">
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Principal <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 dark:text-slate-500 font-bold">₱</span>
            <input
              v-model="form.principal"
              @change="onPrincipalOrTermChange"
              type="number"
              min="0"
              step="0.01"
              placeholder="0.00"
              class="w-full text-xs pl-6 pr-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 outline-none transition-all text-right font-mono"
            />
          </div>
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Term Count <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.term_count"
            @change="onPrincipalOrTermChange"
            type="number"
            min="1"
            placeholder="e.g. 24"
            class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 outline-none transition-all text-right font-mono"
          />
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Amort/Period <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 dark:text-slate-500 font-bold">₱</span>
            <input
              v-model="form.amort_amount"
              type="number"
              min="0"
              step="0.01"
              placeholder="0.00"
              class="w-full text-xs pl-6 pr-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-cyan-50 dark:bg-cyan-900/10 text-cyan-700 dark:text-cyan-300 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 outline-none transition-all text-right font-mono font-bold"
            />
          </div>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Auto-derived from Principal ÷ Term</p>
        </div>
      </div>

      <!-- Remarks -->
      <div>
        <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
          Remarks
        </label>
        <textarea
          v-model="form.remarks"
          rows="2"
          placeholder="Optional notes about this loan..."
          class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 outline-none transition-all resize-none"
        ></textarea>
      </div>
    </div>

    <!-- Footer -->
    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2.5 bg-slate-50/80 dark:bg-slate-800/50 rounded-b-2xl">
      <button
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors border border-slate-200 dark:border-slate-700"
      >
        Cancel
      </button>
      <button
        @click="$emit('submit')"
        :disabled="isSubmitting"
        class="px-5 py-2 text-xs font-black text-white bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 rounded-xl transition-all shadow-sm hover:shadow-md disabled:opacity-60 disabled:cursor-not-allowed flex items-center gap-2"
      >
        <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin text-sm"></i>
        <i v-else class="mdi mdi-content-save-outline text-sm"></i>
        {{ isSubmitting ? 'Saving...' : (isEditMode ? 'Update Loan' : 'Issue Loan') }}
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { defineAsyncComponent } from 'vue';
import type { LoanFormPayload, LoanType, PayrollPeriod } from '../types/types.loans';

const Modal = defineAsyncComponent(() => import('@/src/components/Modal.vue'));

defineProps<{
  show: boolean;
  isEditMode: boolean;
  isSubmitting: boolean;
  form: LoanFormPayload;
  loanTypes: LoanType[];
  periods: PayrollPeriod[];
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'submit'): void;
  (e: 'deriveAmort'): void;
}>();

function onPrincipalOrTermChange() {
  emit('deriveAmort');
}
</script>
