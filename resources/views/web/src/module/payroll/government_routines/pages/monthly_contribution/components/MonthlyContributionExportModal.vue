<template>
  <Modal
    :show="isOpen"
    dialogClass="max-w-lg"
    @update:show="$emit('close')"
  >
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-file-export-outline text-cyan-600 dark:text-cyan-400 text-lg"></i>
          Export SSS Remittance & R-3 Media File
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
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Statutory Agency</span>
            <span class="font-bold text-slate-900 dark:text-white uppercase">SSS (RA 11199) Remittance</span>
          </div>
          <div class="text-right">
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Schedule Period</span>
            <span class="font-bold text-cyan-600 dark:text-cyan-400">July {{ selectedYear }} (Monthly)</span>
          </div>
        </div>

        <!-- Format Options Grid -->
        <div class="space-y-2">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            Select Export Output Format <span class="text-rose-500">*</span>
          </label>

          <div class="space-y-2">
            <!-- Format 1: Official SSS R-3 Text File -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer select-none',
                selectedFormat === 'agency_text'
                  ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  type="radio"
                  name="exportFormat"
                  value="agency_text"
                  v-model="selectedFormat"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="block text-xs font-bold flex items-center gap-1.5 text-cyan-700 dark:text-cyan-300">
                    <i class="mdi mdi-certificate text-cyan-600 text-base"></i>
                    Official SSS R-3 / WISP Media File (.txt/.csv)
                  </span>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">
                    Formatted for SSS Electronic Collection System upload
                  </span>
                </div>
              </div>
            </label>

            <!-- Format 2: Excel -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer select-none',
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
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">Detailed internal audit & reconciliation workbook</span>
                </div>
              </div>
            </label>

            <!-- Format 3: CSV -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer select-none',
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
                    Standard SSS CSV File (.csv)
                  </span>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400">Comma-separated tabular dataset</span>
                </div>
              </div>
            </label>
          </div>
        </div>

        <!-- Warning Callout -->
        <div class="rounded-xl border border-amber-200 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-950/30 p-3 text-xs text-amber-800 dark:text-amber-200 flex items-start gap-2">
          <i class="mdi mdi-alert-circle-outline text-amber-500 text-base flex-shrink-0 mt-0.5"></i>
          <span>Ensure all employee SSS numbers are valid before generating the R-3 electronic upload file.</span>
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
          class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
        >
          <i class="mdi mdi-download"></i>
          Download File
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

defineProps({
  isOpen: { type: Boolean, required: true },
  selectedYear: { type: Number, default: 2026 }
});

const emit = defineEmits(['close', 'export']);

const selectedFormat = ref('agency_text');

function submitExport() {
  emit('export', selectedFormat.value);
}
</script>
