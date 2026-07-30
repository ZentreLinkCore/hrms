<template>
  <Modal :show="isOpen" dialogClass="max-w-xl max-h-[90vh] flex flex-col overflow-hidden" @update:show="$emit('close')">
    <!-- Fixed Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0 bg-white dark:bg-slate-900">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/40">
          <i class="mdi mdi-calculator-variant text-xl"></i>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Pag-IBIG Contribution Calculator</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Interactive test tool for HDMF Circular 460 rates, ₱10,000 salary basis cap, and voluntary top-up
          </p>
        </div>
      </div>
      <button
        @click="$emit('close')"
        type="button"
        class="rounded-lg p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
      >
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <!-- Scrollable Body -->
    <div class="px-6 py-5 overflow-y-auto flex-1 max-h-[calc(90vh-130px)] space-y-5 custom-scrollbar">
      <!-- Inputs Section -->
      <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <!-- Monthly Basic Salary -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Monthly Basic Salary (₱)
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-sm font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="salaryInput"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="25000.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                inputClass="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-sm font-black focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
            </div>
          </div>

          <!-- Voluntary EE Top-up -->
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              Voluntary EE Savings (₱)
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-sm font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="voluntaryInput"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="0.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                inputClass="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-mono text-sm font-black focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
              />
            </div>
          </div>
        </div>

        <!-- Quick Test Preset Chips -->
        <div class="flex flex-wrap items-center gap-2 pt-1">
          <span class="text-[11px] font-semibold text-slate-400">Quick Presets:</span>
          <button
            v-for="preset in presets"
            :key="preset.value"
            type="button"
            @click="setPreset(preset.value)"
            class="px-2.5 py-1 rounded-lg text-xs font-bold border transition-colors cursor-pointer"
            :class="salaryInput === preset.value
              ? 'bg-cyan-600 text-white border-cyan-600'
              : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700'"
          >
            {{ preset.label }}
          </button>
        </div>

        <!-- Evaluate Button -->
        <button
          type="button"
          @click="runCalculation"
          :disabled="isCalculating"
          class="w-full h-10 rounded-xl bg-cyan-600 hover:bg-cyan-500 active:bg-cyan-700 text-white text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer disabled:opacity-50"
        >
          <i v-if="isCalculating" class="mdi mdi-loading mdi-spin text-base"></i>
          <i v-else class="mdi mdi-calculator-variant text-base"></i>
          <span>Calculate Pag-IBIG Breakdown</span>
        </button>
      </div>

      <!-- Calculation Result Panel -->
      <div v-if="result" class="space-y-3.5 pt-2 border-t border-slate-100 dark:border-slate-800">
        <!-- Rule & Cap Badge -->
        <div class="rounded-xl p-3.5 border bg-cyan-50/50 dark:bg-cyan-950/40 border-cyan-200/60 dark:border-cyan-800/40 text-cyan-900 dark:text-cyan-200 flex items-start gap-3">
          <i class="mdi mdi-information-outline text-xl text-cyan-600 dark:text-cyan-400 shrink-0 mt-0.5"></i>
          <div class="space-y-1 text-xs">
            <span class="font-bold block">{{ result.rule_applied }}</span>
            <p class="text-[11px] opacity-80 leading-relaxed">
              Statutory Basis: ₱{{ result.salary_basis.toLocaleString(undefined, { minimumFractionDigits: 2 }) }} (capped at ₱{{ result.max_monthly_compensation.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}). EE share is capped at ₱{{ result.max_ee_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }} & ER share is capped at ₱{{ result.max_er_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}.
            </p>
          </div>
        </div>

        <!-- Breakdown Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
          <!-- Mandatory EE -->
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 flex flex-col justify-between">
            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Mandatory EE</span>
            <span class="text-sm font-mono font-black text-cyan-600 dark:text-cyan-400 mt-1">
              ₱{{ result.mandatory_ee.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[10px] text-slate-400 mt-0.5 font-mono">({{ (result.ee_rate * 100).toFixed(1) }}%)</span>
          </div>

          <!-- Voluntary EE -->
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 flex flex-col justify-between">
            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Voluntary EE</span>
            <span class="text-sm font-mono font-black text-slate-700 dark:text-slate-300 mt-1">
              ₱{{ result.voluntary_ee.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[10px] text-slate-400 mt-0.5">Top-up</span>
          </div>

          <!-- Total EE Share -->
          <div class="p-3 rounded-xl bg-cyan-50/80 dark:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800/40 flex flex-col justify-between">
            <span class="text-[10px] uppercase tracking-wider font-bold text-cyan-700 dark:text-cyan-300">Total EE Share</span>
            <span class="text-sm font-mono font-black text-cyan-700 dark:text-cyan-300 mt-1">
              ₱{{ result.total_ee.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[10px] text-cyan-600/80 dark:text-cyan-400/80 mt-0.5">Payroll Deduction</span>
          </div>

          <!-- Mandatory ER Share -->
          <div class="p-3 rounded-xl bg-indigo-50/80 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800/40 flex flex-col justify-between">
            <span class="text-[10px] uppercase tracking-wider font-bold text-indigo-700 dark:text-indigo-300">ER Share</span>
            <span class="text-sm font-mono font-black text-indigo-700 dark:text-indigo-300 mt-1">
              ₱{{ result.total_er.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
            </span>
            <span class="text-[10px] text-indigo-600/80 dark:text-indigo-400/80 mt-0.5">Employer Match</span>
          </div>
        </div>

        <!-- Total Overall Contribution -->
        <div class="p-3.5 rounded-xl bg-slate-900 text-white dark:bg-slate-950 flex items-center justify-between shadow-md">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-cash-multiple text-cyan-400 text-lg"></i>
            <span class="text-xs font-bold uppercase tracking-wider">Total Monthly Pag-IBIG Remittance</span>
          </div>
          <span class="text-base font-mono font-black text-cyan-300">
            ₱{{ result.total_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
          </span>
        </div>
      </div>
    </div>

    <!-- Fixed Footer -->
    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end shrink-0 bg-slate-50 dark:bg-slate-900/60">
      <button
        @click="$emit('close')"
        type="button"
        class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
      >
        Close Calculator
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import { pagibigContributionTableApi } from '../api/pagibig_contribution_table.api';
import type { PagibigLookupResult } from '../types/types.pagibig_contribution';

const props = defineProps<{
  isOpen: boolean;
}>();

defineEmits(['close']);

const salaryInput = ref<number>(25000);
const voluntaryInput = ref<number>(0);
const isCalculating = ref<boolean>(false);
const result = ref<PagibigLookupResult | null>(null);

const presets = [
  { label: '₱1,200 (Tier 1)', value: 1200 },
  { label: '₱5,000', value: 5000 },
  { label: '₱10,000 (Max Basis)', value: 10000 },
  { label: '₱25,000', value: 25000 },
  { label: '₱60,000', value: 60000 },
];

function setPreset(val: number) {
  salaryInput.value = val;
  runCalculation();
}

async function runCalculation() {
  if (salaryInput.value < 0) return;
  isCalculating.value = true;
  try {
    result.value = await pagibigContributionTableApi.lookupSalary(salaryInput.value, voluntaryInput.value);
  } finally {
    isCalculating.value = false;
  }
}

watch(
  () => props.isOpen,
  (val) => {
    if (val && !result.value) {
      runCalculation();
    }
  }
);
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(148, 163, 184, 0.3);
  border-radius: 9999px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(148, 163, 184, 0.5);
}
</style>
