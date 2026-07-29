<template>
  <Modal :show="show" dialog-class="max-w-xl" @update:show="$emit('update:show', $event)">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-linear-to-r from-sky-600 to-cyan-600 rounded-t-2xl">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center">
          <i class="mdi mdi-eye-outline text-white text-lg"></i>
        </div>
        <div>
          <h3 class="text-sm font-black text-white">Cutoff Deductions Preview</h3>
          <p class="text-[10px] text-cyan-100">Select a payroll period to inspect scheduled loan deductions.</p>
        </div>
      </div>
      <button @click="$emit('update:show', false)" class="text-white/60 hover:text-white transition-colors p-1 rounded-lg hover:bg-white/10 cursor-pointer">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <!-- Body -->
    <div class="px-6 py-5 space-y-5 bg-white dark:bg-slate-900">
      <!-- Step 1: Period selection -->
      <div>
        <label class="block text-[11px] font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
          <i class="mdi mdi-calendar-range mr-1 text-cyan-500"></i>
          Select Payroll Period <span class="text-red-500">*</span>
        </label>
        <CSelect
          v-model="localPeriodId"
          placeholder="Choose a period..."
          :options="formattedOpenPeriods"
          option-label="name"
          option-value="id"
          class="w-full"
        />
        <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1.5 flex items-center gap-1 font-semibold" v-if="formattedOpenPeriods.length === 0">
          <i class="mdi mdi-alert-outline"></i>
          All periods are closed.
        </p>
        <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 font-semibold" v-else>
          Only open (unlocked) periods are listed for preview.
        </p>
      </div>

      <!-- Preview button -->
      <div v-if="!isPreviewed" class="flex justify-center">
        <button
          @click="$emit('preview')"
          :disabled="!localPeriodId || isLoading"
          class="px-6 py-2.5 text-xs font-black text-white bg-linear-to-r from-sky-600 to-cyan-600 hover:from-sky-700 hover:to-cyan-700 rounded-xl transition-all shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 cursor-pointer"
        >
          <i v-if="isLoading" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-eye-outline text-sm"></i>
          {{ isLoading ? 'Loading preview...' : 'Load Deduction Preview' }}
        </button>
      </div>

      <!-- Step 2: Preview table -->
      <div v-if="isPreviewed && previewItems.length > 0" class="space-y-3">
        <div class="flex items-center justify-between">
          <h5 class="text-[11px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider">
            <i class="mdi mdi-check-decagram-outline text-emerald-500 mr-1"></i>
            {{ previewItems.length }} loan{{ previewItems.length !== 1 ? 's' : '' }} scheduled for deduction
          </h5>
          <button
            @click="$emit('update:periodId', null); $emit('resetPreview')"
            class="text-[10px] text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 font-semibold flex items-center gap-1 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-refresh text-xs"></i> Change Period
          </button>
        </div>

        <div class="border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
          <table class="w-full text-xs">
            <thead>
              <tr class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                <th class="text-left px-3 py-2 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Employee</th>
                <th class="text-left px-3 py-2 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Loan Type</th>
                <th class="text-right px-3 py-2 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Deduction</th>
                <th class="text-right px-3 py-2 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Balance</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="item in previewItems"
                :key="item.idloan"
                class="border-b border-slate-100 dark:border-slate-800 last:border-0"
              >
                <td class="px-3 py-2.5 font-semibold text-slate-800 dark:text-white">
                  {{ item.fullname }}
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono ml-1">{{ item.empid }}</span>
                </td>
                <td class="px-3 py-2.5 text-slate-500 dark:text-slate-400">{{ item.loan_type_name }}</td>
                <td class="px-3 py-2.5 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400">{{ formatCurrency(item.amort_amount) }}</td>
                <td class="px-3 py-2.5 text-right font-mono text-slate-500 dark:text-slate-400">{{ formatCurrency(item.balance) }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Total -->
        <div class="flex items-center justify-between bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-200/60 dark:border-cyan-800/50 rounded-xl px-4 py-3">
          <span class="text-xs font-black text-cyan-800 dark:text-cyan-300 uppercase tracking-wider">Total Deductions</span>
          <span class="text-lg font-black text-cyan-700 dark:text-cyan-400 font-mono">{{ formatCurrency(totalAmount) }}</span>
        </div>

        <!-- Information Note -->
        <div class="flex items-start gap-2 bg-sky-50 dark:bg-sky-900/15 border border-sky-200/60 dark:border-sky-800/50 rounded-xl px-4 py-3">
          <i class="mdi mdi-information-outline text-sky-600 dark:text-sky-400 text-base shrink-0 mt-0.5"></i>
          <p class="text-[11px] text-sky-800 dark:text-sky-300 font-semibold leading-relaxed">
            These loan deductions will be <strong>automatically included</strong> when you run Process Payroll for this period. No manual confirmation is needed.
          </p>
        </div>
      </div>

      <!-- Empty preview -->
      <div v-else-if="isPreviewed && previewItems.length === 0" class="text-center py-8">
        <i class="mdi mdi-check-all text-3xl text-emerald-500 dark:text-emerald-400 mb-2 block"></i>
        <p class="text-xs font-bold text-slate-600 dark:text-slate-400">No active loans eligible for this period.</p>
        <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">All loans may be paid, suspended, or not yet started.</p>
      </div>
    </div>

    <!-- Footer -->
    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2.5 bg-slate-50/80 dark:bg-slate-800/50 rounded-b-2xl">
      <button
        @click="$emit('update:show', false)"
        class="px-5 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all border border-slate-200 dark:border-slate-700 cursor-pointer shadow-2xs"
      >
        Close Preview
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { defineAsyncComponent, computed, ref, watch } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import CSelect from '@/src/components/select/CSelect.vue';
import type { PayrollPeriod, GeneratePreviewItem } from '../types/types.loans';

const Modal = defineAsyncComponent(() => import('@/src/components/Modal.vue'));

const props = defineProps<{
  show: boolean;
  isLoading: boolean;
  isSubmitting: boolean;
  periodId: number | null;
  periods: PayrollPeriod[];
  previewItems: GeneratePreviewItem[];
  totalAmount: number;
  isPreviewed: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'update:periodId', val: number | null): void;
  (e: 'preview'): void;
  (e: 'confirm'): void;
  (e: 'resetPreview'): void;
}>();

// Only open (unlocked) periods — pay_process_status !== 1
const formattedOpenPeriods = computed(() =>
  props.periods
    .filter(p => p.pay_process_status !== 1)
    .map(p => ({
      id: p.id,
      name: `${p.period_start}  →  ${p.period_end}`,
    }))
);

const localPeriodId = ref<number | null>(props.periodId);

watch(localPeriodId, (val) => {
  emit('update:periodId', val);
});

watch(() => props.periodId, (val) => {
  localPeriodId.value = val;
});
</script>
