<template>
  <div class="grow flex flex-col">
    <TableSkeleton v-if="isLoading && rows.length === 0" :columns="totalColumnCount" :rows="6" :has-avatar="true" />

    <template v-else>
      <div class="relative grow flex flex-col">
        <!-- Refetch overlay (period change / filter-driven refetch while rows already exist) -->
        <div v-if="isLoading"
          class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
          <div class="flex flex-col items-center gap-3">
            <div class="w-10 h-10 rounded-full border-4 border-blue-500/20 border-t-blue-500 border-r-blue-500 animate-spin"></div>
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Report...</span>
          </div>
        </div>

        <simplebar style="max-height: 580px; overflow-y: auto;" class="grow">
          <div class="overflow-x-auto min-w-full cursor-grab active:cursor-grabbing select-none scrollbar-thin">
            <table class="min-w-full border-collapse text-left">
              <thead>
                <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 text-[10.5px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                  <th class="py-3.5 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" :rowspan="headerRowspan">Employee</th>
                  <th class="py-3.5 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" :rowspan="headerRowspan">Employment Type</th>
                  <th v-for="col in leadingColumns" :key="col.key" :rowspan="headerRowspan"
                    :class="['py-3.5 px-4 text-right border-r border-slate-200/50 dark:border-slate-800', getAccentClasses(col.accent).text, getAccentClasses(col.accent).bg]">
                    {{ col.label }}
                  </th>
                  <th v-for="group in groups" :key="group.key"
                    :class="['py-2.5 px-4 border-b-2 text-center font-black', getAccentClasses(group.accent).header, getAccentClasses(group.accent).border]"
                    :colspan="group.columns.length">
                    {{ group.label }}
                  </th>
                  <th class="py-3.5 px-4 text-center" :rowspan="headerRowspan">Status</th>
                </tr>
                <tr v-if="hasGroups"
                  class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 text-[9.5px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                  <template v-for="group in groups" :key="group.key">
                    <th v-for="col in group.columns" :key="col.key"
                      :class="['py-2 px-2 text-right border-r border-slate-100 dark:border-slate-800/50', getAccentClasses(group.accent).bg]"
                      :title="col.title || col.label">
                      {{ col.label }}
                    </th>
                  </template>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-[13px]">
                <tr v-for="emp in rows" :key="emp.empid"
                  class="even:bg-slate-50/40 dark:even:bg-slate-800/20 hover:bg-blue-50/40 dark:hover:bg-blue-950/10 transition-colors group">
                  <!-- Employee -->
                  <td class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 sticky left-0 bg-white dark:bg-slate-800 group-even:bg-slate-50/40 dark:group-even:bg-slate-800/20 z-10">
                    <div class="flex items-center gap-2.5">
                      <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center font-bold text-white uppercase shadow-sm shrink-0 text-sm">
                        {{ emp.fullname.charAt(0) }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-bold text-[13px] text-slate-900 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors truncate">
                          {{ emp.fullname }}
                        </p>
                        <div class="flex items-center gap-1.5 mt-0.5 text-[10.5px] text-slate-500 dark:text-slate-400 truncate">
                          <span class="text-blue-600 dark:text-blue-400 font-semibold">{{ emp.empid }}</span>
                          <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600 shrink-0"></span>
                          <span class="max-w-[120px] truncate">{{ emp.position }}</span>
                          <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600 shrink-0"></span>
                          <span class="max-w-[100px] truncate">{{ emp.unit }}</span>
                        </div>
                      </div>
                    </div>
                  </td>

                  <!-- Employment Type -->
                  <td class="py-3 px-4 border-r border-slate-100 dark:border-slate-800/30 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                    {{ emp.employee_type }}
                  </td>

                  <!-- Leading metric columns -->
                  <td v-for="col in leadingColumns" :key="col.key"
                    class="py-3 px-4 text-right font-mono tabular-nums border-r border-slate-100 dark:border-slate-800/30"
                    :class="cellValue(emp, col) > 0 ? [getAccentClasses(col.accent).text, 'font-bold'] : 'text-slate-400 dark:text-slate-500'">
                    {{ cellDisplay(emp, col) }}
                  </td>

                  <!-- Breakdown group columns -->
                  <template v-for="group in groups" :key="group.key">
                    <td v-for="col in group.columns" :key="col.key"
                      class="py-3 px-2 text-right font-mono tabular-nums border-r border-slate-100 dark:border-slate-800/30"
                      :class="cellValue(emp, col) > 0 ? 'text-slate-800 dark:text-slate-200 font-semibold' : 'text-slate-300 dark:text-slate-500'">
                      {{ cellDisplay(emp, col) }}
                    </td>
                  </template>

                  <!-- Status -->
                  <td class="py-3 px-4 text-center whitespace-nowrap">
                    <div class="inline-flex items-center gap-1">
                      <i v-if="statusPresentation(emp).showLockIcon" class="mdi mdi-lock text-xs text-slate-500 dark:text-slate-400"></i>
                      <StatusBadge :status="statusPresentation(emp).status" :customLabel="statusPresentation(emp).customLabel" />
                    </div>
                  </td>
                </tr>

                <tr v-if="rows.length === 0">
                  <td :colspan="totalColumnCount" class="p-0">
                    <EmptyState title="No Records Found" description="No records match your current search or filter criteria."
                      icon="mdi mdi-account-question-outline" />
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </simplebar>
      </div>
    </template>

    <!-- Pagination Footer -->
    <div v-if="totalItems > 0"
      class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
        <select :value="perPage" @change="$emit('update:perPage', Number(($event.target as HTMLSelectElement).value))"
          class="h-9 px-2.5 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-blue-500 transition-colors shadow-sm cursor-pointer">
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
      </div>
      <div class="flex-1 w-full sm:order-2 order-1">
        <Pagination :data="paginationData" :currentPage="currentPage" :totalPages="totalPages" :limit="3"
          :isLoading="isLoading" @page-changed="(page: number) => $emit('page-changed', page)" />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
// StatusBadge, EmptyState, TableSkeleton, Pagination are globally registered (see project-profile.md) — no import needed.
import simplebar from 'simplebar-vue';
import { getAccentClasses, getColumnValue, formatNumber, getProcessingStatusPresentation } from '../utils/timesheet_reports.utils';
import type { EmployeeReportRow, ColumnDef, ColumnGroup } from '../types/types.timesheet_reports';

const props = defineProps<{
  rows: EmployeeReportRow[];
  leadingColumns: ColumnDef[];
  groups: ColumnGroup[];
  isLoading: boolean;
  currentPage: number;
  totalPages: number;
  perPage: number;
  paginationData: { from: number; to: number; total: number };
}>();

defineEmits(['page-changed', 'update:perPage']);

const hasGroups = computed(() => props.groups.length > 0);
const headerRowspan = computed(() => (hasGroups.value ? 2 : 1));
const totalItems = computed(() => props.paginationData.total);

const totalColumnCount = computed(() => {
  const groupColumnCount = props.groups.reduce((sum, g) => sum + g.columns.length, 0);
  // Employee + Employment Type + Status = 3
  return 3 + props.leadingColumns.length + groupColumnCount;
});

function cellValue(row: EmployeeReportRow, col: ColumnDef): number {
  return getColumnValue(row, col.key, col.value);
}

function cellDisplay(row: EmployeeReportRow, col: ColumnDef): string {
  return col.format ? col.format(row) : formatNumber(cellValue(row, col));
}

function statusPresentation(row: EmployeeReportRow) {
  return getProcessingStatusPresentation(row.processing_status);
}
</script>

<style scoped></style>
