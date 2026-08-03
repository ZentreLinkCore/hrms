<template>
  <div class="relative rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden flex flex-col">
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
        <thead class="bg-slate-50/80 dark:bg-slate-900/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
          <tr>
            <th
              v-for="col in columns"
              :key="col.key"
              class="py-3.5 px-4"
              :class="col.align === 'center' ? 'text-center' : col.align === 'right' ? 'text-right' : 'text-left'"
              :style="{ width: col.width || 'auto' }"
            >
              {{ col.label }}
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <template v-if="records && records.length > 0">
            <tr
              v-for="row in records"
              :key="row.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors duration-150 group"
            >
              <td v-for="col in columns" :key="col.key" class="py-3.5 px-4 whitespace-nowrap">
                <!-- Column Custom Renderers (Matching ChangeShift Table Display Vibes) -->

                <!-- 1. Document # Pill -->
                <template v-if="col.key === 'docnumber'">
                  <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-100 dark:bg-slate-700 px-2 py-1 text-[11px] font-bold font-mono text-blue-600 dark:text-blue-400">
                    <i class="mdi mdi-file-document-outline"></i>
                    {{ formatDocNumber(row.docnumber, row.application_type || type, row.id) }}
                  </span>
                </template>

                <!-- 2. Employee Info -->
                <template v-else-if="col.key === 'employee'">
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">{{ row.fullname }}</div>
                    <div class="text-[11px] text-slate-400 dark:text-slate-400 font-mono">{{ row.empid }} • {{ row.unit }}</div>
                  </div>
                </template>

                <!-- 3. Work Date / Trip Date / Log Date / Shift Date -->
                <template v-else-if="col.key === 'date'">
                  <div class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200">
                    <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                    <span>{{ row.date }}</span>
                  </div>
                </template>

                <!-- 4. Leave Type -->
                <template v-else-if="col.key === 'leave_type'">
                  <span
                    class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold border"
                    :style="{
                      backgroundColor: (row.leave_color || '#3B82F6') + '15',
                      borderColor: (row.leave_color || '#3B82F6') + '40',
                      color: row.leave_color || '#3B82F6'
                    }"
                  >
                    <span>{{ row.leave_alias || 'LV' }}</span>
                    <span>• {{ row.leave_name || 'Leave' }}</span>
                  </span>
                </template>

                <!-- 5. Day Type -->
                <template v-else-if="col.key === 'day_type'">
                  <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 dark:bg-slate-700/80 px-2 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                    <i class="mdi mdi-clock-check-outline text-xs text-slate-400"></i>
                    {{ formatDayType(row.idtimeleavetype) }}
                  </span>
                </template>

                <!-- 6. Time Range / Corrected Log -->
                <template v-else-if="col.key === 'time_range'">
                  <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                    <i class="mdi mdi-clock-outline text-xs"></i>
                    {{ formatTimeRange(row.stime, row.etime) }}
                  </span>
                </template>

                <!-- 7. Previous Shift (for Change Shift) -->
                <template v-else-if="col.key === 'old_shift'">
                  <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 dark:bg-amber-950/40 px-2 py-1 text-[11px] font-semibold text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40">
                    <i class="mdi mdi-clock-outline text-xs"></i>
                    {{ row.old_shift_name || 'Regular Shift' }} ({{ row.old_shift_time || '08:00 AM - 05:00 PM' }})
                  </span>
                </template>

                <!-- 8. New Shift (for Change Shift) -->
                <template v-else-if="col.key === 'new_shift'">
                  <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 dark:bg-emerald-950/40 px-2 py-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40">
                    <i class="mdi mdi-clock-check-outline text-xs"></i>
                    {{ row.new_shift_name || 'New Shift' }} ({{ row.new_shift_time || '12:00 PM - 09:00 PM' }})
                  </span>
                </template>

                <!-- 9. ETO Status -->
                <template v-else-if="col.key === 'eto_stat'">
                  <span
                    :class="[
                      'inline-flex items-center gap-1 rounded-md px-2 py-1 text-[11px] font-semibold border',
                      row.eto_stat === 1
                        ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40'
                        : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border-slate-200/60 dark:border-slate-600'
                    ]"
                  >
                    <i class="mdi mdi-star-outline text-xs"></i>
                    {{ row.eto_stat === 1 ? 'ETO Active' : 'Paid OT' }}
                  </span>
                </template>

                <!-- 10. Application Category (for Cancelled Report) -->
                <template v-else-if="col.key === 'application_type'">
                  <span
                    :class="[
                      'inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold uppercase border',
                      getApplicationTypeBadgeClass(row.application_type)
                    ]"
                  >
                    {{ getApplicationTypeLabel(row.application_type) }}
                  </span>
                </template>

                <!-- 11. Status Badge -->
                <template v-else-if="col.key === 'status'">
                  <StatusBadge
                    :status="getStatusKey(row.status, row.cancel_at)"
                    :customLabel="getStatusLabel(row)"
                  />
                </template>

                <!-- 12. Actions Column -->
                <template v-else-if="col.key === 'actions'">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      type="button"
                      @click="$emit('view-details', row)"
                      class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/40 dark:hover:text-blue-400 transition-colors cursor-pointer"
                      title="View Application Details"
                    >
                      <i class="mdi mdi-eye-outline text-base"></i>
                    </button>
                  </div>
                </template>

                <!-- Default Renderer -->
                <template v-else>
                  <span class="max-w-xs truncate block text-slate-500 dark:text-slate-400">
                    {{ col.format ? col.format(row) : (row as any)[col.key] ?? '—' }}
                  </span>
                </template>
              </td>
            </tr>
          </template>
          <template v-else>
            <tr>
              <td :colspan="columns.length" class="p-0">
                <EmptyState
                  title="No Applications Found"
                  description="No application records match your current search or filter criteria."
                  icon="mdi mdi-file-document-outline"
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
import type { ApplicationRecord, ColumnConfig } from '../types/types.applications';
import {
  formatDocNumber,
  formatTimeRange,
  formatDayType,
  getStatusKey,
  getStatusLabel,
  getApplicationTypeLabel,
  getApplicationTypeBadgeClass,
} from '../utils/applications.utils';

const props = defineProps<{
  columns: ColumnConfig[];
  records: ApplicationRecord[];
  currentPage: number;
  totalItems: number;
  itemsPerPage: number;
  isLoading?: boolean;
  type?: string;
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
</script>
