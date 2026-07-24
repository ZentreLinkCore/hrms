<template>
  <Modal
    :show="show"
    dialogClass="max-w-4xl"
    @update:show="$emit('update:show', $event)"
  >
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-950 text-white flex items-center justify-between border-b border-slate-700">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400">
            <i class="mdi mdi-gift-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold">
              {{ runId ? 'Edit Bonus / Special Run' : 'Create Bonus / Special Run' }}
            </h3>
            <p class="text-xs text-slate-300">
              Configure target pay period, transaction type, incentive rules, and employee allocations.
            </p>
          </div>
        </div>

        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto flex flex-col gap-6 max-h-[calc(85vh-130px)]">
        <!-- Main Form Fields Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Run Name -->
          <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Bonus Run Name <span class="text-rose-500">*</span>
            </label>
            <input
              :value="name"
              @input="$emit('update:name', ($event.target as HTMLInputElement).value)"
              type="text"
              placeholder="e.g. 2026 Mid-Year Performance Bonus, Sales Commission Q2"
              class="w-full px-3 py-2 text-sm bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-slate-900 dark:text-white focus:ring-2 focus:ring-cyan-500 focus:outline-none"
            />
          </div>

          <!-- Target Pay Period (CSelect Global Component) -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Target Pay Period <span class="text-rose-500">*</span>
            </label>
            <CSelect
              :modelValue="idpayperiod"
              @update:modelValue="$emit('update:idpayperiod', Number($event))"
              :options="payPeriods.map(p => ({ value: p.id, label: p.period_name + (p.is_closed ? ' (Closed)' : '') }))"
              placeholder="Select Pay Period"
            />
          </div>

          <!-- Transaction Type (CSelect Global Component) -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Transaction Type <span class="text-rose-500">*</span>
            </label>
            <CSelect
              :modelValue="idtranstype"
              @update:modelValue="$emit('update:idtranstype', Number($event))"
              :options="transactionTypes.map(tt => ({ value: tt.id, label: `${tt.name} (${tt.code}) - ${tt.kind.toUpperCase()}` }))"
              placeholder="Select Transaction Type"
            />
          </div>

          <!-- Distribution Mode Pill Toggle -->
          <div class="md:col-span-2 bg-slate-50 dark:bg-slate-800/60 p-3 rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Amount Distribution Mode</span>
              <p class="text-[11px] text-slate-500 dark:text-slate-400">
                Choose whether all selected employees receive a uniform fixed amount or individual amounts.
              </p>
            </div>

            <div class="flex items-center bg-slate-200 dark:bg-slate-700 p-1 rounded-lg">
              <button
                type="button"
                @click="$emit('update:mode', 'fixed')"
                class="px-3 py-1.5 text-xs font-semibold rounded-md transition-all flex items-center gap-1.5 cursor-pointer"
                :class="
                  mode === 'fixed'
                    ? 'bg-white dark:bg-slate-900 text-cyan-600 dark:text-cyan-400 shadow'
                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'
                "
              >
                <i class="mdi mdi-equal-box"></i>
                Fixed Amount (All)
              </button>

              <button
                type="button"
                @click="$emit('update:mode', 'per_employee')"
                class="px-3 py-1.5 text-xs font-semibold rounded-md transition-all flex items-center gap-1.5 cursor-pointer"
                :class="
                  mode === 'per_employee'
                    ? 'bg-white dark:bg-slate-900 text-cyan-600 dark:text-cyan-400 shadow'
                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'
                "
              >
                <i class="mdi mdi-account-edit-outline"></i>
                Per Employee (Custom)
              </button>
            </div>
          </div>
        </div>

        <!-- Employee Selection Section -->
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">
            Select Employee Recipients & Amounts
          </label>
          <EmployeeAmountPicker
            :candidates="candidates"
            :mode="mode"
            :defaultFixedAmount="defaultFixedAmount"
            :departments="departments"
            :isFetching="isFetchingCandidates"
            @update:defaultFixedAmount="$emit('update:defaultFixedAmount', $event)"
            @applyFixedAmount="$emit('applyFixedAmount', $event)"
          />
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-3">
        <!-- Live Total Info -->
        <div class="text-xs text-slate-600 dark:text-slate-300 flex items-center gap-2">
          <span>Headcount: <strong class="text-slate-900 dark:text-white">{{ selectedCandidateCount }}</strong></span>
          <span>•</span>
          <span>Grand Total: <strong class="text-cyan-600 dark:text-cyan-400 font-mono text-sm">{{ formatCurrency(calculatedTotalAmount) }}</strong></span>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
          <button
            type="button"
            @click="$emit('update:show', false)"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
          >
            Cancel
          </button>

          <!-- Save as Draft -->
          <button
            type="button"
            :disabled="isSaving"
            @click="$emit('save', false)"
            class="px-4 py-2 text-xs font-semibold bg-slate-800 hover:bg-slate-900 text-white dark:bg-slate-700 dark:hover:bg-slate-600 rounded-lg transition-colors flex items-center gap-1.5 shadow cursor-pointer"
          >
            <i v-if="isSaving" class="mdi mdi-loading mdi-spin"></i>
            <i v-else class="mdi mdi-content-save-outline"></i>
            Save as Draft
          </button>

          <!-- Save & Post -->
          <button
            type="button"
            :disabled="isSaving"
            @click="$emit('save', true)"
            class="px-4 py-2 text-xs font-semibold bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-cyan-600/20 cursor-pointer"
          >
            <i v-if="isSaving" class="mdi mdi-loading mdi-spin"></i>
            <i v-else class="mdi mdi-send-check-outline"></i>
            Save & Post Immediately
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import EmployeeAmountPicker from './EmployeeAmountPicker.vue';
import type { BonusCandidate, PayPeriodOption, TransactionTypeOption, BonusRunKind, BonusRunMode } from '../types/types.bonus_special';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  show: boolean;
  isSaving: boolean;
  isFetchingCandidates: boolean;
  payPeriods: PayPeriodOption[];
  transactionTypes: TransactionTypeOption[];
  departments: string[];
  runId?: number;
  name: string;
  idpayperiod?: number;
  idtranstype?: number;
  kind: BonusRunKind;
  mode: BonusRunMode;
  defaultFixedAmount: number;
  candidates: BonusCandidate[];
  selectedCandidateCount: number;
  calculatedTotalAmount: number;
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'update:name', val: string): void;
  (e: 'update:idpayperiod', val: number): void;
  (e: 'update:idtranstype', val: number): void;
  (e: 'update:kind', val: BonusRunKind): void;
  (e: 'update:mode', val: BonusRunMode): void;
  (e: 'update:defaultFixedAmount', val: number): void;
  (e: 'save', postImmediately: boolean): void;
  (e: 'applyFixedAmount', val: number): void;
}>();
</script>
