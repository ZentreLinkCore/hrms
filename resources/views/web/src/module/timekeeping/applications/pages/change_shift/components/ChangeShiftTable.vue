<template>
  <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
    <!-- Drag-to-scroll container -->
    <div ref="containerRef" @mousedown="$emit('start-drag', $event)"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none scrollbar-thin">
      <table class="w-full text-left text-xs text-slate-600 dark:text-slate-300">
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
          <tr>
            <th class="py-3.5 px-4">Doc #</th>
            <th class="py-3.5 px-4">Employee</th>
            <th class="py-3.5 px-4">Shift Date</th>
            <th class="py-3.5 px-4">Previous Shift</th>
            <th class="py-3.5 px-4">New Shift</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-4">Remarks</th>
            <th class="py-3.5 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <tr v-for="row in records" :key="row.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150">
            <!-- Doc Number -->
            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 dark:text-white whitespace-nowrap">
              <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-slate-700 px-2 py-1 text-[11px] text-blue-600 dark:text-blue-400">
                <i class="mdi mdi-file-document-outline"></i>
                {{ row.docnumber }}
              </span>
            </td>

            <!-- Employee Info -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="font-bold text-slate-900 dark:text-white">{{ row.employee_name }}</div>
              <div class="text-[11px] text-slate-400 dark:text-slate-400 font-mono">{{ row.emp_num }} • {{ row.department_name }}</div>
            </td>

            <!-- Shift Date -->
            <td class="py-3.5 px-4 font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">
              <div class="flex items-center gap-1.5">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ row.date }}</span>
              </div>
            </td>

            <!-- Previous Shift -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 dark:bg-amber-950/40 px-2 py-1 text-[11px] font-semibold text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ row.old_shift_name }} ({{ row.old_shift_time }})
              </span>
            </td>

            <!-- New Shift -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 dark:bg-emerald-950/40 px-2 py-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40">
                <i class="mdi mdi-clock-check-outline text-xs"></i>
                {{ row.new_shift_name }} ({{ row.new_shift_time }})
              </span>
            </td>

            <!-- Status Badge -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <StatusBadge :status="getStatusKey(row.status)" :customLabel="row.status_label" />
            </td>

            <!-- Remarks -->
            <td class="py-3.5 px-4 max-w-xs truncate text-slate-500 dark:text-slate-400">
              {{ row.remarks }}
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-right whitespace-nowrap">
              <div class="flex items-center justify-end gap-1.5">
                <button @click="$emit('view-details', row)"
                  class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/40 dark:hover:text-blue-400 transition-colors cursor-pointer"
                  title="View Application Status">
                  <i class="mdi mdi-eye-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>

          <!-- Empty Table State -->
          <tr v-if="records.length === 0">
            <td colspan="8" class="p-0">
              <EmptyState title="No Change Shift Applications"
                description="No change shift filings match your current filters. Try a different status, department, or pay period."
                icon="mdi mdi-calendar-sync-outline" subIcon="mdi mdi-file-search-outline" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Table Pagination -->
    <div class="px-4 py-2 border-t border-slate-100 dark:border-slate-700/60">
      <Pagination :data="paginationData" :currentPage="currentPage" :totalPages="totalPages"
        @page-changed="$emit('page-changed', $event)" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { ChangeShiftRecord } from '../types/types.change_shift';
import { getStatusKey } from '../utils/change_shift.utils';

const props = defineProps<{
  records: ChangeShiftRecord[];
  currentPage: number;
  totalItems: number;
  itemsPerPage: number;
}>();

defineEmits(['start-drag', 'view-details', 'page-changed']);

const containerRef = ref<HTMLElement | null>(null);

const totalPages = computed(() => {
  return Math.max(1, Math.ceil(props.totalItems / props.itemsPerPage));
});

const paginationData = computed(() => {
  const from = props.totalItems > 0 ? (props.currentPage - 1) * props.itemsPerPage + 1 : 0;
  const to = Math.min(props.totalItems, props.currentPage * props.itemsPerPage);
  return {
    from,
    to,
    total: props.totalItems,
  };
});
</script>

<style scoped></style>
