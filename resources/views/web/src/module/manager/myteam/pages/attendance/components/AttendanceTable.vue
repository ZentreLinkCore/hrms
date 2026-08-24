<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden">
    <!-- Table Skeleton Loading State -->
    <div v-if="isLoading" class="p-2">
      <TableSkeleton :columns="8" :rows="skeletonRows" :hasAvatar="true" />
    </div>

    <!-- Empty State -->
    <div v-else-if="records.length === 0" class="p-6">
      <EmptyState
        title="No Attendance Records Found"
        description="There are no employee attendance records matching your search or active status filters for today."
        icon="mdi mdi-account-search-outline"
        subIcon="mdi mdi-calendar-blank-outline"
        :showAction="hasActiveFilters"
        actionText="Reset All Filters"
        actionIcon="mdi mdi-restore"
        @action="$emit('reset-filters')"
      />
    </div>

    <!-- Data Table Container with Mouse Drag-to-Scroll -->
    <div
      v-else
      ref="tableContainer"
      class="overflow-x-auto scrollbar-thin cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table id="attendanceTable" class="w-full text-left border-collapse min-w-[900px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/70 dark:border-slate-700/70 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            <th scope="col" class="py-3.5 px-5">Emp ID</th>
            <th scope="col" class="py-3.5 px-5">Employee Info</th>
            <th scope="col" class="py-3.5 px-5">Job Details</th>
            <th scope="col" class="py-3.5 px-5">Shift Schedule</th>
            <th scope="col" class="py-3.5 px-5 text-center">Clock In</th>
            <th scope="col" class="py-3.5 px-5 text-center">Clock Out</th>
            <th scope="col" class="py-3.5 px-5 text-center">Status</th>
            <th scope="col" class="py-3.5 px-5 text-right">Logs Resolution</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="item in records"
            :key="item.id"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-750/50 transition-colors duration-150 group"
          >
            <!-- Emp ID (Monospace formatting per standard) -->
            <td class="py-3.5 px-5 font-mono text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap">
              <span class="inline-flex items-center gap-1.5">
                <i class="mdi mdi-badge-account-horizontal-outline text-slate-400 text-sm shrink-0"></i>
                {{ item.emp_id || item.empid || '—' }}
              </span>
            </td>

            <!-- Employee Info (Avatar + Full Name + Level Pill) -->
            <td class="py-3.5 px-5">
              <div class="flex items-center gap-3">
                <div
                  :class="[
                    item.avatar_bg || 'bg-red-500',
                    'w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs shadow-xs shrink-0 select-none'
                  ]"
                >
                  {{ item.initials || getInitials(item.name || item.fullname) }}
                </div>
                <div class="min-w-0">
                  <div class="font-bold text-slate-800 dark:text-white text-xs hover:text-red-600 dark:hover:text-red-400 transition-colors truncate">
                    {{ item.name || item.fullname }}
                  </div>
                  <span
                    v-if="item.level"
                    :class="[
                      'inline-block px-1.5 py-0.5 mt-0.5 rounded text-[10px] font-bold tracking-tight',
                      item.level.includes('Manager')
                        ? 'bg-red-50 text-red-700 dark:bg-red-950/30 dark:text-red-300'
                        : item.level.includes('Supervisor')
                        ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/30 dark:text-indigo-300'
                        : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'
                    ]"
                  >
                    {{ item.level }}
                  </span>
                </div>
              </div>
            </td>

            <!-- Job Details -->
            <td class="py-3.5 px-5">
              <div class="font-semibold text-slate-700 dark:text-slate-200">
                {{ item.position || 'Staff' }}
              </div>
              <div v-if="item.unit" class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
                {{ item.unit }}
              </div>
            </td>

            <!-- Shift Schedule -->
            <td class="py-3.5 px-5 whitespace-nowrap">
              <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 px-2.5 py-1 rounded-lg border border-slate-200/60 dark:border-slate-700/60 font-medium">
                <i class="mdi mdi-calendar-clock text-slate-400 text-sm"></i>
                {{ item.shift || '08:00 AM - 05:00 PM' }}
              </span>
            </td>

            <!-- Clock In -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap">
              <span
                v-if="item.time_in"
                :class="[
                  'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-bold text-xs',
                  item.status === 'late'
                    ? 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/40'
                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/40'
                ]"
              >
                <i :class="item.status === 'late' ? 'mdi mdi-clock-alert-outline' : 'mdi mdi-login-variant'"></i>
                {{ item.time_in }}
              </span>
              <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
            </td>

            <!-- Clock Out -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap">
              <span
                v-if="item.time_out"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-bold text-xs bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-700/60 dark:text-slate-300 dark:border-slate-600"
              >
                <i class="mdi mdi-logout-variant text-slate-400"></i>
                {{ item.time_out }}
              </span>
              <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
            </td>

            <!-- Status Pill Badge -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap">
              <span
                v-if="item.status === 'present'"
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Present
              </span>
              <span
                v-else-if="item.status === 'late'"
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                Late In
              </span>
              <span
                v-else-if="item.status === 'absent'"
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/30"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                Absent
              </span>
              <span
                v-else-if="item.status === 'leave'"
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/30"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                On Leave
              </span>
              <span
                v-else
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                {{ item.status }}
              </span>
            </td>

            <!-- Resolution / Remarks -->
            <td class="py-3.5 px-5 text-right whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center gap-1 text-xs font-semibold px-2 py-0.5 rounded-md',
                  item.resolution?.includes('Complete')
                    ? 'text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-900/40'
                    : item.resolution?.includes('Active')
                    ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/30 border border-red-200/60 dark:border-red-900/40'
                    : item.resolution?.includes('Leave')
                    ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/30'
                    : 'text-slate-400 dark:text-slate-500'
                ]"
              >
                {{ item.resolution || '—' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div
      v-if="!isLoading && records.length > 0"
      class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30"
    >
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import Pagination from '@/src/components/Pagination.vue';
import type { AttendanceRecord, PaginationData } from '../../../types/types.myteam';

const props = defineProps<{
  records: AttendanceRecord[];
  paginationData: PaginationData;
  currentPage: number;
  totalPages: number;
  entriesPerPage: number | string;
  isLoading: boolean;
  hasActiveFilters: boolean;
}>();

defineEmits<{
  (e: 'page-changed', page: number): void;
  (e: 'reset-filters'): void;
}>();

const skeletonRows = computed(() => {
  if (props.entriesPerPage === 'all') return 10;
  return Math.min(10, Math.max(3, Number(props.entriesPerPage) || 5));
});

// Table Drag-to-Scroll (per UI standards)
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  // Ignore clicks on buttons/inputs inside table
  const target = e.target as HTMLElement;
  if (['BUTTON', 'A', 'INPUT', 'SELECT'].includes(target.tagName)) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  const onMouseMove = (moveEvent: MouseEvent) => {
    if (!isDragging || !tableContainer.value) return;
    moveEvent.preventDefault();
    const x = moveEvent.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    isDragging = false;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}

function getInitials(name?: string): string {
  if (!name) return 'EM';
  const parts = name.trim().split(' ').filter(Boolean);
  if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
}
</script>
