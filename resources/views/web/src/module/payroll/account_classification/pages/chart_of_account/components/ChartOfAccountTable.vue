<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl overflow-hidden shadow-sm">
    <TableSkeleton v-if="isLoading" :rows="5" :columns="5" />

    <div v-else-if="!rows.length">
      <EmptyState
        icon="mdi-book-open-outline"
        title="No Chart of Accounts Found"
        description="No chart of accounts match your active search or filter criteria."
      />
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">
            <th class="py-3 px-4">Code</th>
            <th class="py-3 px-4">Account Description</th>
            <th class="py-3 px-4">Type</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40">
          <tr
            v-for="row in rows"
            :key="row.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors group"
          >
            <td class="py-3 px-4 font-mono font-bold text-cyan-600 dark:text-cyan-400">
              {{ row.code }}
            </td>
            <td class="py-3 px-4 font-medium text-slate-900 dark:text-slate-100">
              {{ row.desc }}
            </td>
            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
              <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 font-medium">
                {{ row.type || 'N/A' }}
              </span>
            </td>
            <td class="py-3 px-4">
              <StatusBadge :status="row.status === 1 ? 'Active' : 'Disabled'" />
            </td>
            <td class="py-3 px-4 text-right">
              <div class="flex items-center justify-end gap-1.5 opacity-90 group-hover:opacity-100">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Account"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors"
                >
                  <i class="mdi mdi-pencil-outline text-base"></i>
                </button>

                <button
                  @click="$emit('delete', row)"
                  title="Delete Account"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors"
                >
                  <i class="mdi mdi-trash-can-outline text-base"></i>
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
import type { ChartOfAccountRow } from '../types/types.chart_of_account';

defineProps<{
  rows: ChartOfAccountRow[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: ChartOfAccountRow): void;
  (e: 'delete', row: ChartOfAccountRow): void;
}>();
</script>
