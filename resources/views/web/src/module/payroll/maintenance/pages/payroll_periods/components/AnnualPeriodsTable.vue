<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl shadow-sm overflow-hidden transition-all">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/60 dark:border-slate-700/60 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
            <th class="py-3.5 px-4">Year</th>
            <th class="py-3.5 px-4">Annual Coverage Period</th>
            <th class="py-3.5 px-4">13th Month Pay Date</th>
            <th class="py-3.5 px-4 text-center">13th Month Status</th>
            <th class="py-3.5 px-4">Year-End Pay Date</th>
            <th class="py-3.5 px-4 text-center">Year-End Status</th>
            <th class="py-3.5 px-4 text-center">Status</th>
            <th class="py-3.5 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs">
          <!-- Loading skeleton -->
          <tr v-if="isLoading">
            <td colspan="8" class="py-8">
              <TableSkeleton :columns="8" :rows="5" />
            </td>
          </tr>

          <!-- Empty state -->
          <tr v-else-if="!rows || rows.length === 0">
            <td colspan="8" class="py-12 text-center">
              <EmptyState
                icon="mdi-calendar-multiselect"
                title="No Annual Periods Found"
                description="No annual period records match your search or filter criteria."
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
            <!-- Year -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center font-bold text-xs border border-cyan-100 dark:border-cyan-800/50 shrink-0">
                  <i class="mdi mdi-calendar-star"></i>
                </div>
                <span class="font-bold text-slate-900 dark:text-white text-sm">{{ row.year }}</span>
              </div>
            </td>

            <!-- Coverage Period -->
            <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300 font-medium">
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-700/80 font-medium text-xs text-slate-800 dark:text-slate-200 whitespace-nowrap">
                <i class="mdi mdi-calendar-range text-slate-400"></i>
                <span>{{ formatDate(row.period_start) }}</span>
                <span class="text-slate-400 font-bold px-0.5">–</span>
                <span>{{ formatDate(row.period_end) }}</span>
              </span>
            </td>

            <!-- 13th Month Pay Date -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <span v-if="row.paydate_13th" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200/80 dark:border-cyan-800/80 font-semibold text-xs whitespace-nowrap">
                <i class="mdi mdi-cash-check text-cyan-600 dark:text-cyan-400"></i>
                <span>{{ formatDate(row.paydate_13th) }}</span>
              </span>
              <span v-else class="text-slate-400 text-[11px] italic">Not Set</span>
            </td>

            <!-- 13th Month Process Status -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(row.pay_process_status_13th) === 1 ? 'Closed' : 'Open'"
                :label="Number(row.pay_process_status_13th) === 1 ? 'Closed' : 'Open'"
                :variant="Number(row.pay_process_status_13th) === 1 ? 'danger' : 'info'"
              />
            </td>

            <!-- Year-End Pay Date -->
            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">
              <span v-if="row.paydate_yearend" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200/80 dark:border-purple-800/80 font-semibold text-xs whitespace-nowrap">
                <i class="mdi mdi-file-certificate text-purple-600 dark:text-purple-400"></i>
                <span>{{ formatDate(row.paydate_yearend) }}</span>
              </span>
              <span v-else class="text-slate-400 text-[11px] italic">Not Set</span>
            </td>

            <!-- Year-End Process Status -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(row.pay_process_status_yearend) === 1 ? 'Closed' : 'Open'"
                :label="Number(row.pay_process_status_yearend) === 1 ? 'Closed' : 'Open'"
                :variant="Number(row.pay_process_status_yearend) === 1 ? 'danger' : 'success'"
              />
            </td>

            <!-- Status -->
            <td class="py-3.5 px-4 text-center">
              <StatusBadge
                :status="Number(row.status) === 1 ? 'Active' : 'Inactive'"
                :label="Number(row.status) === 1 ? 'Active' : 'Inactive'"
                :variant="Number(row.status) === 1 ? 'success' : 'neutral'"
              />
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-right">
              <div class="flex items-center justify-end gap-1.5">
                <button
                  @click="$emit('edit', row)"
                  title="Edit Annual Period"
                  class="p-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors cursor-pointer"
                >
                  <i class="mdi mdi-pencil text-base"></i>
                </button>
                <button
                  @click="$emit('delete', row)"
                  title="Delete Annual Period"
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
import type { AnnualPeriodItem } from '../types/types.payroll_periods';
import { formatDate } from '@/src/utils/dateFormatter';

defineProps<{
  rows: AnnualPeriodItem[];
  isLoading: boolean;
}>();

defineEmits<{
  (e: 'edit', row: AnnualPeriodItem): void;
  (e: 'delete', row: AnnualPeriodItem): void;
}>();
</script>
