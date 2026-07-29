<template>
  <div class="w-full bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-slate-600 dark:text-slate-300">
        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs uppercase tracking-wider font-semibold text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700/60">
          <tr>
            <th scope="col" class="px-5 py-3.5">Code</th>
            <th scope="col" class="px-5 py-3.5">Description</th>
            <th scope="col" class="px-5 py-3.5">Transaction Class</th>
            <th scope="col" class="px-5 py-3.5">Entry Type</th>
            <th scope="col" class="px-5 py-3.5">Chart of Account</th>
            <th scope="col" class="px-5 py-3.5">Rate</th>
            <th scope="col" class="px-5 py-3.5">Default</th>
            <th scope="col" class="px-5 py-3.5">Status</th>
            <th scope="col" class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/40">
          <tr v-if="isLoading">
            <td colspan="9" class="p-4">
              <TableSkeleton :rows="5" :columns="9" />
            </td>
          </tr>
          <tr v-else-if="!rows || rows.length === 0">
            <td colspan="9" class="p-8 text-center">
              <EmptyState
                title="No Transaction Types Found"
                description="Try adjusting your search or filter parameters."
                icon="mdi-swap-horizontal-bold"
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
              {{ row.desc || row.ttype_desc }}
            </td>

            <!-- Class -->
            <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-700 dark:text-slate-300">
              <div class="font-medium">{{ row.classname || '—' }}</div>
              <div v-if="row.classcode" class="text-[11px] font-mono text-slate-400 dark:text-slate-500">{{ row.classcode }}</div>
            </td>

            <!-- Entry Type chips -->
            <td class="px-5 py-4">
              <div class="flex flex-wrap items-center gap-1 max-w-xs">
                <span
                  v-for="(tag, idx) in parseEntryTypes(row.entrytype)"
                  :key="idx"
                  class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/50"
                >
                  {{ tag }}
                </span>
                <span v-if="parseEntryTypes(row.entrytype).length === 0" class="text-slate-400 dark:text-slate-500 text-xs">
                  —
                </span>
              </div>
            </td>

            <!-- COA -->
            <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-700 dark:text-slate-300">
              <div v-if="row.coacode" class="font-mono text-xs font-semibold text-slate-800 dark:text-slate-200">{{ row.coacode }}</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[150px]">{{ row.coaname || '—' }}</div>
            </td>

            <!-- Rate -->
            <td class="px-5 py-4 whitespace-nowrap text-xs font-mono font-medium text-slate-800 dark:text-slate-200">
              {{ Number(row.rate) > 0 ? `${row.rate}x` : '—' }}
            </td>

            <!-- Default Badge -->
            <td class="px-5 py-4 whitespace-nowrap">
              <span
                v-if="Number(row.isdef) === 1"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-950/50 dark:text-purple-300 border border-purple-200 dark:border-purple-800/60"
              >
                <i class="mdi mdi-star text-xs mr-1"></i> Default
              </span>
              <span
                v-else
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700"
              >
                Optional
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
                  title="Edit Transaction Type"
                  class="p-1.5 text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
                >
                  <i class="mdi mdi-pencil-outline text-lg"></i>
                </button>
                <button
                  @click="$emit('delete', row)"
                  title="Delete Transaction Type"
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
import type { TransactionTypeRow } from '../types/types.transaction_types';

defineProps<{
  rows: TransactionTypeRow[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: TransactionTypeRow): void;
  (e: 'delete', row: TransactionTypeRow): void;
}>();

function parseEntryTypes(val?: string | string[]): string[] {
  if (!val) return [];
  if (Array.isArray(val)) return val;
  return val
    .split(',')
    .map((s) => s.trim())
    .filter(Boolean);
}
</script>
