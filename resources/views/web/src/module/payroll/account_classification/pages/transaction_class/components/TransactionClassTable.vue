<template>
  <div class="w-full bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-slate-600 dark:text-slate-300">
        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs uppercase tracking-wider font-semibold text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700/60">
          <tr>
            <th scope="col" class="px-5 py-3.5">Code</th>
            <th scope="col" class="px-5 py-3.5">Description</th>
            <th scope="col" class="px-5 py-3.5">Tax Type</th>
            <th scope="col" class="px-5 py-3.5">Transaction Type</th>
            <th scope="col" class="px-5 py-3.5">Status</th>
            <th scope="col" class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40">
          <tr v-if="isLoading">
            <td colspan="6" class="p-4">
              <TableSkeleton :rows="5" :columns="6" />
            </td>
          </tr>
          <tr v-else-if="!rows || rows.length === 0">
            <td colspan="6" class="p-8 text-center">
              <EmptyState
                title="No Transaction Classes Found"
                description="Try adjusting your search or filter parameters to find what you're looking for."
                icon="mdi-format-list-checks"
              />
            </td>
          </tr>
          <tr
            v-else
            v-for="row in rows"
            :key="row.id || row.code"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
          >
            <!-- Code -->
            <td class="px-5 py-4 whitespace-nowrap font-medium">
              <span class="inline-block px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700/60 font-mono text-xs font-semibold text-slate-800 dark:text-slate-200 border border-slate-200/80 dark:border-slate-600/80">
                {{ row.code }}
              </span>
            </td>

            <!-- Description -->
            <td class="px-5 py-4 font-normal text-slate-900 dark:text-white max-w-xs truncate">
              {{ row.desc || row.tclass_desc }}
            </td>

            <!-- Tax Type -->
            <td class="px-5 py-4 whitespace-nowrap">
              <span
                v-if="Number(row.istax) === 1"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60"
              >
                <i class="mdi mdi-check-circle-outline mr-1"></i> Taxable
              </span>
              <span
                v-else
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200 dark:border-slate-700"
              >
                <i class="mdi mdi-close-circle-outline mr-1"></i> Non-Taxable
              </span>
            </td>

            <!-- Transaction Type -->
            <td class="px-5 py-4 whitespace-nowrap">
              <span
                v-if="Number(row.transtype) === 1"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800 dark:bg-cyan-950/50 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-800/60"
              >
                <i class="mdi mdi-arrow-up-bold-circle-outline mr-1"></i> Earnings
              </span>
              <span
                v-else
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300 border border-rose-200 dark:border-rose-800/60"
              >
                <i class="mdi mdi-arrow-down-bold-circle-outline mr-1"></i> Deductions
              </span>
            </td>

            <!-- Status -->
            <td class="px-5 py-4 whitespace-nowrap">
              <StatusBadge :status="row.status" />
            </td>

            <!-- Actions -->
            <td class="px-5 py-4 whitespace-nowrap text-right">
              <div class="flex items-center justify-end gap-1.5">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Transaction Class"
                  class="p-1.5 text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                >
                  <i class="mdi mdi-pencil-outline text-lg"></i>
                </button>
                <button
                  @click="$emit('delete', row)"
                  title="Delete Transaction Class"
                  class="p-1.5 text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                >
                  <i class="mdi mdi-trash-can-outline text-lg"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TransactionClassRow } from '../types/types.transaction_class';

defineProps<{
  rows: TransactionClassRow[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: TransactionClassRow): void;
  (e: 'delete', row: TransactionClassRow): void;
}>();
</script>
