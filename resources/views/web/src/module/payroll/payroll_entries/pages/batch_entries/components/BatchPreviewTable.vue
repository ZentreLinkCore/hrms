<template>
  <div class="flex flex-col gap-3">
    <!-- Filter Pills Bar -->
    <div class="flex items-center justify-between bg-slate-100 dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs">
      <div class="flex items-center gap-1.5">
        <button
          type="button"
          @click="$emit('update:filter', 'all')"
          class="px-3 py-1.5 font-semibold rounded-lg transition-all flex items-center gap-1"
          :class="
            filter === 'all'
              ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow'
              : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'
          "
        >
          All Rows ({{ totalRows }})
        </button>

        <button
          type="button"
          @click="$emit('update:filter', 'valid')"
          class="px-3 py-1.5 font-semibold rounded-lg transition-all flex items-center gap-1"
          :class="
            filter === 'valid'
              ? 'bg-emerald-500 text-white shadow'
              : 'text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/40'
          "
        >
          <i class="mdi mdi-check-circle-outline"></i>
          Valid Rows ({{ validRowsCount }})
        </button>

        <button
          type="button"
          @click="$emit('update:filter', 'invalid')"
          class="px-3 py-1.5 font-semibold rounded-lg transition-all flex items-center gap-1"
          :class="
            filter === 'invalid'
              ? 'bg-rose-500 text-white shadow'
              : 'text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40'
          "
        >
          <i class="mdi mdi-alert-circle-outline"></i>
          Rejected Rows ({{ invalidRowsCount }})
        </button>
      </div>

      <div class="text-slate-500 dark:text-slate-400 font-medium hidden sm:block">
        Validation completed before DB commit
      </div>
    </div>

    <!-- Preview Rows Table -->
    <div class="max-h-[350px] overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
      <table v-if="rows.length > 0" class="w-full text-left border-collapse text-xs">
        <thead class="sticky top-0 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold border-b border-slate-200 dark:border-slate-700 z-10">
          <tr>
            <th class="p-2.5 w-12 text-center">Row</th>
            <th class="p-2.5">Emp ID & Name</th>
            <th class="p-2.5">Transaction Type</th>
            <th class="p-2.5 text-center">Kind</th>
            <th class="p-2.5 text-right">Amount (₱)</th>
            <th class="p-2.5 text-center">Validation Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr
            v-for="row in rows"
            :key="row.row_number"
            class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors"
            :class="{ 'bg-rose-50/30 dark:bg-rose-950/20': !row.is_valid }"
          >
            <!-- Row # -->
            <td class="p-2.5 text-center font-mono text-slate-400 font-medium">
              #{{ row.row_number }}
            </td>

            <!-- Emp Info -->
            <td class="p-2.5">
              <div class="font-semibold text-slate-900 dark:text-white">
                {{ row.employee_name || '—' }}
              </div>
              <div class="text-[11px] font-mono text-slate-400">
                {{ row.empid }}
              </div>
            </td>

            <!-- Transaction Type -->
            <td class="p-2.5">
              <div class="font-medium text-slate-800 dark:text-slate-200">
                {{ row.transtype_name || row.transaction_type }}
              </div>
              <div class="text-[11px] font-mono text-slate-400">
                {{ row.transaction_type }}
              </div>
            </td>

            <!-- Kind -->
            <td class="p-2.5 text-center">
              <span
                v-if="row.kind"
                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold"
                :class="
                  row.kind === 'earning'
                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'
                    : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300'
                "
              >
                {{ row.kind.toUpperCase() }}
              </span>
              <span v-else class="text-slate-400">—</span>
            </td>

            <!-- Amount -->
            <td class="p-2.5 text-right font-mono font-bold text-slate-900 dark:text-white">
              {{ formatCurrency(row.amount) }}
            </td>

            <!-- Validation Status & Reason -->
            <td class="p-2.5">
              <div v-if="row.is_valid" class="flex justify-center">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                  <i class="mdi mdi-check-circle text-xs"></i>
                  Valid
                </span>
              </div>

              <div v-else class="flex flex-col gap-1">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 self-center">
                  <i class="mdi mdi-alert-circle text-xs"></i>
                  Rejected
                </span>
                <ul class="text-[11px] text-rose-600 dark:text-rose-400 list-disc list-inside space-y-0.5 mt-0.5">
                  <li v-for="(err, idx) in row.errors" :key="idx">{{ err }}</li>
                </ul>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-else class="p-8 text-center text-slate-400 text-xs">
        No rows match the selected validation filter.
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { BatchPreviewRow } from '../types/types.batch_entries';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  rows: BatchPreviewRow[];
  filter: 'all' | 'valid' | 'invalid';
  totalRows: number;
  validRowsCount: number;
  invalidRowsCount: number;
}>();

defineEmits<{
  (e: 'update:filter', val: 'all' | 'valid' | 'invalid'): void;
}>();
</script>
