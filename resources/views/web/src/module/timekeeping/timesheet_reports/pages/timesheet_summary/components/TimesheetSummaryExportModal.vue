<template>
  <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('close')">
    <div class="p-6 space-y-4 text-left">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-download text-teal-600"></i>
          <span>Export Timesheet Summary Prooflist</span>
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <p class="text-xs text-slate-600 dark:text-slate-300">
        Choose your desired file format to download or print the complete timesheet summary audit register for period <span class="font-bold text-slate-800 dark:text-white">{{ periodLabel }}</span>.
      </p>

      <div class="grid grid-cols-1 gap-3">
        <!-- Excel Option -->
        <button
          type="button"
          class="flex items-center gap-3 p-3.5 bg-slate-50 dark:bg-slate-900/60 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 border border-slate-200 dark:border-slate-700 hover:border-emerald-300 dark:hover:border-emerald-800 rounded-xl transition-all text-left cursor-pointer group"
          @click="exportFormat('excel')"
        >
          <div class="w-10 h-10 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-file-excel"></i>
          </div>
          <div>
            <h6 class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">
              Export to Excel (.xlsx)
            </h6>
            <p class="text-[10px] text-slate-500 dark:text-slate-400">
              Full spreadsheet with formulas, employee details, and timesheet totals.
            </p>
          </div>
        </button>

        <!-- PDF Option -->
        <button
          type="button"
          class="flex items-center gap-3 p-3.5 bg-slate-50 dark:bg-slate-900/60 hover:bg-rose-50 dark:hover:bg-rose-950/20 border border-slate-200 dark:border-slate-700 hover:border-rose-300 dark:hover:border-rose-800 rounded-xl transition-all text-left cursor-pointer group"
          @click="exportFormat('pdf')"
        >
          <div class="w-10 h-10 rounded-lg bg-rose-500/10 text-rose-600 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-file-pdf-box"></i>
          </div>
          <div>
            <h6 class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-rose-600 dark:group-hover:text-rose-400">
              Export to PDF Document (.pdf)
            </h6>
            <p class="text-[10px] text-slate-500 dark:text-slate-400">
              Formatted document layout suitable for print archiving and sign-offs.
            </p>
          </div>
        </button>
      </div>

      <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end">
        <button
          type="button"
          class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          Cancel
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';

const props = defineProps<{
  show: boolean;
  periodLabel: string;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'export', format: 'excel' | 'pdf'): void;
}>();

function exportFormat(format: 'excel' | 'pdf') {
  emit('export', format);
  emit('close');
}
</script>

<style scoped></style>
