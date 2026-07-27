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
          class="p-4 bg-cyan-50/60 dark:bg-cyan-950/30 border border-cyan-200 dark:border-cyan-800 rounded-xl space-y-2.5"
        >
          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-600 dark:text-slate-300 font-medium">Detected Cutoff:</span>
            <span
              class="px-2.5 py-1 rounded-full text-[11px] font-bold font-mono border"
              :class="detectedCutoffType === 'second_half' ? 'bg-purple-100 dark:bg-purple-950 text-purple-700 dark:text-purple-300 border-purple-300 dark:border-purple-800' : 'bg-cyan-100 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300 border-cyan-300 dark:border-cyan-800'"
            >
              <i class="mdi mdi-calendar-clock mr-1"></i>
              {{ detectedCutoffLabel }}
            </span>
          </div>

          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-600 dark:text-slate-300 font-medium">Active Templates in System:</span>
            <span class="font-bold text-slate-900 dark:text-white font-mono text-sm">
              {{ activeTemplatesCount }} templates
            </span>
          </div>

          <div class="text-[11px] text-slate-600 dark:text-slate-300 pt-2 border-t border-cyan-200/60 dark:border-cyan-800/60 space-y-1">
            <p v-html="cutoffExplanation"></p>
            <p class="text-slate-400 italic text-[10px] pt-0.5">
              <i class="mdi mdi-shield-check text-emerald-500"></i> Idempotent: templates already generated for this period will be skipped automatically without creating duplicates.
            </p>
          </div>
        </div>

        <!-- Result Banner (After Execution) -->
        <div
          v-if="generateResult"
          class="p-4 rounded-xl text-xs space-y-2 animate-fade-in border"
          :class="generateResult.generated_count > 0 ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800' : 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800'"
        >
          <div
            class="flex items-center gap-2 font-bold"
            :class="generateResult.generated_count > 0 ? 'text-emerald-800 dark:text-emerald-300' : 'text-amber-800 dark:text-amber-300'"
          >
            <i :class="generateResult.generated_count > 0 ? 'mdi mdi-check-circle text-lg text-emerald-600' : 'mdi mdi-information text-lg text-amber-500'"></i>
            <span v-if="generateResult.generated_count > 0">Recurring Entries Materialized Successfully!</span>
            <span v-else-if="generateResult.skipped_count > 0">No Entries Generated (Template Excluded / Skipped)</span>
            <span v-else>No Active Templates Found for Period</span>
          </div>

          <div class="grid grid-cols-2 gap-2 text-slate-700 dark:text-slate-300 pt-1">
            <div class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700">
              <span class="text-slate-400 text-[10px] uppercase font-bold block">Generated Entries</span>
              <span class="text-base font-bold font-mono" :class="generateResult.generated_count > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500'">
                +{{ generateResult.generated_count }} rows
              </span>
            </div>

            <div class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700">
              <span class="text-slate-400 text-[10px] uppercase font-bold block">Skipped / Excluded</span>
              <span class="text-base font-bold text-amber-600 dark:text-amber-400 font-mono">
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
          <i v-else-if="generateResult" class="mdi mdi-refresh"></i>
          <i v-else class="mdi mdi-flash"></i>
          <span>{{ generateResult ? 'Regenerate Entries' : 'Generate Entries Now' }}</span>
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

const detectedCutoffType = computed(() => {
  const p = selectedPeriodObj.value;
  if (!p) return 'first_half';
  if (p.period_type) return p.period_type;
  if (p.period_start) {
    const startDay = new Date(p.period_start).getDate();
    return startDay > 15 ? 'second_half' : 'first_half';
  }
  return 'first_half';
});

const detectedCutoffLabel = computed(() => {
  if (detectedCutoffType.value === 'second_half') return '2nd Half Cutoff (Day 16 - End)';
  return '1st Half Cutoff (Day 1 - 15)';
});

const cutoffExplanation = computed(() => {
  if (detectedCutoffType.value === 'second_half') {
    return 'Generates templates set to <strong>Every Cutoff</strong> & <strong>2nd Half Only</strong>. Templates set to <em>1st Half Only</em> & <em>Monthly</em> will be skipped.';
  }
  return 'Generates templates set to <strong>Every Cutoff</strong>, <strong>1st Half Only</strong>, & <strong>Monthly</strong>. Templates set to <em>2nd Half Only</em> will be skipped.';
});
</script>
