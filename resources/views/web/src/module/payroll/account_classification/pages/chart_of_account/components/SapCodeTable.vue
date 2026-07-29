<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl overflow-hidden shadow-sm">
    <TableSkeleton v-if="isLoading" :rows="5" :columns="5" />

    <div v-else-if="!rows.length">
      <EmptyState
        icon="mdi-barcode-scan"
        title="No SAP Codes Found"
        description="No SAP codes match your active search or filter criteria."
      />
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">
            <th class="py-3 px-4">SAP GL Code</th>
            <th class="py-3 px-4">SAP Description</th>
            <th class="py-3 px-4">Parent Chart of Account</th>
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
              {{ row.sapcodes }}
            </td>
            <td class="py-3 px-4 font-medium text-slate-900 dark:text-slate-100">
              {{ row.desc }}
            </td>
            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
              <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 font-medium">
                {{ row.coa_desc || 'Unmapped' }}
              </span>
            </td>
            <td class="py-3 px-4">
              <StatusBadge :status="row.status === 1 ? 'Active' : 'Disabled'" />
            </td>
            <td class="py-3 px-4 text-right">
              <div class="flex items-center justify-end gap-1.5 opacity-90 group-hover:opacity-100">
                <button
                  @click="$emit('edit', row)"
                  title="Edit SAP Code"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors"
                >
                  <i class="mdi mdi-pencil-outline text-base"></i>
                </button>

                <button
                  @click="$emit('delete', row)"
                  title="Delete SAP Code"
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
import type { SapCodeRow } from '../types/types.sap_code';

defineProps<{
  rows: SapCodeRow[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: SapCodeRow): void;
  (e: 'delete', row: SapCodeRow): void;
}>();
</script>
