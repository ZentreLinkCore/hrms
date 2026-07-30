<template>
  <Modal :show="isOpen" @update:show="$emit('close')" dialogClass="max-w-2xl">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40">
          <i class="mdi mdi-calculator-variant text-xl"></i>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">
            Interactive Tax Annualization Sandbox
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Simulate year-end tax annualization, computed tax due, and employee tax refund / collectible adjustments.
          </p>
        </div>
      </div>

      <button
        @click="$emit('close')"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
      >
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="p-6 space-y-5 text-xs">
      <!-- Input Parameters Card -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Annual Taxable Income Input -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Annual Taxable Income (₱) <span class="text-rose-500">*</span></span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="inputIncome"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="e.g. 500,000.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all'"
            />
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
            Gross taxable compensation net of statutory contributions & non-taxable bonus (< ₱90k).
          </p>
        </div>

        <!-- YTD Tax Withheld Input -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Total YTD Tax Withheld (₱)</span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="inputWithheld"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="e.g. 40,000.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all'"
            />
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
            Sum of regular periodic withholding tax deducted during the tax year.
          </p>
        </div>
      </div>

      <!-- Action Button -->
      <div class="flex items-center justify-end">
        <button
          @click="runCalculation"
          :disabled="calcLoading"
          class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 px-4 py-2 text-xs font-bold text-white hover:bg-purple-500 transition-colors shadow-sm cursor-pointer disabled:opacity-50"
        >
          <i :class="['mdi text-base', calcLoading ? 'mdi-loading mdi-spin' : 'mdi-calculator']"></i>
          <span>Compute Year-End Annualization</span>
        </button>
      </div>

      <!-- Calculation Result Panel -->
      <div v-if="result" class="space-y-4 pt-4 border-t border-slate-200/60 dark:border-slate-700">
        <!-- Results Banner Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <!-- Annual Tax Due -->
          <div class="p-4 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Computed Annual Tax Due
            </p>
            <p class="mt-1 text-base font-black font-mono text-slate-900 dark:text-white">
              {{ formatCurrency(result.annual_tax_due) }}
            </p>
          </div>

          <!-- YTD Tax Withheld -->
          <div class="p-4 rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total YTD Tax Withheld
            </p>
            <p class="mt-1 text-base font-black font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(result.ytd_tax_withheld) }}
            </p>
          </div>

          <!-- Tax Adjustment Result -->
          <div
            :class="[
              'p-4 rounded-xl border transition-all',
              result.adjustment_type === 'REFUND'
                ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800/60'
                : result.adjustment_type === 'COLLECTIBLE'
                ? 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800/60'
                : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700'
            ]"
          >
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Year-End Tax Adjustment
            </p>
            <p
              :class="[
                'mt-1 text-base font-black font-mono',
                result.adjustment_type === 'REFUND'
                  ? 'text-emerald-600 dark:text-emerald-400'
                  : result.adjustment_type === 'COLLECTIBLE'
                  ? 'text-amber-600 dark:text-amber-400'
                  : 'text-slate-600 dark:text-slate-300'
              ]"
            >
              {{ formatCurrency(result.tax_adjustment) }}
            </p>
            <div class="mt-1">
              <span
                :class="[
                  'inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full',
                  result.adjustment_type === 'REFUND'
                    ? 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300'
                    : result.adjustment_type === 'COLLECTIBLE'
                    ? 'bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300'
                    : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
                ]"
              >
                <i
                  :class="[
                    'mdi text-xs',
                    result.adjustment_type === 'REFUND'
                      ? 'mdi-cash-refund'
                      : result.adjustment_type === 'COLLECTIBLE'
                      ? 'mdi-alert-circle-outline'
                      : 'mdi-check-circle-outline'
                  ]"
                ></i>
                {{
                  result.adjustment_type === 'REFUND'
                    ? 'TAX REFUND (Pay to EE)'
                    : result.adjustment_type === 'COLLECTIBLE'
                    ? 'ADDITIONAL TAX (Deduct)'
                    : 'NEUTRAL / ZERO'
                }}
              </span>
            </div>
          </div>
        </div>

        <!-- Matched Bracket Breakdown Card -->
        <div
          v-if="result.matched_bracket"
          class="p-4 rounded-xl border border-purple-200/60 dark:border-purple-900/50 bg-purple-50/40 dark:bg-purple-950/30 space-y-2.5"
        >
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-purple-800 dark:text-purple-300">
              Matched TRAIN Law Annual Tax Bracket
            </span>
            <span class="font-mono text-xs font-black text-purple-600 dark:text-purple-400">
              Bracket Step #{{ result.matched_bracket.id }}
            </span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px] font-mono">
            <div>
              <span class="text-slate-500 dark:text-slate-400 block text-[10px]">Income Range</span>
              <span class="font-bold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(result.matched_bracket.taxable_income_from) }} -
                {{ result.matched_bracket.taxable_income_to !== null ? formatCurrency(result.matched_bracket.taxable_income_to) : 'MAX' }}
              </span>
            </div>

            <div>
              <span class="text-slate-500 dark:text-slate-400 block text-[10px]">Fixed Base Tax</span>
              <span class="font-bold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(result.matched_bracket.fixed_tax_amount) }}
              </span>
            </div>

            <div>
              <span class="text-slate-500 dark:text-slate-400 block text-[10px]">Base Excess Over</span>
              <span class="font-bold text-slate-800 dark:text-slate-200">
                {{ formatCurrency(result.matched_bracket.excess_over_amount) }}
              </span>
            </div>

            <div>
              <span class="text-slate-500 dark:text-slate-400 block text-[10px]">Tax Rate (%)</span>
              <span class="font-bold text-purple-600 dark:text-purple-400">
                {{ result.matched_bracket.tax_rate_percent.toFixed(2) }}%
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import type { AnnualTaxLookupPayload, AnnualTaxLookupResult } from '../types/bir_annual_tax_table.types';

defineProps<{
  isOpen: boolean;
  calcLoading: boolean;
  result: AnnualTaxLookupResult | null;
  formatCurrency: (val: number | null | undefined) => string;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'calculate', payload: AnnualTaxLookupPayload): void;
}>();

const inputIncome = ref(500000);
const inputWithheld = ref(40000);

function runCalculation() {
  emit('calculate', {
    annual_taxable_income: inputIncome.value || 0,
    ytd_tax_withheld: inputWithheld.value || 0,
  });
}
</script>
