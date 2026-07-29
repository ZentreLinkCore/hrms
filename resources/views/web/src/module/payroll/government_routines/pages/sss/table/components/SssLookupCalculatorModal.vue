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
          <i class="mdi mdi-calculator-variant text-purple-600 dark:text-purple-400 text-lg"></i>
          Quick SSS Salary Bracket & Contribution Calculator
        </h3>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Input Control Bar -->
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-4 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex-1">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
              Monthly Contributable Salary (₱)
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-black text-slate-400">₱</span>
              <input
                v-model.number="salaryInput"
                type="number"
                step="500"
                min="0"
                placeholder="e.g. 25,000.00"
                @input="handleInput"
                class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 pl-8 pr-4 py-2.5 text-sm font-black text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 transition-all font-mono"
              />
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
              Statutory Year
            </label>
            <select
              v-model="selectedYear"
              @change="handleInput"
              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-xs font-bold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
            >
              <option :value="2026">2026 Schedule (RA 11199)</option>
              <option :value="2025">2025 Schedule</option>
            </select>
          </div>
        </div>

        <!-- Quick Sample Presets -->
        <div class="flex flex-wrap items-center gap-1.5 pt-1">
          <span class="text-[11px] font-bold text-slate-400">Quick Test Salary Presets:</span>
          <button
            v-for="preset in presets"
            :key="preset"
            @click="salaryInput = preset; handleInput()"
            class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-2.5 py-1 text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:border-cyan-500 hover:text-cyan-600 transition-colors cursor-pointer font-mono"
          >
            ₱{{ preset.toLocaleString() }}
          </button>
        </div>
      </div>

      <!-- Result Card -->
      <div v-if="result" class="space-y-4">
        <!-- Range Match Header -->
        <div class="rounded-2xl border border-cyan-200 dark:border-cyan-900/60 bg-linear-to-r from-cyan-500/10 via-teal-500/10 to-blue-500/10 dark:from-cyan-950/40 dark:via-teal-950/40 dark:to-blue-950/40 p-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
              <span class="text-[10px] font-black uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                Matched Statutory Bracket Range
              </span>
              <h3 class="text-xl font-black text-slate-900 dark:text-white font-mono">
                <template v-if="result.matched_bracket">
                  ₱{{ result.matched_bracket.salary_min.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                  <span class="text-slate-400 font-normal">to</span>
                  {{ result.matched_bracket.salary_max !== null ? '₱' + result.matched_bracket.salary_max.toLocaleString('en-US', { minimumFractionDigits: 2 }) : 'and above' }}
                </template>
              </h3>
            </div>

            <div class="text-right">
              <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                Monthly Salary Credit (MSC)
              </span>
              <div class="text-2xl font-black text-cyan-600 dark:text-cyan-400 font-mono">
                ₱{{ result.msc.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Breakdown Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Regular SSS Share Box -->
          <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 space-y-2">
            <div class="flex items-center justify-between">
              <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                <i class="mdi mdi-shield-account text-cyan-600"></i>
                Regular SSS Contributions
              </h4>
              <span class="text-[10px] font-bold text-slate-400">Capped at ₱20k MSC</span>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500">Employee Share (EE - 4.5%)</span>
                <span class="font-bold text-cyan-600 dark:text-cyan-400 font-mono">
                  ₱{{ result.ee_regular.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500">Employer Share (ER - 9.5%)</span>
                <span class="font-bold text-teal-600 dark:text-teal-400 font-mono">
                  ₱{{ result.er_regular.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500">Employee Compensation (EC)</span>
                <span class="font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                  ₱{{ result.ec_share.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
            </div>
          </div>

          <!-- WISP Provident Fund Box -->
          <div
            :class="[
              'rounded-xl border p-4 space-y-2',
              result.is_wisp_applicable
                ? 'border-purple-200 dark:border-purple-900/60 bg-purple-50/40 dark:bg-purple-950/20'
                : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40 opacity-75'
            ]"
          >
            <div class="flex items-center justify-between">
              <h4 class="text-xs font-bold text-purple-900 dark:text-purple-200 flex items-center gap-1.5">
                <i class="mdi mdi-piggy-bank text-purple-600"></i>
                Mandatory WISP Provident Fund
              </h4>
              <span
                :class="[
                  'text-[10px] font-black uppercase px-2 py-0.5 rounded-full',
                  result.is_wisp_applicable
                    ? 'bg-purple-200 dark:bg-purple-900 text-purple-800 dark:text-purple-200'
                    : 'bg-slate-200 dark:bg-slate-700 text-slate-500'
                ]"
              >
                {{ result.is_wisp_applicable ? 'Applied' : 'N/A' }}
              </span>
            </div>

            <div class="divide-y divide-purple-100 dark:divide-purple-900/40 text-xs">
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500 dark:text-slate-400">WISP EE Share (4.5%)</span>
                <span class="font-bold text-purple-600 dark:text-purple-400 font-mono">
                  ₱{{ result.wisp_ee.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500 dark:text-slate-400">WISP ER Share (9.5%)</span>
                <span class="font-bold text-purple-700 dark:text-purple-300 font-mono">
                  ₱{{ result.wisp_er.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
              <div class="flex justify-between py-1.5">
                <span class="text-slate-500 dark:text-slate-400">Total WISP Split</span>
                <span class="font-black text-purple-900 dark:text-purple-100 font-mono">
                  ₱{{ (result.wisp_ee + result.wisp_er).toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Contribution Highlight -->
        <div class="rounded-xl bg-slate-900 text-white p-4 flex items-center justify-between">
          <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Overall Monthly Total (EE + ER)</span>
            <div class="text-xs text-slate-300 mt-0.5">
              EE: <strong class="text-cyan-400 font-mono">₱{{ result.total_ee.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</strong> | 
              ER: <strong class="text-teal-400 font-mono">₱{{ result.total_er.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}</strong>
            </div>
          </div>

          <div class="text-right">
            <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest block">Combined Remittance</span>
            <span class="text-2xl font-black text-emerald-400 font-mono">
              ₱{{ result.total_contribution.toLocaleString('en-US', { minimumFractionDigits: 2 }) }}
            </span>
          </div>
        </div>

        <!-- Note Explanation -->
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed italic">
          <i class="mdi mdi-information-outline text-cyan-600"></i>
          {{ result.notes }}
        </p>
      </div>

      <div class="flex justify-end pt-2 border-t border-slate-100 dark:border-slate-700/60">
        <button
          type="button"
          @click="$emit('close')"
          class="rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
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
import { useSssContributionTableApi } from '../api/sss_contribution_table.api';

const props = defineProps({
  isOpen: { type: Boolean, required: true },
  initialSalary: { type: Number, default: 25000 }
});

const emit = defineEmits(['close']);

const api = useSssContributionTableApi();
const salaryInput = ref(25000);
const selectedYear = ref(2026);
const result = ref(null);

const presets = [4000, 10000, 15000, 20000, 25000, 30000, 35000];

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      salaryInput.value = props.initialSalary || 25000;
      handleInput();
    }
  },
  { immediate: true }
);

async function handleInput() {
  if (salaryInput.value === null || salaryInput.value === undefined) return;
  try {
    const res = await api.lookupBracket(salaryInput.value, selectedYear.value);
    result.value = res;
  } catch (err) {
    console.error('Calculator lookup error:', err);
  }
}
</script>
