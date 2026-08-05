<template>
  <div class="relative rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
    <div v-if="isLoading" class="absolute top-0 left-0 right-0 h-1 bg-blue-500/20 overflow-hidden z-20">
      <div class="h-full bg-blue-600 dark:bg-blue-500 animate-pulse w-full"></div>
    </div>

    <div
      class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar-thin flex-1 transition-opacity duration-200"
      :class="{ 'opacity-50 pointer-events-none': isLoading }"
      @mousedown="$emit('start-drag', $event)"
    >
      <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300" :style="{ minWidth: tableMinWidth }">
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
          <tr>
            <th rowspan="3" class="py-3.5 px-4 w-[130px] align-bottom">Doc #</th>
            <th rowspan="3" class="py-3.5 px-4 align-bottom">Filer</th>
            <th rowspan="3" class="py-3.5 px-4 w-[100px] align-bottom">Start Time</th>
            <th rowspan="3" class="py-3.5 px-4 w-[100px] align-bottom">End Time</th>
            <th rowspan="3" class="py-3.5 px-4 w-[170px] align-bottom">Holiday Type</th>
            <th rowspan="3" class="py-3.5 px-4 w-[120px] align-bottom">Date Filed</th>
            <th rowspan="3" class="py-3.5 px-4 w-[120px] align-bottom">Date Approved</th>
            <template v-for="section in SECTIONS" :key="`sec-head-${section.prefix}`">
              <th
                v-if="getSectionColspan(section.prefix) > 0"
                :colspan="getSectionColspan(section.prefix)"
                :class="['py-2 px-4 text-center border-b border-slate-200/60 dark:border-slate-700', section.headerBg]"
              >
                {{ section.title }}
              </th>
            </template>
            <th rowspan="3" class="py-3.5 px-4 w-[100px] align-bottom">Status</th>
            <th rowspan="3" class="py-3.5 px-4 w-[70px] text-right align-bottom">Actions</th>
          </tr>
          <tr>
            <template v-for="section in SECTIONS" :key="`grp-${section.prefix}`">
              <th
                v-if="getUnitColspan(section.prefix, 'days') > 0"
                :colspan="getUnitColspan(section.prefix, 'days')"
                class="py-2 px-3 text-center"
              >
                Days
              </th>
              <th
                v-if="getUnitColspan(section.prefix, 'hrs') > 0"
                :colspan="getUnitColspan(section.prefix, 'hrs')"
                class="py-2 px-3 text-center"
              >
                Time
              </th>
            </template>
          </tr>
          <tr>
            <template v-for="section in SECTIONS" :key="`lbl-${section.prefix}`">
              <template v-for="b in BUCKETS" :key="`${section.prefix}-days-${b.key}`">
                <th
                  v-if="isColVisible(section.prefix, b.key, 'days')"
                  class="py-2 px-3 text-right whitespace-nowrap"
                >
                  {{ b.label }}
                </th>
              </template>
              <template v-for="b in BUCKETS" :key="`${section.prefix}-time-${b.key}`">
                <th
                  v-if="isColVisible(section.prefix, b.key, 'hrs')"
                  class="py-2 px-3 text-right whitespace-nowrap"
                >
                  {{ b.label }}
                </th>
              </template>
            </template>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <template v-if="records && records.length > 0">
            <tr v-for="row in records" :key="row.id" class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150">
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-slate-700 px-2 py-1 text-[11px] font-bold font-mono text-blue-600 dark:text-blue-400">
                  <i class="mdi mdi-file-document-outline"></i>
                  {{ row.docnumber }}
                </span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="font-bold text-slate-900 dark:text-white">{{ row.fullname }}</div>
                <div class="text-[11px] text-slate-400 font-mono">{{ row.empid }} • {{ row.unit }}</div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap font-mono">{{ row.stime || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap font-mono">{{ row.etime || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 dark:bg-amber-950/40 px-2 py-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40">
                  {{ row.holiday_type || 'Regular Day' }}
                </span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">{{ row.created_at || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">{{ row.date_approve || '—' }}</td>

              <template v-for="section in SECTIONS" :key="`vals-${section.prefix}`">
                <template v-for="b in BUCKETS" :key="`${section.prefix}-d-${b.key}`">
                  <td
                    v-if="isColVisible(section.prefix, b.key, 'days')"
                    class="py-3.5 px-3 text-right font-mono"
                  >
                    {{ formatBucket(row, section.prefix, b.key, 'days') }}
                  </td>
                </template>
                <template v-for="b in BUCKETS" :key="`${section.prefix}-t-${b.key}`">
                  <td
                    v-if="isColVisible(section.prefix, b.key, 'hrs')"
                    class="py-3.5 px-3 text-right font-mono"
                  >
                    {{ formatBucket(row, section.prefix, b.key, 'hrs') }}
                  </td>
                </template>
              </template>

              <td class="py-3.5 px-4 whitespace-nowrap">
                <StatusBadge :status="getStatusKey(row.status)" :customLabel="row.status_label" />
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap text-right">
                <button
                  type="button"
                  @click="$emit('view-details', row)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/40 dark:hover:text-blue-400 transition-colors cursor-pointer"
                  title="View Application Details"
                >
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>
              </td>
            </tr>
          </template>
          <template v-else>
            <tr>
              <td :colspan="totalTableColspan" class="p-0">
                <EmptyState
                  title="No Overtime Adjustments Found"
                  description="No overtime records match your current search or filter criteria."
                  icon="mdi mdi-clock-fast"
                />
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>

    <div class="px-4 py-2 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
      <Pagination
        :currentPage="currentPage"
        :totalPages="totalPages"
        :data="paginationData"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { TimesheetAdjustmentRecord } from '../../types/types.timesheet_adjustment';

const props = defineProps<{
  records: TimesheetAdjustmentRecord[];
  currentPage: number;
  totalItems: number;
  itemsPerPage: number;
  isLoading?: boolean;
}>();

defineEmits(['start-drag', 'view-details', 'page-changed']);

const BUCKETS = [
  { key: 'reg', label: 'Reg' },
  { key: 'rd', label: 'RD' },
  { key: 'lh', label: 'LH' },
  { key: 'lhrd', label: 'RD-LH' },
  { key: 'sh', label: 'SH' },
  { key: 'shrd', label: 'RD-SH' },
  { key: 'lsh', label: 'LSH' },
  { key: 'lshrd', label: 'RD-LSH' },
  { key: 'dlh', label: 'DLH' },
  { key: 'dlhrd', label: 'RD-DLH' },
  { key: 'dsh', label: 'DSH' },
  { key: 'dshrd', label: 'RD-DSH' },
];

const SECTIONS = [
  { prefix: 'ot', title: 'Overtime', headerBg: 'bg-blue-50/60 dark:bg-blue-950/30' },
  { prefix: 'npot', title: 'Night Premium Overtime', headerBg: 'bg-indigo-50/60 dark:bg-indigo-950/30' },
];

/**
  * Hide column if the whole column (total across all rows) is 0.00,
  * exactly matching TimesheetSummaryTable.vue logic.
  */
function isColVisible(prefix: string, bucketKey: string, unit: 'days' | 'hrs'): boolean {
  if (!Array.isArray(props.records) || props.records.length === 0) return false;
  return props.records.some(row => {
    const val = parseFloat((row as unknown as Record<string, any>)[`${prefix}_${bucketKey}_${unit}`]);
    return !isNaN(val) && val > 0;
  });
}

function getUnitColspan(prefix: string, unit: 'days' | 'hrs'): number {
  return BUCKETS.filter(b => isColVisible(prefix, b.key, unit)).length;
}

function getSectionColspan(prefix: string): number {
  return getUnitColspan(prefix, 'days') + getUnitColspan(prefix, 'hrs');
}

const totalActiveColumns = computed(() => {
  return SECTIONS.reduce((acc, section) => acc + getSectionColspan(section.prefix), 0);
});

const totalTableColspan = computed(() => {
  return 7 + totalActiveColumns.value + 2;
});

const tableMinWidth = computed(() => {
  if (totalActiveColumns.value === 0) return '100%';
  const baseWidth = 850;
  const colWidth = 70;
  return `${baseWidth + totalActiveColumns.value * colWidth}px`;
});

const totalPages = computed(() => Math.max(1, Math.ceil(props.totalItems / props.itemsPerPage)));

const paginationData = computed(() => ({
  from: props.totalItems === 0 ? 0 : (props.currentPage - 1) * props.itemsPerPage + 1,
  to: Math.min(props.currentPage * props.itemsPerPage, props.totalItems),
  total: props.totalItems,
}));

function formatBucket(row: TimesheetAdjustmentRecord, prefix: string, bucketKey: string, unit: 'days' | 'hrs'): string {
  const value = (row as unknown as Record<string, number | undefined>)[`${prefix}_${bucketKey}_${unit}`];
  return (value ?? 0).toFixed(2);
}

function getStatusKey(status: number): 'pending' | 'approved' | 'rejected' {
  if (status === 1) return 'approved';
  if (status === 2) return 'rejected';
  return 'pending';
}
</script>

