<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[360px]">
    <!-- Sub-header -->
    <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Eligible Employees &amp; Share Preview</h5>
        <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
          {{ pagination.total }} eligible
        </span>
      </div>
      <div class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
        <span class="uppercase tracking-wider mr-1">Method:</span>
        <span class="font-bold text-slate-700 dark:text-slate-200 capitalize">{{ method }}</span>
      </div>
    </div>

    <!-- Table -->
    <TableSkeleton v-if="isLoading" :cols="5" :rows="6" class="p-4" />

    <div v-else-if="rows.length > 0" class="overflow-x-auto flex-1">
      <table class="w-full text-left border-collapse min-w-[720px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="py-3 px-4">Employee</th>
            <th class="py-3 px-4">Unit / Position</th>
            <th class="py-3 px-4 text-center">Weight</th>
            <th class="py-3 px-4 text-right">Share %</th>
            <th class="py-3 px-4 text-right">Computed Share</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="emp in rows"
            :key="emp.idacct"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</div>
              <div class="text-[11px] font-mono text-slate-400">{{ emp.empid }}</div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-medium text-slate-700 dark:text-slate-300">{{ emp.unit }}</div>
              <div class="text-[11px] text-slate-400">{{ emp.position }}</div>
            </td>
            <td class="py-3.5 px-4 text-center">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 dark:bg-slate-700/60 rounded-lg font-bold font-mono">
                {{ formatWeight(emp.weight) }}
              </span>
            </td>
            <td class="py-3.5 px-4 text-right font-mono text-slate-500 dark:text-slate-400">
              {{ sharePercent(emp.weight) }}
            </td>
            <td class="py-3.5 px-4 text-right font-bold font-mono text-sm text-slate-900 dark:text-white">
              {{ formatCurrency(emp.share) }}
            </td>
          </tr>
        </tbody>
        <!-- Totals row: must equal the pool (reconciled remainder) -->
        <tfoot>
          <tr class="border-t-2 border-slate-200 dark:border-slate-600 bg-slate-50/80 dark:bg-slate-900/40 text-xs font-bold">
            <td class="py-3 px-4 text-slate-700 dark:text-slate-200" colspan="2">
              Totals ({{ pagination.total }} employees)
            </td>
            <td class="py-3 px-4 text-center font-mono text-slate-700 dark:text-slate-200">{{ formatWeight(totalWeight) }}</td>
            <td class="py-3 px-4 text-right font-mono text-slate-500 dark:text-slate-400">100%</td>
            <td class="py-3 px-4 text-right">
              <div class="font-mono text-sm text-slate-900 dark:text-white">{{ formatCurrency(distributedTotal) }}</div>
              <div
                class="text-[10px] font-semibold mt-0.5"
                :class="isReconciled ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400'"
              >
                <i :class="isReconciled ? 'mdi mdi-check-circle-outline' : 'mdi mdi-alert-outline'"></i>
                Pool {{ formatCurrency(poolAmount) }}
              </div>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      class="flex-1"
      title="No Eligible Employees"
      :description="emptyDescription"
      icon="mdi-account-off-outline"
    />

    <!-- Pagination -->
    <div v-if="pagination.total > 0" class="mt-auto px-5 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
      <Pagination
        :data="{ from: pagination.from, to: pagination.to, total: pagination.total }"
        :currentPage="pagination.currentPage"
        :totalPages="pagination.lastPage"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { EligibleShare, ServiceChargeMethod } from '../types/types.service_charges';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  rows: EligibleShare[];
  method: ServiceChargeMethod;
  totalWeight: number;
  distributedTotal: number;
  poolAmount: number;
  isLoading: boolean;
  pagination: { from: number; to: number; total: number; currentPage: number; lastPage: number };
}>();

defineEmits<{
  (e: 'page-changed', page: number): void;
}>();

function formatWeight(w: number): string {
  return props.method === 'hours'
    ? `${Number(w).toLocaleString('en-US', { maximumFractionDigits: 2 })}h`
    : Number(w).toLocaleString('en-US');
}

function sharePercent(weight: number): string {
  if (props.totalWeight <= 0) return '0%';
  return `${((weight / props.totalWeight) * 100).toFixed(1)}%`;
}

// Σ shares must equal pool exactly (spec §6). Tolerance for float display noise.
const isReconciled = computed(() =>
  props.poolAmount > 0 && Math.abs(props.distributedTotal - props.poolAmount) < 0.005
);

const emptyDescription = computed(() =>
  props.poolAmount > 0
    ? 'No employees with an active service-charge status (sc_stat) were found for this period.'
    : 'Select a pay period and enter a pool amount to preview each eligible employee\'s share.'
);
</script>
