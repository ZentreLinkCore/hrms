<template>
  <Modal
    :show="isOpen"
    dialogClass="max-w-xl"
    @update:show="$emit('close')"
  >
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-file-excel-outline text-emerald-600 text-lg"></i>
          Import Official SSS Contribution Schedule
        </h3>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Info Header -->
      <div class="rounded-xl border border-blue-200 dark:border-blue-900/60 bg-blue-50/60 dark:bg-blue-950/30 p-3.5 flex items-start gap-3">
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white shadow-xs">
          <i class="mdi mdi-file-excel-outline text-lg"></i>
        </div>
        <div class="text-xs">
          <h4 class="font-bold text-blue-900 dark:text-blue-200">Bulk Schedule Import (RA 11199 Schedule)</h4>
          <p class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed">
            Upload the official SSS circular CSV or Excel file containing salary minimum/maximum bounds, MSC, Regular EE/ER, EC, and WISP splits.
          </p>
        </div>
      </div>

      <!-- Settings & Effective Year -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
            Target Effective Year <span class="text-rose-500">*</span>
          </label>
          <select
            v-model="targetYear"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-xs font-bold text-slate-900 dark:text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
          >
            <option :value="2026">2026 Schedule (RA 11199)</option>
            <option :value="2025">2025 Schedule</option>
            <option :value="2024">2024 Schedule</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
            Import Mode
          </label>
          <label class="inline-flex items-center gap-2 mt-2 cursor-pointer">
            <input
              type="checkbox"
              v-model="overwriteExisting"
              class="rounded text-cyan-600 focus:ring-cyan-500"
            />
            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">
              Overwrite existing {{ targetYear }} schedule
            </span>
          </label>
        </div>
      </div>

      <!-- Drag & Drop Zone -->
      <div
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop"
        :class="[
          'relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed p-8 text-center transition-all duration-200 cursor-pointer',
          isDragging
            ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30'
            : selectedFile
            ? 'border-emerald-500 bg-emerald-50/30 dark:bg-emerald-950/20'
            : 'border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 hover:border-cyan-500/60'
        ]"
      >
        <input
          type="file"
          ref="fileInput"
          accept=".csv, .xlsx, .xls"
          class="hidden"
          @change="handleFileSelect"
        />

        <template v-if="!selectedFile">
          <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-100 dark:bg-cyan-950/80 text-cyan-600 dark:text-cyan-400">
            <i class="mdi mdi-cloud-upload-outline text-3xl"></i>
          </div>
          <h4 class="mt-3 text-xs font-bold text-slate-900 dark:text-white">
            Drag & drop SSS Circular schedule file here
          </h4>
          <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">
            Supports CSV, XLS, or XLSX up to 5MB
          </p>
          <button
            type="button"
            @click="$refs.fileInput.click()"
            class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 px-3.5 py-1.5 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-folder-open-outline"></i>
            Browse File
          </button>
        </template>

        <template v-else>
          <div class="flex items-center justify-between w-full max-w-md rounded-xl bg-white dark:bg-slate-800 border border-emerald-300 dark:border-emerald-700 p-3 shadow-xs">
            <div class="flex items-center gap-3 text-left">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 dark:bg-emerald-950 text-emerald-600">
                <i class="mdi mdi-file-check-outline text-xl"></i>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-56">
                  {{ selectedFile.name }}
                </p>
                <p class="text-[10px] font-semibold text-slate-400">
                  {{ (selectedFile.size / 1024).toFixed(1) }} KB • Ready for processing
                </p>
              </div>
            </div>
            <button
              type="button"
              @click="selectedFile = null"
              class="text-slate-400 hover:text-rose-500 cursor-pointer p-1"
            >
              <i class="mdi mdi-close-circle text-lg"></i>
            </button>
          </div>
        </template>
      </div>

      <!-- Download Sample Template Link -->
      <div class="flex items-center justify-between text-xs pt-1">
        <span class="text-slate-500 dark:text-slate-400 font-medium">Need the standard layout template?</span>
        <button
          type="button"
          @click="downloadTemplate"
          class="inline-flex items-center gap-1 font-bold text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer"
        >
          <i class="mdi mdi-download"></i>
          Download Sample CSV Template
        </button>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-700/60">
        <button
          type="button"
          @click="$emit('close')"
          class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="!selectedFile || isProcessing"
          @click="processImport"
          class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-5 py-2 text-xs font-bold text-white hover:bg-cyan-500 disabled:opacity-50 transition-colors shadow-sm cursor-pointer"
        >
          <i v-if="!isProcessing" class="mdi mdi-import"></i>
          <i v-else class="mdi mdi-loading mdi-spin"></i>
          {{ isProcessing ? 'Importing Schedule...' : 'Import Schedule' }}
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
  isOpen: { type: Boolean, required: true }
});

const emit = defineEmits(['close', 'importSuccess']);

const targetYear = ref(2026);
const overwriteExisting = ref(true);
const selectedFile = ref(null);
const isDragging = ref(false);
const isProcessing = ref(false);

function handleFileSelect(e) {
  const files = e.target.files;
  if (files && files.length > 0) {
    selectedFile.value = files[0];
  }
}

function handleDrop(e) {
  isDragging.value = false;
  const files = e.dataTransfer.files;
  if (files && files.length > 0) {
    selectedFile.value = files[0];
  }
}

function downloadTemplate() {
  const templateCsv = `effective_year,salary_min,salary_max,msc,ee_regular,er_regular,ec_share,wisp_ee,wisp_er
2026,0.00,4249.99,4000.00,180.00,380.00,10.00,0.00,0.00
2026,4250.00,4749.99,4500.00,202.50,427.50,10.00,0.00,0.00
2026,24750.00,25249.99,25000.00,900.00,1900.00,30.00,225.00,475.00
2026,34750.00,,35000.00,900.00,1900.00,30.00,675.00,1425.00`;

  const encodedUri = encodeURI('data:text/csv;charset=utf-8,' + templateCsv);
  const link = document.createElement('a');
  link.setAttribute('href', encodedUri);
  link.setAttribute('download', 'SSS_Contribution_Table_Template.csv');
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

function processImport() {
  if (!selectedFile.value) return;
  isProcessing.value = true;
  setTimeout(() => {
    isProcessing.value = false;
    emit('importSuccess', {
      year: targetYear.value,
      count: 32,
      fileName: selectedFile.value.name
    });
    emit('close');
    selectedFile.value = null;
  }, 1000);
}
</script>
