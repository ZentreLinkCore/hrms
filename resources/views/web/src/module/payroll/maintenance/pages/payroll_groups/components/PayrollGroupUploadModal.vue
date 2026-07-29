<template>
  <Modal :show="show" dialogClass="max-w-lg" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-5">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 flex items-center justify-center text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-upload text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              Import Pay Groups
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Bulk upload pay groups via Excel or CSV file
            </p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 flex items-center justify-center transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- File Dropzone -->
      <div
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop"
        :class="[
          'border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-3',
          isDragging
            ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/20'
            : selectedFile
            ? 'border-emerald-300 dark:border-emerald-800 bg-emerald-50/30 dark:bg-emerald-950/10'
            : 'border-slate-300 dark:border-slate-700 hover:border-cyan-400 bg-slate-50/50 dark:bg-slate-900/50'
        ]"
        @click="triggerFileInput"
      >
        <input
          ref="fileInputRef"
          type="file"
          accept=".xlsx, .xls, .csv"
          class="hidden"
          @change="handleFileSelect"
        />

        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 shadow-sm border border-slate-200/60 dark:border-slate-700 flex items-center justify-center text-cyan-600 dark:text-cyan-400">
          <i :class="['mdi text-2xl', selectedFile ? 'mdi-file-excel-box text-emerald-600 dark:text-emerald-400' : 'mdi-cloud-upload-outline']"></i>
        </div>

        <div v-if="selectedFile">
          <p class="text-xs font-bold text-slate-900 dark:text-white">{{ selectedFile.name }}</p>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
            {{ (selectedFile.size / 1024).toFixed(1) }} KB
          </p>
        </div>

        <div v-else>
          <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
            Click to upload or drag & drop file
          </p>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Supports XLSX, XLS, and CSV files (max 10MB)
          </p>
        </div>
      </div>

      <!-- File validation error message -->
      <div
        v-if="validationError"
        class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center gap-2"
      >
        <i class="mdi mdi-alert-circle text-base text-rose-600 dark:text-rose-400"></i>
        <span>{{ validationError }}</span>
      </div>

      <!-- Instructions & Template -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/60 dark:border-slate-800 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Template Format</span>
          <button
            type="button"
            @click="downloadTemplate"
            class="text-xs font-semibold text-cyan-600 dark:text-cyan-400 hover:underline flex items-center gap-1 cursor-pointer"
          >
            <i class="mdi mdi-download"></i>
            <span>Download Sample Template</span>
          </button>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
          Required Headers: <code class="font-mono bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded text-cyan-700 dark:text-cyan-300 border border-slate-200 dark:border-slate-700">CODE</code>, <code class="font-mono bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded text-cyan-700 dark:text-cyan-300 border border-slate-200 dark:border-slate-700">PAY GROUP</code>, <code class="font-mono bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded text-cyan-700 dark:text-cyan-300 border border-slate-200 dark:border-slate-700">PROCESSING TYPE</code>
        </p>
      </div>

      <!-- Footer Actions -->
      <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>

        <button
          type="button"
          :disabled="!selectedFile || isUploading"
          @click="handleUpload"
          class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2 cursor-pointer"
        >
          <i v-if="isUploading" class="mdi mdi-spin mdi-loading text-base"></i>
          <span>{{ isUploading ? 'Uploading...' : 'Start Import' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';
import * as XLSX from 'xlsx';

defineProps<{
  show: boolean;
  isUploading: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'upload', file: File): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref(false);
const validationError = ref('');

function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileSelect(event: Event) {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files.length > 0) {
    validateAndAssignFile(target.files[0]);
  }
}

function handleDrop(event: DragEvent) {
  isDragging.value = false;
  if (event.dataTransfer?.files && event.dataTransfer.files.length > 0) {
    validateAndAssignFile(event.dataTransfer.files[0]);
  }
}

function validateAndAssignFile(file: File) {
  validationError.value = '';
  const ext = file.name.split('.').pop()?.toLowerCase();
  if (!['xlsx', 'xls', 'csv'].includes(ext || '')) {
    validationError.value = 'Invalid file type. Only XLSX, XLS, and CSV files are allowed.';
    selectedFile.value = null;
    return;
  }
  if (file.size > 10 * 1024 * 1024) {
    validationError.value = 'File size exceeds 10MB limit.';
    selectedFile.value = null;
    return;
  }
  selectedFile.value = file;
}

function downloadTemplate() {
  const sampleData = [
    {
      CODE: 'MONTHLY',
      'PAY GROUP': 'Monthlies',
      'PROCESSING TYPE': 'Semi-Monthly',
    },
    {
      CODE: 'DAILY',
      'PAY GROUP': 'Daily Paid Staff',
      'PROCESSING TYPE': 'Semi-Monthly',
    },
  ];

  const worksheet = XLSX.utils.json_to_sheet(sampleData);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Template');
  XLSX.writeFile(workbook, 'PayGroup_Template.xlsx');
}

function handleUpload() {
  if (selectedFile.value) {
    emit('upload', selectedFile.value);
  }
}
</script>
