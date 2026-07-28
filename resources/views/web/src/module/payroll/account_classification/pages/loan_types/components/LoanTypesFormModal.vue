<template>
  <Modal :show="show" dialogClass="max-w-xl" @close="$emit('close')">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-4">
        <div class="flex items-center gap-3">
          <div class="p-2.5 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi text-xl" :class="item ? 'mdi-pencil-outline' : 'mdi-plus-circle-outline'"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
              {{ item ? 'Edit Loan Type' : 'Add Loan Type' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              {{ item ? 'Update details for this loan type.' : 'Create a new loan type for payroll deductions.' }}
            </p>
          </div>
        </div>
        <button
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Alert / Server Error Message -->
      <div v-if="serverMessage" class="mt-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 text-xs flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>{{ serverMessage }}</span>
      </div>

      <!-- Form Content -->
      <form @submit.prevent="handleSubmit" class="mt-4 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Code -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Loan Code <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.code"
              type="text"
              required
              placeholder="e.g. SSS-SAL"
              class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 uppercase font-mono transition-colors"
            />
          </div>

          <!-- Type (using CSelect) -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Loan Category / Type <span class="text-rose-500">*</span>
            </label>
            <CSelect
              v-model="form.type"
              :options="typeOptions"
              placeholder="Select Category"
            />
          </div>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
            Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.ltypes_desc"
            type="text"
            required
            placeholder="e.g. SSS Salary Loan Amortization"
            class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
          />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Loan Mode (using CSelect) -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Deduction Mode
            </label>
            <CSelect
              v-model="form.mode"
              :options="modeOptions"
              placeholder="Select Mode"
            />
          </div>

          <!-- Transaction Type (using CSelect) -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Transaction Type
            </label>
            <CSelect
              v-model="form.trans_type"
              :options="transTypeSelectOptions"
              placeholder="Select Transaction Type"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Priority -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Priority Sequence
            </label>
            <input
              v-model.number="form.priority"
              type="number"
              min="1"
              max="999"
              placeholder="e.g. 1"
              class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-colors"
            />
          </div>

          <!-- Status (using CSelect) -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Status
            </label>
            <CSelect
              v-model="form.status"
              :options="statusOptions"
              placeholder="Select Status"
            />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="isSaving"
            class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-cyan-600 hover:bg-cyan-500 active:bg-cyan-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 rounded-xl shadow-sm transition-colors disabled:opacity-50"
          >
            <i v-if="isSaving" class="mdi mdi-loading mdi-spin text-base"></i>
            <span>{{ item ? 'Save Changes' : 'Create Loan Type' }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { LoanTypeRow, LoanTypePayload, TransactionTypeOption } from '../types/types.loan_types';

const props = defineProps<{
  show: boolean;
  item: LoanTypeRow | null;
  transactionTypes: TransactionTypeOption[];
  isSaving: boolean;
  serverMessage?: string;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', payload: LoanTypePayload): void;
}>();

const typeOptions = [
  { value: 1, label: 'Government' },
  { value: 2, label: 'Company' },
  { value: 3, label: 'Third Party' },
];

const modeOptions = [
  { value: 'Monthly', label: 'Monthly' },
  { value: 'Semi-Monthly', label: 'Semi-Monthly' },
  { value: 'Per Payroll', label: 'Per Payroll' },
];

const statusOptions = [
  { value: 1, label: 'Active' },
  { value: 0, label: 'Disabled' },
];

const transTypeSelectOptions = computed(() => {
  return props.transactionTypes.map((tt) => ({
    value: tt.id,
    label: `${tt.code ? tt.code + ' - ' : ''}${tt.desc}`,
  }));
});

const form = reactive<LoanTypePayload>({
  id: undefined,
  code: '',
  ltypes_desc: '',
  type: 1,
  mode: 'Monthly',
  trans_type: '',
  priority: 1,
  status: 1,
});

watch(
  () => props.item,
  (newItem) => {
    if (newItem) {
      form.id = newItem.id;
      form.code = newItem.code || '';
      form.ltypes_desc = newItem.ltypes_desc || newItem.desc || '';
      form.type = newItem.type ?? 1;
      form.mode = newItem.loan_mode || newItem.mode || 'Monthly';
      form.trans_type = newItem.idtrans || '';
      form.priority = newItem.priority ?? 1;
      form.status = newItem.status ?? 1;
    } else {
      form.id = undefined;
      form.code = '';
      form.ltypes_desc = '';
      form.type = 1;
      form.mode = 'Monthly';
      form.trans_type = '';
      form.priority = 1;
      form.status = 1;
    }
  },
  { immediate: true }
);

function handleSubmit() {
  emit('save', { ...form });
}
</script>
