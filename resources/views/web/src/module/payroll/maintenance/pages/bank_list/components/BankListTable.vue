<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider select-none">
            <th class="px-5 py-3.5">Acronym</th>
            <th class="px-5 py-3.5">Bank Description</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-slate-700 dark:text-slate-200">
          <tr v-if="isLoading">
            <td colspan="4" class="p-6">
              <TableSkeleton :rows="5" :columns="4" />
            </td>
          </tr>

          <tr v-else-if="rows.length === 0">
            <td colspan="4" class="p-8 text-center">
              <EmptyState
                icon="mdi-bank-outline"
                title="No Banks Found"
                description="There are no banking institutions matching your search filter. Click 'Add Bank' to register a new one."
              />
            </td>
          </tr>

          <tr
            v-else
            v-for="row in rows"
            :key="row.id"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
          >
            <td class="px-5 py-3.5 font-bold text-slate-900 dark:text-white">
              <span class="px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300 font-mono text-xs border border-cyan-200/60 dark:border-cyan-800/60">
                {{ row.acronym }}
              </span>
            </td>

            <td class="px-5 py-3.5 font-medium text-slate-900 dark:text-white">
              {{ row.bank }}
            </td>

            <td class="px-5 py-3.5">
              <StatusBadge
                :status="row.status === 1 ? 'active' : 'inactive'"
                :customLabel="row.status === 1 ? 'Active' : 'Disable'"
              />
            </td>

            <td class="px-5 py-3.5 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Bank"
                  class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/60 flex items-center justify-center transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-pencil text-sm"></i>
                </button>

                <button
                  @click="$emit('delete', row)"
                  title="Delete Bank"
                  class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60 flex items-center justify-center transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-delete text-sm"></i>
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
import type { BankItem } from '../types/types.bank_list';

defineProps<{
  rows: BankItem[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: BankItem): void;
  (e: 'delete', row: BankItem): void;
}>();
</script>
