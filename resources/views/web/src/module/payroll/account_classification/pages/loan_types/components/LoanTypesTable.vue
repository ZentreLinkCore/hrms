<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden transition-all duration-200">
    <!-- Table Loading State with Global TableSkeleton -->
    <div v-if="isLoading" class="p-6">
      <TableSkeleton :rows="5" :columns="8" />
    </div>

    <!-- Empty State with Global EmptyState -->
    <div v-else-if="!items || items.length === 0" class="p-12">
      <EmptyState
        title="No Loan Types Found"
        description="No loan type records match your current filters. Click 'Add Loan Type' to create one."
        icon="mdi mdi-bank-outline"
      />
    </div>

    <div v-else class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 font-semibold uppercase text-xs tracking-wider border-b border-slate-200/80 dark:border-slate-700">
            <th class="px-6 py-4">Code</th>
            <th class="px-6 py-4">Description</th>
            <th class="px-6 py-4">Type</th>
            <th class="px-6 py-4">Mode</th>
            <th class="px-6 py-4">Transaction Type</th>
            <th class="px-6 py-4 text-center">Priority</th>
            <th class="px-6 py-4 text-center">Status</th>
            <th class="px-6 py-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/60 dark:divide-slate-700/60 text-slate-700 dark:text-slate-300">
          <tr
            v-for="item in items"
            :key="item.id || item.code"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150 group"
          >
            <!-- Code -->
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-700/70 text-slate-800 dark:text-slate-200 border border-slate-200/60 dark:border-slate-600/50">
                {{ item.code }}
              </span>
            </td>

            <!-- Description -->
            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">
              {{ item.desc || item.ltypes_desc }}
            </td>

            <!-- Type Badge -->
            <td class="px-6 py-4 whitespace-nowrap">
              <span
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border"
                :class="getTypeBadgeClass(item.type)"
              >
                <i class="mdi text-xs" :class="getTypeIconClass(item.type)"></i>
                {{ item.typename || getTypeLabel(item.type) }}
              </span>
            </td>

            <!-- Loan Mode -->
            <td class="px-6 py-4 whitespace-nowrap text-slate-600 dark:text-slate-300">
              {{ item.loan_mode || item.mode || '-' }}
            </td>

            <!-- Transaction Type -->
            <td class="px-6 py-4 whitespace-nowrap text-slate-800 dark:text-slate-200 font-medium">
              {{ item.trans_type || '-' }}
            </td>

            <!-- Priority -->
            <td class="px-6 py-4 whitespace-nowrap text-center text-slate-600 dark:text-slate-400 font-mono">
              {{ item.priority ?? '-' }}
            </td>

            <!-- Global StatusBadge Component -->
            <td class="px-6 py-4 whitespace-nowrap text-center">
              <StatusBadge
                :status="item.status === 1 ? 'active' : 'disabled'"
                :customLabel="item.statname || (item.status === 1 ? 'Active' : 'Disabled')"
              />
            </td>

            <!-- Actions -->
            <td class="px-6 py-4 whitespace-nowrap text-right">
              <div class="flex items-center justify-end gap-1 opacity-90 group-hover:opacity-100 transition-opacity">
                <button
                  @click="$emit('edit', item)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/40 transition-colors"
                  title="Edit Loan Type"
                >
                  <i class="mdi mdi-pencil-outline text-lg"></i>
                </button>

                <button
                  @click="$emit('delete', item)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors"
                  title="Delete Loan Type"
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
import type { LoanTypeRow } from '../types/types.loan_types';

defineProps<{
  items: LoanTypeRow[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', item: LoanTypeRow): void;
  (e: 'delete', item: LoanTypeRow): void;
}>();

function getTypeLabel(type: number): string {
  switch (Number(type)) {
    case 1:
      return 'Government';
    case 2:
      return 'Company';
    case 3:
      return 'Third Party';
    default:
      return 'Unknown';
  }
}

function getTypeBadgeClass(type: number): string {
  switch (Number(type)) {
    case 1:
      return 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800';
    case 2:
      return 'bg-cyan-50 dark:bg-cyan-950/40 text-cyan-700 dark:text-cyan-300 border-cyan-200 dark:border-cyan-800';
    case 3:
      return 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800';
    default:
      return 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-600';
  }
}

function getTypeIconClass(type: number): string {
  switch (Number(type)) {
    case 1:
      return 'mdi-bank-outline';
    case 2:
      return 'mdi-domain';
    case 3:
      return 'mdi-account-group-outline';
    default:
      return 'mdi-help-circle-outline';
  }
}
</script>
