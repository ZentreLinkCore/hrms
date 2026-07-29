<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-5">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 flex items-center justify-center text-cyan-600 dark:text-cyan-400 border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-file-excel-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Import Chart of Accounts</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Upload an Excel spreadsheet (.xlsx, .xls) to bulk import accounts.</p>
          </div>
        </div>

        <button
          @click="$emit('update:show', false)"
          class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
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
          'p-8 border-2 border-dashed rounded-2xl text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-3',
          isDragging
            ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/20'
            : 'border-slate-300 dark:border-slate-700 hover:border-cyan-400 dark:hover:border-cyan-600 bg-slate-50/50 dark:bg-slate-900/50'
        ]"
        @click="triggerFileSelect"
      >
        <input
          ref="fileInputRef"
          type="file"
          accept=".xlsx, .xls, .csv"
          class="hidden"
          @change="handleFileChange"
        />

        <div class="w-12 h-12 rounded-2xl bg-cyan-100 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-2xl">
          <i class="mdi mdi-cloud-upload-outline"></i>
        </div>

        <div class="space-y-1">
          <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
            <span class="text-cyan-600 dark:text-cyan-400">Click to upload</span> or drag and drop
          </p>
          <p class="text-[11px] text-slate-400">Excel files (.xlsx, .xls) up to 10MB</p>
        </div>

        <div v-if="selectedFile" class="mt-2 px-3 py-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800 text-xs text-cyan-800 dark:text-cyan-200 font-medium flex items-center gap-2">
          <i class="mdi mdi-file-document-outline text-base"></i>
          <span>{{ selectedFile.name }}</span>
        </div>
      </div>

      <!-- Duplicate Warnings (if server returns duplicates) -->
      <div v-if="duplicates.length" class="space-y-2">
        <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 text-xs font-bold">
          <i class="mdi mdi-alert-circle text-base"></i>
          <span>Found {{ duplicates.length }} Duplicate Records:</span>
        </div>
        <div class="max-h-36 overflow-y-auto p-3 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 space-y-1 font-mono">
          <div v-for="(dup, idx) in duplicates" :key="idx">
            • Row {{ dup.row || idx + 1 }}: {{ dup.code || dup.desc || 'Duplicate account entry' }}
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="!selectedFile || isUploading"
          @click="submitUpload"
          class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-all flex items-center gap-2"
        >
          <i v-if="isUploading" class="mdi mdi-spin mdi-loading text-base"></i>
          <span>{{ isUploading ? 'Importing...' : 'Upload Excel' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

defineProps<{
  show: boolean;
  isUploading: boolean;
  duplicates: any[];
}>();

const emit = defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'upload', file: File): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref(false);

function triggerFileSelect() {
  fileInputRef.value?.click();
}

function handleFileChange(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    selectedFile.value = target.files[0];
  }
}

function handleDrop(e: DragEvent) {
  isDragging.value = false;
  if (e.dataTransfer?.files && e.dataTransfer.files[0]) {
    selectedFile.value = e.dataTransfer.files[0];
  }
}

function submitUpload() {
  if (selectedFile.value) {
    emit('upload', selectedFile.value);
  }
}
</script>
