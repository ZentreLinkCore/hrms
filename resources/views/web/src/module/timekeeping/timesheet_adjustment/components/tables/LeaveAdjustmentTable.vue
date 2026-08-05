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
      <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 min-w-[1150px]">
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
          <tr>
            <th class="py-3.5 px-4 w-[130px]">Doc #</th>
            <th class="py-3.5 px-4">Filer</th>
            <th class="py-3.5 px-4 w-[160px]">Leave Name</th>
            <th class="py-3.5 px-4 w-[120px]">Date Filed</th>
            <th class="py-3.5 px-4 w-[120px]">Date Approved</th>
            <th class="py-3.5 px-4 w-[100px]">Leave Time Start</th>
            <th class="py-3.5 px-4 w-[100px]">Leave Time End</th>
            <th class="py-3.5 px-4 w-[90px]">Type</th>
            <th class="py-3.5 px-4 w-[100px] text-right">Absent (Days)</th>
            <th class="py-3.5 px-4 w-[100px]">Status</th>
            <th class="py-3.5 px-4 w-[70px] text-right">Actions</th>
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
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span
                  class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold border"
                  :style="row.leave_color ? { color: row.leave_color, borderColor: row.leave_color + '40', backgroundColor: row.leave_color + '14' } : undefined"
                >
                  <span v-if="row.leave_alias">{{ row.leave_alias }} •</span>
                  {{ row.leave_type || 'Leave' }}
                </span>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">{{ row.created_at || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">{{ row.date_approve || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap font-mono">{{ row.stime || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap font-mono">{{ row.etime || '—' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span
                  :class="[
                    'inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-bold border',
                    row.leave_paid
                      ? 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800/40'
                      : 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600'
                  ]"
                >
                  {{ row.leave_paid ? 'Paid' : 'Unpaid' }}
                </span>
              </td>
              <td class="py-3.5 px-4 text-right font-semibold">{{ Number(row.days ?? 0).toFixed(2) }}</td>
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
              <td colspan="11" class="p-0">
                <EmptyState
                  title="No Leave Filings Found"
                  description="No leave records match your current search or filter criteria."
                  icon="mdi mdi-calendar-remove-outline"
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

const totalPages = computed(() => Math.max(1, Math.ceil(props.totalItems / props.itemsPerPage)));

const paginationData = computed(() => ({
  from: props.totalItems === 0 ? 0 : (props.currentPage - 1) * props.itemsPerPage + 1,
  to: Math.min(props.currentPage * props.itemsPerPage, props.totalItems),
  total: props.totalItems,
}));

function getStatusKey(status: number): 'pending' | 'approved' | 'rejected' {
  if (status === 1) return 'approved';
  if (status === 2) return 'rejected';
  return 'pending';
}
</script>
