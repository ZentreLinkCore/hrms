<template>
  <Modal :show="isOpen" @update:show="$emit('close')" dialogClass="max-w-xl">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/40">
          <i :class="['mdi text-xl', bracketData ? 'mdi-pencil-outline' : 'mdi-plus']"></i>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">
            {{ bracketData ? 'Edit BIR Tax Bracket' : 'Add BIR Tax Bracket' }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Define statutory withholding tax parameters under TRAIN Law RR 2-2023.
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

    <!-- Form Content -->
    <form @submit.prevent="save" class="p-6 space-y-5 text-xs">
      <!-- Section 1: Schedule Parameters -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Payroll Frequency -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Payroll Frequency <span class="text-rose-500">*</span></span>
          </label>
          <CSelect
            v-model="form.payroll_frequency"
            :options="frequencyOptions"
            placeholder="Select Frequency"
          />
        </div>

        <!-- Effective Date (VDatePicker) -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Effective Date <span class="text-rose-500">*</span></span>
          </label>
          <VDatePicker
            v-model:value="form.effective_date"
            valueType="format"
            format="YYYY-MM-DD"
            placeholder="YYYY-MM-DD"
            class="w-full"
            :input-class="'w-full h-10 px-3.5 text-xs font-bold font-mono rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer'"
          />
        </div>
      </div>

      <!-- Section 2: Compensation Range Boundaries -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Taxable Compensation From -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Taxable Comp From (₱) <span class="text-rose-500">*</span></span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.taxable_compensation_from"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all'"
            />
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Lower bound compensation threshold.</p>
        </div>

        <!-- Taxable Compensation To / Top Bracket Toggle -->
        <div>
          <div class="flex items-center justify-between h-5 mb-1">
            <label class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
              Taxable Comp To (₱)
            </label>
            <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-500 dark:text-slate-400 hover:text-cyan-600">
              <input
                type="checkbox"
                v-model="isTopBracket"
                class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 cursor-pointer"
              />
              <span class="text-[11px] font-bold text-purple-700 dark:text-purple-300">And Above</span>
            </label>
          </div>

          <div v-if="!isTopBracket" class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.taxable_compensation_to"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all'"
            />
          </div>
          <div
            v-else
            class="h-10 px-3.5 rounded-lg bg-purple-50 dark:bg-purple-950/40 border border-purple-200/60 dark:border-purple-800/40 flex items-center gap-2 text-purple-700 dark:text-purple-300 font-bold text-xs"
          >
            <i class="mdi mdi-arrow-up-bold text-sm"></i>
            <span>And Above (NULL - Top Tier Bracket)</span>
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Upper bound ceiling (or check "And Above").</p>
        </div>
      </div>

      <!-- Section 3: Tax Formula Breakdown Parameters -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Fixed Tax Amount -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Fixed Base Tax (₱)</span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.fixed_tax_amount"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all'"
            />
          </div>
        </div>

        <!-- Tax Rate Percent -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Tax Rate (%)</span>
          </label>
          <div class="relative">
            <InputNumber
              v-model="form.tax_rate_percent"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              :max="100"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all'"
            />
            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">%</span>
          </div>
        </div>

        <!-- Excess Over Amount -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Excess Over Base (₱)</span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.excess_over_amount"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              placeholder="0.00"
              :unstyled="true"
              :pt="{ root: { class: 'w-full' } }"
              :inputClass="'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all'"
            />
          </div>
        </div>
      </div>

      <!-- Section 4: Active Status Toggle -->
      <div class="flex items-center justify-between pt-3 border-t border-slate-200 dark:border-slate-800">
        <div>
          <span class="font-bold text-slate-900 dark:text-white">Active Status</span>
          <p class="text-[11px] text-slate-500 dark:text-slate-400">Enable this tax bracket for active payroll run calculations.</p>
        </div>
        <label class="relative inline-flex items-center cursor-pointer">
          <input type="checkbox" v-model="form.is_active" class="sr-only peer" />
          <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-cyan-600"></div>
        </label>
      </div>

      <!-- Footer Buttons -->
      <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-transparent dark:border-slate-700 cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="submit"
          class="px-5 py-2 text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-500 rounded-xl transition-colors shadow-md cursor-pointer flex items-center gap-1.5"
        >
          <i class="mdi mdi-check text-base"></i>
          <span>Save Tax Bracket</span>
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import VDatePicker from 'vue-datepicker-next';
import InputNumber from 'primevue/inputnumber';
import type { BirPeriodicTaxBracket, BirPeriodicTaxFormData, PayrollFrequency } from '../types/bir_periodic_tax_table.types';

const props = defineProps<{
  isOpen: boolean;
  bracketData?: BirPeriodicTaxBracket | null;
  defaultFrequency?: PayrollFrequency;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', payload: BirPeriodicTaxFormData): void;
}>();

const frequencyOptions = [
  { value: 'SEMI_MONTHLY', label: 'Semi-Monthly' },
  { value: 'MONTHLY', label: 'Monthly' },
  { value: 'BI_WEEKLY', label: 'Bi-Weekly' },
  { value: 'WEEKLY', label: 'Weekly' },
  { value: 'DAILY', label: 'Daily' },
  { value: 'ANNUAL', label: 'Annual (Year-End / BIR 2316)' },
];

const isTopBracket = ref(false);

const form = reactive<BirPeriodicTaxFormData>({
  id: undefined,
  effective_date: '2023-01-01',
  payroll_frequency: 'SEMI_MONTHLY',
  taxable_compensation_from: 0,
  taxable_compensation_to: 10417.00,
  fixed_tax_amount: 0,
  tax_rate_percent: 0,
  excess_over_amount: 0,
  is_active: true,
});

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      if (props.bracketData) {
        form.id = props.bracketData.id;
        form.effective_date = props.bracketData.effective_date;
        form.payroll_frequency = props.bracketData.payroll_frequency;
        form.taxable_compensation_from = Number(props.bracketData.taxable_compensation_from);
        form.taxable_compensation_to = props.bracketData.taxable_compensation_to !== null ? Number(props.bracketData.taxable_compensation_to) : null;
        form.fixed_tax_amount = Number(props.bracketData.fixed_tax_amount);
        form.tax_rate_percent = Number(props.bracketData.tax_rate_percent);
        form.excess_over_amount = Number(props.bracketData.excess_over_amount);
        form.is_active = props.bracketData.is_active;

        isTopBracket.value = props.bracketData.taxable_compensation_to === null;
      } else {
        form.id = undefined;
        form.effective_date = '2023-01-01';
        form.payroll_frequency = props.defaultFrequency || 'SEMI_MONTHLY';
        form.taxable_compensation_from = 0;
        form.taxable_compensation_to = 10417.00;
        form.fixed_tax_amount = 0;
        form.tax_rate_percent = 0;
        form.excess_over_amount = 0;
        form.is_active = true;

        isTopBracket.value = false;
      }
    }
  },
  { immediate: true }
);

function save() {
  emit('save', {
    ...form,
    taxable_compensation_from: Number(form.taxable_compensation_from || 0),
    taxable_compensation_to: isTopBracket.value ? null : Number(form.taxable_compensation_to || 0),
    fixed_tax_amount: Number(form.fixed_tax_amount || 0),
    tax_rate_percent: Number(form.tax_rate_percent || 0),
    excess_over_amount: Number(form.excess_over_amount || 0),
  });
}
</script>
