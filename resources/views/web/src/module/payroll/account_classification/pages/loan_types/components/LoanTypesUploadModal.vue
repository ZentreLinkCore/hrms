<template>
  <Modal :show="show" dialogClass="max-w-md" @close="$emit('close')">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700 pb-4">
        <div class="flex items-center gap-3">
          <div class="p-2.5 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-upload text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Import Loan Types</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Upload Excel or CSV file containing loan types.</p>
          </div>
        </div>
        <button
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Alert / Server Message -->
      <div v-if="serverMessage" class="mt-4 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800 text-xs flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-base"></i>
        <span>{{ serverMessage }}</span>
      </div>

      <!-- Duplicates List Report -->
      <div v-if="duplicates && duplicates.length > 0" class="mt-4 p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800">
        <h4 class="text-xs font-bold text-amber-800 dark:text-amber-300 mb-2 flex items-center gap-1.5">
          <i class="mdi mdi-alert-outline text-base"></i>
          Duplicate Codes Found ({{ duplicates.length }})
        </h4>
        <ul class="text-xs text-amber-700 dark:text-amber-400 space-y-1 max-h-32 overflow-y-auto pr-1">
          <li v-for="(dup, idx) in duplicates" :key="idx" class="font-mono bg-amber-100/60 dark:bg-amber-900/40 px-2 py-1 rounded">
            {{ dup.code || dup }} - {{ dup.desc || 'Duplicate record' }}
          </li>
        </ul>
      </div>

      <!-- Drag & Drop Upload Zone -->
      <div class="mt-4">
        <div
          @dragover.prevent="isDragging = true"
          @dragleave.prevent="isDragging = false"
          @drop.prevent="handleDrop"
          class="border-2 border-dashed rounded-2xl p-6 text-center transition-colors cursor-pointer"
          :class="[
            isDragging
              ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30'
              : 'border-slate-300 dark:border-slate-600 hover:border-cyan-400 dark:hover:border-cyan-500 bg-slate-50/50 dark:bg-slate-800/50'
          ]"
          @click="triggerFileInput"
        >
          <input
            ref="fileInputRef"
            type="file"
            accept=".xlsx,.xls,.csv"
            class="hidden"
            @change="handleFileChange"
          />

          <div class="flex flex-col items-center justify-center">
            <div class="p-3 rounded-full bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 mb-3">
              <i class="mdi mdi-file-excel-outline text-3xl"></i>
            </div>
            <p v-if="!selectedFile" class="text-sm font-semibold text-slate-800 dark:text-slate-200">
              Click to select or drag & drop file
            </p>
            <p v-else class="text-sm font-bold text-cyan-600 dark:text-cyan-400 flex items-center gap-1.5">
              <i class="mdi mdi-check-circle text-base"></i>
              {{ selectedFile.name }}
            </p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
              Supports .xlsx, .xls, and .csv files
            </p>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-end gap-3 pt-4 mt-6 border-t border-slate-200 dark:border-slate-700">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="!selectedFile || isUploading"
          @click="submitUpload"
          class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-cyan-600 hover:bg-cyan-500 active:bg-cyan-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 rounded-xl shadow-sm transition-colors disabled:opacity-50"
        >
          <i v-if="isUploading" class="mdi mdi-loading mdi-spin text-base"></i>
          <span>Upload File</span>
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
  serverMessage?: string;
  duplicates?: any[];
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'upload', file: File): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref(false);

function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileChange(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files && target.files.length > 0) {
    selectedFile.value = target.files[0];
  }
}

function handleDrop(e: DragEvent) {
  isDragging.value = false;
  if (e.dataTransfer?.files && e.dataTransfer.files.length > 0) {
    const file = e.dataTransfer.files[0];
    if (file.name.match(/\.(xlsx|xls|csv)$/i)) {
      selectedFile.value = file;
    }
  }
}

function submitUpload() {
  if (selectedFile.value) {
    emit('upload', selectedFile.value);
  }
}
</script>
