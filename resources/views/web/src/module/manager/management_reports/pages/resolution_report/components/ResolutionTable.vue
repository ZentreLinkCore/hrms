<template>
  <div class="space-y-4">
    <!-- Top-level Skeleton Loader -->
    <TableSkeleton
      v-if="isLoading"
      :columns="7"
      :rows="6"
      :hasAvatar="true"
    />

    <!-- Empty State -->
    <EmptyState
      v-else-if="dataList.length === 0"
      title="No Resolution Tickets Found"
      :message="
        hasActiveFilters
          ? 'No attendance dispute tickets match your selected filters. Try resetting the filters.'
          : 'No resolution tickets or attendance disputes were submitted for this period.'
      "
      icon="mdi-ticket-confirmation-outline"
      :showAction="hasActiveFilters"
      actionLabel="Reset Filters"
      @action="$emit('reset')"
    />

    <!-- Main Data Table Container (Drag-to-scroll enabled) -->
    <div
      v-else
      class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden"
    >
      <div
        ref="tableContainer"
        class="overflow-x-auto select-none cursor-grab active:cursor-grabbing"
        @mousedown="onMouseDown"
        @mouseleave="onMouseLeave"
        @mouseup="onMouseUp"
        @mousemove="onMouseMove"
      >
        <table id="resolutionTable" class="w-full text-left border-collapse min-w-237.5">
          <thead>
            <tr
              class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider"
            >
              <th class="py-3.5 px-5">Ticket ID</th>
              <th class="py-3.5 px-5">Team Member</th>
              <th class="py-3.5 px-5">Date of Issue</th>
              <th class="py-3.5 px-5">Discrepancy Type</th>
              <th class="py-3.5 px-5">Submitted At</th>
              <th class="py-3.5 px-5">Attached Proof</th>
              <th class="py-3.5 px-5 text-center">Status</th>
              <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
            <tr
              v-for="item in dataList"
              :key="item.id"
              class="hover:bg-slate-50/70 dark:hover:bg-slate-750/40 transition-colors group"
            >
              <!-- 1. Ticket ID -->
              <td class="py-3.5 px-5 font-mono text-xs font-bold text-slate-600 dark:text-slate-300 whitespace-nowrap align-middle">
                <span class="inline-flex items-center gap-1.5">
                  <i class="mdi mdi-ticket-outline text-slate-400 text-sm shrink-0"></i>
                  <span>#RES-{{ formatEmpId(item.id) }}</span>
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
                        item.avatar_bg || 'bg-teal-500',
                        'w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs shadow-xs'
                      ]"
                    >
                      {{ getInitials(String(item.name || item.fullname || '')) }}
                    </div>
                  </div>
                  <div class="min-w-0">
                    <p class="font-bold text-slate-800 dark:text-white text-xs truncate group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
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

              <!-- 3. Date of Issue -->
              <td class="py-3.5 px-5 whitespace-nowrap align-middle">
                <div class="font-semibold text-slate-700 dark:text-slate-200">
                  {{ formatDate(item.date) }}
                </div>
                <div class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">
                  {{ getDayOfWeek(item.date) }}
                </div>
              </td>

              <!-- 4. Discrepancy Type Badge -->
              <td class="py-3.5 px-5 align-middle">
                <div class="space-y-1">
                  <span
                    :class="[
                      getDiscrepancyMeta(item.discrepancy_type).badgeClass,
                      'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold shadow-2xs'
                    ]"
                  >
                    <i :class="[getDiscrepancyMeta(item.discrepancy_type).icon, 'text-xs']"></i>
                    <span>{{ getDiscrepancyMeta(item.discrepancy_type).label }}</span>
                  </span>
                  <div v-if="item.details" class="flex items-center gap-1 text-[11px] text-slate-500 dark:text-slate-400 font-medium max-w-xs" :title="item.details">
                    <i class="mdi mdi-text-box-outline text-slate-400 text-xs shrink-0"></i>
                    <span class="truncate">{{ item.details }}</span>
                  </div>
                </div>
              </td>

              <!-- 5. Submitted At -->
              <td class="py-3.5 px-5 whitespace-nowrap text-slate-500 dark:text-slate-400 align-middle">
                <span class="text-xs font-medium">{{ item.submitted_at || '---' }}</span>
              </td>

              <!-- 6. Attached Proof -->
              <td class="py-3.5 px-5 align-middle">
                <span
                  v-if="item.attached_file"
                  class="inline-flex items-center gap-1 text-xs font-semibold text-teal-600 dark:text-teal-400"
                >
                  <i class="mdi mdi-paperclip text-sm"></i>
                  <span class="truncate max-w-28">{{ item.attached_file }}</span>
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600 text-xs font-mono">
                  None
                </span>
              </td>

              <!-- 7. Status -->
              <td class="py-3.5 px-5 text-center whitespace-nowrap align-middle">
                <StatusBadge :status="item.status || 'pending'" />
              </td>

              <!-- 8. Action Column -->
              <td class="py-3.5 px-5 text-right whitespace-nowrap align-middle">
                <button
                  v-if="item.status === 'pending'"
                  type="button"
                  class="h-8 px-3 inline-flex items-center gap-1 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold shadow-2xs hover:shadow-xs transition-all active:scale-95 cursor-pointer"
                  @click="$emit('review', item)"
                >
                  <i class="mdi mdi-gavel text-xs"></i>
                  <span>Review</span>
                </button>
                <button
                  v-else
                  type="button"
                  class="h-8 px-3 inline-flex items-center gap-1 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-all active:scale-95 cursor-pointer"
                  @click="$emit('view', item)"
                >
                  <i class="mdi mdi-eye-outline text-xs"></i>
                  <span>Details</span>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Table Footer / Pagination -->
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
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import Pagination from '@/src/components/Pagination.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { ResolutionRecord, PaginationData } from '../../../types/types.management_reports';

defineProps<{
  dataList: ResolutionRecord[];
  paginationData: PaginationData;
  currentPage: number;
  totalPages: number;
  isLoading: boolean;
  hasActiveFilters: boolean;
}>();

defineEmits<{
  (e: 'reset'): void;
  (e: 'page-changed', page: number): void;
  (e: 'review', item: ResolutionRecord): void;
  (e: 'view', item: ResolutionRecord): void;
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

function getDayOfWeek(dateStr: string): string {
  if (!dateStr) return '';
  try {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { weekday: 'long' });
  } catch {
    return '';
  }
}

// Discrepancy Type Visual Styling & Categorization
interface DiscrepancyMeta {
  label: string;
  icon: string;
  badgeClass: string;
  dotClass: string;
}

function getDiscrepancyMeta(rawType: string): DiscrepancyMeta {
  const type = (rawType || '').toLowerCase();
  if (type.includes('punch') || type.includes('bio') || type.includes('checkout') || type.includes('check in')) {
    return {
      label: rawType || 'Missing Punch Out',
      icon: 'mdi mdi-fingerprint-off',
      badgeClass: 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/40',
      dotClass: 'bg-amber-500'
    };
  }
  if (type.includes('late') || type.includes('tardy') || type.includes('delay') || type.includes('traffic')) {
    return {
      label: rawType || 'Late Dispute',
      icon: 'mdi mdi-timer-alert-outline',
      badgeClass: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/70 dark:border-rose-800/40',
      dotClass: 'bg-rose-500'
    };
  }
  if (type.includes('shift') || type.includes('schedule') || type.includes('roster')) {
    return {
      label: rawType || 'Shift Discrepancy',
      icon: 'mdi mdi-calendar-sync-outline',
      badgeClass: 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200/70 dark:border-purple-800/40',
      dotClass: 'bg-purple-500'
    };
  }
  if (type.includes('absent') || type.includes('waiver') || type.includes('wfh') || type.includes('leave')) {
    return {
      label: rawType || 'Absence Waiver',
      icon: 'mdi mdi-file-document-edit-outline',
      badgeClass: 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800/40',
      dotClass: 'bg-blue-500'
    };
  }
  return {
    label: rawType || 'Attendance Adjustment',
    icon: 'mdi mdi-clock-edit-outline',
    badgeClass: 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800/40',
    dotClass: 'bg-teal-500'
  };
}

// Mouse drag-to-scroll logic
const tableContainer = ref<HTMLElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function onMouseDown(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function onMouseLeave() {
  isDown = false;
}

function onMouseUp() {
  isDown = false;
}

function onMouseMove(e: MouseEvent) {
  if (!isDown || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

onBeforeUnmount(() => {
  isDown = false;
});
</script>
