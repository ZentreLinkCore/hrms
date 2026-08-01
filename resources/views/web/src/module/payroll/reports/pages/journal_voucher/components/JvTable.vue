<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto cursor-grab active:cursor-grabbing select-none custom-scrollbar"
    @mousedown="startDrag"
  >
    <table class="w-full text-left border-collapse min-w-[1000px]">
      <thead>
        <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/75 dark:bg-slate-900/40 text-[11px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          <th class="py-3.5 px-4">JV Number</th>
          <th class="py-3.5 px-4">Pay Period / Reference</th>
          <th class="py-3.5 px-4">Posting Date</th>
          <th class="py-3.5 px-4 text-right">Total Debit (₱)</th>
          <th class="py-3.5 px-4 text-right">Total Credit (₱)</th>
          <th class="py-3.5 px-4 text-center">Double-Entry Balance</th>
          <th class="py-3.5 px-4 text-center">Status</th>
          <th class="py-3.5 px-4 text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
        <tr
          v-for="jv in jvs"
          :key="jv.id"
          class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors"
        >
          <!-- JV Number -->
          <td class="py-3.5 px-4">
            <div class="flex items-center gap-2">
              <i class="mdi mdi-receipt-text-outline text-cyan-600 dark:text-cyan-400 text-base shrink-0"></i>
              <span class="font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
                {{ jv.jv_number }}
              </span>
            </div>
          </td>

          <!-- Pay Period / Reference -->
          <td class="py-3.5 px-4">
            <div>
              <p class="font-bold text-slate-800 dark:text-slate-200">
                {{ jv.reference }}
              </p>
              <p class="text-[11px] font-mono text-slate-400">
                {{ jv.pay_period_code }} ({{ jv.pay_period_label }})
              </p>
            </div>
          </td>

          <!-- Posting Date -->
          <td class="py-3.5 px-4 font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">
            {{ jv.posting_date }}
          </td>

          <!-- Total Debit -->
          <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
            {{ formatCurrency(jv.total_debit) }}
          </td>

          <!-- Total Credit -->
          <td class="py-3.5 px-4 text-right font-mono font-bold text-indigo-600 dark:text-indigo-400 whitespace-nowrap">
            {{ formatCurrency(jv.total_credit) }}
          </td>

          <!-- Double-Entry Balance Check -->
          <td class="py-3.5 px-4 text-center whitespace-nowrap">
            <span
              v-if="Math.abs(jv.total_debit - jv.total_credit) < 0.01"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 text-[11px] font-bold border border-emerald-200 dark:border-emerald-800"
            >
              <i class="mdi mdi-check-circle text-xs"></i> Balanced
            </span>
            <span
              v-else
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 text-[11px] font-bold border border-rose-200 dark:border-rose-800"
            >
              <i class="mdi mdi-alert-circle text-xs"></i> Imbalanced
            </span>
          </td>

          <!-- Status Badge -->
          <td class="py-3.5 px-4 text-center whitespace-nowrap">
            <span
              v-if="jv.status === 1"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 text-[11px] font-bold border border-amber-200 dark:border-amber-800"
            >
              <i class="mdi mdi-file-document-edit-outline text-xs"></i> Draft
            </span>
            <span
              v-else-if="jv.status === 2"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 text-[11px] font-bold border border-blue-200 dark:border-blue-800"
            >
              <i class="mdi mdi-book-check-outline text-xs"></i> Posted
            </span>
            <span
              v-else-if="jv.status === 3"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-400 text-[11px] font-bold border border-cyan-200 dark:border-cyan-800"
            >
              <i class="mdi mdi-file-export-outline text-xs"></i> SAP Exported
            </span>
          </td>

          <!-- Actions -->
          <td class="py-3.5 px-4 text-center whitespace-nowrap">
            <div class="flex items-center justify-center gap-2">
              <button
                type="button"
                class="px-2.5 py-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 text-slate-700 dark:text-slate-200 hover:text-cyan-600 dark:hover:text-cyan-400 border border-slate-200 dark:border-slate-600 rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer"
                title="View Double-Entry Ledger Details"
                @click="$emit('view-detail', jv)"
              >
                <i class="mdi mdi-eye-outline text-sm"></i>
                <span>Details</span>
              </button>

              <button
                type="button"
                class="px-2.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer shadow-xs"
                title="Export SAP FI Import File"
                @click="$emit('export-sap', jv.id)"
              >
                <i class="mdi mdi-file-export text-sm"></i>
                <span>SAP File</span>
              </button>

              <button
                type="button"
                class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-all flex items-center gap-1 cursor-pointer shadow-xs"
                title="Export Excel Report"
                @click="$emit('export-excel', jv.id)"
              >
                <i class="mdi mdi-file-excel text-sm"></i>
              </button>
            </div>
          </td>
        </tr>

        <!-- Empty State -->
        <tr v-if="jvs.length === 0">
          <td colspan="8" class="py-12 text-center text-slate-400">
            <div class="flex flex-col items-center justify-center gap-2">
              <i class="mdi mdi-notebook-remove-outline text-4xl text-slate-300 dark:text-slate-600"></i>
              <p class="text-sm font-bold text-slate-600 dark:text-slate-300">No Journal Vouchers Found</p>
              <p class="text-xs text-slate-400 max-w-sm">
                No JV headers match your search parameters. Click "Generate Journal Voucher" to create a new double-entry accounting posting.
              </p>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import type { JournalVoucherHeaderRow } from '../types/types.journal_voucher';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  jvs: JournalVoucherHeaderRow[];
}>();

defineEmits<{
  (e: 'view-detail', jv: JournalVoucherHeaderRow): void;
  (e: 'export-sap', jvId: number): void;
  (e: 'export-excel', jvId: number): void;
}>();

// Mouse Drag-to-Scroll implementation
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  // Ignore clicks on buttons/inputs
  const target = e.target as HTMLElement;
  if (target.closest('button') || target.closest('a') || target.closest('input')) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  window.addEventListener('mousemove', onDragging);
  window.addEventListener('mouseup', stopDrag);
}

function onDragging(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', onDragging);
  window.removeEventListener('mouseup', stopDrag);
}

onUnmounted(() => {
  stopDrag();
});
</script>
