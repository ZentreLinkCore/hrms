<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-calendar-star text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              {{ isEdit ? 'Edit Annual Payroll Period' : 'Add New Annual Payroll Period' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Configure annual coverage start/end dates, 13th month payout date, and year-end tax annualization paydate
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

        <!-- Year Input -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
            Annual Period Year <span class="text-rose-500">*</span>
          </label>
          <input
            v-model.number="form.year"
            type="number"
            :min="2000"
            :max="2099"
            required
            placeholder="e.g. 2026"
            @input="handleYearChange"
            class="w-full h-10 px-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Dates Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <!-- Start Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Coverage Start Date <span class="text-rose-500">*</span>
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
              Coverage End Date <span class="text-rose-500">*</span>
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
        </div>

        <!-- Payout Dates Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <!-- 13th Month Pay Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              13th Month Pay Date
            </label>
            <VDatePicker
              v-model:value="form.paydate_13th"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Select 13th month payout date"
              :input-class="dateInputClass"
              class="w-full"
            />
          </div>

          <!-- Year-End Pay Date -->
          <div>
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
              Year-End Pay Date
            </label>
            <VDatePicker
              v-model:value="form.paydate_yearend"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Select year-end payout date"
              :input-class="dateInputClass"
              class="w-full"
            />
          </div>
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
            <span>{{ isSaving ? 'Saving...' : (isEdit ? 'Save Changes' : 'Create Annual Period') }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { AnnualPeriodItem, AnnualPeriodForm } from '../types/types.payroll_periods';

const props = defineProps<{
  show: boolean;
  initialData?: AnnualPeriodItem | null;
  isSaving: boolean;
  errorMessage?: string;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'submit', form: AnnualPeriodForm): void;
}>();

const isEdit = computed(() => Boolean(props.initialData?.id));
const localError = ref<string>('');

const formError = computed(() => localError.value || props.errorMessage || '');

function clearLocalError() {
  localError.value = '';
}

const dateInputClass = 'w-full h-10 px-3.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all shadow-sm';

const currentYear = new Date().getFullYear();

const form = ref<AnnualPeriodForm>({
  year: currentYear,
  startdate: `${currentYear}-01-01`,
  enddate: `${currentYear}-12-31`,
  paydate_13th: `${currentYear}-12-15`,
  paydate_yearend: `${currentYear}-12-31`,
  status: 1,
});

function handleYearChange() {
  const yr = Number(form.value.year);
  if (yr >= 2000 && yr <= 2099) {
    if (!isEdit.value) {
      form.value.startdate = `${yr}-01-01`;
      form.value.enddate = `${yr}-12-31`;
      form.value.paydate_13th = `${yr}-12-15`;
      form.value.paydate_yearend = `${yr}-12-31`;
    }
  }
}

watch(
  () => props.show,
  (newVal) => {
    if (newVal) {
      localError.value = '';
      if (props.initialData) {
        form.value = {
          id: props.initialData.id,
          year: props.initialData.year || currentYear,
          startdate: props.initialData.period_start || `${currentYear}-01-01`,
          enddate: props.initialData.period_end || `${currentYear}-12-31`,
          paydate_13th: props.initialData.paydate_13th || '',
          paydate_yearend: props.initialData.paydate_yearend || '',
          status: props.initialData.status !== undefined ? props.initialData.status : 1,
        };
      } else {
        form.value = {
          year: currentYear,
          startdate: `${currentYear}-01-01`,
          enddate: `${currentYear}-12-31`,
          paydate_13th: `${currentYear}-12-15`,
          paydate_yearend: `${currentYear}-12-31`,
          status: 1,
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

  const yr = Number(form.value.year);
  if (!yr || yr < 2000 || yr > 2099) {
    localError.value = 'Valid 4-digit Year (2000 - 2099) is required.';
    return;
  }
  if (!form.value.startdate) {
    localError.value = 'Coverage Start Date is required.';
    return;
  }
  if (!form.value.enddate) {
    localError.value = 'Coverage End Date is required.';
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
