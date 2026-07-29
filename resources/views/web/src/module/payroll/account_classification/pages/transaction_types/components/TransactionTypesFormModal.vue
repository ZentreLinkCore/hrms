<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="$emit('update:show', $event)">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-swap-horizontal-bold text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
              {{ isEditing ? 'Edit Transaction Type' : 'Add New Transaction Type' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Configure payroll transaction mapping to class & chart of accounts
            </p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Form Body -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Error Alert -->
        <div v-if="validationError" class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-700 dark:text-rose-300 flex items-start gap-2">
          <i class="mdi mdi-alert-circle text-base leading-none"></i>
          <span>{{ validationError }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Code -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
              Code <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.code"
              type="text"
              placeholder="e.g. TT001"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all uppercase"
              required
            />
          </div>

          <!-- Rate -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
              Rate Multiplier
            </label>
            <input
              v-model.number="form.rate"
              type="number"
              step="0.01"
              placeholder="e.g. 1.25"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
          </div>
        </div>

        <!-- Description -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.ttype_desc"
            type="text"
            placeholder="e.g. Regular Overtime 125%"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            required
          />
        </div>

        <!-- Transaction Class (CSelect) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Transaction Class <span class="text-rose-500">*</span>
          </label>
          <CSelect
            v-model="form.tclass"
            :options="classOptions"
            placeholder="Select Transaction Class"
            :searchable="true"
            :clearable="true"
          />
        </div>

        <!-- Entry Types (CSelect Multiple) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Entry Types
          </label>
          <CSelect
            v-model="form.entrytype"
            :options="ENTRY_TYPE_OPTIONS"
            placeholder="Select Entry Types"
            :searchable="true"
            :multiple="true"
            :clearable="true"
          />
        </div>

        <!-- Chart of Account (CSelect) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Chart of Account <span class="text-rose-500">*</span>
          </label>
          <CSelect
            v-model="form.coa"
            :options="coaOptions"
            placeholder="Select Chart of Account"
            :searchable="true"
            :clearable="true"
          />
        </div>

        <!-- Default Flag (isdef) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Default Payroll Setting
          </label>
          <div class="grid grid-cols-2 gap-3">
            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.isdef) === 1
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="isdef"
                :value="1"
                v-model="form.isdef"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Default Item</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 font-normal">Auto-included in payroll runs</div>
              </div>
            </label>

            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.isdef) === 0
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="isdef"
                :value="0"
                v-model="form.isdef"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Optional Item</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 font-normal">Manually selected per employee</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Status (Only when editing) -->
        <div v-if="isEditing">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Status <span class="text-rose-500">*</span>
          </label>
          <div class="grid grid-cols-2 gap-3">
            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.status) === 1
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="status"
                :value="1"
                v-model="form.status"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Active</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 font-normal">Available for transactions</div>
              </div>
            </label>

            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.status) === 0
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="status"
                :value="0"
                v-model="form.status"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Disabled</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400 font-normal">Hidden/Disabled</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80 mt-6">
          <button
            type="button"
            @click="$emit('update:show', false)"
            class="px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="isSaving"
            class="px-5 py-2.5 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
          >
            <i v-if="isSaving" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isSaving ? 'Saving...' : (isEditing ? 'Update Type' : 'Save Type') }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, computed, ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type {
  TransactionTypeRow,
  TransactionTypePayload,
  OptionItem,
} from '../types/types.transaction_types';

const props = defineProps<{
  show: boolean;
  initialData: TransactionTypeRow | null;
  classOptions: OptionItem[];
  coaOptions: OptionItem[];
  isSaving: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'submit', payload: TransactionTypePayload): void;
}>();

const ENTRY_TYPE_OPTIONS = [
  { value: 'R',  label: 'Recurring Entry' },
  { value: 'B',  label: 'Batch Entry' },
  { value: 'BN', label: 'Bonus Entry' },
];

const validationError = ref('');

const form = reactive<TransactionTypePayload>({
  id: undefined,
  code: '',
  ttype_desc: '',
  tclass: '',
  entrytype: [],
  coa: '',
  rate: 0,
  isdef: 0,
  status: 1,
});

const isEditing = computed(() => !!props.initialData?.id);

watch(
  () => props.initialData,
  (newVal) => {
    validationError.value = '';
    if (newVal) {
      form.id = newVal.id;
      form.code = newVal.code || '';
      form.ttype_desc = newVal.ttype_desc || newVal.desc || '';
      form.tclass = newVal.idclass || '';
      form.entrytype = parseEntryTypes(newVal.entrytype);
      form.coa = newVal.coaids || '';
      form.rate = Number(newVal.rate) || 0;
      form.isdef = Number(newVal.isdef) === 1 ? 1 : 0;
      form.status = Number(newVal.status) === 0 ? 0 : 1;
    } else {
      form.id = undefined;
      form.code = '';
      form.ttype_desc = '';
      form.tclass = '';
      form.entrytype = [];
      form.coa = '';
      form.rate = 0;
      form.isdef = 0;
      form.status = 1;
    }
  },
  { immediate: true }
);

function parseEntryTypes(val?: string | string[]): string[] {
  if (!val) return [];
  if (Array.isArray(val)) return val;
  return val
    .split(',')
    .map((s) => s.trim())
    .filter(Boolean);
}

function handleSubmit() {
  validationError.value = '';
  if (!form.code.trim()) {
    validationError.value = 'Code is required.';
    return;
  }
  if (!form.ttype_desc.trim()) {
    validationError.value = 'Description is required.';
    return;
  }
  if (!form.tclass) {
    validationError.value = 'Transaction Class is required.';
    return;
  }
  // Note: COA is optional — records may exist without a COA assignment

  emit('submit', {
    ...form,
    code: form.code.trim().toUpperCase(),
    ttype_desc: form.ttype_desc.trim(),
  });
}
</script>
