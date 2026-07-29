<template>
  <Modal :show="show" dialogClass="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-5">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 flex items-center justify-center text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60">
            <i :class="['mdi text-xl', isEdit ? 'mdi-pencil-outline' : 'mdi-plus-circle-outline']"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              {{ isEdit ? 'Edit Pay Group' : 'Create Pay Group' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              {{ isEdit ? 'Update pay group classification details.' : 'Define a new payroll processing group.' }}
            </p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 flex items-center justify-center transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Alert Error -->
      <div
        v-if="errorMessage"
        class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center gap-2"
      >
        <i class="mdi mdi-alert-circle text-base text-rose-600 dark:text-rose-400"></i>
        <span>{{ errorMessage }}</span>
      </div>

      <!-- Form -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Pay Group Code -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
              Code <span class="text-rose-500">*</span>
            </label>
            <input
              v-model="form.code"
              type="text"
              placeholder="e.g. MONTHLY"
              required
              class="w-full h-10 px-3.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all uppercase"
            />
          </div>

          <!-- Processing Period -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
              Processing Period <span class="text-rose-500">*</span>
            </label>
            <CSelect
              v-model="form.period"
              :options="periodOptions"
              placeholder="Select Processing Period"
              :searchable="false"
            />
          </div>
        </div>

        <!-- Pay Group Name -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Pay Group Name / Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.group"
            type="text"
            placeholder="e.g. Executive & Monthly Paid Personnel"
            required
            class="w-full h-10 px-3.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Status -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
            Status
          </label>
          <CSelect
            v-model="form.status"
            :options="statusOptions"
            placeholder="Select Status"
            :searchable="false"
          />
        </div>

        <!-- Footer Actions -->
        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="$emit('update:show', false)"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="isSaving"
            class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2 cursor-pointer"
          >
            <i v-if="isSaving" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isSaving ? 'Saving...' : isEdit ? 'Save Changes' : 'Create Pay Group' }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import {
  PROCESSING_PERIOD_OPTIONS,
  type PayrollGroup,
  type PayrollGroupFormData,
  type FilterOption,
} from '../types/types.payroll_groups';

const props = defineProps<{
  show: boolean;
  initialData?: PayrollGroup | null;
  isSaving: boolean;
  errorMessage?: string;
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'submit', data: PayrollGroupFormData): void;
}>();

const isEdit = computed(() => !!props.initialData?.id);

const form = ref<PayrollGroupFormData>({
  id: null,
  code: '',
  group: '',
  period: 'Semi-Monthly',
  status: 1,
});

const statusOptions: FilterOption[] = [
  { value: 1, label: 'Active' },
  { value: 0, label: 'Disable' },
];

const periodOptions: FilterOption[] = PROCESSING_PERIOD_OPTIONS;

watch(
  () => props.initialData,
  (newVal) => {
    if (newVal) {
      form.value = {
        id: newVal.id,
        code: newVal.code,
        group: newVal.group,
        period: newVal.period || 'Semi-Monthly',
        status: newVal.flags ?? 1,
      };
    } else {
      form.value = {
        id: null,
        code: '',
        group: '',
        period: 'Semi-Monthly',
        status: 1,
      };
    }
  },
  { immediate: true }
);

function handleSubmit() {
  emit('submit', { ...form.value });
}
</script>
