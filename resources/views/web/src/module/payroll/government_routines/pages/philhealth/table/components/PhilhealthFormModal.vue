<template>
  <Modal :show="isOpen" dialogClass="max-w-2xl" @update:show="$emit('close')">
    <div class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/40">
            <i class="mdi mdi-table-edit text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
              {{ isEditing ? 'Edit PhilHealth Contribution Schedule' : 'Add PhilHealth Contribution Schedule' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              RA 11223 Universal Health Care statutory rate parameters
            </p>
          </div>
        </div>
        <button
          @click="$emit('close')"
          class="rounded-lg p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Form Grid -->
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Schedule Description -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            Schedule Description <span class="text-rose-500">*</span>
          </label>
          <input
            v-model="form.description"
            type="text"
            required
            placeholder="e.g. PhilHealth Universal Health Care (RA 11223) - 2026 Schedule"
            class="w-full h-10 px-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Effective Year -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Effective Year <span class="text-rose-500">*</span>
            </label>
            <input
              v-model.number="form.effective_year"
              type="number"
              min="2020"
              max="2035"
              required
              class="w-full h-10 px-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
          </div>

          <!-- Effective Date -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Effective Date <span class="text-rose-500">*</span>
            </label>
            <VDatePicker
              v-model:value="form.effective_date"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="YYYY-MM-DD"
              class="w-full"
              input-class="w-full h-10 px-3.5 text-xs font-medium rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Salary Floor -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Monthly Salary Floor (₱) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold">₱</span>
              <input
                v-model.number="form.salary_floor"
                type="number"
                step="100"
                min="0"
                required
                class="w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
            </div>
            <p class="mt-1 text-[11px] text-slate-500">Minimum basis threshold for calculation.</p>
          </div>

          <!-- Salary Ceiling -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Monthly Salary Ceiling (₱) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold">₱</span>
              <input
                v-model.number="form.salary_ceiling"
                type="number"
                step="1000"
                min="0"
                required
                class="w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
            </div>
            <p class="mt-1 text-[11px] text-slate-500">Maximum cap basis threshold.</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <!-- Contribution Rate -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Total Premium Rate (%) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <input
                v-model.number="form.contribution_rate"
                type="number"
                step="0.01"
                min="0"
                max="100"
                required
                class="w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
              <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">%</span>
            </div>
          </div>

          <!-- EE Share Ratio -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Employee Share (%) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <input
                v-model.number="form.ee_share_ratio"
                @input="updateErShare"
                type="number"
                step="0.01"
                min="0"
                max="100"
                required
                class="w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
              <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">%</span>
            </div>
          </div>

          <!-- ER Share Ratio -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Employer Share (%) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <input
                v-model.number="form.er_share_ratio"
                type="number"
                step="0.01"
                min="0"
                max="100"
                required
                class="w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
              <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">%</span>
            </div>
          </div>
        </div>

        <!-- Calculated Statutory Range Summary Card -->
        <div class="rounded-xl border border-cyan-200 dark:border-cyan-900/60 bg-cyan-50/60 dark:bg-cyan-950/30 p-3.5 space-y-2">
          <div class="flex items-center justify-between text-xs font-bold text-cyan-900 dark:text-cyan-200">
            <span class="flex items-center gap-1.5">
              <i class="mdi mdi-calculator text-cyan-600 dark:text-cyan-400 text-base"></i>
              Statutory Contribution Range Preview
            </span>
            <span v-if="ratioSum === 100" class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">
              <i class="mdi mdi-check-circle"></i> EE + ER = 100% Split
            </span>
            <span v-else class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400">
              <i class="mdi mdi-alert-circle"></i> Share Sum is {{ ratioSum }}% (Must equal 100%)
            </span>
          </div>

          <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="bg-white/80 dark:bg-slate-900/80 p-2.5 rounded-lg border border-cyan-100 dark:border-slate-800">
              <span class="text-[11px] text-slate-500 dark:text-slate-400 block font-semibold">Minimum Monthly Premium (at Floor ₱{{ form.salary_floor?.toLocaleString() }})</span>
              <div class="mt-1 font-mono font-bold text-slate-900 dark:text-white">
                ₱{{ minTotal.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                <span class="text-[11px] font-normal text-slate-500 font-sans">(EE: ₱{{ minEE.toLocaleString('en-US', { minimumFractionDigits: 2 }) }} / ER: ₱{{ minER.toLocaleString('en-US', { minimumFractionDigits: 2 }) }})</span>
              </div>
            </div>

            <div class="bg-white/80 dark:bg-slate-900/80 p-2.5 rounded-lg border border-cyan-100 dark:border-slate-800">
              <span class="text-[11px] text-slate-500 dark:text-slate-400 block font-semibold">Maximum Monthly Premium (at Ceiling ₱{{ form.salary_ceiling?.toLocaleString() }})</span>
              <div class="mt-1 font-mono font-bold text-cyan-600 dark:text-cyan-400">
                ₱{{ maxTotal.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                <span class="text-[11px] font-normal text-slate-500 font-sans">(EE: ₱{{ maxEE.toLocaleString('en-US', { minimumFractionDigits: 2 }) }} / ER: ₱{{ maxER.toLocaleString('en-US', { minimumFractionDigits: 2 }) }})</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Is Active Toggle -->
        <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
          <div>
            <span class="text-xs font-bold text-slate-900 dark:text-white block">Active Statutory Schedule</span>
            <span class="text-[11px] text-slate-500 dark:text-slate-400">Setting active automatically updates default payroll processing rules for this year.</span>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input v-model="form.is_active" type="checkbox" class="sr-only peer" />
            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:peer-focus:ring-cyan-800 peer-checked:bg-cyan-600"></div>
          </label>
        </div>

        <!-- Notes -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            Notes / Circular Reference
          </label>
          <textarea
            v-model="form.notes"
            rows="2"
            placeholder="Official circular or memo details..."
            class="w-full p-3 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          ></textarea>
        </div>

        <!-- Submit Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="submit"
            :disabled="ratioSum !== 100"
            class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-check text-base"></i>
            <span>{{ isEditing ? 'Update Schedule' : 'Save Schedule' }}</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { reactive, watch, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  scheduleData: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['close', 'save']);

const isEditing = computed(() => !!props.scheduleData?.id);

const form = reactive({
  description: '',
  effective_year: 2026,
  effective_date: '2026-01-01',
  salary_floor: 10000.00,
  salary_ceiling: 100000.00,
  contribution_rate: 5.00,
  ee_share_ratio: 50.00,
  er_share_ratio: 50.00,
  is_active: true,
  notes: '',
});

watch(
  () => props.scheduleData,
  (val) => {
    if (val) {
      form.description = val.description || '';
      form.effective_year = val.effective_year || 2026;
      form.effective_date = val.effective_date || '2026-01-01';
      form.salary_floor = val.salary_floor ?? 10000.00;
      form.salary_ceiling = val.salary_ceiling ?? 100000.00;
      form.contribution_rate = val.contribution_rate ?? 5.00;
      form.ee_share_ratio = val.ee_share_ratio ?? 50.00;
      form.er_share_ratio = val.er_share_ratio ?? 50.00;
      form.is_active = Number(val.is_active) === 1;
      form.notes = val.notes || '';
    } else {
      form.description = 'PhilHealth Universal Health Care (RA 11223) - 2026 Schedule';
      form.effective_year = 2026;
      form.effective_date = '2026-01-01';
      form.salary_floor = 10000.00;
      form.salary_ceiling = 100000.00;
      form.contribution_rate = 5.00;
      form.ee_share_ratio = 50.00;
      form.er_share_ratio = 50.00;
      form.is_active = true;
      form.notes = '';
    }
  },
  { immediate: true }
);

function updateErShare() {
  if (form.ee_share_ratio !== null && form.ee_share_ratio !== undefined) {
    form.er_share_ratio = Math.max(0, Math.round((100 - form.ee_share_ratio) * 100) / 100);
  }
}

const ratioSum = computed(() => {
  const sum = (Number(form.ee_share_ratio) || 0) + (Number(form.er_share_ratio) || 0);
  return Math.round(sum * 100) / 100;
});

const minTotal = computed(() => {
  return Math.round((form.salary_floor * (form.contribution_rate / 100)) * 100) / 100;
});

const minEE = computed(() => {
  return Math.round((minTotal.value * (form.ee_share_ratio / 100)) * 100) / 100;
});

const minER = computed(() => {
  return Math.round((minTotal.value - minEE.value) * 100) / 100;
});

const maxTotal = computed(() => {
  return Math.round((form.salary_ceiling * (form.contribution_rate / 100)) * 100) / 100;
});

const maxEE = computed(() => {
  return Math.round((maxTotal.value * (form.ee_share_ratio / 100)) * 100) / 100;
});

const maxER = computed(() => {
  return Math.round((maxTotal.value - maxEE.value) * 100) / 100;
});

function handleSubmit() {
  emit('save', { ...form });
}
</script>
