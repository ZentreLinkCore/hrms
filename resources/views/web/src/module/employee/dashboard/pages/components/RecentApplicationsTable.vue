<template>
  <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 md:p-6 shadow-sm">
    <!-- Header: Title & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100 dark:border-slate-750">
      <div>
        <h3 class="text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
          <span>Recent Requests & Approvals</span>
          <span v-if="pendingCount > 0" class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
            {{ pendingCount }} Pending
          </span>
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Approval status across leaves, overtime, change shifts, log sheets, and business trips.
        </p>
      </div>

      <!-- Search Input -->
      <div class="relative w-full sm:w-56">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search doc #, date, remarks..."
          class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 text-slate-800 dark:text-slate-200 placeholder-slate-400 py-2 pl-8 pr-3 focus:ring-[#CB793A] focus:border-[#CB793A] transition-colors"
        />
        <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </div>

    <!-- Dual Filters: Status Tabs + Category Chips -->
    <div class="py-3 space-y-2.5 border-b border-slate-100 dark:border-slate-750">
      <!-- 1. Status Filter Tabs -->
      <div class="flex items-center gap-1.5 overflow-x-auto pb-1 no-scrollbar">
        <button
          v-for="tab in statusTabs"
          :key="tab.id"
          type="button"
          :class="[
            'px-3.5 py-1.5 text-xs font-bold rounded-xl transition-all duration-200 whitespace-nowrap flex items-center gap-2',
            activeStatus === tab.id
              ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-sm'
              : 'bg-slate-100 dark:bg-slate-750/70 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
          ]"
          @click="activeStatus = tab.id"
        >
          <span class="w-2 h-2 rounded-full" :class="tab.dotClass"></span>
          <span>{{ tab.label }}</span>
          <span
            :class="[
              'px-1.5 py-0.2 rounded-full text-[10px] font-mono font-black',
              activeStatus === tab.id
                ? 'bg-white/20 text-white dark:bg-slate-900/20 dark:text-slate-900'
                : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
            ]"
          >
            {{ tab.count }}
          </span>
        </button>
      </div>

      <!-- 2. Application Category Chips -->
      <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 no-scrollbar text-xs">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 shrink-0 mr-1">Type:</span>
        <button
          v-for="cat in categoryList"
          :key="cat.id"
          type="button"
          :class="[
            'px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-all whitespace-nowrap',
            activeCategory === cat.id
              ? 'bg-[#CB793A] text-white shadow-xs font-bold'
              : 'bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-750 border border-slate-200/60 dark:border-slate-750'
          ]"
          @click="activeCategory = cat.id"
        >
          {{ cat.label }}
        </button>
      </div>
    </div>

    <!-- Data Table Container with Drag-to-Scroll -->
    <div
      ref="tableContainer"
      class="mt-3 overflow-x-auto cursor-grab active:cursor-grabbing select-none pb-1"
      @mousedown="startDrag"
    >
      <div v-if="filteredItems.length === 0" class="py-12 flex flex-col items-center justify-center text-center">
        <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-900/50 flex items-center justify-center text-slate-400 mb-2 border border-slate-200/60 dark:border-slate-800">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
        </div>
        <p class="text-xs font-extrabold text-slate-700 dark:text-slate-300">No applications match your selected filters</p>
        <button
          type="button"
          class="mt-2 text-[11px] font-bold text-[#CB793A] hover:underline"
          @click="resetFilters"
        >
          Reset all filters
        </button>
      </div>

      <table v-else class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-100 dark:border-slate-750 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
            <th class="pb-2.5 pl-2">Document & Type</th>
            <th class="pb-2.5">Schedule Date</th>
            <th class="pb-2.5">Assigned Approver</th>
            <th class="pb-2.5">Status</th>
            <th class="pb-2.5 pr-2 text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-750/70 text-xs">
          <tr
            v-for="app in filteredItems"
            :key="`${app.type}_${app.id}`"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-750/40 transition-colors group cursor-pointer"
            @click="$emit('view-details', app)"
          >
            <!-- Type & Document # -->
            <td class="py-3 pl-2">
              <div class="flex items-center gap-2.5">
                <div
                  :class="[
                    'w-8 h-8 rounded-xl flex items-center justify-center shrink-0 font-bold shadow-xs border text-[10px] uppercase font-mono',
                    getTypeBadgeClass(app.type)
                  ]"
                >
                  {{ app.type }}
                </div>
                <div>
                  <p class="font-extrabold text-slate-900 dark:text-white group-hover:text-[#CB793A] dark:group-hover:text-[#E2A35A] transition-colors">
                    {{ app.str_type }}
                  </p>
                  <p class="font-mono text-[10px] text-slate-500 dark:text-slate-400 font-bold">
                    {{ app.docnumber }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Schedule Date -->
            <td class="py-3 font-bold text-slate-800 dark:text-slate-200">
              {{ app.date }}
              <span class="block text-[10px] text-slate-400 font-normal">Applied: {{ app.date_applied }}</span>
            </td>

            <!-- Approver -->
            <td class="py-3 text-slate-600 dark:text-slate-400">
              <span class="truncate block max-w-[160px] font-medium" :title="app.approver || 'Pending Assignment'">
                {{ app.approver || 'Pending Assignment' }}
              </span>
            </td>

            <!-- Status Badge -->
            <td class="py-3">
              <span
                :class="[
                  'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide',
                  getStatusClass(app.status)
                ]"
              >
                <span class="w-1.5 h-1.5 rounded-full" :class="getStatusDotClass(app.status)"></span>
                {{ getStatusText(app.status) }}
              </span>
            </td>

            <!-- Action Button -->
            <td class="py-3 pr-2 text-right">
              <button
                type="button"
                class="px-2.5 py-1 text-xs font-bold rounded-lg border border-slate-200/80 dark:border-slate-750 bg-slate-50 dark:bg-slate-900/40 hover:bg-white dark:hover:bg-slate-700 hover:border-[#CB793A]/50 text-slate-700 dark:text-slate-200 shadow-xs transition-all active:scale-95"
                @click.stop="$emit('view-details', app)"
              >
                Details
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- View All Link & Footer Meta -->
    <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center justify-between text-xs">
      <span class="text-slate-400 font-medium">Displaying {{ filteredItems.length }} of {{ applications.length }} requests</span>
      <router-link
        to="/employee/application-status"
        class="font-extrabold text-[#CB793A] dark:text-[#E2A35A] hover:underline flex items-center gap-1 transition-colors"
      >
        <span>Open Application Status Hub</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { RecentApplicationItem } from '../../types/dashboard.types';

const props = defineProps<{
  applications: RecentApplicationItem[];
  pendingCount: number;
  approvedCount: number;
  declinedCount: number;
}>();

defineEmits<{
  (e: 'view-details', app: RecentApplicationItem): void;
}>();

const tableContainer = ref<HTMLElement | null>(null);
const activeStatus = ref<string>('all'); // 'all' | 'pending' | 'approved' | 'declined'
const activeCategory = ref<string>('all'); // 'all' | 'leave' | 'ot' | 'cs' | 'aa' | 'obt'
const searchQuery = ref<string>('');

const statusTabs = computed(() => [
  { id: 'all', label: 'All Requests', count: props.applications.length, dotClass: 'bg-slate-400' },
  { id: 'pending', label: 'Pending Review', count: props.pendingCount, dotClass: 'bg-amber-500' },
  { id: 'approved', label: 'Approved', count: props.approvedCount, dotClass: 'bg-emerald-500' },
  { id: 'declined', label: 'Declined', count: props.declinedCount, dotClass: 'bg-rose-500' },
]);

const categoryList = [
  { id: 'all', label: 'All Categories' },
  { id: 'leave', label: 'Leaves' },
  { id: 'ot', label: 'Overtime' },
  { id: 'cs', label: 'Change Shift' },
  { id: 'aa', label: 'Log Sheet' },
  { id: 'obt', label: 'Business Trip' },
];

const resetFilters = () => {
  activeStatus.value = 'all';
  activeCategory.value = 'all';
  searchQuery.value = '';
};

// Filter items reactive logic
const filteredItems = computed(() => {
  let list = props.applications || [];

  // 1. Status Filter
  if (activeStatus.value === 'pending') {
    list = list.filter((app) => app.status === 0);
  } else if (activeStatus.value === 'approved') {
    list = list.filter((app) => app.status === 1);
  } else if (activeStatus.value === 'declined') {
    list = list.filter((app) => app.status === 2);
  }

  // 2. Category Filter
  if (activeCategory.value !== 'all') {
    list = list.filter((app) => app.type === activeCategory.value);
  }

  // 3. Search Query
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    list = list.filter((app) => {
      return (
        app.docnumber.toLowerCase().includes(q) ||
        app.str_type.toLowerCase().includes(q) ||
        (app.date && app.date.toLowerCase().includes(q)) ||
        (app.remarks && app.remarks.toLowerCase().includes(q)) ||
        (app.approver && app.approver.toLowerCase().includes(q))
      );
    });
  }

  return list;
});

const getTypeBadgeClass = (type: string) => {
  switch (type) {
    case 'leave':
      return 'bg-teal-50 text-teal-700 dark:bg-teal-900/40 dark:text-teal-300 border-teal-200 dark:border-teal-800/60';
    case 'ot':
      return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60';
    case 'cs':
      return 'bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300 border-amber-200 dark:border-amber-800/60';
    case 'aa':
      return 'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 border-blue-200 dark:border-blue-800/60';
    case 'obt':
      return 'bg-purple-50 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300 border-purple-200 dark:border-purple-800/60';
    default:
      return 'bg-slate-50 text-slate-700 dark:bg-slate-750 dark:text-slate-300 border-slate-200 dark:border-slate-700';
  }
};

const getStatusText = (status: number) => {
  const map: Record<number, string> = { 0: 'Pending', 1: 'Approved', 2: 'Declined', 3: 'Cancelled' };
  return map[status] || 'Unknown';
};

const getStatusClass = (status: number) => {
  switch (status) {
    case 0:
      return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60';
    case 1:
      return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60';
    case 2:
      return 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800/60';
    case 3:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700';
    default:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
  }
};

const getStatusDotClass = (status: number) => {
  switch (status) {
    case 0:
      return 'bg-amber-500 animate-pulse';
    case 1:
      return 'bg-emerald-500';
    case 2:
      return 'bg-rose-500';
    case 3:
      return 'bg-slate-400';
    default:
      return 'bg-slate-400';
  }
};

// Drag-to-scroll handler
const startDrag = (e: MouseEvent) => {
  const container = tableContainer.value;
  if (!container) return;

  const startX = e.pageX - container.offsetLeft;
  const scrollLeft = container.scrollLeft;

  const onMouseMove = (moveEvent: MouseEvent) => {
    const x = moveEvent.pageX - container.offsetLeft;
    const walk = (x - startX) * 1.5;
    container.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
};
</script>
