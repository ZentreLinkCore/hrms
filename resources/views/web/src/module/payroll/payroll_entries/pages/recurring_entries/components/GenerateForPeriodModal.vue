<template>
  <Modal
    :show="show"
    dialogClass="max-w-xl"
    @update:show="$emit('update:show', $event)"
  >
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-950 text-white flex items-center justify-between border-b border-slate-700">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400">
            <i class="mdi mdi-flash-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold">Generate Recurring Payroll Entries</h3>
            <p class="text-xs text-slate-300">
              Materialize active templates into line items for the target pay period.
            </p>
          </div>
        </div>

        <button
          type="button"
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto space-y-5 max-h-[calc(85vh-130px)]">
        <!-- Select Target Pay Period -->
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Target Pay Period <span class="text-rose-500">*</span>
          </label>
          <CSelect
            :modelValue="selectedPeriodId"
            @update:modelValue="$emit('update:selectedPeriodId', Number($event))"
            :options="periodOptions"
            placeholder="Select Pay Period"
          />
        </div>

        <!-- Closed Period Alert -->
        <div
          v-if="selectedPeriodObj && selectedPeriodObj.pay_process_status === 1"
          class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-300 text-xs flex items-start gap-3"
        >
          <i class="mdi mdi-alert-circle text-xl text-rose-500 shrink-0"></i>
          <div>
            <span class="font-bold block">Pay Period Closed</span>
            <span>The selected pay period has been processed/closed. Materializing new recurring entries for closed periods is blocked.</span>
          </div>
        </div>

        <!-- Eligible Templates Preview Card -->
        <div
          v-else-if="selectedPeriodObj"
          class="p-4 bg-cyan-50/60 dark:bg-cyan-950/30 border border-cyan-200 dark:border-cyan-800 rounded-xl space-y-2"
        >
          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-600 dark:text-slate-300 font-medium">Target Cutoff Type:</span>
            <span class="font-bold text-cyan-700 dark:text-cyan-400 capitalize font-mono">
              {{ selectedPeriodObj.period_type.replace('_', ' ') }}
            </span>
          </div>

          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-600 dark:text-slate-300 font-medium">Active Templates Available:</span>
            <span class="font-bold text-slate-900 dark:text-white font-mono text-sm">
              {{ activeTemplatesCount }} templates
            </span>
          </div>

          <p class="text-[11px] text-slate-500 dark:text-slate-400 pt-1 border-t border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-information-outline text-cyan-600"></i>
            Materialization is <strong>idempotent</strong>: templates already generated for this period will be skipped automatically without creating duplicate entries.
          </p>
        </div>

        <!-- Result Banner (After Execution) -->
        <div
          v-if="generateResult"
          class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-xl text-xs space-y-2 animate-fade-in"
        >
          <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300 font-bold">
            <i class="mdi mdi-check-circle text-lg text-emerald-600"></i>
            <span>Recurring Entries Materialized Successfully!</span>
          </div>

          <div class="grid grid-cols-2 gap-2 text-slate-700 dark:text-slate-300 pt-1">
            <div class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-emerald-200/60 dark:border-emerald-800/60">
              <span class="text-slate-400 text-[10px] uppercase font-bold block">Generated Entries</span>
              <span class="text-base font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                +{{ generateResult.generated_count }} rows
              </span>
            </div>

            <div class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-emerald-200/60 dark:border-emerald-800/60">
              <span class="text-slate-400 text-[10px] uppercase font-bold block">Skipped (Already Exist)</span>
              <span class="text-base font-bold text-slate-600 dark:text-slate-400 font-mono">
                {{ generateResult.skipped_count }} rows
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
        >
          Close
        </button>

        <button
          type="button"
          :disabled="isGenerating || !selectedPeriodId || (selectedPeriodObj && selectedPeriodObj.pay_process_status === 1)"
          @click="$emit('generate')"
          class="px-5 py-2 text-xs font-bold bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-cyan-600/20 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <i v-if="isGenerating" class="mdi mdi-loading mdi-spin"></i>
          <i v-else class="mdi mdi-flash"></i>
          Generate Entries Now
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { PayPeriodOption, GenerateResult } from '../types/types.recurring_entries';

const props = defineProps<{
  show: boolean;
  isGenerating: boolean;
  selectedPeriodId: number | null;
  periods: PayPeriodOption[];
  activeTemplatesCount: number;
  generateResult: GenerateResult | null;
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'update:selectedPeriodId', val: number): void;
  (e: 'generate'): void;
}>();

const periodOptions = computed(() =>
  props.periods.map((p) => ({
    value: p.id,
    label: `${p.period_name}${p.pay_process_status === 1 ? ' (Closed)' : ''}`,
  }))
);

const selectedPeriodObj = computed(() =>
  props.periods.find((p) => p.id === props.selectedPeriodId)
);
</script>
