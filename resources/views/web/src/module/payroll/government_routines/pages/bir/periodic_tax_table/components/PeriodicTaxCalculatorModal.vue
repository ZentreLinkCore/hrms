<template>
  <Modal :show="isOpen" @update:show="$emit('close')" dialogClass="max-w-2xl">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40">
          <i class="mdi mdi-calculator-variant text-xl"></i>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">
            Interactive BIR Withholding Tax Calculator
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Verify BIR withholding tax computations for regular payroll runs under TRAIN Law RR 2-2023.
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

    <!-- Modal Content -->
    <div class="p-6 space-y-5 text-xs">
      <!-- Input Controls Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-200/60 dark:border-slate-800">
        <!-- Frequency Select -->
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
            Payroll Frequency
          </label>
          <CSelect
            v-model="calcFrequency"
            :options="frequencyOptions"
            placeholder="Select Frequency"
          />
        </div>

        <!-- Net Taxable Compensation Input -->
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">
            Net Taxable Compensation (₱)
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="taxableCompensation"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all'"
            />
          </div>
        </div>
      </div>

      <!-- Live Computation Result Card -->
      <div v-if="lookupResult" class="space-y-4">
        <!-- Primary Tax Result Banner -->
        <div class="rounded-2xl bg-gradient-to-br from-purple-900 via-indigo-900 to-slate-900 p-5 text-white shadow-xl relative overflow-hidden">
          <div class="absolute -right-6 -bottom-6 text-white/5 text-9xl pointer-events-none">
            <i class="mdi mdi-cash-multiple"></i>
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 relative z-10">
            <div>
              <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-400/20 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-purple-200 border border-purple-400/30">
                <i class="mdi mdi-calculator"></i>
                Computed Withholding Tax
              </span>
              <h2 class="mt-2 text-3xl font-black font-mono text-purple-100">
                {{ formatCurrency(lookupResult.total_withholding_tax) }}
              </h2>
              <p class="text-xs text-purple-200/80 mt-1">
                Deduction for <span class="font-bold text-white">{{ formatFrequency(calcFrequency) }}</span> payroll period
              </p>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 border border-white/15 text-right font-mono text-xs space-y-1 min-w-[160px]">
              <div class="flex justify-between gap-3 text-purple-200">
                <span>Fixed Tax:</span>
                <span class="font-bold text-white">{{ formatCurrency(lookupResult.fixed_tax) }}</span>
              </div>
              <div class="flex justify-between gap-3 text-purple-200">
                <span>Variable Tax:</span>
                <span class="font-bold text-white">{{ formatCurrency(lookupResult.percentage_tax) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Step-by-Step Audit Breakdown Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-4 space-y-3">
          <h4 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-text-box-search-outline text-purple-500"></i>
            Step-by-Step Tax Calculation Audit Breakdown
          </h4>

          <div v-if="lookupResult.matched_bracket" class="space-y-2.5 divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
            <!-- Step 1: Net Taxable Comp -->
            <div class="flex items-center justify-between pt-1">
              <span class="text-slate-600 dark:text-slate-400 font-medium">1. Net Taxable Compensation</span>
              <span class="font-mono font-bold text-slate-900 dark:text-white">{{ formatCurrency(lookupResult.taxable_compensation) }}</span>
            </div>

            <!-- Step 2: Matched Bracket Range -->
            <div class="flex items-center justify-between pt-2">
              <span class="text-slate-600 dark:text-slate-400 font-medium">2. Matched BIR Tax Bracket</span>
              <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400">
                {{ formatCurrency(lookupResult.matched_bracket.taxable_compensation_from) }}
                –
                {{ lookupResult.matched_bracket.taxable_compensation_to !== null ? formatCurrency(lookupResult.matched_bracket.taxable_compensation_to) : 'And Above' }}
              </span>
            </div>

            <!-- Step 3: Base Excess Over Threshold -->
            <div class="flex items-center justify-between pt-2">
              <span class="text-slate-600 dark:text-slate-400 font-medium">3. Excess Over Base Threshold (₱{{ lookupResult.matched_bracket.excess_over_amount.toLocaleString() }})</span>
              <span class="font-mono font-bold text-slate-900 dark:text-white">{{ formatCurrency(lookupResult.excess_amount) }}</span>
            </div>

            <!-- Step 4: Percentage Tax Calculation -->
            <div class="flex items-center justify-between pt-2">
              <span class="text-slate-600 dark:text-slate-400 font-medium">
                4. Variable Tax ({{ lookupResult.matched_bracket.tax_rate_percent }}% of Excess ₱{{ lookupResult.excess_amount.toLocaleString() }})
              </span>
              <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ formatCurrency(lookupResult.percentage_tax) }}</span>
            </div>

            <!-- Step 5: Fixed Tax Base -->
            <div class="flex items-center justify-between pt-2">
              <span class="text-slate-600 dark:text-slate-400 font-medium">5. Fixed Base Tax Amount</span>
              <span class="font-mono font-bold text-slate-900 dark:text-white">{{ formatCurrency(lookupResult.fixed_tax) }}</span>
            </div>

            <!-- Step 6: Total Formula -->
            <div class="flex items-center justify-between pt-2 font-bold text-purple-700 dark:text-purple-300">
              <span>Final Formula (Fixed Tax + Variable Tax)</span>
              <span class="font-mono text-sm">
                {{ formatCurrency(lookupResult.fixed_tax) }} + {{ formatCurrency(lookupResult.percentage_tax) }} = {{ formatCurrency(lookupResult.total_withholding_tax) }}
              </span>
            </div>
          </div>

          <div v-else class="p-4 text-center text-slate-500 dark:text-slate-400">
            No matching active tax bracket found for {{ formatCurrency(lookupResult.taxable_compensation) }} under {{ formatFrequency(calcFrequency) }} schedule.
          </div>
        </div>
      </div>

      <!-- Footer Action -->
      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex justify-end">
        <button
          @click="$emit('close')"
          class="px-5 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
        >
          Close Calculator
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import { useBirPeriodicTaxTableApi } from '../api/bir_periodic_tax_table.api';
import type { PayrollFrequency, TaxLookupResult } from '../types/bir_periodic_tax_table.types';

const props = defineProps<{
  isOpen: boolean;
  initialSalary?: number;
  initialFrequency?: PayrollFrequency;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

const api = useBirPeriodicTaxTableApi();

const calcFrequency = ref<PayrollFrequency>(props.initialFrequency || 'ANNUAL');
const taxableCompensation = ref<number>(
  props.initialSalary
    ? props.initialSalary
    : props.initialFrequency === 'ANNUAL'
    ? 300000
    : 25000
);
const lookupResult = ref<TaxLookupResult | null>(null);

const frequencyOptions = [
  { value: 'ANNUAL', label: 'Annual (Year-End / BIR 2316)' },
  { value: 'SEMI_MONTHLY', label: 'Semi-Monthly (15th / 30th)' },
  { value: 'MONTHLY', label: 'Monthly' },
  { value: 'BI_WEEKLY', label: 'Bi-Weekly (Every 2 Weeks)' },
  { value: 'WEEKLY', label: 'Weekly' },
  { value: 'DAILY', label: 'Daily' },
];

async function calculateTax() {
  lookupResult.value = await api.lookupTax(calcFrequency.value, taxableCompensation.value);
}

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      if (props.initialFrequency) {
        calcFrequency.value = props.initialFrequency;
        if (props.initialFrequency === 'ANNUAL' && taxableCompensation.value < 50000) {
          taxableCompensation.value = 300000;
        }
      }
      calculateTax();
    }
  },
  { immediate: true }
);

watch(calcFrequency, (newFreq, oldFreq) => {
  if (newFreq === 'ANNUAL' && oldFreq !== 'ANNUAL' && taxableCompensation.value < 50000) {
    taxableCompensation.value = 300000;
  } else if (newFreq !== 'ANNUAL' && oldFreq === 'ANNUAL' && taxableCompensation.value > 200000) {
    taxableCompensation.value = 25000;
  }
});

watch([calcFrequency, taxableCompensation], () => {
  calculateTax();
});

function formatFrequency(freq: PayrollFrequency): string {
  const map: Record<PayrollFrequency, string> = {
    ANNUAL: 'Annual (Year-End / BIR 2316)',
    SEMI_MONTHLY: 'Semi-Monthly',
    MONTHLY: 'Monthly',
    DAILY: 'Daily',
    WEEKLY: 'Weekly',
    BI_WEEKLY: 'Bi-Weekly',
  };
  return map[freq] || freq;
}

function formatCurrency(val: number | null | undefined): string {
  if (val === null || val === undefined) return '₱0.00';
  return new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(val);
}
</script>
