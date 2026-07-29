<template>
  <Modal :show="show" dialogClass="max-w-md" @update:show="$emit('update:show', $event)">
    <div class="p-6">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200/60 dark:border-cyan-800/60">
            <i class="mdi mdi-file-upload-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Import Transaction Types</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Upload Excel or CSV file to batch import</p>
          </div>
        </div>
        <button
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Duplicate Warnings -->
      <div v-if="duplicates && duplicates.length > 0" class="mb-4 p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-xs text-amber-800 dark:text-amber-300 space-y-1.5">
        <div class="font-semibold flex items-center gap-1.5">
          <i class="mdi mdi-alert-outline text-sm"></i>
          Duplicate Records Detected:
        </div>
        <ul class="list-disc list-inside space-y-0.5 max-h-32 overflow-y-auto text-[11px]">
          <li v-for="(dup, idx) in duplicates" :key="idx">
            {{ typeof dup === 'string' ? dup : (dup.code || dup.desc || JSON.stringify(dup)) }}
          </li>
        </ul>
      </div>

      <!-- Upload Zone -->
      <div
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop"
        :class="[
          'border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer',
          isDragging
            ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30'
            : 'border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/40 hover:border-cyan-400 dark:hover:border-cyan-600'
        ]"
        @click="triggerFileInput"
      >
        <input
          ref="fileInput"
          type="file"
          accept=".xlsx, .xls, .csv"
          class="hidden"
          @change="handleFileSelect"
        />
        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
          <i class="mdi mdi-cloud-upload text-2xl"></i>
        </div>
        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1">
          {{ selectedFile ? selectedFile.name : 'Click to upload or drag & drop' }}
        </p>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Supports .XLSX, .XLS, or .CSV (Max 10MB)
        </p>
      </div>

      <!-- Actions -->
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
          @click="submitUpload"
          class="px-5 py-2.5 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
        >
          <i v-if="isUploading" class="mdi mdi-spin mdi-loading text-base"></i>
          <span>{{ isUploading ? 'Uploading...' : 'Import File' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps<{
  show: boolean;
  isUploading: boolean;
  duplicates: any[];
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'upload', file: File): void;
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref(false);

watch(
  () => props.show,
  (val) => {
    if (!val) {
      selectedFile.value = null;
      isDragging.value = false;
    }
  }
);

function triggerFileInput() {
  fileInput.value?.click();
}

function handleFileSelect(e: Event) {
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
