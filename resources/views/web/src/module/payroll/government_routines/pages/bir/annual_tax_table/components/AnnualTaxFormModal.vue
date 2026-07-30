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
            {{ bracketData ? 'Edit BIR Annual Tax Bracket' : 'Add BIR Annual Tax Bracket' }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Define statutory annual income tax parameters under TRAIN Law RR 2-2023.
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
      <!-- Section 1: Effective Date & Active Status -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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

        <!-- Status Toggle -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Bracket Status</span>
          </label>
          <div class="flex items-center h-10 px-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
            <label class="inline-flex items-center cursor-pointer gap-2">
              <input
                type="checkbox"
                v-model="form.is_active"
                class="sr-only peer"
              />
              <div class="relative w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:after:border-slate-600 peer-checked:bg-cyan-600"></div>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">
                {{ form.is_active ? 'Active Schedule' : 'Inactive' }}
              </span>
            </label>
          </div>
        </div>
      </div>

      <!-- Section 2: Compensation Range Boundaries -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Taxable Income From -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Taxable Income From (₱) <span class="text-rose-500">*</span></span>
          </label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.taxable_income_from"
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

        <!-- Taxable Income To / Top Bracket Toggle -->
        <div>
          <div class="flex items-center justify-between h-5 mb-1">
            <label class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
              Taxable Income To (₱)
            </label>
            <label class="inline-flex items-center gap-1.5 cursor-pointer text-slate-500 dark:text-slate-400 hover:text-cyan-600">
              <input
                type="checkbox"
                v-model="isMaxTopBracket"
                class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500 cursor-pointer"
              />
              <span class="text-[11px] font-bold text-purple-700 dark:text-purple-300">And Above</span>
            </label>
          </div>

          <div v-if="!isMaxTopBracket" class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
            <InputNumber
              v-model="form.taxable_income_to"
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
            class="flex items-center h-10 px-3.5 rounded-lg border border-purple-200 dark:border-purple-800 bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 font-mono text-xs font-bold"
          >
            <i class="mdi mdi-arrow-up-bold text-base mr-1.5"></i>
            And Above (MAX)
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Upper bound ceiling threshold.</p>
        </div>
      </div>

      <!-- Section 3: Tax Rates & Base Excess Parameters -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Fixed Tax Amount -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Fixed Tax (₱)</span>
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
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Base tax component.</p>
        </div>

        <!-- Tax Rate Percent -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Tax Rate (%)</span>
          </label>
          <div class="relative">
            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">%</span>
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
          </div>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Percentage on excess.</p>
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
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Baseline threshold.</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="$emit('close')"
          class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>

        <button
          type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
        >
          <i class="mdi mdi-check text-base"></i>
          {{ bracketData ? 'Update Bracket' : 'Save Bracket' }}
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import type { BirAnnualTaxBracket, BirAnnualTaxFormData } from '../types/bir_annual_tax_table.types';

const props = defineProps<{
  isOpen: boolean;
  bracketData?: BirAnnualTaxBracket | null;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', payload: BirAnnualTaxFormData): void;
}>();

const isMaxTopBracket = ref(false);

const form = reactive<BirAnnualTaxFormData>({
  id: undefined,
  effective_date: '2023-01-01',
  taxable_income_from: 0,
  taxable_income_to: 250000,
  fixed_tax_amount: 0,
  tax_rate_percent: 0,
  excess_over_amount: 0,
  is_active: true,
});

watch(
  () => props.bracketData,
  (newVal) => {
    if (newVal) {
      form.id = newVal.id;
      form.effective_date = newVal.effective_date;
      form.taxable_income_from = Number(newVal.taxable_income_from);
      form.taxable_income_to = newVal.taxable_income_to !== null ? Number(newVal.taxable_income_to) : null;
      form.fixed_tax_amount = Number(newVal.fixed_tax_amount);
      form.tax_rate_percent = Number(newVal.tax_rate_percent);
      form.excess_over_amount = Number(newVal.excess_over_amount);
      form.is_active = newVal.is_active;

      isMaxTopBracket.value = newVal.taxable_income_to === null;
    } else {
      resetForm();
    }
  },
  { immediate: true }
);

watch(isMaxTopBracket, (val) => {
  if (val) {
    form.taxable_income_to = null;
  } else if (form.taxable_income_to === null) {
    form.taxable_income_to = 400000;
  }
});

function resetForm() {
  form.id = undefined;
  form.effective_date = '2023-01-01';
  form.taxable_income_from = 0;
  form.taxable_income_to = 250000;
  form.fixed_tax_amount = 0;
  form.tax_rate_percent = 0;
  form.excess_over_amount = 0;
  form.is_active = true;

  isMaxTopBracket.value = false;
}

function save() {
  emit('save', { ...form });
}
</script>
