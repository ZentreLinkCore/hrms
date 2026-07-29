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
      <!-- Top Validation Summary Alert -->
      <div v-if="Object.keys(errors).length > 0" class="p-3.5 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/50 rounded-xl flex items-center gap-2.5 text-xs text-red-600 dark:text-red-400 font-semibold">
        <i class="mdi mdi-alert-circle-outline text-lg shrink-0 text-red-500"></i>
        <span>Please correct the highlighted validation error(s) before submitting.</span>
      </div>

      <!-- Employee + Loan Type row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Employee <span class="text-red-500">*</span>
          </label>
          <CSelect
            v-model="form.idacct"
            placeholder="Select employee..."
            :options="employees || []"
            option-label="name"
            option-value="id"
            class="w-full"
            :class="{ 'border-red-500 rounded-xl ring-1 ring-red-500/30': errors.idacct }"
          />
          <p v-if="errors.idacct" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.idacct }}
          </p>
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
            :class="{ 'border-red-500 rounded-xl ring-1 ring-red-500/30': errors.idloantype }"
          />
          <p v-if="errors.idloantype" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.idloantype }}
          </p>
        </div>
      </div>

      <!-- Reference + Start Period -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5 flex items-center justify-between">
            <span>Reference No. <span class="text-red-500">*</span></span>
            <span class="text-[10px] text-cyan-600 dark:text-cyan-400 font-semibold cursor-pointer hover:underline" @click="generateRefNo">Auto-generate</span>
          </label>
          <div class="relative">
            <input
              v-model="form.reference_no"
              type="text"
              placeholder="e.g. LN-2026-0001"
              class="w-full text-xs pl-3 pr-9 py-2.5 rounded-xl border bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 outline-none transition-all font-mono font-bold"
              :class="errors.reference_no ? 'border-red-500 ring-2 ring-red-500/20' : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/30 focus:border-cyan-500 dark:focus:border-cyan-400'"
            />
            <button
              type="button"
              @click="generateRefNo"
              class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors p-1 rounded-md"
              title="Regenerate Reference No."
            >
              <i class="mdi mdi-refresh text-base"></i>
            </button>
          </div>
          <p v-if="errors.reference_no" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.reference_no }}
          </p>
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Start Period <span class="text-red-500">*</span>
          </label>
          <CSelect
            v-model="form.start_period"
            placeholder="Select period..."
            :options="formattedPeriods"
            option-label="name"
            option-value="id"
            class="w-full"
            :class="{ 'border-red-500 rounded-xl ring-1 ring-red-500/30': errors.start_period }"
          />
          <p v-if="errors.start_period" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.start_period }}
          </p>
        </div>
      </div>

      <!-- Principal + Term + Amort -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Principal <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 dark:text-slate-500 pointer-events-none z-10 font-mono">
              ₱
            </span>
            <InputNumber
              v-model="form.principal as number"
              mode="decimal"
              locale="en-US"
              :minFractionDigits="2"
              :maxFractionDigits="2"
              :min="0"
              :unstyled="true"
              placeholder="0.00"
              :pt="{ root: { class: 'w-full' } }"
              inputClass="w-full text-xs pl-7 pr-3 py-2.5 rounded-xl border bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 outline-none font-mono text-right font-bold transition-all"
              :class="{ 'border-red-500 ring-2 ring-red-500/20 rounded-xl': errors.principal }"
              @update:model-value="onPrincipalOrTermChange"
              @input="onPrincipalOrTermChange"
            />
          </div>
          <p v-if="errors.principal" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.principal }}
          </p>
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Term Count <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <InputNumber
              v-model="form.term_count as number"
              mode="decimal"
              :min="1"
              :unstyled="true"
              placeholder="e.g. 24"
              :pt="{ root: { class: 'w-full' } }"
              inputClass="w-full text-xs px-3 py-2.5 rounded-xl border bg-white dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 outline-none font-mono text-right font-bold transition-all"
              :class="{ 'border-red-500 ring-2 ring-red-500/20 rounded-xl': errors.term_count }"
              @update:model-value="onPrincipalOrTermChange"
              @input="onPrincipalOrTermChange"
            />
          </div>
          <p v-if="errors.term_count" class="text-[10px] text-red-500 mt-1 font-semibold flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline text-xs"></i> {{ errors.term_count }}
          </p>
        </div>
        <div>
          <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            Amort/Period <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-normal">(auto)</span>
          </label>
          <div class="h-9.5 w-full text-xs px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 font-mono font-bold flex items-center justify-between select-none">
            <span class="text-slate-400 dark:text-slate-500 font-bold">₱</span>
            <span class="text-cyan-600 dark:text-cyan-400 font-bold text-xs">{{ formattedAmortDisplay }}</span>
          </div>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Auto-derived (Principal ÷ Term)</p>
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
        @click="handleSubmit"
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
import { defineAsyncComponent, computed, watch, ref } from 'vue';
import InputNumber from 'primevue/inputnumber';
import CSelect from '@/src/components/select/CSelect.vue';
import type { LoanFormPayload, LoanType, PayrollPeriod } from '../types/types.loans';

const Modal = defineAsyncComponent(() => import('@/src/components/Modal.vue'));

const props = defineProps<{
  show: boolean;
  isEditMode: boolean;
  isSubmitting: boolean;
  form: LoanFormPayload;
  loanTypes: LoanType[];
  periods: PayrollPeriod[];
  employees?: { id: number; name?: string; fullname?: string; empid?: string }[];
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'submit'): void;
  (e: 'deriveAmort'): void;
}>();

const errors = ref<Record<string, string>>({});

const formattedPeriods = computed(() =>
  (props.periods || []).map((p: any) => {
    const start = p.period_start ?? p.startdate ?? p.period ?? '';
    const end = p.period_end ?? p.enddate ?? '';
    const labelText = start && end ? `${start}  →  ${end}` : (p.period ?? `Period #${p.id}`);
    return {
      id: p.id,
      value: p.id,
      name: labelText,
      label: labelText,
    };
  })
);

function generateRefNo() {
  const year = new Date().getFullYear();
  const rand = String(Math.floor(1000 + Math.random() * 9000));
  let prefix = 'LN';
  if (props.form.idloantype) {
    const selectedLt = (props.loanTypes || []).find(l => l.id === props.form.idloantype);
    if (selectedLt?.code) {
      prefix = selectedLt.code.toUpperCase().replace(/[^A-Z0-9]/g, '');
    } else if (selectedLt?.name) {
      prefix = selectedLt.name.toUpperCase().replace(/[^A-Z0-9]/g, '');
    }
  }
  if (prefix.length > 8) prefix = prefix.substring(0, 8);
  props.form.reference_no = `${prefix}-${year}-${rand}`;
  if (errors.value.reference_no) delete errors.value.reference_no;
}

watch(() => props.form.idloantype, (newTypeId) => {
  if (!props.isEditMode && newTypeId) {
    generateRefNo();
  }
  if (newTypeId && errors.value.idloantype) {
    delete errors.value.idloantype;
  }
});

watch(() => props.form.idacct, (newVal) => {
  if (newVal && errors.value.idacct) delete errors.value.idacct;
});

watch(() => props.form.start_period, (newVal) => {
  if (newVal && errors.value.start_period) delete errors.value.start_period;
});

watch(() => props.show, (isOpen) => {
  if (isOpen) {
    errors.value = {};
  }
});

const formattedAmortDisplay = computed(() => {
  const amt = typeof props.form.amort_amount === 'number'
    ? props.form.amort_amount
    : parseFloat(String(props.form.amort_amount || 0));
  if (!amt || isNaN(amt)) return '0.00';
  return amt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
});

function autoComputeAmort() {
  const p = typeof props.form.principal === 'number'
    ? props.form.principal
    : parseFloat(String(props.form.principal || 0));
  const t = typeof props.form.term_count === 'number'
    ? props.form.term_count
    : parseInt(String(props.form.term_count || 0));

  if (p > 0 && t > 0) {
    props.form.amort_amount = Number((p / t).toFixed(2));
  }
}

watch(
  [() => props.form.principal, () => props.form.term_count],
  () => {
    autoComputeAmort();
  }
);

function onPrincipalOrTermChange() {
  autoComputeAmort();
  if (props.form.principal && errors.value.principal) delete errors.value.principal;
  if (props.form.term_count && errors.value.term_count) delete errors.value.term_count;
  emit('deriveAmort');
}

function validateForm(): boolean {
  errors.value = {};
  if (!props.form.idacct) {
    errors.value.idacct = 'Employee selection is required.';
  }
  if (!props.form.idloantype) {
    errors.value.idloantype = 'Loan type is required.';
  }
  if (!props.form.reference_no || !String(props.form.reference_no).trim()) {
    errors.value.reference_no = 'Reference number is required.';
  }
  if (!props.form.start_period) {
    errors.value.start_period = 'Start period is required.';
  }
  const p = typeof props.form.principal === 'number' ? props.form.principal : parseFloat(String(props.form.principal || 0));
  if (!p || p <= 0) {
    errors.value.principal = 'Principal amount must be greater than 0.';
  }
  const t = typeof props.form.term_count === 'number' ? props.form.term_count : parseInt(String(props.form.term_count || 0));
  if (!t || t <= 0) {
    errors.value.term_count = 'Term count must be at least 1 period.';
  }

  return Object.keys(errors.value).length === 0;
}

function handleSubmit() {
  if (validateForm()) {
    emit('submit');
  }
}
</script>
