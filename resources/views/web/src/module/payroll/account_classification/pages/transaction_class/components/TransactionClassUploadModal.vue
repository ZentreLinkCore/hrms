<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="$emit('update:show', $event)">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-upload text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
              Import Transaction Classes
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Upload an Excel (.xlsx, .xls) or CSV file to bulk import transaction classes
            </p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- File Picker Dropzone -->
      <div class="space-y-4">
        <div
          @dragover.prevent="isDragging = true"
          @dragleave.prevent="isDragging = false"
          @drop.prevent="handleDrop"
          class="relative border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer"
          :class="isDragging
            ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30'
            : selectedFile
              ? 'border-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/20'
              : 'border-slate-300 dark:border-slate-600 hover:border-slate-400 dark:hover:border-slate-500 bg-slate-50/50 dark:bg-slate-800/50'"
          @click="triggerFileInput"
        >
          <input
            ref="fileInput"
            type="file"
            accept=".xlsx,.xls,.csv"
            class="hidden"
            @change="handleFileChange"
          />

          <div v-if="!selectedFile" class="space-y-2">
            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 mx-auto flex items-center justify-center">
              <i class="mdi mdi-file-excel-outline text-2xl"></i>
            </div>
            <div class="text-xs font-semibold text-slate-700 dark:text-slate-200">
              Click to select or drag and drop file here
            </div>
            <div class="text-[11px] text-slate-400 dark:text-slate-500">
              Supports .xlsx, .xls, .csv files
            </div>
          </div>

          <div v-else class="flex items-center justify-between gap-3 text-left">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <i class="mdi mdi-file-check-outline text-xl"></i>
              </div>
              <div>
                <div class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate max-w-xs">
                  {{ selectedFile.name }}
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">
                  {{ formatFileSize(selectedFile.size) }}
                </div>
              </div>
            </div>
            <button
              type="button"
              @click.stop="selectedFile = null"
              class="text-xs text-rose-600 hover:text-rose-700 dark:text-rose-400 font-medium px-2 py-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/30"
            >
              Remove
            </button>
          </div>
        </div>

        <!-- Duplicates / Conflict Report -->
        <div v-if="duplicates && duplicates.length > 0" class="mt-4 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60">
          <div class="flex items-center gap-2 text-rose-700 dark:text-rose-300 font-semibold text-xs mb-2">
            <i class="mdi mdi-alert-circle text-base"></i>
            <span>Import Conflicts / Duplicate Records Detected</span>
          </div>
          <div class="max-h-36 overflow-y-auto text-xs text-rose-600 dark:text-rose-400 divide-y divide-rose-200 dark:divide-rose-800/40">
            <div v-for="(dup, idx) in duplicates" :key="idx" class="py-1 flex items-center justify-between">
              <span>{{ dup.code || dup.desc || dup }}</span>
              <span class="text-[10px] font-mono opacity-80">Row {{ dup.row || idx + 1 }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Actions -->
      <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80 mt-6">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="!selectedFile || isUploading"
          @click="handleUpload"
          class="px-5 py-2.5 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
        >
          <i v-if="isUploading" class="mdi mdi-spin mdi-loading text-base"></i>
          <span>{{ isUploading ? 'Uploading...' : 'Upload File' }}</span>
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
  duplicates?: any[];
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'upload', file: File): void;
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref(false);

function triggerFileInput() {
  fileInput.value?.click();
}

function handleFileChange(event: Event) {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    selectedFile.value = target.files[0];
  }
}

function handleDrop(event: DragEvent) {
  isDragging.value = false;
  if (event.dataTransfer?.files && event.dataTransfer.files[0]) {
    selectedFile.value = event.dataTransfer.files[0];
  }
}

function handleUpload() {
  if (selectedFile.value) {
    emit('upload', selectedFile.value);
  }
}

function formatFileSize(bytes: number): string {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>
