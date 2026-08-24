<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden flex flex-col">
    <!-- Toolbar / Header Area -->
    <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/80 space-y-4">
      <div>
        <h3 class="text-base font-black text-slate-900 dark:text-white">Filing History</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Recently submitted on-behalf applications and their real-time approval status</p>
      </div>

      <!-- Controls Row: Search Input + Status Tabs -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5 pt-1">
        <!-- Search Input -->
        <div class="relative w-full lg:max-w-md">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by name, ID, or details…"
            class="w-full pl-10 pr-9 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all"
          />
          <button
            v-if="searchQuery"
            type="button"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-sm cursor-pointer"
            @click="searchQuery = ''"
          >
            <i class="mdi mdi-close-circle"></i>
          </button>
        </div>

        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-1 p-1 bg-slate-100/90 dark:bg-slate-900/90 rounded-xl border border-slate-200/60 dark:border-slate-700/60 overflow-x-auto scrollbar-none shrink-0">
          <button
            v-for="filter in filters"
            :key="filter.id"
            type="button"
            :class="[
              'px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition-all duration-150 cursor-pointer select-none',
              activeFilter === filter.id
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700'
                : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
            ]"
            @click="activeFilter = filter.id"
          >
            <span class="inline-flex items-center gap-1.5">
              <span v-if="filter.dotClass" :class="['w-1.5 h-1.5 rounded-full', filter.dotClass]"></span>
              {{ filter.label }}
            </span>
          </button>
        </div>
      </div>
    </div>

    <!-- Content Area -->
    <div class="flex-1 overflow-x-auto min-h-[300px]">
      <!-- Table Skeleton Loading -->
      <div v-if="isLoading" class="p-4">
        <TableSkeleton :columns="5" :rows="6" :hasAvatar="true" />
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredFilings.length === 0" class="p-8">
        <EmptyState
          title="No Filing Requests Found"
          description="There are no on-behalf filing applications matching your search or active status filters."
          icon="mdi mdi-file-document-outline"
        />
      </div>

      <!-- Desktop Table with Mouse Drag-to-Scroll -->
      <div
        v-else
        ref="tableContainer"
        class="overflow-x-auto scrollbar-thin cursor-grab active:cursor-grabbing select-none hidden md:block"
        @mousedown="startDrag"
      >
        <table class="w-full text-left border-collapse min-w-[750px]">
          <thead>
            <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-100 dark:border-slate-700/70 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">
              <th scope="col" class="py-3.5 px-5">Team Member</th>
              <th scope="col" class="py-3.5 px-5 text-center">Type</th>
              <th scope="col" class="py-3.5 px-5">Request Details</th>
              <th scope="col" class="py-3.5 px-5 text-center">Status</th>
              <th scope="col" class="py-3.5 px-5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
            <tr
              v-for="item in filteredFilings"
              :key="item.id"
              class="hover:bg-slate-50/80 dark:hover:bg-slate-750/40 transition-colors duration-150 group"
            >
              <!-- Team Member (Avatar + Name + Monospace ID) -->
              <td class="py-3.5 px-5">
                <div class="flex items-center gap-3">
                  <div
                    :class="[
                      item.avatar_bg || 'bg-red-500',
                      'w-9 h-9 rounded-xl flex items-center justify-center text-white text-xs font-black shrink-0 shadow-xs select-none'
                    ]"
                  >
                    {{ item.initials || getInitials(item.employee_name || item.name) }}
                  </div>
                  <div class="min-w-0">
                    <p class="font-bold text-slate-900 dark:text-white truncate max-w-[180px]">
                      {{ item.employee_name || item.name }}
                    </p>
                    <p class="text-[10px] font-mono font-bold text-slate-400 dark:text-slate-500 mt-0.5">
                      {{ item.empid || item.emp_id }}
                    </p>
                  </div>
                </div>
              </td>

              <!-- Application Type -->
              <td class="py-3.5 px-5 text-center whitespace-nowrap">
                <span :class="getTypeBadgeClass(item.request_type)">
                  <i :class="['mdi mr-1', getTypeIcon(item.request_type)]"></i>
                  {{ getTypeLabel(item.request_type) }}
                </span>
              </td>

              <!-- Request Details -->
              <td class="py-3.5 px-5">
                <p class="font-semibold text-slate-800 dark:text-slate-200 leading-snug">
                  {{ item.details || item.remarks || item.date || '—' }}
                </p>
                <p v-if="item.created_at || item.date" class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 flex items-center gap-1 font-mono">
                  <i class="mdi mdi-clock-outline text-xs"></i>
                  <span>{{ item.created_at || item.date }}</span>
                </p>
              </td>

              <!-- Status Badge -->
              <td class="py-3.5 px-5 text-center whitespace-nowrap">
                <span :class="getStatusBadgeClass(item.status)">
                  <span :class="['w-1.5 h-1.5 rounded-full mr-1.5', getStatusDot(item.status)]"></span>
                  {{ item.status_str || getStatusStr(item.status) }}
                </span>
              </td>

              <!-- Action Buttons -->
              <td class="py-3.5 px-5 text-right whitespace-nowrap">
                <button
                  v-if="item.status === 0"
                  type="button"
                  @click="$emit('cancel', item.id)"
                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200/80 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/40 hover:bg-rose-100 transition-colors cursor-pointer"
                  title="Cancel this request"
                >
                  <i class="mdi mdi-close text-xs"></i>
                  <span>Cancel</span>
                </button>
                <span v-else class="text-slate-300 dark:text-slate-600 font-mono text-xs">—</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Card List -->
      <div v-if="!isLoading && filteredFilings.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-700/60">
        <article v-for="item in filteredFilings" :key="item.id" class="p-4 space-y-3">
          <div class="flex items-start gap-3">
            <div
              :class="[
                item.avatar_bg || 'bg-red-500',
                'w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-black shrink-0 shadow-xs select-none'
              ]"
            >
              {{ item.initials || getInitials(item.employee_name || item.name) }}
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                    {{ item.employee_name || item.name }}
                  </p>
                  <p class="text-[10px] font-mono text-slate-400">{{ item.empid || item.emp_id }}</p>
                </div>
                <span :class="getStatusBadgeClass(item.status)">
                  <span :class="['w-1.5 h-1.5 rounded-full mr-1', getStatusDot(item.status)]"></span>
                  {{ item.status_str || getStatusStr(item.status) }}
                </span>
              </div>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <span :class="getTypeBadgeClass(item.request_type)">
              <i :class="['mdi mr-1', getTypeIcon(item.request_type)]"></i>
              {{ getTypeLabel(item.request_type) }}
            </span>
            <span v-if="item.created_at || item.date" class="text-[10px] text-slate-400 font-mono">
              {{ item.created_at || item.date }}
            </span>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 font-medium">
            {{ item.details || item.remarks || '—' }}
          </p>

          <div v-if="item.status === 0" class="pt-1">
            <button
              type="button"
              @click="$emit('cancel', item.id)"
              class="w-full py-1.5 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/40 text-center cursor-pointer"
            >
              Cancel Request
            </button>
          </div>
        </article>
      </div>
    </div>

    <!-- Footer Counter -->
    <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 text-xs text-slate-400 text-center">
      Showing <strong class="text-slate-700 dark:text-slate-200">{{ filteredFilings.length }}</strong> of {{ filings.length }} total request{{ filings.length !== 1 ? 's' : '' }}
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onUnmounted } from 'vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { FilingRecord } from '../../../types/types.myteam';

const props = withDefaults(
  defineProps<{
    filings?: any[];
    isLoading?: boolean;
  }>(),
  {
    filings: () => [],
    isLoading: false,
  }
);

defineEmits<{
  (e: 'refresh'): void;
  (e: 'cancel', id: number): void;
}>();

const activeFilter = ref('all');
const searchQuery = ref('');

const filters = [
  { id: 'all', label: 'All Requests' },
  { id: 'pending', label: 'Pending', dotClass: 'bg-amber-500' },
  { id: 'approved', label: 'Approved', dotClass: 'bg-emerald-500' },
  { id: 'declined', label: 'Declined', dotClass: 'bg-rose-500' },
];

const filteredFilings = computed(() => {
  let list = props.filings as any[];
  const q = searchQuery.value.trim().toLowerCase();
  if (q) {
    list = list.filter(
      (f) =>
        (f.name && f.name.toLowerCase().includes(q)) ||
        (f.employee_name && f.employee_name.toLowerCase().includes(q)) ||
        (f.emp_id && f.emp_id.toLowerCase().includes(q)) ||
        (f.empid && f.empid.toLowerCase().includes(q)) ||
        (f.details && f.details.toLowerCase().includes(q)) ||
        (f.remarks && f.remarks.toLowerCase().includes(q))
    );
  }
  if (activeFilter.value === 'pending') list = list.filter((f) => f.status === 0);
  else if (activeFilter.value === 'approved') list = list.filter((f) => f.status === 1);
  else if (activeFilter.value === 'declined') list = list.filter((f) => f.status === 2);
  return list;
});

// Drag to scroll
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  const target = e.target as HTMLElement;
  if (['BUTTON', 'A', 'INPUT', 'SELECT', 'I'].includes(target.tagName)) return;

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

onUnmounted(() => {
  isDragging = false;
});

function getTypeBadgeClass(type?: string): string {
  const base = 'inline-flex items-center text-[10px] font-bold tracking-wide px-2.5 py-0.5 rounded-full border ';
  switch (type) {
    case 'ot':
      return base + 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/30 dark:text-purple-400 dark:border-purple-900/40';
    case 'cs':
      return base + 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/40';
    case 'aa':
      return base + 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/40';
    case 'obt':
      return base + 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/30 dark:text-indigo-400 dark:border-indigo-900/40';
    default:
      return base + 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700';
  }
}

function getTypeIcon(type?: string): string {
  switch (type) {
    case 'cs':
      return 'mdi-swap-horizontal';
    case 'aa':
      return 'mdi-clock-alert-outline';
    case 'ot':
      return 'mdi-clock-fast';
    case 'obt':
      return 'mdi-briefcase-outline';
    default:
      return 'mdi-file-document-outline';
  }
}

function getTypeLabel(type?: string): string {
  const map: Record<string, string> = { cs: 'Shift Change', aa: 'Missed Logs', ot: 'Overtime', obt: 'Official Business' };
  return map[type || ''] || type?.toUpperCase() || 'Application';
}

function getStatusBadgeClass(status?: number): string {
  const base = 'inline-flex items-center text-[10px] font-bold px-2.5 py-0.5 rounded-full border ';
  if (status === 1) return base + 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/40';
  if (status === 2) return base + 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/40';
  if (status === 3) return base + 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700';
  return base + 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/40';
}

function getStatusDot(status?: number): string {
  if (status === 1) return 'bg-emerald-500';
  if (status === 2) return 'bg-rose-500';
  if (status === 3) return 'bg-slate-400';
  return 'bg-amber-500 animate-pulse';
}

function getStatusStr(status?: number): string {
  if (status === 1) return 'Approved';
  if (status === 2) return 'Declined';
  if (status === 3) return 'Cancelled';
  return 'Pending';
}

function getInitials(name?: string): string {
  if (!name) return 'EM';
  const parts = name.trim().split(' ').filter(Boolean);
  if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
}
</script>
