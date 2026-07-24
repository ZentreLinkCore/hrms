<template>
  <div class="w-full">
    <!-- Loading State -->
    <TableSkeleton v-if="isLoading" :cols="7" :rows="5" />

    <!-- Table Content -->
    <div v-else-if="batches.length > 0" class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[900px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="py-3 px-4">Batch File / Created Date</th>
            <th class="py-3 px-4">Target Pay Period</th>
            <th class="py-3 px-4 text-center">Row Count</th>
            <th class="py-3 px-4 text-right">Total Batch Amount</th>
            <th class="py-3 px-4 text-center">Status</th>
            <th class="py-3 px-4">Uploaded By</th>
            <th class="py-3 px-4 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="batch in batches"
            :key="batch.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- File Name & Created Date -->
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white flex items-center gap-2 hover:text-cyan-600 dark:hover:text-cyan-400 cursor-pointer" @click="$emit('view', batch)">
                <i class="mdi mdi-file-excel-outline text-emerald-600 text-base"></i>
                <span class="truncate max-w-[240px]" :title="batch.filename">{{ batch.filename }}</span>
              </div>
              <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                <i class="mdi mdi-clock-outline"></i>
                {{ batch.created_at }}
              </div>
            </td>

            <!-- Pay Period -->
            <td class="py-3.5 px-4 font-semibold text-slate-800 dark:text-slate-200">
              <div class="flex items-center gap-1.5">
                <i class="mdi mdi-calendar-range text-slate-400 text-xs"></i>
                <span>{{ batch.payperiod_name }}</span>
              </div>
            </td>

            <!-- Row Count -->
            <td class="py-3.5 px-4 text-center">
              <div class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 dark:bg-slate-700/60 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-300">
                <i class="mdi mdi-table-row text-slate-400"></i>
                <span>{{ batch.posted_rows }} / {{ batch.total_rows }} rows</span>
              </div>
            </td>

            <!-- Total Amount -->
            <td class="py-3.5 px-4 text-right">
              <div class="font-bold text-slate-900 dark:text-white font-mono text-sm">
                {{ formatCurrency(batch.total_amount) }}
              </div>
            </td>

            <!-- Status Badge -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="batch.status === 'committed' ? 'Approved' : 'Pending'"
                :customLabel="batch.status === 'committed' ? 'Committed' : 'Staged'"
              />
            </td>

            <!-- Uploaded By -->
            <td class="py-3.5 px-4 text-xs text-slate-600 dark:text-slate-300">
              <div class="font-medium">{{ batch.created_by_name || 'HR Admin' }}</div>
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center">
              <div class="flex items-center justify-center gap-1">
                <button
                  @click="$emit('view', batch)"
                  title="View Batch Entries"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-cyan-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>

                <button
                  @click="$emit('delete', batch)"
                  title="Delete Batch Record"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-slate-100 dark:hover:bg-slate-700 dark:hover:text-rose-400 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-trash-can-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      title="No Batch Entries Found"
      description="No batch file import records match your search filter. Click 'Import Batch File' to upload Excel/CSV entries."
      icon="mdi-file-excel-outline"
    />
  </div>
</template>

<script setup lang="ts">
import type { PayrollEntryBatch } from '../types/types.batch_entries';
import { formatCurrency } from '@/src/utils/currency';
import StatusBadge from '@/src/components/StatusBadge.vue';

defineProps<{
  batches: PayrollEntryBatch[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'view', batch: PayrollEntryBatch): void;
  (e: 'delete', batch: PayrollEntryBatch): void;
}>();
</script>
