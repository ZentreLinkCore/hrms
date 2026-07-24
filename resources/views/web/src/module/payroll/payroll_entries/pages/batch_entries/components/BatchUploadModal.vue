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
            <i class="mdi mdi-file-excel-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold">Import Batch Payroll Entries</h3>
            <p class="text-xs text-slate-300">
              Upload a structured Excel or CSV file to bulk-import one-off payroll line items.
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
        <!-- Target Pay Period & Sample Download Bar -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50 dark:bg-slate-800/60 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
          <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Target Pay Period <span class="text-rose-500">*</span>
            </label>
            <CSelect
              :modelValue="idpayperiod"
              @update:modelValue="$emit('update:idpayperiod', Number($event))"
              :options="payPeriods.map(p => ({ value: p.id, label: p.period_name + (p.pay_process_status === 1 ? ' (Closed & Locked)' : '') }))"
              placeholder="Select Pay Period"
            />
          </div>

          <div class="flex items-end">
            <button
              type="button"
              @click="$emit('downloadTemplate')"
              class="w-full px-3 py-2.5 text-xs font-semibold text-cyan-700 dark:text-cyan-400 bg-cyan-50 dark:bg-cyan-950/40 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 border border-cyan-200 dark:border-cyan-800 rounded-lg transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
            >
              <i class="mdi mdi-download"></i>
              Download Sample Template
            </button>
          </div>
        </div>

        <!-- Closed Period Alert -->
        <div v-if="isClosedPeriod" class="p-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-300 text-xs flex items-center gap-2">
          <i class="mdi mdi-alert-circle text-lg text-rose-500"></i>
          <span>The selected pay period is closed. Uploading or committing new batch entries is blocked.</span>
        </div>

        <!-- File Upload Drag Zone (When no preview result yet) -->
        <div
          v-if="!previewResult"
          class="border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-cyan-500 dark:hover:border-cyan-500 rounded-2xl p-8 text-center bg-slate-50/50 dark:bg-slate-800/30 transition-all cursor-pointer group"
          @click="triggerFileInput"
          @dragover.prevent
          @drop.prevent="onDrop"
        >
          <input
            ref="fileInputRef"
            type="file"
            accept=".xlsx,.xls,.csv"
            class="hidden"
            @change="onFilePicked"
          />

          <div class="w-16 h-16 rounded-full bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-3xl mx-auto mb-3 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-cloud-upload-outline"></i>
          </div>

          <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">
            {{ selectedFile ? selectedFile.name : 'Click to select or drag Excel/CSV file here' }}
          </h4>
          <p class="text-xs text-slate-400 mt-1">
            Accepts .xlsx, .xls, or .csv structured files up to 10MB.
          </p>

          <div v-if="selectedFile" class="mt-4 inline-flex items-center gap-2 px-3 py-1 bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800 rounded-full text-xs text-cyan-700 dark:text-cyan-300 font-medium">
            <i class="mdi mdi-file-document-outline"></i>
            {{ (selectedFile.size / 1024).toFixed(1) }} KB
          </div>
        </div>

        <!-- Upload & Parse Trigger Button (Before Preview) -->
        <div v-if="!previewResult && selectedFile" class="flex justify-end">
          <button
            type="button"
            :disabled="isUploading || isClosedPeriod"
            @click="$emit('uploadAndPreview')"
            class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 shadow-md shadow-cyan-600/20 cursor-pointer"
          >
            <i v-if="isUploading" class="mdi mdi-loading mdi-spin"></i>
            <i v-else class="mdi mdi-file-find-outline"></i>
            Parse & Validate File
          </button>
        </div>

        <!-- Preview Section (When parsed) -->
        <div v-if="previewResult" class="space-y-4">
          <!-- Summary Banner -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 text-xs">
              <span class="text-slate-400 font-medium">Total Rows Parsed</span>
              <div class="text-lg font-bold text-slate-900 dark:text-white mt-0.5">
                {{ previewResult.total_rows }} rows
              </div>
            </div>

            <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 rounded-xl border border-emerald-200 dark:border-emerald-800 text-xs">
              <span class="text-emerald-700 dark:text-emerald-400 font-semibold">Valid Rows Ready to Commit</span>
              <div class="text-lg font-bold text-emerald-800 dark:text-emerald-300 mt-0.5 font-mono">
                {{ previewResult.valid_rows_count }} rows ({{ formatCurrency(previewResult.total_valid_amount) }})
              </div>
            </div>

            <div class="p-3 bg-rose-50 dark:bg-rose-950/40 rounded-xl border border-rose-200 dark:border-rose-800 text-xs">
              <span class="text-rose-700 dark:text-rose-400 font-semibold">Rejected Rows</span>
              <div class="text-lg font-bold text-rose-800 dark:text-rose-300 mt-0.5">
                {{ previewResult.invalid_rows_count }} rows with errors
              </div>
            </div>
          </div>

          <!-- Preview Table Component -->
          <BatchPreviewTable
            :rows="filteredPreviewRows"
            :filter="previewFilter"
            :totalRows="previewResult.total_rows"
            :validRowsCount="previewResult.valid_rows_count"
            :invalidRowsCount="previewResult.invalid_rows_count"
            @update:filter="$emit('update:previewFilter', $event)"
          />
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
        >
          Cancel
        </button>

        <div v-if="previewResult" class="flex items-center gap-2">
          <button
            type="button"
            @click="triggerFileInput"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
          >
            Re-upload Different File
          </button>

          <button
            type="button"
            :disabled="isCommitting || previewResult.valid_rows_count === 0 || isClosedPeriod"
            @click="$emit('commit')"
            class="px-5 py-2 text-xs font-bold bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-emerald-600/20 cursor-pointer"
          >
            <i v-if="isCommitting" class="mdi mdi-loading mdi-spin"></i>
            <i v-else class="mdi mdi-check-all"></i>
            Commit {{ previewResult.valid_rows_count }} Valid Rows
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import BatchPreviewTable from './BatchPreviewTable.vue';
import type { PayPeriodOption, BatchUploadResponse, BatchPreviewRow } from '../types/types.batch_entries';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  show: boolean;
  isUploading: boolean;
  isCommitting: boolean;
  payPeriods: PayPeriodOption[];
  idpayperiod?: number;
  selectedFile: File | null;
  previewResult: BatchUploadResponse | null;
  previewFilter: 'all' | 'valid' | 'invalid';
  filteredPreviewRows: BatchPreviewRow[];
  isClosedPeriod: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'update:idpayperiod', val: number): void;
  (e: 'update:previewFilter', val: 'all' | 'valid' | 'invalid'): void;
  (e: 'fileSelected', file: File): void;
  (e: 'uploadAndPreview'): void;
  (e: 'commit'): void;
  (e: 'downloadTemplate'): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);

function triggerFileInput() {
  fileInputRef.value?.click();
}

function onFilePicked(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    emit('fileSelected', target.files[0]);
  }
}

function onDrop(e: DragEvent) {
  if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
    emit('fileSelected', e.dataTransfer.files[0]);
  }
}
</script>
