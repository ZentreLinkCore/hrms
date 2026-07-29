<template>
  <Modal :show="show" dialogClass="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-format-list-bulleted-type text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
              {{ isEditing ? 'Edit Transaction Class' : 'Add New Transaction Class' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Configure payroll transaction taxability & earning/deduction classification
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

        <!-- Class Code -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Class Code <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.code"
            type="text"
            placeholder="e.g. TC001"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all uppercase"
            required
          />
        </div>

        <!-- Description -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.tclass_desc"
            type="text"
            placeholder="e.g. Basic Salary & Regular Wages"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            required
          />
        </div>

        <!-- Tax Type (istax) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Tax Type <span class="text-rose-500">*</span>
          </label>
          <div class="grid grid-cols-2 gap-3">
            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.istax) === 1
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="istax"
                :value="1"
                v-model="form.istax"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Taxable</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Subject to withholding tax</div>
              </div>
            </label>

            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.istax) === 0
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="istax"
                :value="0"
                v-model="form.istax"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Non-Taxable</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Exempt from withholding tax</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Transaction Type (transtype) -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Transaction Classification <span class="text-rose-500">*</span>
          </label>
          <div class="grid grid-cols-2 gap-3">
            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.transtype) === 1
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="transtype"
                :value="1"
                v-model="form.transtype"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Earnings</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Adds to gross salary</div>
              </div>
            </label>

            <label
              class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
              :class="Number(form.transtype) === 0
                ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 font-semibold'
                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            >
              <input
                type="radio"
                name="transtype"
                :value="0"
                v-model="form.transtype"
                class="w-4 h-4 text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-600"
              />
              <div class="text-xs">
                <div class="font-medium">Deductions</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Subtracted from gross pay</div>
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
            <span>{{ isSaving ? 'Saving...' : (isEditing ? 'Update Class' : 'Save Class') }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, computed, ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { TransactionClassRow, TransactionClassPayload } from '../types/types.transaction_class';

const props = defineProps<{
  show: boolean;
  initialData: TransactionClassRow | null;
  isSaving: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'submit', payload: TransactionClassPayload): void;
}>();

const validationError = ref('');

const form = reactive<TransactionClassPayload>({
  id: undefined,
  code: '',
  tclass_desc: '',
  istax: 1,
  transtype: 1,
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
      form.tclass_desc = newVal.tclass_desc || newVal.desc || '';
      form.istax = Number(newVal.istax) === 0 ? 0 : 1;
      form.transtype = Number(newVal.transtype) === 0 ? 0 : 1;
      form.status = Number(newVal.status) === 0 ? 0 : 1;
    } else {
      form.id = undefined;
      form.code = '';
      form.tclass_desc = '';
      form.istax = 1;
      form.transtype = 1;
      form.status = 1;
    }
  },
  { immediate: true }
);

function handleSubmit() {
  validationError.value = '';
  if (!form.code.trim()) {
    validationError.value = 'Class code is required.';
    return;
  }
  if (!form.tclass_desc.trim()) {
    validationError.value = 'Class description is required.';
    return;
  }

  emit('submit', {
    ...form,
    code: form.code.trim().toUpperCase(),
    tclass_desc: form.tclass_desc.trim(),
  });
}
</script>
