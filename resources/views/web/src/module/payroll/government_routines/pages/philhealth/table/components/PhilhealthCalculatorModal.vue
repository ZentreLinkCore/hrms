<template>
  <Modal :show="isOpen" dialogClass="max-w-xl" @update:show="$emit('close')">
    <div class="p-6 space-y-5">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-800/40">
            <i class="mdi mdi-calculator-variant text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">PhilHealth Salary Basis Calculator</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Interactive test tool for RA 11223 salary floor, ceiling cap, and EE/ER share split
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

      <!-- Salary Input Controls -->
      <div class="space-y-3">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
          Enter Employee Monthly Basic Salary (₱)
        </label>
        <div class="relative">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-sm font-bold">₱</span>
          <input
            v-model.number="salaryInput"
            type="number"
            step="500"
            min="0"
            placeholder="e.g. 45000"
            class="w-full h-11 pl-9 pr-24 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-sm font-black focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-all"
          />
          <button
            @click="runCalculation"
            class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold transition-colors cursor-pointer"
          >
            Calculate
          </button>
        </div>

        <!-- Preset Chips -->
        <div class="flex flex-wrap items-center gap-2 pt-1">
          <span class="text-[11px] font-semibold text-slate-400">Quick Test:</span>
          <button
            v-for="preset in presets"
            :key="preset.value"
            @click="setPreset(preset.value)"
            class="px-2.5 py-1 rounded-lg text-xs font-bold border transition-colors cursor-pointer"
            :class="salaryInput === preset.value
              ? 'bg-purple-600 text-white border-purple-600'
              : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700'"
          >
            {{ preset.label }}
          </button>
        </div>
      </div>

      <!-- Calculation Result Panel -->
      <div v-if="result" class="space-y-4 pt-2">
        <!-- Status Threshold Indicator Card -->
        <div
          class="rounded-xl p-3.5 border flex items-start gap-3"
          :class="result.threshold_status === 'below_floor'
            ? 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800/40 text-amber-900 dark:text-amber-200'
            : result.threshold_status === 'above_ceiling'
              ? 'bg-blue-50 dark:bg-blue-950/40 border-blue-200 dark:border-blue-800/40 text-blue-900 dark:text-blue-200'
              : 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800/40 text-emerald-900 dark:text-emerald-200'"
        >
          <i
            :class="[
              'mdi text-xl shrink-0 mt-0.5',
              result.threshold_status === 'below_floor'
                ? 'mdi-arrow-collapse-down text-amber-600 dark:text-amber-400'
                : result.threshold_status === 'above_ceiling'
                  ? 'mdi-arrow-collapse-up text-blue-600 dark:text-blue-400'
                  : 'mdi-shield-check text-emerald-600 dark:text-emerald-400'
            ]"
          ></i>
          <div class="text-xs space-y-1">
            <div class="font-bold flex items-center gap-2">
              <span>Threshold Status:</span>
              <span
                class="px-2 py-0.5 rounded text-[11px] font-black uppercase tracking-wider"
                :class="result.threshold_status === 'below_floor'
                  ? 'bg-amber-200 dark:bg-amber-900/60 text-amber-900 dark:text-amber-100'
                  : result.threshold_status === 'above_ceiling'
                    ? 'bg-blue-200 dark:bg-blue-900/60 text-blue-900 dark:text-blue-100'
                    : 'bg-emerald-200 dark:bg-emerald-900/60 text-emerald-900 dark:text-emerald-100'"
              >
                {{ result.threshold_status === 'below_floor' ? 'Below Salary Floor' : result.threshold_status === 'above_ceiling' ? 'Above Salary Ceiling' : 'Standard Range' }}
              </span>
            </div>
            <p class="leading-relaxed opacity-90">{{ result.notes }}</p>
          </div>
        </div>

        <!-- Breakdown Grid -->
        <div class="grid grid-cols-2 gap-3">
          <!-- Evaluated Salary Basis -->
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block uppercase">Evaluated Salary Basis</span>
            <span class="mt-1 text-base font-black font-mono text-slate-900 dark:text-white block">
              ₱{{ result.salary_basis.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[10px] text-slate-400 block">Range: [₱{{ result.salary_floor.toLocaleString() }} - ₱{{ result.salary_ceiling.toLocaleString() }}]</span>
          </div>

          <!-- Active Premium Rate -->
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block uppercase">Statutory Rate</span>
            <span class="mt-1 text-base font-black text-cyan-600 dark:text-cyan-400 block">
              {{ result.contribution_rate.toFixed(2) }}% Premium
            </span>
            <span class="text-[10px] text-slate-400 block">Split: {{ result.ee_share_ratio }}% EE / {{ result.er_share_ratio }}% ER</span>
          </div>

          <!-- Employee Share (EE) -->
          <div class="p-3.5 rounded-xl bg-cyan-50 dark:bg-cyan-950/40 border border-cyan-200 dark:border-cyan-800/40">
            <span class="text-xs font-bold text-cyan-900 dark:text-cyan-200 uppercase block">Employee Share (EE)</span>
            <span class="mt-1 text-lg font-black font-mono text-cyan-600 dark:text-cyan-400 block">
              ₱{{ result.ee_share.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[11px] text-cyan-700 dark:text-cyan-300 block">Deducted from Employee Payslip</span>
          </div>

          <!-- Employer Share (ER) -->
          <div class="p-3.5 rounded-xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200 dark:border-teal-800/40">
            <span class="text-xs font-bold text-teal-900 dark:text-teal-200 uppercase block">Employer Share (ER)</span>
            <span class="mt-1 text-lg font-black font-mono text-teal-600 dark:text-teal-400 block">
              ₱{{ result.er_share.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[11px] text-teal-700 dark:text-teal-300 block">Remitted by Company</span>
          </div>
        </div>

        <!-- Total Monthly Premium Card -->
        <div class="p-4 rounded-xl bg-slate-900 text-white flex items-center justify-between shadow-md">
          <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Total Monthly PhilHealth Premium</span>
            <span class="text-2xl font-black font-mono text-emerald-400 mt-0.5 block">
              ₱{{ result.total_contribution.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
          </div>
          <div class="text-right text-[11px] text-slate-300 space-y-0.5 font-mono">
            <div>EE + ER = ₱{{ (result.ee_share + result.er_share).toFixed(2) }}</div>
            <div class="text-emerald-400 font-sans font-bold flex items-center justify-end gap-1">
              <i class="mdi mdi-check-circle"></i> Exact Balance
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Actions -->
      <div class="flex items-center justify-end pt-3 border-t border-slate-200 dark:border-slate-800">
        <button
          @click="$emit('close')"
          class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer"
        >
          Close Calculator
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import { usePhilhealthContributionTableApi } from '../api/philhealth_table.api';

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true,
  },
  initialSalary: {
    type: Number,
    default: 45000,
  },
});

defineEmits(['close']);

const api = usePhilhealthContributionTableApi();

const salaryInput = ref(props.initialSalary);
const result = ref(null);

const presets = [
  { label: '₱8,000 (Floor)', value: 8000 },
  { label: '₱25,000 (Standard)', value: 25000 },
  { label: '₱45,000 (Standard)', value: 45000 },
  { label: '₱120,000 (Ceiling)', value: 120000 },
];

async function runCalculation() {
  result.value = await api.calculateContribution(salaryInput.value || 0, 2026);
}

function setPreset(val) {
  salaryInput.value = val;
  runCalculation();
}

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      salaryInput.value = props.initialSalary || 45000;
      runCalculation();
    }
  },
  { immediate: true }
);

watch(salaryInput, () => {
  runCalculation();
});
</script>
