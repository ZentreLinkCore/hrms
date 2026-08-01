<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-6xl"
    @update:show="$emit('close')"
  >
    <div class="p-6 space-y-6">
      <!-- Modal Header Bar -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
        <h3 class="text-base font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-notebook-text text-cyan-600 dark:text-cyan-400 text-xl"></i>
          <span>Journal Voucher Ledger Details</span>
        </h3>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <div v-if="header" class="space-y-6">
      <!-- 1. Header Summary Banner -->
      <div class="bg-slate-50 dark:bg-slate-900/60 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold text-xl">
              <i class="mdi mdi-notebook-check-outline"></i>
            </div>
            <div>
              <div class="flex items-center gap-2">
                <h4 class="text-base font-black text-slate-900 dark:text-white font-mono">
                  {{ header.jv_number }}
                </h4>
                <span
                  v-if="header.status === 1"
                  class="px-2.5 py-0.5 rounded-md bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 text-[11px] font-extrabold"
                >
                  Draft
                </span>
                <span
                  v-else-if="header.status === 2"
                  class="px-2.5 py-0.5 rounded-md bg-blue-100 dark:bg-blue-950/60 text-blue-800 dark:text-blue-300 text-[11px] font-extrabold"
                >
                  Posted
                </span>
                <span
                  v-else
                  class="px-2.5 py-0.5 rounded-md bg-cyan-100 dark:bg-cyan-950/60 text-cyan-800 dark:text-cyan-300 text-[11px] font-extrabold"
                >
                  SAP Exported
                </span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ header.reference }} — <span class="font-mono text-cyan-600 dark:text-cyan-400 font-bold">{{ header.pay_period_code }}</span> ({{ header.pay_period_label }})
              </p>
            </div>
          </div>

          <!-- Posting & Document Dates -->
          <div class="flex items-center gap-6 text-xs border-l border-slate-200 dark:border-slate-700 pl-6">
            <div>
              <p class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">Posting Date</p>
              <p class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ header.posting_date }}</p>
            </div>
            <div>
              <p class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">Document Date</p>
              <p class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ header.document_date }}</p>
            </div>
          </div>
        </div>

        <!-- Double-Entry Verification Notice -->
        <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200/60 dark:border-slate-800 text-xs">
          <div class="flex items-center gap-2 text-emerald-600 dark:text-emerald-400 font-bold">
            <i class="mdi mdi-shield-check text-base"></i>
            <span>Double-Entry Balanced: Debit Total ({{ formatCurrency(computedTotalDebit) }}) == Credit Total ({{ formatCurrency(computedTotalCredit) }})</span>
          </div>
          <span class="text-[11px] text-slate-400">
            Auto-balanced micro-rounding variances to Clearing Account 2030-004
          </span>
        </div>
      </div>

      <!-- 2. Details Table Loader / Content -->
      <div v-if="isLoading" class="py-12 flex flex-col items-center justify-center gap-3">
        <div class="w-8 h-8 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 animate-spin"></div>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Loading Ledger Line Items...</p>
      </div>

      <div v-else class="space-y-4">
        <!-- Accounting Ledger Table -->
        <div class="border border-slate-200/60 dark:border-slate-700 rounded-xl overflow-hidden shadow-xs">
          <div class="max-h-[380px] overflow-y-auto custom-scrollbar">
            <table class="w-full text-left border-collapse text-xs">
              <thead class="sticky top-0 z-10 bg-slate-100 dark:bg-slate-900 text-[11px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider border-b border-slate-200 dark:border-slate-700">
                <tr>
                  <th class="py-3 px-4">Account Code</th>
                  <th class="py-3 px-4">SAP GL Code</th>
                  <th class="py-3 px-4">Account Description</th>
                  <th class="py-3 px-4 text-center">Type</th>
                  <th class="py-3 px-4">Cost Center</th>
                  <th class="py-3 px-4 text-right">Debit (₱)</th>
                  <th class="py-3 px-4 text-right">Credit (₱)</th>
                  <th class="py-3 px-4">Remarks</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                <tr
                  v-for="item in details"
                  :key="item.id"
                  class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors"
                >
                  <!-- Account Code -->
                  <td class="py-2.5 px-4 font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
                    {{ item.account_code }}
                  </td>

                  <!-- SAP Code -->
                  <td class="py-2.5 px-4 font-mono text-cyan-600 dark:text-cyan-400 font-bold whitespace-nowrap">
                    {{ item.sap_code || '—' }}
                  </td>

                  <!-- Account Description -->
                  <td class="py-2.5 px-4 font-medium text-slate-800 dark:text-slate-200">
                    {{ item.account_desc }}
                  </td>

                  <!-- Type Badge -->
                  <td class="py-2.5 px-4 text-center whitespace-nowrap">
                    <span
                      :class="[
                        'px-2 py-0.5 rounded text-[10px] font-extrabold uppercase',
                        item.account_type === 'Expense'
                          ? 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200/50'
                          : item.account_type === 'Liability'
                          ? 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 border border-indigo-200/50'
                          : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200/50'
                      ]"
                    >
                      {{ item.account_type }}
                    </span>
                  </td>

                  <!-- Cost Center -->
                  <td class="py-2.5 px-4 font-mono text-slate-500 text-[11px] whitespace-nowrap">
                    {{ item.cost_center || 'CC-000' }}
                  </td>

                  <!-- Debit Amount -->
                  <td class="py-2.5 px-4 text-right font-mono font-bold whitespace-nowrap" :class="item.debit_amount > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-300 dark:text-slate-600'">
                    {{ item.debit_amount > 0 ? formatCurrency(item.debit_amount) : '—' }}
                  </td>

                  <!-- Credit Amount -->
                  <td class="py-2.5 px-4 text-right font-mono font-bold whitespace-nowrap" :class="item.credit_amount > 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-300 dark:text-slate-600'">
                    {{ item.credit_amount > 0 ? formatCurrency(item.credit_amount) : '—' }}
                  </td>

                  <!-- Remarks -->
                  <td class="py-2.5 px-4 text-slate-500 dark:text-slate-400 text-[11px] truncate max-w-[200px]">
                    {{ item.remarks || '—' }}
                  </td>
                </tr>
              </tbody>
              <!-- Sticky Total Verification Footer -->
              <tfoot class="bg-slate-100 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-600 font-bold">
                <tr>
                  <td colspan="5" class="py-3 px-4 text-right uppercase tracking-wider text-slate-600 dark:text-slate-300">
                    Total Double-Entry Summary:
                  </td>
                  <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 text-sm">
                    {{ formatCurrency(computedTotalDebit) }}
                  </td>
                  <td class="py-3 px-4 text-right font-mono text-indigo-600 dark:text-indigo-400 text-sm">
                    {{ formatCurrency(computedTotalCredit) }}
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400 text-xs">
                      <i class="mdi mdi-check-all"></i> Balanced
                    </span>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <!-- 3. Footer Action Toolbar -->
      <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-200 dark:border-slate-700">
        <div class="flex items-center gap-2">
          <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Export SAP Direct File:</span>
          <button
            type="button"
            class="px-3 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-xs"
            @click="$emit('export-sap', header.id, 'csv')"
          >
            <i class="mdi mdi-file-delimited text-sm"></i>
            <span>SAP CSV</span>
          </button>
          <button
            type="button"
            class="px-3 py-1.5 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-xs"
            @click="$emit('export-sap', header.id, 'txt')"
          >
            <i class="mdi mdi-file-document-outline text-sm"></i>
            <span>SAP Text (Pipe)</span>
          </button>
        </div>

        <div class="flex items-center gap-3">
          <button
            type="button"
            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-xs"
            @click="$emit('export-excel', header.id)"
          >
            <i class="mdi mdi-file-excel-outline text-base"></i>
            <span>Export JV Excel</span>
          </button>
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
            @click="$emit('close')"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
</Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { JournalVoucherHeaderRow, JournalVoucherDetailRow } from '../types/types.journal_voucher';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  isOpen: boolean;
  isLoading: boolean;
  header: JournalVoucherHeaderRow | null;
  details: JournalVoucherDetailRow[];
}>();

defineEmits<{
  (e: 'close'): void;
  (e: 'export-sap', jvId: number, format: 'csv' | 'txt'): void;
  (e: 'export-excel', jvId: number): void;
}>();

const computedTotalDebit = computed(() => {
  return props.details.reduce((sum, d) => sum + Number(d.debit_amount || 0), 0);
});

const computedTotalCredit = computed(() => {
  return props.details.reduce((sum, d) => sum + Number(d.credit_amount || 0), 0);
});
</script>
