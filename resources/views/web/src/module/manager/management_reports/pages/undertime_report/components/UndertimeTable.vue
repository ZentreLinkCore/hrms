<template>
  <!-- 1. Table Skeleton Loading State -->
  <TableSkeleton v-if="isLoading" :columns="7" :rows="6" :hasAvatar="true" />

  <!-- 2. Empty State (When no records match filters or exist) -->
  <div
    v-else-if="dataList.length === 0"
    class="bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl shadow-xs p-6 md:p-10"
  >
    <EmptyState
      title="No Undertime Records Found"
      description="There are no early clock-out logs found for your unit's team members in this period. Full hours achieved!"
      icon="mdi mdi-clock-check-outline"
      subIcon="mdi mdi-account-group-outline"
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
      <table id="undertimeTable" class="w-full text-left border-collapse min-w-[950px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/60 border-b border-slate-200/70 dark:border-slate-700/70 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
            <th scope="col" class="py-3.5 px-5">Emp ID</th>
            <th scope="col" class="py-3.5 px-5">Team Member</th>
            <th scope="col" class="py-3.5 px-5">Date & Day</th>
            <th scope="col" class="py-3.5 px-5 text-center">Shift Schedule</th>
            <th scope="col" class="py-3.5 px-5 text-center">Clock Out</th>
            <th scope="col" class="py-3.5 px-5 text-center">Undertime</th>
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
                  <h4 class="font-bold text-slate-800 dark:text-white text-xs group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors truncate">
                    {{ item.name || item.fullname }}
                  </h4>
                  <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="text-[11px] text-slate-400 dark:text-slate-500 truncate">
                      {{ item.position || 'Staff' }}
                    </span>
                    <span v-if="item.department || item.unit" class="text-slate-300 dark:text-slate-600">&bull;</span>
                    <span v-if="item.department || item.unit" class="text-[10px] font-semibold px-1.5 py-0.2 rounded bg-slate-100 dark:bg-slate-700/60 text-slate-500 dark:text-slate-400 truncate">
                      {{ item.department || item.unit }}
                    </span>
                  </div>
                </div>
              </div>
            </td>

            <!-- 3. Date & Day -->
            <td class="py-3.5 px-5 whitespace-nowrap align-middle">
              <div class="text-xs font-bold text-slate-800 dark:text-slate-200">
                {{ formatDate(item.date) }}
              </div>
              <div class="text-[11px] text-slate-400 dark:text-slate-500 font-medium">
                {{ formatDayName(item.date) }}
              </div>
            </td>

            <!-- 4. Shift Schedule -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 text-[11px] font-medium border border-slate-200/60 dark:border-slate-600/40">
                <i class="mdi mdi-clock-outline text-xs text-slate-400"></i>
                {{ item.shift || 'Regular Shift' }}
              </span>
            </td>

            <!-- 5. Actual Clock Out -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 text-xs font-bold border border-rose-200/60 dark:border-rose-900/40">
                <i class="mdi mdi-logout text-xs text-rose-500"></i>
                {{ item.actual_out || item.timeout || '—' }}
              </span>
            </td>

            <!-- 6. Undertime Duration -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <span :class="[
                getDurationClass(item.ut_minutes || item.undertime),
                'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-black'
              ]">
                <i class="mdi mdi-timer-alert-outline text-xs"></i>
                -{{ item.ut_minutes || item.undertime || 0 }} mins
              </span>
            </td>

            <!-- 7. Status Badge (Global StatusBadge Component) -->
            <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
              <StatusBadge :status="String(item.status || '')" />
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
import type { UndertimeRecord, ReportRecord, PaginationData } from '../../../types/types.management_reports';

defineProps<{
  dataList: (UndertimeRecord | ReportRecord)[];
  isLoading: boolean;
  hasActiveFilters: boolean;
  paginationData: PaginationData;
  currentPage: number;
  totalPages: number;
}>();

defineEmits<{
  (e: 'reset'): void;
  (e: 'page-changed', page: number): void;
}>();

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

// Table drag-to-scroll functionality
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (e.button !== 0 || !tableContainer.value) return;
  // Ignore clicks on interactive controls
  if ((e.target as HTMLElement).closest('button, a, input, select, textarea')) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
  window.addEventListener('mousemove', onDrag);
  window.addEventListener('mouseup', stopDrag);
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', onDrag);
  window.removeEventListener('mouseup', stopDrag);
}

onBeforeUnmount(() => {
  window.removeEventListener('mousemove', onDrag);
  window.removeEventListener('mouseup', stopDrag);
});

// Format EmpID with 5 digits zero-padded (e.g. 00043)
function formatEmpId(empId?: any): string {
  if (!empId) return '—';
  const str = String(empId).trim();
  if (/^\d+$/.test(str)) {
    return str.padStart(5, '0');
  }
  return str;
}

// Formatting Helpers
function formatDate(dateStr?: any): string {
  if (!dateStr) return '';
  const d = new Date(String(dateStr));
  return isNaN(d.getTime()) ? String(dateStr) : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

function formatDayName(dateStr?: any): string {
  if (!dateStr) return '';
  const d = new Date(String(dateStr));
  return isNaN(d.getTime()) ? '' : d.toLocaleDateString('en-US', { weekday: 'long' });
}

function getDurationClass(minutes: any): string {
  const m = Number(minutes) || 0;
  if (m <= 15) {
    return 'bg-amber-50 dark:bg-amber-950/25 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-900/30';
  } else if (m <= 45) {
    return 'bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-900/40';
  } else {
    return 'bg-red-100 dark:bg-red-950/50 text-red-800 dark:text-red-300 border border-red-300 dark:border-red-800 font-black';
  }
}
</script>
