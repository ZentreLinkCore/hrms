<template>
  <div class="relative rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
    <!-- Top Loading Indicator Accent Bar -->
    <div v-if="isLoading" class="absolute top-0 left-0 right-0 h-1 bg-blue-500/20 overflow-hidden z-20">
      <div class="h-full bg-blue-600 dark:bg-blue-500 animate-pulse w-full"></div>
    </div>

    <!-- Wide Table Container with Drag-to-Scroll -->
    <div
      class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar-thin flex-1 transition-opacity duration-200"
      :class="{ 'opacity-50 pointer-events-none': isLoading }"
      @mousedown="$emit('start-drag', $event)"
    >
      <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300 min-w-[900px]">
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/60 dark:border-slate-700">
          <tr>
            <th class="py-3.5 px-4 w-[130px]">Doc #</th>
            <th class="py-3.5 px-4 w-[160px]">Category</th>
            <th class="py-3.5 px-4">Filer</th>
            <th class="py-3.5 px-4 w-[110px]">Affected Date</th>
            <th class="py-3.5 px-4">Remarks / Reason</th>
            <th class="py-3.5 px-4 w-[110px]">Status</th>
            <th class="py-3.5 px-4 w-[140px]">Filing Date</th>
            <th class="py-3.5 px-4 w-[70px] text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <template v-if="records && records.length > 0">
            <tr
              v-for="row in records"
              :key="row.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150 group"
            >
              <!-- 1. Document # -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-slate-700 px-2 py-1 text-[11px] font-bold font-mono text-blue-600 dark:text-blue-400">
                  <i class="mdi mdi-file-document-outline"></i>
                  {{ row.docnumber || `ADJ-${String(row.id).padStart(6, '0')}` }}
                </span>
              </td>

              <!-- 2. Category Badge -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span
                  :class="[
                    'inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold uppercase border',
                    getCategoryBadgeClass(row.category)
                  ]"
                >
                  {{ row.category_label || row.category }}
                </span>
              </td>

              <!-- 3. Filer Info -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">{{ row.fullname }}</div>
                  <div class="text-[11px] text-slate-400 dark:text-slate-400 font-mono flex items-center gap-1">
                    <span>{{ row.empid }}</span>
                    <span>•</span>
                    <span>{{ row.unit }}</span>
                  </div>
                </div>
              </td>

              <!-- 4. Affected Date -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200">
                  <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                  <span>{{ row.date }}</span>
                </div>
              </td>

              <!-- 5. Remarks -->
              <td class="py-3.5 px-4">
                <span class="max-w-xs truncate block text-slate-500 dark:text-slate-400">
                  {{ row.remarks || '—' }}
                </span>
              </td>

              <!-- 6. Status Badge -->
              <td class="py-3.5 px-4 whitespace-nowrap">
                <StatusBadge
                  :status="getStatusKey(row.status)"
                  :customLabel="getStatusLabel(row.status)"
                />
              </td>

              <!-- 7. Filing Date -->
              <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 dark:text-slate-400">
                {{ row.created_at || '—' }}
              </td>

              <!-- 8. Actions -->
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
              <td colspan="8" class="p-0">
                <EmptyState
                  title="No Timesheet Adjustments Found"
                  description="No adjustment records match your current search or filter criteria."
                  icon="mdi mdi-tune-vertical"
                />
              </td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>

    <!-- Table Footer with Pagination -->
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
import type { TimesheetAdjustmentRecord, AdjustmentCategory } from '../types/types.timesheet_adjustment';

const props = defineProps<{
  records: TimesheetAdjustmentRecord[];
  currentPage: number;
  totalItems: number;
  itemsPerPage: number;
  isLoading?: boolean;
}>();

defineEmits(['start-drag', 'view-details', 'page-changed']);

const totalPages = computed(() => Math.max(1, Math.ceil(props.totalItems / props.itemsPerPage)));

const fromItem = computed(() => {
  if (props.totalItems === 0) return 0;
  return (props.currentPage - 1) * props.itemsPerPage + 1;
});

const toItem = computed(() => {
  return Math.min(props.currentPage * props.itemsPerPage, props.totalItems);
});

const paginationData = computed(() => ({
  from: fromItem.value,
  to: toItem.value,
  total: props.totalItems,
}));

function getStatusKey(status: number): 'pending' | 'approved' | 'rejected' {
  switch (status) {
    case 1:
      return 'approved';
    case 2:
      return 'rejected';
    case 0:
    default:
      return 'pending';
  }
}

function getStatusLabel(status: number): string {
  switch (status) {
    case 1:
      return 'Approved';
    case 2:
      return 'Disapproved';
    case 0:
    default:
      return 'Pending';
  }
}

function getCategoryBadgeClass(category: AdjustmentCategory): string {
  switch (category) {
    case 'leaves':
      return 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300 border-purple-200 dark:border-purple-800/40';
    case 'logsheet':
      return 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border-blue-200 dark:border-blue-800/40';
    case 'obt':
      return 'bg-teal-50 text-teal-700 dark:bg-teal-950/40 dark:text-teal-300 border-teal-200 dark:border-teal-800/40';
    case 'overtime':
      return 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200 dark:border-amber-800/40';
    case 'change-shift':
      return 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800/40';
    default:
      return 'bg-slate-50 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700';
  }
}
</script>
