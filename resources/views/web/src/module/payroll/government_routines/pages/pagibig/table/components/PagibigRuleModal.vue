<template>
  <Modal :show="isOpen" dialogClass="max-w-2xl max-h-[90vh] flex flex-col overflow-hidden" @update:show="$emit('close')">
    <!-- Fixed Modal Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0 bg-white dark:bg-slate-900">
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/40">
          <i class="mdi mdi-table-edit text-xl"></i>
        </div>
        <div>
          <h3 class="text-lg font-bold text-slate-900 dark:text-white">
            {{ isEditing ? 'Edit Pag-IBIG Contribution Schedule' : 'Add Pag-IBIG Contribution Schedule' }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            HDMF Circular No. 460 statutory rate & compensation ceiling parameters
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

    <!-- Scrollable Modal Body -->
    <div class="px-6 py-5 overflow-y-auto flex-1 max-h-[calc(90vh-130px)] space-y-4 custom-scrollbar">
      <form id="pagibigRuleForm" novalidate @submit.prevent="handleSubmit" class="space-y-4">
        <!-- Schedule Description -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Schedule Description <span class="text-rose-500">*</span></span>
          </label>
          <input
            v-model="form.description"
            type="text"
            placeholder="e.g. HDMF Circular No. 460 - Tier 2 Standard (Above ₱1,500)"
            :class="[
              'w-full h-10 px-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white text-xs font-medium focus:outline-none focus:ring-2 transition-all',
              errors.description
                ? 'border-rose-500 text-rose-600 focus:ring-rose-500/40'
                : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
            ]"
          />
          <p v-if="errors.description" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline"></i> {{ errors.description }}
          </p>
        </div>

        <!-- Effective Year & Effective Date -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Effective Year -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Effective Year <span class="text-rose-500">*</span></span>
            </label>
            <VDatePicker
              v-model:value="effectiveYearString"
              type="year"
              valueType="format"
              format="YYYY"
              placeholder="YYYY"
              class="w-full"
              :input-class="[
                'w-full h-10 px-3.5 text-xs font-bold font-mono rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 transition-all cursor-pointer',
                errors.effective_year
                  ? 'border-rose-500 focus:ring-rose-500/40'
                  : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
              ]"
            />
            <p v-if="errors.effective_year" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.effective_year }}
            </p>
          </div>

          <!-- Effective Date -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Effective Date <span class="text-rose-500">*</span></span>
            </label>
            <VDatePicker
              v-model:value="form.effective_date"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="YYYY-MM-DD"
              class="w-full"
              :input-class="[
                'w-full h-10 px-3.5 text-xs font-medium rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 transition-all cursor-pointer',
                errors.effective_date
                  ? 'border-rose-500 focus:ring-rose-500/40'
                  : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
              ]"
            />
            <p v-if="errors.effective_date" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.effective_date }}
            </p>
          </div>
        </div>

        <!-- Compensation Range (From & To) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Compensation From -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Monthly Compensation From (₱) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="form.monthly_compensation_from"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="0.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.monthly_compensation_from
                    ? 'border-rose-500 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
            </div>
            <p v-if="errors.monthly_compensation_from" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.monthly_compensation_from }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">Lower bound threshold of salary tier.</p>
          </div>

          <!-- Compensation To -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Monthly Compensation To (₱)</span>
              <span class="text-[10px] text-slate-400 font-normal">(Blank = Infinity)</span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="form.monthly_compensation_to"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="Leave blank for no upper bound"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.monthly_compensation_to
                    ? 'border-rose-500 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
            </div>
            <p v-if="errors.monthly_compensation_to" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.monthly_compensation_to }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">Upper bound threshold (leave blank if open-ended).</p>
          </div>
        </div>

        <!-- EE Rate & ER Rate (Percentages) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- EE Rate -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>EE Contribution Rate (%) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <InputNumber
                v-model="eeRatePercent"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="1"
                :maxFractionDigits="2"
                :min="0"
                :max="100"
                placeholder="2.0"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.ee_rate
                    ? 'border-rose-500 text-rose-600 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 text-cyan-600 dark:text-cyan-400 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
              <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs pointer-events-none z-10">%</span>
            </div>
            <p v-if="errors.ee_rate" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.ee_rate }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">e.g. 1.0% for ≤ ₱1,500; 2.0% for > ₱1,500.</p>
          </div>

          <!-- ER Rate -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>ER Contribution Rate (%) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <InputNumber
                v-model="erRatePercent"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="1"
                :maxFractionDigits="2"
                :min="0"
                :max="100"
                placeholder="2.0"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-3.5 pr-8 rounded-lg bg-slate-50 dark:bg-slate-900 border font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.er_rate
                    ? 'border-rose-500 text-rose-600 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 text-indigo-600 dark:text-indigo-400 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
              <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs pointer-events-none z-10">%</span>
            </div>
            <p v-if="errors.er_rate" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.er_rate }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">Employer matching contribution rate (2.0%).</p>
          </div>
        </div>

        <!-- Max Compensation Basis & Share Caps -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <!-- Max Basis Cap -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Max Basis Cap (₱) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="form.max_monthly_compensation"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="10000.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border text-slate-900 dark:text-white font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.max_monthly_compensation
                    ? 'border-rose-500 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
            </div>
            <p v-if="errors.max_monthly_compensation" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.max_monthly_compensation }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">Statutory limit (₱10,000).</p>
          </div>

          <!-- Max EE Cap -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Max EE Cap (₱) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="form.max_ee_contribution"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="200.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.max_ee_contribution
                    ? 'border-rose-500 text-rose-600 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 text-cyan-600 dark:text-cyan-400 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
            </div>
            <p v-if="errors.max_ee_contribution" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.max_ee_contribution }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">EE share cap (₱200).</p>
          </div>

          <!-- Max ER Cap -->
          <div>
            <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
              <span>Max ER Cap (₱) <span class="text-rose-500">*</span></span>
            </label>
            <div class="relative">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-xs font-bold pointer-events-none z-10">₱</span>
              <InputNumber
                v-model="form.max_er_contribution"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :min="0"
                placeholder="200.00"
                :unstyled="true"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="[
                  'w-full h-10 pl-8 pr-3.5 rounded-lg bg-slate-50 dark:bg-slate-900 border font-mono text-xs font-bold focus:outline-none focus:ring-2 transition-all',
                  errors.max_er_contribution
                    ? 'border-rose-500 text-rose-600 focus:ring-rose-500/40'
                    : 'border-slate-200 dark:border-slate-700 text-indigo-600 dark:text-indigo-400 focus:ring-cyan-500/50 focus:border-cyan-500'
                ]"
              />
            </div>
            <p v-if="errors.max_er_contribution" class="mt-1 text-[11px] font-medium text-rose-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ errors.max_er_contribution }}
            </p>
            <p v-else class="mt-1 text-[11px] text-slate-500">ER share cap (₱200).</p>
          </div>
        </div>

        <!-- Calculated Statutory Range Preview Card -->
        <div class="rounded-xl border border-cyan-200 dark:border-cyan-900/60 bg-cyan-50/60 dark:bg-cyan-950/30 p-3.5 space-y-2">
          <div class="flex items-center justify-between text-xs font-bold text-slate-900 dark:text-white">
            <span class="flex items-center gap-1.5">
              <i class="mdi mdi-shield-check-outline text-cyan-600 dark:text-cyan-400 text-sm"></i>
              HDMF Stat Rule Summary
            </span>
            <span class="font-mono text-cyan-600 dark:text-cyan-400 text-[11px]">
              EE: {{ eeRatePercent }}% | ER: {{ erRatePercent }}%
            </span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px]">
            <div class="bg-white/80 dark:bg-slate-900/80 p-2 rounded-lg border border-slate-200/50 dark:border-slate-800">
              <span class="text-slate-400 block text-[10px] uppercase font-bold">Salary Range</span>
              <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">
                ₱{{ form.monthly_compensation_from?.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
                - {{ form.monthly_compensation_to ? `₱${form.monthly_compensation_to.toLocaleString(undefined, { minimumFractionDigits: 2 })}` : 'Infinity' }}
              </span>
            </div>

            <div class="bg-white/80 dark:bg-slate-900/80 p-2 rounded-lg border border-slate-200/50 dark:border-slate-800">
              <span class="text-slate-400 block text-[10px] uppercase font-bold">Basis Limit</span>
              <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">
                ₱{{ form.max_monthly_compensation?.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </span>
            </div>

            <div class="bg-white/80 dark:bg-slate-900/80 p-2 rounded-lg border border-slate-200/50 dark:border-slate-800">
              <span class="text-slate-400 block text-[10px] uppercase font-bold">EE Max Share</span>
              <span class="font-bold text-cyan-600 dark:text-cyan-400 font-mono">
                ₱{{ form.max_ee_contribution?.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </span>
            </div>

            <div class="bg-white/80 dark:bg-slate-900/80 p-2 rounded-lg border border-slate-200/50 dark:border-slate-800">
              <span class="text-slate-400 block text-[10px] uppercase font-bold">ER Max Share</span>
              <span class="font-bold text-indigo-600 dark:text-indigo-400 font-mono">
                ₱{{ form.max_er_contribution?.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Notes -->
        <div>
          <label class="flex items-center justify-between h-5 text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
            <span>Administrative Notes</span>
            <span class="text-[10px] text-slate-400 font-normal">(Optional)</span>
          </label>
          <textarea
            v-model="form.notes"
            rows="2"
            placeholder="Add compliance context, resolution references, or remarks..."
            class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs font-medium focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all resize-none"
          ></textarea>
        </div>

        <!-- Active Status Toggle -->
        <div class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
          <div class="flex items-center gap-2.5">
            <i :class="['mdi text-lg', form.is_active ? 'mdi-check-circle-outline text-emerald-500' : 'mdi-minus-circle-outline text-slate-400']"></i>
            <div>
              <span class="text-xs font-bold text-slate-900 dark:text-white block">Active Statutory Schedule</span>
              <span class="text-[11px] text-slate-500 dark:text-slate-400">Enable this rule for live payroll contribution deductions</span>
            </div>
          </div>

          <label class="relative inline-flex items-center cursor-pointer">
            <input v-model="form.is_active" type="checkbox" class="sr-only peer" />
            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:peer-focus:ring-cyan-800 peer-checked:bg-emerald-500"></div>
          </label>
        </div>
      </form>
    </div>

    <!-- Fixed Modal Footer -->
    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0 bg-slate-50 dark:bg-slate-900/60">
      <button
        @click="$emit('close')"
        type="button"
        class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
      >
        Cancel
      </button>

      <button
        type="submit"
        form="pagibigRuleForm"
        class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
      >
        <i class="mdi mdi-check text-base"></i>
        <span>{{ isEditing ? 'Update Schedule' : 'Save Schedule' }}</span>
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { reactive, watch, computed } from 'vue';
import { useToast, POSITION } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import InputNumber from 'primevue/inputnumber';
import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';
import type { PagibigContributionRule } from '../types/types.pagibig_contribution';

const props = defineProps<{
  isOpen: boolean;
  rule: Partial<PagibigContributionRule>;
}>();

const emit = defineEmits(['close', 'save']);

const toast = useToast();
const isEditing = computed(() => !!props.rule?.id);

const errors = reactive<Record<string, string>>({});

const form = reactive<Partial<PagibigContributionRule>>({
  id: undefined,
  description: '',
  effective_year: 2026,
  effective_date: '2026-01-01',
  monthly_compensation_from: 1500.01,
  monthly_compensation_to: null,
  ee_rate: 0.02,
  er_rate: 0.02,
  max_monthly_compensation: 10000,
  max_ee_contribution: 200,
  max_er_contribution: 200,
  is_active: true,
  notes: '',
});

// Effective Year string binding for VDatePicker type=year
const effectiveYearString = computed({
  get: () => String(form.effective_year || 2026),
  set: (val: string) => {
    form.effective_year = val ? Number(val) : 2026;
  },
});

// Percent handling (0.02 decimal -> 2.0%)
const eeRatePercent = computed({
  get: () => (form.ee_rate !== undefined && form.ee_rate !== null ? Math.round(form.ee_rate * 10000) / 100 : 2),
  set: (val: number | null) => {
    form.ee_rate = val !== null && val !== undefined ? val / 100 : 0;
  },
});

const erRatePercent = computed({
  get: () => (form.er_rate !== undefined && form.er_rate !== null ? Math.round(form.er_rate * 10000) / 100 : 2),
  set: (val: number | null) => {
    form.er_rate = val !== null && val !== undefined ? val / 100 : 0;
  },
});

watch(
  () => props.rule,
  (newRule) => {
    Object.keys(errors).forEach((key) => delete errors[key]);

    if (newRule && Object.keys(newRule).length > 0) {
      form.id = newRule.id;
      form.description = newRule.description || '';
      form.effective_year = newRule.effective_year || 2026;
      form.effective_date = newRule.effective_date || new Date().toISOString().substring(0, 10);
      form.monthly_compensation_from = newRule.monthly_compensation_from ?? 1500.01;
      form.monthly_compensation_to = newRule.monthly_compensation_to ?? null;
      form.ee_rate = newRule.ee_rate ?? 0.02;
      form.er_rate = newRule.er_rate ?? 0.02;
      form.max_monthly_compensation = newRule.max_monthly_compensation ?? 10000;
      form.max_ee_contribution = newRule.max_ee_contribution ?? 200;
      form.max_er_contribution = newRule.max_er_contribution ?? 200;
      form.is_active = newRule.is_active ?? true;
      form.notes = newRule.notes || '';
    } else {
      form.id = undefined;
      form.description = 'HDMF Circular No. 460 - Tier 2 Standard (Above ₱1,500)';
      form.effective_year = 2026;
      form.effective_date = '2026-01-01';
      form.monthly_compensation_from = 1500.01;
      form.monthly_compensation_to = null;
      form.ee_rate = 0.02;
      form.er_rate = 0.02;
      form.max_monthly_compensation = 10000;
      form.max_ee_contribution = 200;
      form.max_er_contribution = 200;
      form.is_active = true;
      form.notes = '';
    }
  },
  { immediate: true }
);

function validateForm(): boolean {
  Object.keys(errors).forEach((key) => delete errors[key]);

  if (!form.description || !form.description.trim()) {
    errors.description = 'Schedule description is required.';
  }

  if (!form.effective_year || form.effective_year < 1900 || form.effective_year > 2100) {
    errors.effective_year = 'Please select a valid effective year.';
  }

  if (!form.effective_date) {
    errors.effective_date = 'Effective date is required.';
  }

  if (
    form.monthly_compensation_from === undefined ||
    form.monthly_compensation_from === null ||
    isNaN(form.monthly_compensation_from) ||
    form.monthly_compensation_from < 0
  ) {
    errors.monthly_compensation_from = 'Monthly compensation lower bound must be ₱0.00 or higher.';
  }

  if (
    form.monthly_compensation_to !== null &&
    form.monthly_compensation_to !== undefined &&
    form.monthly_compensation_from !== undefined &&
    form.monthly_compensation_from !== null &&
    form.monthly_compensation_to < form.monthly_compensation_from
  ) {
    errors.monthly_compensation_to = 'Upper bound threshold must be greater than or equal to lower bound.';
  }

  if (
    form.ee_rate === undefined ||
    form.ee_rate === null ||
    isNaN(form.ee_rate) ||
    form.ee_rate < 0 ||
    form.ee_rate > 1
  ) {
    errors.ee_rate = 'EE rate must be a valid percentage between 0% and 100%.';
  }

  if (
    form.er_rate === undefined ||
    form.er_rate === null ||
    isNaN(form.er_rate) ||
    form.er_rate < 0 ||
    form.er_rate > 1
  ) {
    errors.er_rate = 'ER rate must be a valid percentage between 0% and 100%.';
  }

  if (!form.max_monthly_compensation || form.max_monthly_compensation <= 0) {
    errors.max_monthly_compensation = 'Max monthly compensation basis cap must be greater than ₱0.00.';
  }

  if (form.max_ee_contribution === undefined || form.max_ee_contribution === null || form.max_ee_contribution < 0) {
    errors.max_ee_contribution = 'Max EE contribution share cap must be ₱0.00 or higher.';
  }

  if (form.max_er_contribution === undefined || form.max_er_contribution === null || form.max_er_contribution < 0) {
    errors.max_er_contribution = 'Max ER contribution share cap must be ₱0.00 or higher.';
  }

  return Object.keys(errors).length === 0;
}

function handleSubmit() {
  if (!validateForm()) {
    toast.error('Please fix the highlighted validation errors before saving.', { position: POSITION.TOP_RIGHT });
    return;
  }
  emit('save', { ...form });
}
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
