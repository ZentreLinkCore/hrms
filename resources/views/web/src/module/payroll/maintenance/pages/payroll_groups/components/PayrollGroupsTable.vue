<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider select-none">
            <th class="px-5 py-3.5">Code</th>
            <th class="px-5 py-3.5">Pay Group Name</th>
            <th class="px-5 py-3.5">Processing Period</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-slate-700 dark:text-slate-200">
          <tr v-if="isLoading">
            <td colspan="5" class="p-6">
              <TableSkeleton :rows="5" :columns="5" />
            </td>
          </tr>

          <tr v-else-if="rows.length === 0">
            <td colspan="5" class="p-8 text-center">
              <EmptyState
                icon="mdi-account-group-outline"
                title="No Pay Groups Found"
                description="There are no payroll groups matching your criteria. Click 'Add Pay Group' to create a new one."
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
              <span class="px-2 py-1 rounded bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 font-mono text-[11px] border border-slate-200/60 dark:border-slate-800">
                {{ row.code }}
              </span>
            </td>

            <td class="px-5 py-3.5 font-medium">
              {{ row.group }}
            </td>

            <td class="px-5 py-3.5">
              <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
                <i class="mdi mdi-clock-outline text-slate-400 text-sm"></i>
                <span>{{ row.period }}</span>
              </div>
            </td>

            <td class="px-5 py-3.5">
              <StatusBadge
                :status="row.flags === 1 ? 'active' : 'inactive'"
                :customLabel="row.flags === 1 ? 'Active' : 'Disable'"
              />
            </td>

            <td class="px-5 py-3.5 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Pay Group"
                  class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/60 dark:border-cyan-800/60 flex items-center justify-center transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-pencil text-sm"></i>
                </button>

                <button
                  @click="$emit('delete', row)"
                  title="Delete Pay Group"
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
import type { PayrollGroup } from '../types/types.payroll_groups';

defineProps<{
  rows: PayrollGroup[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: PayrollGroup): void;
  (e: 'delete', row: PayrollGroup): void;
}>();
</script>
