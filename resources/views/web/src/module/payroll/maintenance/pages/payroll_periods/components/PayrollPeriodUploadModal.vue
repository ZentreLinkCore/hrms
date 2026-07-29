<template>
  <Modal :show="show" dialogClass="max-w-md" @update:show="$emit('update:show', $event)">
    <div class="p-6 space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-700/80 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-200 dark:border-cyan-800/60">
            <i class="mdi mdi-file-excel-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Import Payroll Periods</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Batch upload period schedules via Excel template</p>
          </div>
        </div>
        <button
          type="button"
          @click="closeModal"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Upload Zone -->
      <div class="space-y-4">
        <div
          @dragover.prevent="isDragging = true"
          @dragleave.prevent="isDragging = false"
          @drop.prevent="handleDrop"
          :class="[
            'border-2 border-dashed rounded-xl p-6 text-center transition-all cursor-pointer flex flex-col items-center justify-center gap-2',
            isDragging
              ? 'border-cyan-500 bg-cyan-50/50 dark:bg-cyan-950/30'
              : selectedFile
              ? 'border-emerald-500 bg-emerald-50/30 dark:bg-emerald-950/20'
              : 'border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-800/50'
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

          <div
            class="w-12 h-12 rounded-full flex items-center justify-center text-xl transition-all"
            :class="selectedFile ? 'bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400' : 'bg-cyan-100 dark:bg-cyan-950 text-cyan-600 dark:text-cyan-400'"
          >
            <i :class="['mdi', selectedFile ? 'mdi-file-check-outline' : 'mdi-cloud-upload-outline']"></i>
          </div>

          <div v-if="selectedFile" class="space-y-0.5">
            <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-xs">
              {{ selectedFile.name }}
            </p>
            <p class="text-[10px] text-slate-400">
              {{ (selectedFile.size / 1024).toFixed(1) }} KB — Click or drag to change
            </p>
          </div>
          <div v-else class="space-y-0.5">
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
              Click to select or drag & drop file here
            </p>
            <p class="text-[10px] text-slate-400">Supports .xlsx, .xls, or .csv formats</p>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
        <button
          type="button"
          @click="closeModal"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="!selectedFile || isUploading"
          @click="handleUpload"
          class="px-5 py-2 text-xs font-semibold text-white bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 disabled:opacity-50 rounded-xl shadow-md transition-colors flex items-center gap-2 cursor-pointer"
        >
          <i v-if="isUploading" class="mdi mdi-spin mdi-loading text-base"></i>
          <span>{{ isUploading ? 'Uploading...' : 'Start Import' }}</span>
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
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'upload', file: File): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragging = ref<boolean>(false);

watch(
  () => props.show,
  (newVal) => {
    if (!newVal) {
      selectedFile.value = null;
      isDragging.value = false;
    }
  }
);

function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileSelect(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files && target.files.length > 0) {
    selectedFile.value = target.files[0];
  }
}

function handleDrop(e: DragEvent) {
  isDragging.value = false;
  if (e.dataTransfer?.files && e.dataTransfer.files.length > 0) {
    selectedFile.value = e.dataTransfer.files[0];
  }
}

function closeModal() {
  emit('update:show', false);
}

function handleUpload() {
  if (selectedFile.value) {
    emit('upload', selectedFile.value);
  }
}
</script>
