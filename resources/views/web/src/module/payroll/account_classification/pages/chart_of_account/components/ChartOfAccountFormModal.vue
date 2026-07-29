<template>
  <Modal :show="show" dialogClass="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 flex items-center justify-center text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-book-open-page-variant text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              {{ isEditing ? 'Edit Chart of Account' : 'Add Chart of Account' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              {{ isEditing ? 'Modify master accounting code details.' : 'Define a new master accounting code.' }}
            </p>
          </div>
        </div>

        <button
          @click="$emit('update:show', false)"
          class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Body Form -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Account Code -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Account Code <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.code"
            type="text"
            required
            placeholder="e.g. COA-1001"
            class="w-full h-10 px-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-xs placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all font-mono"
          />
        </div>

        <!-- Account Description -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Account Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.coa_desc"
            type="text"
            required
            placeholder="e.g. Basic Salary Expense Account"
            class="w-full h-10 px-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 text-slate-900 dark:text-white text-xs placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Account Type Dropdown -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Account Type <span class="text-rose-500">*</span>
          </label>
          <CSelect
            v-model="form.type"
            :options="accountTypeOptions"
            placeholder="Select Account Type"
            :searchable="false"
            :clearable="false"
          />
        </div>

        <!-- Status Toggle -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Status <span class="text-rose-500">*</span>
          </label>
          <div class="flex items-center gap-4 pt-1">
            <label class="flex items-center gap-2 text-xs text-slate-800 dark:text-slate-200 cursor-pointer">
              <input
                type="radio"
                :value="1"
                v-model="form.status"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 dark:bg-slate-900 border-slate-300 dark:border-slate-700"
              />
              <span class="font-medium">Active</span>
            </label>
            <label class="flex items-center gap-2 text-xs text-slate-800 dark:text-slate-200 cursor-pointer">
              <input
                type="radio"
                :value="0"
                v-model="form.status"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 dark:bg-slate-900 border-slate-300 dark:border-slate-700"
              />
              <span class="font-medium">Disabled</span>
            </label>
          </div>
        </div>

        <!-- Modal Footer Actions -->
        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="$emit('update:show', false)"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="isSaving || !form.type"
            class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-all flex items-center gap-2"
          >
            <i v-if="isSaving" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isSaving ? 'Saving...' : 'Save Account' }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { ChartOfAccountRow, ChartOfAccountPayload } from '../types/types.chart_of_account';

const props = defineProps<{
  show: boolean;
  initialData?: ChartOfAccountRow | null;
  isSaving: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'submit', payload: ChartOfAccountPayload): void;
}>();

const isEditing = computed(() => !!props.initialData?.id);

const accountTypeOptions = [
  { value: 'Expense', label: 'Expense' },
  { value: 'Liability', label: 'Liability' },
  { value: 'Asset', label: 'Asset' },
  { value: 'Equity', label: 'Equity' },
  { value: 'Revenue', label: 'Revenue' },
];

const form = reactive<{
  id?: number;
  code: string;
  coa_desc: string;
  type: string;
  status: number;
}>({
  id: undefined,
  code: '',
  coa_desc: '',
  type: 'Expense',
  status: 1,
});

watch(
  () => props.initialData,
  (newVal) => {
    if (newVal) {
      form.id = newVal.id;
      form.code = newVal.code || '';
      form.coa_desc = newVal.desc || '';
      form.type = newVal.type || 'Expense';
      form.status = newVal.status !== undefined ? Number(newVal.status) : 1;
    } else {
      form.id = undefined;
      form.code = '';
      form.coa_desc = '';
      form.type = 'Expense';
      form.status = 1;
    }
  },
  { immediate: true }
);

function handleSubmit() {
  emit('submit', {
    id: form.id,
    code: form.code,
    coa_desc: form.coa_desc,
    type: form.type,
    status: Number(form.status),
  });
}
</script>
