<template>
  <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('close')">
    <div class="p-6 space-y-5 text-left">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-download text-cyan-600 text-lg"></i>
          <span>Export Overtime Details Prooflist</span>
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Period Notice -->
      <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/60 dark:border-slate-700 text-xs">
        <span class="font-semibold text-slate-500 dark:text-slate-400 block">Selected Pay Period:</span>
        <span class="font-bold text-slate-800 dark:text-slate-200 block mt-0.5">{{ periodLabel }}</span>
      </div>

      <!-- Format Selection -->
      <div class="space-y-3">
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">Choose Export Format:</label>

        <div class="grid grid-cols-2 gap-3">
          <!-- Excel Option -->
          <button
            type="button"
            class="p-4 rounded-xl border-2 text-left transition-all cursor-pointer flex flex-col items-center justify-center gap-2 text-center"
            :class="selectedFormat === 'excel'
              ? 'border-cyan-500 bg-cyan-500/5 text-cyan-700 dark:text-cyan-400 font-bold'
              : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'"
            @click="selectedFormat = 'excel'"
          >
            <i class="mdi mdi-file-excel-outline text-3xl text-emerald-600"></i>
            <span class="text-xs">Excel (.xlsx)</span>
          </button>

          <!-- PDF Option -->
          <button
            type="button"
            class="p-4 rounded-xl border-2 text-left transition-all cursor-pointer flex flex-col items-center justify-center gap-2 text-center"
            :class="selectedFormat === 'pdf'
              ? 'border-cyan-500 bg-cyan-500/5 text-cyan-700 dark:text-cyan-400 font-bold'
              : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800'"
            @click="selectedFormat = 'pdf'"
          >
            <i class="mdi mdi-file-pdf-box text-3xl text-rose-600"></i>
            <span class="text-xs">PDF Document</span>
          </button>
        </div>
      </div>

      <!-- Actions -->
      <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2">
        <button
          type="button"
          class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Cancel
        </button>
        <button
          type="button"
          class="px-5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-colors shadow-sm cursor-pointer"
          @click="confirmExport"
        >
          Download Export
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
  periodLabel: string;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'export', format: 'excel' | 'pdf'): void;
}>();

const selectedFormat = ref<'excel' | 'pdf'>('excel');

function confirmExport() {
  emit('export', selectedFormat.value);
  emit('close');
}
</script>
