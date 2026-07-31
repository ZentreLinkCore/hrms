<template>
  <Modal :show="isOpen" dialog-class="max-w-xl" @update:show="emit('close')">
    <div class="flex flex-col max-h-[85vh]">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-file-export-outline text-cyan-600 dark:text-cyan-400 text-xl"></i>
          Export Deduction Details File
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="emit('close')"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto space-y-5 text-left">
        <!-- Target Period Banner -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 p-3.5 flex items-center justify-between text-xs">
          <div>
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Payroll Period</span>
            <span class="font-bold text-slate-900 dark:text-white font-mono">{{ periodCode || '2026-07-A' }}</span>
          </div>
          <div class="text-right">
            <span class="block font-semibold text-slate-500 dark:text-slate-400">Total Employees</span>
            <span class="font-bold text-cyan-600 dark:text-cyan-400 font-mono">{{ employeeCount }} Records</span>
          </div>
        </div>

        <!-- Deduction Category Selection -->
        <div class="space-y-2">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            Deduction Category Scope <span class="text-rose-500">*</span>
          </label>
          <div class="grid grid-cols-2 gap-2">
            <button
              v-for="cat in categories"
              :key="cat.id"
              type="button"
              :class="[
                'p-3 rounded-xl border text-left transition-all cursor-pointer flex items-center gap-2.5',
                selectedCategory === cat.id
                  ? 'border-cyan-500 bg-cyan-50/60 dark:bg-cyan-950/40 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
              @click="selectedCategory = cat.id"
            >
              <i :class="['mdi text-lg shrink-0', cat.icon, selectedCategory === cat.id ? 'text-cyan-600 dark:text-cyan-400' : 'text-slate-400']"></i>
              <div>
                <span class="block text-xs font-bold">{{ cat.label }}</span>
                <span class="text-[10px] text-slate-400 block">{{ cat.subtext }}</span>
              </div>
            </button>
          </div>
        </div>

        <!-- Format Options -->
        <div class="space-y-2">
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
            Select Output File Format <span class="text-rose-500">*</span>
          </label>

          <div class="space-y-2">
            <!-- Format 1: Excel -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'excel'
                  ? 'border-cyan-500 bg-cyan-50/60 dark:bg-cyan-950/40 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  v-model="selectedFormat"
                  type="radio"
                  name="exportFormat"
                  value="excel"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-200">
                    <i class="mdi mdi-file-excel text-emerald-600 text-base"></i>
                    Excel Workbook (.xlsx)
                  </span>
                  <span class="text-[11px] font-normal text-slate-500 dark:text-slate-400 block">
                    Full itemized deduction audit prooflist spreadsheet
                  </span>
                </div>
              </div>
            </label>

            <!-- Format 2: CSV Dataset -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'csv'
                  ? 'border-cyan-500 bg-cyan-50/60 dark:bg-cyan-950/40 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  v-model="selectedFormat"
                  type="radio"
                  name="exportFormat"
                  value="csv"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-200">
                    <i class="mdi mdi-file-delimited text-cyan-600 text-base"></i>
                    Standard CSV Dataset (.csv)
                  </span>
                  <span class="text-[11px] font-normal text-slate-500 dark:text-slate-400 block">
                    Comma-separated tabular deduction dataset
                  </span>
                </div>
              </div>
            </label>

            <!-- Format 3: Plain Text File -->
            <label
              :class="[
                'flex items-center justify-between p-3.5 rounded-xl border transition-all cursor-pointer',
                selectedFormat === 'text'
                  ? 'border-cyan-500 bg-cyan-50/60 dark:bg-cyan-950/40 text-cyan-950 dark:text-cyan-100 ring-2 ring-cyan-500/20'
                  : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center gap-3">
                <input
                  v-model="selectedFormat"
                  type="radio"
                  name="exportFormat"
                  value="text"
                  class="text-cyan-600 focus:ring-cyan-500"
                />
                <div>
                  <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-200">
                    <i class="mdi mdi-file-document-outline text-purple-600 text-base"></i>
                    Audit Text File (.txt)
                  </span>
                  <span class="text-[11px] font-normal text-slate-500 dark:text-slate-400 block">
                    Formatted plain text audit log of employee deductions
                  </span>
                </div>
              </div>
            </label>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3 bg-slate-50 dark:bg-slate-800/50 shrink-0">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          @click="emit('close')"
        >
          Cancel
        </button>
        <button
          type="button"
          class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all inline-flex items-center gap-2 shadow-sm cursor-pointer disabled:opacity-50"
          :disabled="isExporting"
          @click="handleExport"
        >
          <i class="mdi text-base" :class="isExporting ? 'mdi-loading mdi-spin' : 'mdi-download'"></i>
          <span>Export File</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

defineProps<{
  isOpen: boolean;
  periodCode?: string;
  employeeCount: number;
  isExporting?: boolean;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'export', payload: { category: string; format: string }): void;
}>();

const selectedCategory = ref('ALL');
const selectedFormat = ref('excel');

const categories = [
  { id: 'ALL', label: 'All Deductions', subtext: 'Statutory, Timekeeping, Loans & Voluntary', icon: 'mdi-format-list-checks' },
  { id: 'STATUTORY', label: 'Statutory Deductions', subtext: 'SSS, PhilHealth, Pag-IBIG & BIR Tax', icon: 'mdi-bank-outline' },
  { id: 'TIMEKEEPING', label: 'Timekeeping Deductions', subtext: 'Tardiness, Undertime & Absences', icon: 'mdi-clock-alert-outline' },
  { id: 'LOANS', label: 'Loan Amortizations', subtext: 'SSS, Pag-IBIG & Company Loans', icon: 'mdi-cash-refund' },
  { id: 'OTHER', label: 'Other Voluntary', subtext: 'Uniform, HMO, Association & Misc', icon: 'mdi-tag-text-outline' },
];

function handleExport() {
  emit('export', {
    category: selectedCategory.value,
    format: selectedFormat.value,
  });
}
</script>
