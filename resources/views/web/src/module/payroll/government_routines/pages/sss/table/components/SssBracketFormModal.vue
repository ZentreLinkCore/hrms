<template>
  <Modal
    :show="isOpen"
    dialogClass="max-w-2xl"
    @update:show="$emit('close')"
  >
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-table-edit text-cyan-600 dark:text-cyan-400 text-lg"></i>
          {{ isEditing ? 'Edit SSS Contribution Bracket' : 'Add New SSS Contribution Bracket' }}
        </h3>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <form @submit.prevent="handleSubmit" class="space-y-5">
        <!-- Section 1: Effective Year & Schedule Range -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-4 space-y-4">
          <div class="flex items-center justify-between">
            <span class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
              <i class="mdi mdi-calendar-range text-cyan-600 dark:text-cyan-400"></i>
              Schedule & Effective Validity
            </span>
            <button
              type="button"
              @click="applyAutoRa11199"
              class="inline-flex items-center gap-1 text-[11px] font-bold text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer"
            >
              <i class="mdi mdi-auto-fix"></i>
              Auto-Calculate RA 11199 Rates
            </button>
          </div>

          <!-- Effective Year & Effective Date Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                  Effective Statutory Year <span class="text-rose-500">*</span>
                </label>
              </div>
              <input
                v-model.number="form.effective_year"
                type="number"
                min="2020"
                max="2035"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>

            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                  Effective Date <span class="text-rose-500">*</span>
                </label>
              </div>
              <VDatePicker
                v-model:value="form.effective_date"
                valueType="format"
                format="YYYY-MM-DD"
                placeholder="Select effective date"
                :input-class="dateInputClass"
                class="w-full"
              />
            </div>
          </div>

          <!-- Salary Min / Max & MSC Grid (Aligned Headers) -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                Min Salary Range (₱) <span class="text-rose-500">*</span>
              </label>
              <input
                v-model.number="form.salary_min"
                type="number"
                step="0.01"
                min="0"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                Max Salary Range (₱)
              </label>
              <input
                v-if="!form.is_top_bracket"
                v-model.number="form.salary_max"
                type="number"
                step="0.01"
                min="0"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
              <div
                v-else
                class="h-10 flex items-center justify-center w-full rounded-xl border border-dashed border-cyan-300 dark:border-cyan-700 bg-cyan-50/60 dark:bg-cyan-950/40 px-3.5 text-xs font-bold text-cyan-700 dark:text-cyan-300 text-center"
              >
                Top Bracket (No Max Cap)
              </div>
              <div class="mt-1.5 flex items-center">
                <label class="inline-flex items-center gap-1.5 cursor-pointer select-none">
                  <input
                    type="checkbox"
                    v-model="form.is_top_bracket"
                    class="rounded text-cyan-600 focus:ring-cyan-500"
                  />
                  <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-400">Set as Top Bracket ("And Above")</span>
                </label>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                Monthly Salary Credit (MSC) <span class="text-rose-500">*</span>
              </label>
              <input
                v-model.number="form.msc"
                type="number"
                step="0.01"
                min="0"
                required
                @input="onMscChange"
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-black text-cyan-600 dark:text-cyan-400 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>
          </div>
        </div>

        <!-- Section 2: Regular SSS & EC Shares -->
        <div class="space-y-3">
          <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
            <i class="mdi mdi-shield-half-full text-blue-500"></i>
            Regular SSS & EC Fixed Tier Shares
          </h4>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                  Regular EE Share (₱) <span class="text-slate-400 font-normal">(4.5%)</span>
                </label>
              </div>
              <input
                v-model.number="form.ee_regular"
                type="number"
                step="0.01"
                min="0"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>

            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                  Regular ER Share (₱) <span class="text-slate-400 font-normal">(9.5%)</span>
                </label>
              </div>
              <input
                v-model.number="form.er_regular"
                type="number"
                step="0.01"
                min="0"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>

            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                  EC Share (₱) <span class="text-slate-400 font-normal">(Fixed P10 / P30)</span>
                </label>
              </div>
              <input
                v-model.number="form.ec_share"
                type="number"
                step="0.01"
                min="0"
                required
                class="h-10 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              />
            </div>
          </div>
        </div>

        <!-- Section 3: Mandatory WISP Provident Fund -->
        <div class="rounded-xl border border-purple-200 dark:border-purple-900/50 bg-purple-50/50 dark:bg-purple-950/20 p-4 space-y-3">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-black uppercase tracking-wider text-purple-700 dark:text-purple-300 flex items-center gap-1.5">
              <i class="mdi mdi-piggy-bank-outline text-purple-600 dark:text-purple-400"></i>
              Mandatory WISP Provident Fund (MSC > ₱20,000 Cap)
            </h4>
            <span
              :class="[
                'px-2 py-0.5 text-[10px] font-black rounded-full uppercase',
                form.msc > 20000
                  ? 'bg-purple-200 dark:bg-purple-900/80 text-purple-800 dark:text-purple-200'
                  : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
              ]"
            >
              {{ form.msc > 20000 ? 'WISP Active' : 'No WISP Split' }}
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-purple-900 dark:text-purple-200">
                  WISP Employee Share (EE ₱)
                </label>
              </div>
              <input
                v-model.number="form.wisp_ee"
                type="number"
                step="0.01"
                min="0"
                class="h-10 w-full rounded-xl border border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-purple-950 dark:text-purple-100 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20"
              />
            </div>

            <div>
              <div class="h-6 flex items-center mb-1">
                <label class="block text-xs font-bold text-purple-900 dark:text-purple-200">
                  WISP Employer Share (ER ₱)
                </label>
              </div>
              <input
                v-model.number="form.wisp_er"
                type="number"
                step="0.01"
                min="0"
                class="h-10 w-full rounded-xl border border-purple-200 dark:border-purple-800 bg-white dark:bg-slate-800 px-3.5 text-xs font-semibold text-purple-950 dark:text-purple-100 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20"
              />
            </div>
          </div>
        </div>

        <!-- Live Totals Banner -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-900 text-white p-4">
          <div class="grid grid-cols-3 gap-2 text-center">
            <div>
              <span class="block text-[10px] font-semibold text-slate-400 uppercase">Total EE Share</span>
              <span class="text-base font-black text-cyan-400 font-mono">
                ₱{{ computedTotalEE.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
              </span>
            </div>

            <div>
              <span class="block text-[10px] font-semibold text-slate-400 uppercase">Total ER Share (+EC)</span>
              <span class="text-base font-black text-teal-400 font-mono">
                ₱{{ computedTotalER.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
              </span>
            </div>

            <div>
              <span class="block text-[10px] font-semibold text-slate-400 uppercase">Grand Total</span>
              <span class="text-base font-black text-emerald-400 font-mono">
                ₱{{ computedGrandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Active Status & Actions -->
        <div class="flex items-center justify-between pt-2">
          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input
              type="checkbox"
              v-model="form.is_active"
              class="rounded text-cyan-600 focus:ring-cyan-500"
            />
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Active Contribution Schedule</span>
          </label>

          <div class="flex items-center gap-2">
            <button
              type="button"
              @click="$emit('close')"
              class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
            >
              <i class="mdi mdi-check-circle-outline"></i>
              {{ isEditing ? 'Update Bracket' : 'Save Bracket' }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';

const props = defineProps({
  isOpen: { type: Boolean, required: true },
  bracketData: { type: Object, default: null }
});

const emit = defineEmits(['close', 'save']);

const dateInputClass = 'w-full h-10 px-3.5 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer';

const isEditing = computed(() => !!props.bracketData?.id);

const form = ref({
  id: undefined,
  effective_year: 2026,
  effective_date: '2026-01-01',
  salary_min: 0,
  salary_max: 4249.99,
  is_top_bracket: false,
  msc: 4000,
  ee_regular: 180,
  er_regular: 380,
  ec_share: 10,
  wisp_ee: 0,
  wisp_er: 0,
  is_active: true,
});

watch(
  () => props.bracketData,
  (newVal) => {
    if (newVal) {
      form.value = {
        id: newVal.id,
        effective_year: newVal.effective_year || 2026,
        effective_date: newVal.effective_date || '2026-01-01',
        salary_min: newVal.salary_min || 0,
        salary_max: newVal.salary_max !== null ? newVal.salary_max : 0,
        is_top_bracket: newVal.salary_max === null,
        msc: newVal.msc || 0,
        ee_regular: newVal.ee_regular || 0,
        er_regular: newVal.er_regular || 0,
        ec_share: newVal.ec_share || 0,
        wisp_ee: newVal.wisp_ee || 0,
        wisp_er: newVal.wisp_er || 0,
        is_active: newVal.is_active ?? true,
      };
    } else {
      form.value = {
        id: undefined,
        effective_year: 2026,
        effective_date: '2026-01-01',
        salary_min: 14750,
        salary_max: 15249.99,
        is_top_bracket: false,
        msc: 15000,
        ee_regular: 675,
        er_regular: 1425,
        ec_share: 30,
        wisp_ee: 0,
        wisp_er: 0,
        is_active: true,
      };
    }
  },
  { immediate: true }
);

function onMscChange() {
  applyAutoRa11199();
}

function applyAutoRa11199() {
  const msc = form.value.msc || 0;
  if (msc <= 20000) {
    form.value.ee_regular = Math.round(msc * 0.045 * 100) / 100;
    form.value.er_regular = Math.round(msc * 0.095 * 100) / 100;
    form.value.wisp_ee = 0;
    form.value.wisp_er = 0;
    form.value.ec_share = msc >= 15000 ? 30 : 10;
  } else {
    form.value.ee_regular = 900.00;
    form.value.er_regular = 1900.00;
    form.value.ec_share = 30.00;
    const excess = msc - 20000;
    form.value.wisp_ee = Math.round(excess * 0.045 * 100) / 100;
    form.value.wisp_er = Math.round(excess * 0.095 * 100) / 100;
  }
}

const computedTotalEE = computed(() => {
  return (form.value.ee_regular || 0) + (form.value.wisp_ee || 0);
});

const computedTotalER = computed(() => {
  return (form.value.er_regular || 0) + (form.value.wisp_er || 0) + (form.value.ec_share || 0);
});

const computedGrandTotal = computed(() => {
  return computedTotalEE.value + computedTotalER.value;
});

function handleSubmit() {
  const payload = {
    ...form.value,
    salary_max: form.value.is_top_bracket ? null : form.value.salary_max,
  };
  emit('save', payload);
}
</script>

<style scoped>
:deep(.mx-datepicker) {
  width: 100%;
}
:deep(.mx-input) {
  box-shadow: none;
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
