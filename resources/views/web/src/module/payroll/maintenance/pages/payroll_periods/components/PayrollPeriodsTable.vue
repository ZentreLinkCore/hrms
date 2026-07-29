<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl shadow-sm overflow-hidden transition-all">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
            <th class="py-3.5 px-4">Period #</th>
            <th class="py-3.5 px-4">Cutoff Range</th>
            <th class="py-3.5 px-4">Pay Date</th>
            <th class="py-3.5 px-4">Type</th>
            <th class="py-3.5 px-4 text-center">Month / Year End</th>
            <th class="py-3.5 px-4 text-center">Contribution</th>
            <th class="py-3.5 px-4 text-center">TK Status</th>
            <th class="py-3.5 px-4 text-center">Pay Status</th>
            <th class="py-3.5 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs">
          <!-- Loading skeleton -->
          <tr v-if="isLoading">
            <td colspan="9" class="py-8">
              <TableSkeleton :columns="9" :rows="5" />
            </td>
          </tr>

          <!-- Empty state -->
          <tr v-else-if="!rows || rows.length === 0">
            <td colspan="9" class="py-12 text-center">
              <EmptyState
                icon="mdi-calendar-range"
                title="No Payroll Periods Found"
                description="No cutoff period records match your search or filter criteria."
              />
            </td>
          </tr>

          <!-- Rows -->
          <tr
            v-else
            v-for="row in rows"
            :key="row.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Period # -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold text-xs border border-cyan-100 dark:border-cyan-800/50 shrink-0">
                  <i class="mdi mdi-calendar-clock"></i>
                </div>
                <span class="font-bold text-slate-900 dark:text-white">Period {{ row.period }}</span>
              </div>
            </td>

            <!-- Cutoff Range -->
            <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300 font-medium">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-700/80 font-medium text-xs text-slate-800 dark:text-slate-200 whitespace-nowrap">
                <i class="mdi mdi-calendar-range text-slate-400"></i>
                <span>{{ formatDate(row.period_start) }}</span>
                <span class="text-slate-400 font-bold px-0.5">–</span>
                <span>{{ formatDate(row.period_end) }}</span>
              </span>
            </td>

            <!-- Pay Date -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/80 dark:border-cyan-800/80 font-semibold text-xs whitespace-nowrap">
                <i class="mdi mdi-cash-check text-cyan-600 dark:text-cyan-400"></i>
                <span>{{ formatDate(row.paydate) }}</span>
              </span>
            </td>

            <!-- Period Type -->
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300 font-medium">
              <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                {{ formatPeriodType(row.period_type) }}
              </span>
            </td>

            <!-- Month / Year End -->
            <td class="py-3.5 px-4 text-center space-x-1">
              <span
                v-if="Boolean(row.month_end)"
                class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/50 inline-block"
              >
                Month-End
              </span>
              <span
                v-if="Boolean(row.year_end)"
                class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50 inline-block"
              >
                Year-End
              </span>
              <span v-if="!Boolean(row.month_end) && !Boolean(row.year_end)" class="text-slate-400 text-[11px]">-</span>
            </td>

            <!-- Contribution -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="getContributionBadge(row.hascontri).label"
                :label="getContributionBadge(row.hascontri).label"
                :variant="getContributionBadge(row.hascontri).variant"
              />
            </td>

            <!-- TK Process Status (Read-only Gate) -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(row.tk_process_status) === 1 ? 'Closed' : 'Open'"
                :label="Number(row.tk_process_status) === 1 ? 'Closed' : 'Open'"
                :variant="Number(row.tk_process_status) === 1 ? 'danger' : 'info'"
              />
            </td>

            <!-- Pay Process Status (Read-only Gate) -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(row.pay_process_status) === 1 ? 'Closed' : 'Open'"
                :label="Number(row.pay_process_status) === 1 ? 'Closed' : 'Open'"
                :variant="Number(row.pay_process_status) === 1 ? 'danger' : 'success'"
              />
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-right">
              <div class="flex items-center justify-end gap-1.5">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Payroll Period"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-pencil text-base"></i>
                </button>
                <button
                  @click="$emit('delete', row)"
                  title="Delete Payroll Period"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors cursor-pointer"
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
import type { PayPeriodItem } from '../types/types.payroll_periods';
import { formatDate } from '@/src/utils/dateFormatter';

defineProps<{
  rows: PayPeriodItem[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: PayPeriodItem): void;
  (e: 'delete', row: PayPeriodItem): void;
}>();

function formatPeriodType(type: number | string) {
  if (type == 1 || type === '1') return '1st Half';
  if (type == 2 || type === '2') return '2nd Half';
  if (type == 3 || type === '3') return 'Monthly';
  return type || '1st Half';
}

function getContributionBadge(hascontri: number | string | boolean) {
  if (hascontri == 1 || hascontri === '1') {
    return { label: 'No Contri', variant: 'neutral' as const };
  }
  if (hascontri == 2 || hascontri === '2') {
    return { label: 'Has Contri', variant: 'success' as const };
  }
  return Boolean(hascontri)
    ? { label: 'Has Contri', variant: 'success' as const }
    : { label: 'No Contri', variant: 'neutral' as const };
}
</script>
