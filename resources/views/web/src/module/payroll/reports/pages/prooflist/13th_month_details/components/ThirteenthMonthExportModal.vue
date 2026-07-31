<template>
  <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('close')">
    <div class="p-6 space-y-5 text-left">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3.5">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center">
            <i class="mdi mdi-download text-xl"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">
              Export 13th Month Prooflist
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              Select export format for {{ yearLabel || 'current processing year' }}
            </p>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Format Selection Grid -->
      <div class="space-y-3">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          File Format
        </label>
        <div class="grid grid-cols-2 gap-3">
          <!-- Excel Format -->
          <button
            type="button"
            class="p-3.5 rounded-2xl border transition-all text-left flex flex-col justify-between gap-3 cursor-pointer"
            :class="selectedFormat === 'excel'
              ? 'bg-emerald-500/10 border-emerald-500 text-emerald-700 dark:text-emerald-300 ring-2 ring-emerald-500/20'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            @click="selectedFormat = 'excel'"
          >
            <div class="flex items-center justify-between w-full">
              <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg">
                <i class="mdi mdi-file-excel-outline"></i>
              </div>
              <i v-if="selectedFormat === 'excel'" class="mdi mdi-check-circle text-emerald-500 text-base"></i>
            </div>
            <div>
              <span class="block font-bold text-xs">Excel Workbook</span>
              <span class="text-[10px] text-slate-400 block mt-0.5">.xlsx with calculation formulas</span>
            </div>
          </button>

          <!-- PDF Format -->
          <button
            type="button"
            class="p-3.5 rounded-2xl border transition-all text-left flex flex-col justify-between gap-3 cursor-pointer"
            :class="selectedFormat === 'pdf'
              ? 'bg-rose-500/10 border-rose-500 text-rose-700 dark:text-rose-300 ring-2 ring-rose-500/20'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
            @click="selectedFormat = 'pdf'"
          >
            <div class="flex items-center justify-between w-full">
              <div class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center text-lg">
                <i class="mdi mdi-file-pdf-box"></i>
              </div>
              <i v-if="selectedFormat === 'pdf'" class="mdi mdi-check-circle text-rose-500 text-base"></i>
            </div>
            <div>
              <span class="block font-bold text-xs">PDF Document</span>
              <span class="text-[10px] text-slate-400 block mt-0.5">Print-ready prooflist report</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2.5">
        <button
          type="button"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Cancel
        </button>
        <button
          type="button"
          class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-colors shadow-sm inline-flex items-center gap-1.5 cursor-pointer"
          @click="onExport"
        >
          <i class="mdi mdi-download text-sm"></i>
          <span>Export {{ selectedFormat.toUpperCase() }}</span>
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
  yearLabel: string;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'export', format: 'excel' | 'pdf'): void;
}>();

const selectedFormat = ref<'excel' | 'pdf'>('excel');

function onExport() {
  emit('export', selectedFormat.value);
  emit('close');
}
</script>
