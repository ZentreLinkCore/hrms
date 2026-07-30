<template>
  <Modal :show="isOpen" dialogClass="max-w-lg" @update:show="$emit('close')">
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-file-export-outline text-cyan-600 dark:text-cyan-400 text-lg"></i>
          Export BIR Monthly ITW Tax Report
        </h3>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="space-y-4">
        <!-- Target Agency & Period Banner -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-3.5 flex items-center justify-between text-xs">
          <div>
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Target Agency</span>
            <span class="font-bold text-slate-900 dark:text-white uppercase flex items-center gap-1.5">
              <i class="mdi mdi-shield-check text-cyan-600 text-sm"></i>
              BIR Withholding Tax
            </span>
          </div>
          <div class="text-right">
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Reporting Period</span>
            <span class="font-bold text-cyan-600 dark:text-cyan-400">{{ monthName }} {{ selectedYear }}</span>
          </div>
        </div>

        <!-- Format Options Grid -->
        <div class="space-y-2">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            Select Export Output Format <span class="text-rose-500">*</span>
          </label>

          <div class="space-y-2">
            <!-- Option 1: Excel -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'excel'
                  ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  type="radio"
                  name="exportFormat"
                  value="excel"
                  v-model="selectedFormat"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="block text-xs font-bold flex items-center gap-1.5">
                    <i class="mdi mdi-file-excel text-emerald-600 text-base"></i>
                    Excel Workbook (.xlsx)
                  </span>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">
                    Detailed per-employee ITW breakdown & cutoff reconciliation sheet
                  </span>
                </div>
              </div>
            </label>

            <!-- Option 2: PDF -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'pdf'
                  ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  type="radio"
                  name="exportFormat"
                  value="pdf"
                  v-model="selectedFormat"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="block text-xs font-bold flex items-center gap-1.5">
                    <i class="mdi mdi-file-pdf-box text-rose-600 text-base"></i>
                    BIR Monthly ITW Summary PDF (.pdf)
                  </span>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">
                    Formatted printable summary for monthly tax filing & auditing
                  </span>
                </div>
              </div>
            </label>

            <!-- Option 3: CSV -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'csv'
                  ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  type="radio"
                  name="exportFormat"
                  value="csv"
                  v-model="selectedFormat"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="block text-xs font-bold flex items-center gap-1.5">
                    <i class="mdi mdi-file-delimited text-cyan-600 text-base"></i>
                    Standard CSV Register (.csv)
                  </span>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">
                    Flat tabular file for external tax audit software
                  </span>
                </div>
              </div>
            </label>
          </div>
        </div>

        <!-- Warning Callout -->
        <div class="rounded-xl border border-amber-200 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-950/30 p-3 text-xs text-amber-800 dark:text-amber-200 flex items-start gap-2">
          <i class="mdi mdi-alert-circle-outline text-amber-500 text-base shrink-0 mt-0.5"></i>
          <span>Verify all employee TIN numbers and tax adjustment entries before preparing monthly BIR withholding tax reports.</span>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
        <button
          type="button"
          @click="$emit('close')"
          class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          @click="submitExport"
          :disabled="isExporting"
          class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 disabled:opacity-50 transition-colors shadow-sm cursor-pointer"
        >
          <i :class="['mdi', isExporting ? 'mdi-loading mdi-spin' : 'mdi-download']"></i>
          <span>{{ isExporting ? 'Generating Report...' : 'Download Tax Report' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps<{
  isOpen: boolean;
  isExporting?: boolean;
  selectedYear?: number;
  selectedMonth?: number;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'export', format: 'excel' | 'pdf' | 'csv'): void;
}>();

const selectedFormat = ref<'excel' | 'pdf' | 'csv'>('excel');

const months = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

const monthName = computed(() => {
  return months[(props.selectedMonth || 7) - 1] || 'July';
});

function submitExport() {
  emit('export', selectedFormat.value);
}
</script>
