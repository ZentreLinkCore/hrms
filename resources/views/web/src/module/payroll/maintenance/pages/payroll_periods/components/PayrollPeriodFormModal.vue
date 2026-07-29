<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-calendar-range text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              {{ isEdit ? 'Edit Payroll Period' : 'Add New Payroll Period' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Set up pay cutoff start/end dates, payout date, and contribution flags
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="closeModal"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Form Body -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Inline Validation Error Alert -->
        <div
          v-if="formError"
          class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center justify-between shadow-sm"
        >
          <div class="flex items-center gap-2.5">
            <i class="mdi mdi-alert-circle text-lg text-rose-600 dark:text-rose-400 shrink-0"></i>
            <span>{{ formError }}</span>
          </div>
          <button
            type="button"
            @click="clearLocalError"
            class="text-rose-600 dark:text-rose-400 hover:opacity-80 cursor-pointer"
          >
            <i class="mdi mdi-close text-base"></i>
          </button>
        </div>

        <!-- Period Number Input -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
            Period Number (Period #) <span class="text-rose-500">*</span>
          </label>
          <input
            v-model.number="form.period"
            type="number"
            min="1"
            required
            placeholder="e.g. 1"
            class="w-full h-10 px-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Dates Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <!-- Start Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Start Date <span class="text-rose-500">*</span>
            </label>
            <VDatePicker
              v-model:value="form.startdate"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Select start date"
              :input-class="dateInputClass"
              class="w-full"
            />
          </div>

          <!-- End Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              End Date <span class="text-rose-500">*</span>
            </label>
            <VDatePicker
              v-model:value="form.enddate"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Select end date"
              :input-class="dateInputClass"
              class="w-full"
            />
          </div>

          <!-- Pay Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Pay Date <span class="text-rose-500">*</span>
            </label>
            <VDatePicker
              v-model:value="form.paydate"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Select pay date"
              :input-class="dateInputClass"
              class="w-full"
            />
          </div>
        </div>

        <!-- Period Type & Grace Hours -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Period Type <span class="text-rose-500">*</span>
            </label>
            <CSelect
              v-model="form.period_type"
              :options="periodTypeOptions"
              placeholder="Select Type"
              :searchable="false"
              :clearable="false"
            />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Grace Hour
            </label>
            <input
              v-model.number="form.grace_hour"
              type="number"
              min="0"
              step="0.5"
              placeholder="0"
              class="w-full h-10 px-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
          </div>
        </div>

        <!-- Toggles / Checkboxes Section -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-700/60 grid grid-cols-1 sm:grid-cols-3 gap-3">
          <!-- Has Contribution -->
          <label class="flex items-center gap-2.5 cursor-pointer p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-800">
            <input
              v-model="form.hascontri"
              :true-value="2"
              :false-value="1"
              type="checkbox"
              class="rounded text-cyan-600 focus:ring-cyan-500 w-4 h-4"
            />
            <div>
              <span class="block text-xs font-semibold text-slate-900 dark:text-white">With Contri</span>
              <span class="block text-[10px] text-slate-400">Deduct SSS/PhilHealth</span>
            </div>
          </label>

          <!-- Month End Flag -->
          <label class="flex items-center gap-2.5 cursor-pointer p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-800">
            <input
              v-model="form.monthend"
              type="checkbox"
              class="rounded text-cyan-600 focus:ring-cyan-500 w-4 h-4"
            />
            <div>
              <span class="block text-xs font-semibold text-slate-900 dark:text-white">Month-End</span>
              <span class="block text-[10px] text-slate-400">Final month period</span>
            </div>
          </label>

          <!-- Year End Flag -->
          <label class="flex items-center gap-2.5 cursor-pointer p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200/60 dark:border-slate-800">
            <input
              v-model="form.yearend"
              type="checkbox"
              class="rounded text-cyan-600 focus:ring-cyan-500 w-4 h-4"
            />
            <div>
              <span class="block text-xs font-semibold text-slate-900 dark:text-white">Year-End</span>
              <span class="block text-[10px] text-slate-400">Tax annualized period</span>
            </div>
          </label>
        </div>

        <!-- Action Footer -->
        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="closeModal"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="isSaving"
            class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-md transition-colors flex items-center gap-2 cursor-pointer"
          >
            <i v-if="isSaving" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isSaving ? 'Saving...' : (isEdit ? 'Save Changes' : 'Create Period') }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { PayPeriodItem, PayPeriodForm } from '../types/types.payroll_periods';

const props = defineProps<{
  show: boolean;
  initialData?: PayPeriodItem | null;
  isSaving: boolean;
  errorMessage?: string;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'submit', form: PayPeriodForm): void;
}>();

const isEdit = computed(() => Boolean(props.initialData?.id));
const localError = ref<string>('');

const formError = computed(() => localError.value || props.errorMessage || '');

function clearLocalError() {
  localError.value = '';
}

const dateInputClass = 'w-full h-10 px-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all shadow-sm';

const periodTypeOptions = [
  { value: 1, label: '1st Half' },
  { value: 2, label: '2nd Half' },
  { value: 3, label: 'Monthly' },
];

const form = ref<PayPeriodForm>({
  period: 1,
  startdate: '',
  enddate: '',
  paydate: '',
  monthend: false,
  yearend: false,
  hascontri: 2,
  period_type: 1,
  grace_hour: 0,
  daysno: 11,
  headno: 0,
});

watch(
  () => props.show,
  (newVal) => {
    if (newVal) {
      localError.value = '';
      if (props.initialData) {
        form.value = {
          id: props.initialData.id,
          period: props.initialData.period || 1,
          startdate: props.initialData.period_start || '',
          enddate: props.initialData.period_end || '',
          paydate: props.initialData.paydate || '',
          monthend: Boolean(props.initialData.month_end),
          yearend: Boolean(props.initialData.year_end),
          hascontri: Number(props.initialData.hascontri) === 1 ? 1 : 2,
          period_type: Number(props.initialData.period_type) || 1,
          grace_hour: props.initialData.grace_hour || 0,
          daysno: props.initialData.daysno || 11,
          headno: props.initialData.headno || 0,
        };
      } else {
        form.value = {
          period: 1,
          startdate: '',
          enddate: '',
          paydate: '',
          monthend: false,
          yearend: false,
          hascontri: 2,
          period_type: 1,
          grace_hour: 0,
          daysno: 11,
          headno: 0,
        };
      }
    }
  }
);

function closeModal() {
  localError.value = '';
  emit('update:show', false);
}

function handleSubmit() {
  localError.value = '';

  if (!form.value.period || Number(form.value.period) < 1) {
    localError.value = 'Period Number is required and must be at least 1.';
    return;
  }
  if (!form.value.startdate) {
    localError.value = 'Start Date is required.';
    return;
  }
  if (!form.value.enddate) {
    localError.value = 'End Date is required.';
    return;
  }
  if (!form.value.paydate) {
    localError.value = 'Pay Date is required.';
    return;
  }
  if (form.value.enddate < form.value.startdate) {
    localError.value = 'End Date cannot be earlier than Start Date.';
    return;
  }

  emit('submit', { ...form.value });
}
</script>

<style scoped>
:deep(.mx-datepicker) {
  width: 100%;
}
:deep(.mx-icon-calendar),
:deep(.mx-icon-clear) {
  color: #64748b;
  fill: #64748b;
}
.dark :deep(.mx-icon-calendar),
.dark :deep(.mx-icon-clear) {
  color: #94a3b8 !important;
  fill: #94a3b8 !important;
}
.dark :deep(.mx-icon-calendar path),
.dark :deep(.mx-icon-clear path) {
  fill: #94a3b8 !important;
  stroke: #94a3b8 !important;
}
</style>
