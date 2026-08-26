<template>
  <!-- 1. Table Skeleton Loading State -->
  <TableSkeleton v-if="isLoading" :columns="6" :rows="6" :hasAvatar="true" />

  <!-- 2. Empty State (When no records match filters or exist) -->
  <div
    v-else-if="dataList.length === 0"
    class="bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl shadow-xs p-6 md:p-10"
  >
    <EmptyState
      title="No Absences Found"
      description="There are no absence or AWOL records found for your unit's team members in this period. Perfect attendance!"
      icon="mdi mdi-account-multiple-check-outline"
      subIcon="mdi mdi-calendar-check-outline"
      :showAction="hasActiveFilters"
      actionText="Reset All Filters"
      actionIcon="mdi mdi-filter-remove-outline"
      @action="$emit('reset')"
    />
  </div>

  <!-- 3. Main Data Table Container with Mouse Drag-to-Scroll -->
  <div
    v-else
    class="bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl shadow-xs overflow-hidden"
  >
    <div
      ref="tableContainer"
      class="overflow-x-auto scrollbar-thin cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table id="absencesTable" class="w-full text-left border-collapse min-w-237.5">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/70 dark:border-slate-700/70 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            <th scope="col" class="py-3.5 px-5">Emp ID</th>
            <th scope="col" class="py-3.5 px-5">Team Member</th>
            <th scope="col" class="py-3.5 px-5">Date of Absence</th>
            <th scope="col" class="py-3.5 px-5 text-center">Absence Type</th>
            <th scope="col" class="py-3.5 px-5 text-center">Linked Leave App</th>
            <th scope="col" class="py-3.5 px-5 text-center">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="item in dataList"
            :key="item.id"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-750/50 transition-colors duration-150 group"
          >
            <!-- 1. Emp ID (Formatted 5-digit monospace with leading zeros) -->
            <td class="py-3.5 px-5 font-mono text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap align-middle">
              <span class="inline-flex items-center gap-1.5">
                <i class="mdi mdi-badge-account-horizontal-outline text-slate-400 text-sm shrink-0"></i>
                <span>{{ formatEmpId(item.emp_id || item.empid) }}</span>
              </span>
            </td>

            <!-- 2. Team Member Profile (useInitialProfile avatar + Name + Position & Unit Tag) -->
            <td class="py-3.5 px-5 align-middle">
              <div class="flex items-center gap-3">
                <div class="relative shrink-0 select-none">
                  <img
                    v-if="hasCustomProfile(item.profile as string | null)"
                    :src="getProfileImage(item.profile as string | null)"
                    :alt="String(item.name || item.fullname || '')"
                    class="w-9 h-9 rounded-xl object-cover border border-slate-200/80 dark:border-slate-700 shadow-xs"
                    @error="(e: any) => (e.target.style.display = 'none')"
                  />
                  <div
                    v-else
                    :class="[
                      item.avatar_bg || 'bg-rose-500',
                      'w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs shadow-xs'
                    ]"
                  >
                    {{ getInitials(String(item.name || item.fullname || '')) }}
                  </div>
                </div>
                <div class="min-w-0">
                  <p class="font-bold text-slate-800 dark:text-white text-xs truncate group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">
                    {{ item.name || item.fullname }}
                  </p>
                  <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-36">
                      {{ item.position || 'Employee' }}
                    </span>
                    <span class="text-slate-300 dark:text-slate-600 text-xs">•</span>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 truncate max-w-28">
                      {{ item.department || 'Unit' }}
                    </span>
                  </div>
                </div>
              </div>
            </td>

            <!-- 3. Date & Day -->
            <td class="py-3.5 px-5 whitespace-nowrap align-middle">
              <div class="flex flex-col">
                <span class="font-bold text-slate-700 dark:text-slate-200">
                  {{ formatDate(item.date) }}
                </span>
                <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500">
                  {{ formatWeekday(item.date) }}
                </span>
              </div>
            </td>

            <!-- 4. Absence Type Badge -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <span
                :class="[
                  typeBadgeClass(item.type),
                  'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-black uppercase tracking-wider shadow-2xs'
                ]"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                <span>{{ item.type || 'Unexcused' }}</span>
              </span>
            </td>

            <!-- 5. Linked Leave Application -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <span
                v-if="item.leave_applied && item.leave_applied !== 'None'"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/40"
              >
                <i class="mdi mdi-file-document-check-outline text-xs"></i>
                <span>{{ item.leave_applied }}</span>
              </span>
              <span v-else class="text-slate-400 dark:text-slate-500 text-xs font-medium">
                None
              </span>
            </td>

            <!-- 6. Status Badge -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <StatusBadge :status="resolveStatus(item)" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- 4. Pagination Footer (Global Pagination Component) -->
    <div v-if="dataList.length > 0" class="px-6 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30">
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        @page-changed="$emit('page-changed', $event)"
        :isLoading="isLoading"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import Pagination from '@/src/components/Pagination.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { AbsenceRecord, PaginationData } from '../../../types/types.management_reports';

defineProps<{
  dataList: AbsenceRecord[];
  paginationData: PaginationData;
  currentPage: number;
  totalPages: number;
  isLoading: boolean;
  hasActiveFilters: boolean;
}>();

defineEmits<{
  (e: 'reset'): void;
  (e: 'page-changed', page: number): void;
}>();

// Avatar and initials composable
const { getInitials, hasCustomProfile, getProfileImage } = useInitialProfile();

// Emp ID formatting: 5-digit zero padded (e.g. 43 -> "00043")
function formatEmpId(rawId: string | number | undefined): string {
  if (rawId === undefined || rawId === null || rawId === '') return '-----';
  const str = String(rawId).trim();
  if (/^\d+$/.test(str)) {
    return str.padStart(5, '0');
  }
  return str;
}

// Date formatting helpers
function formatDate(dateStr: string): string {
  if (!dateStr) return '---';
  try {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  } catch {
    return dateStr;
  }
}

function formatWeekday(dateStr: string): string {
  if (!dateStr) return '';
  try {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { weekday: 'long' });
  } catch {
    return '';
  }
}

// Badge class helper
function typeBadgeClass(type: string | undefined): string {
  const t = String(type || '').toLowerCase();
  if (t === 'excused') {
    return 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40';
  }
  if (t === 'awol') {
    return 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/40';
  }
  return 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40';
}

function resolveStatus(item: AbsenceRecord): string {
  if (item.status) return item.status;
  const t = String(item.type || '').toLowerCase();
  if (t === 'excused') return 'approved';
  if (t === 'awol') return 'critical';
  return 'pending';
}

// ----------------------------------------------------
// Mouse Drag-to-Scroll Implementation
// ----------------------------------------------------
const tableContainer = ref<HTMLElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  const container = tableContainer.value;
  if (!container) return;

  const target = e.target as HTMLElement;
  if (
    target.closest('button') ||
    target.closest('a') ||
    target.closest('input') ||
    target.closest('select')
  ) {
    return;
  }

  isDown = true;
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;

  window.addEventListener('mousemove', onDragMove);
  window.addEventListener('mouseup', stopDrag);
}

function onDragMove(e: MouseEvent) {
  if (!isDown || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDown = false;
  window.removeEventListener('mousemove', onDragMove);
  window.removeEventListener('mouseup', stopDrag);
}

onBeforeUnmount(() => {
  stopDrag();
});
</script>
