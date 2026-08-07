<template>
  <div class="space-y-4">
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-4 md:p-5">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <!-- Search Input -->
        <div class="flex-1">
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Search shift</label>
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input
              v-model="store.searchQuery.value"
              type="text"
              placeholder="Search by code or name"
              class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 py-2.5 pl-10 pr-3 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none"
            />
          </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-3 flex-1">
          <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Status</label>
            <CSelect
              v-model="store.selectedStatusFilter.value"
              :options="statusOptions"
              placeholder="All Status"
              :searchable="false"
            />
          </div>
          <div>
            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Time band</label>
            <CSelect
              v-model="store.selectedTimeBandFilter.value"
              :options="timeBandOptions"
              placeholder="All Time Bands"
              :searchable="false"
            />
          </div>
          <div class="flex items-end gap-2">
            <button type="button" class="flex-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 px-3 py-2.5 text-sm font-semibold text-slate-600 dark:text-slate-300" @click="store.resetFilters">
              Reset
            </button>
            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-white dark:bg-slate-900/60">
              <button type="button" title="Weekly Matrix Table" class="px-3 py-2 text-sm" :class="store.viewMode.value === 'table' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" @click="store.setViewMode('table')">
                <i class="mdi mdi-table"></i>
              </button>
              <button type="button" title="Card Grid View" class="px-3 py-2 text-sm" :class="store.viewMode.value === 'grid' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" @click="store.setViewMode('grid')">
                <i class="mdi mdi-view-grid-outline"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="store.isLoading.value" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-6">
      <TableSkeleton :columns="11" :rows="5" />
    </div>

    <div v-else-if="!store.shifts.value.length" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm p-8">
      <EmptyState title="No shift templates found" description="Try adjusting the search or filters to find an existing template." />
    </div>

    <div v-else>
      <!-- Weekly Shift Pattern Matrix Table View -->
      <div v-if="store.viewMode.value === 'table'" class="overflow-hidden rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm">
        <div
          class="overflow-x-auto select-none cursor-grab active:cursor-grabbing scrollbar-thin transition-opacity duration-200"
          @mousedown="store.startDrag($event)"
        >
          <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
            <thead class="bg-slate-50 dark:bg-slate-900/40">
              <tr>
                <th class="px-4 py-3.5 text-left text-[10px] font-black uppercase tracking-widest text-slate-500 sticky left-0 bg-slate-50 dark:bg-slate-900/90 z-10 min-w-[180px]">Shift Profile</th>
                <th class="px-3 py-3.5 text-left text-[10px] font-black uppercase tracking-widest text-slate-500 min-w-[150px]">Time Window</th>
                <th class="px-3 py-3.5 text-left text-[10px] font-black uppercase tracking-widest text-slate-500 min-w-[130px]">Break</th>
                <th class="px-3 py-3.5 text-center text-[10px] font-black uppercase tracking-widest text-slate-500 min-w-[160px]">Weekly Pattern</th>
                <th class="px-3 py-3.5 text-center text-[10px] font-black uppercase tracking-widest text-slate-500 min-w-[140px]">Assigned Employees</th>
                <th class="px-3 py-3.5 text-center text-[10px] font-black uppercase tracking-widest text-slate-500">Status</th>
                <th class="px-4 py-3.5 text-right text-[10px] font-black uppercase tracking-widest text-slate-500">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
              <tr v-for="shift in store.shifts.value" :key="shift.id" class="hover:bg-slate-50/80 dark:hover:bg-slate-900/20">
                <!-- Shift Profile Name & Code -->
                <td class="px-4 py-4 sticky left-0 bg-white dark:bg-slate-800 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">
                  <div class="flex items-center gap-3">
                    <span class="h-3 w-3 rounded-full shrink-0" :class="chipClass(shift.color)"></span>
                    <div class="min-w-0">
                      <div class="font-bold text-xs text-slate-900 dark:text-white truncate">{{ shift.name }}</div>
                      <div class="text-[10px] text-slate-500 font-mono">{{ shift.code }}</div>
                    </div>
                  </div>
                </td>

                <!-- Time Window (12-Hour AM/PM) -->
                <td class="px-3 py-4 text-xs font-semibold text-slate-700 dark:text-slate-200 whitespace-nowrap">
                  <div>{{ format12Hr(shift.startTime) }} – {{ format12Hr(shift.endTime) }}</div>
                  <div v-if="isOvernight(shift)" class="mt-0.5 inline-flex items-center rounded-full bg-amber-50 dark:bg-amber-950/40 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300">
                    Overnight
                  </div>
                </td>

                <!-- Break Info -->
                <td class="px-3 py-4 text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap">
                  <div class="font-semibold">{{ shift.breakMinutes || 60 }} mins</div>
                  <div class="text-[10px] text-slate-400 font-mono" v-if="shift.breakStart">
                    Start: {{ format12Hr(shift.breakStart) }}
                  </div>
                </td>

                <!-- Compressed Weekly Pattern Button -->
                <td class="px-3 py-4 text-center">
                  <button
                    type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 font-bold text-xs hover:bg-blue-100 dark:hover:bg-blue-900/60 transition-colors cursor-pointer"
                    @click="store.openPatternModal(shift)"
                  >
                    <i class="mdi mdi-calendar-week text-sm"></i>
                    <span>View Pattern (7 Days)</span>
                  </button>
                </td>

                <!-- Assigned Employees Count -->
                <td class="px-3 py-4 text-center whitespace-nowrap">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700/70 text-slate-800 dark:text-slate-200 font-mono font-bold text-xs">
                    <i class="mdi mdi-account-group-outline text-slate-400 text-sm"></i>
                    {{ shift.assignedEmployees || 0 }}
                  </span>
                </td>

                <!-- Status -->
                <td class="px-3 py-4 text-center">
                  <StatusBadge :status="shift.status" :custom-label="capitalize(shift.status)" />
                </td>

                <!-- Actions Dropdown Button -->
                <td class="px-4 py-4 text-right">
                  <div class="inline-block" @click.stop>
                    <button
                      type="button"
                      title="Actions"
                      class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-2xs"
                      @click="toggleActionMenu($event, shift)"
                    >
                      <i class="mdi mdi-dots-vertical text-base"></i>
                    </button>

                    <!-- Teleported Action Dropdown Menu Popover -->
                    <Teleport to="body">
                      <Transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                      >
                        <div
                          v-if="openActionMenuId === shift.id"
                          class="fixed w-48 rounded-2xl bg-white dark:bg-slate-800 shadow-2xl border border-slate-200/80 dark:border-slate-700 py-1.5 z-[9999] divide-y divide-slate-100 dark:divide-slate-700/60"
                          :style="{ top: `${menuPosition.top}px`, left: `${menuPosition.left}px` }"
                          @click.stop
                        >
                          <div class="py-1">
                            <button
                              type="button"
                              class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 flex items-center gap-2 transition-colors cursor-pointer"
                              @click="closeActionMenu(); store.openEditModal(shift);"
                            >
                              <i class="mdi mdi-pencil-outline text-slate-400 text-sm"></i>
                              <span>Edit Shift</span>
                            </button>
                            <button
                              type="button"
                              class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 flex items-center gap-2 transition-colors cursor-pointer"
                              @click="closeActionMenu(); store.toggleShiftStatus(shift);"
                            >
                              <i class="mdi mdi-power text-slate-400 text-sm"></i>
                              <span>Toggle {{ shift.status === 'active' ? 'Inactive' : 'Active' }}</span>
                            </button>
                            <button
                              type="button"
                              class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700/60 flex items-center gap-2 transition-colors cursor-pointer"
                              @click="closeActionMenu(); store.duplicateShift(shift);"
                            >
                              <i class="mdi mdi-content-copy text-slate-400 text-sm"></i>
                              <span>Duplicate Shift</span>
                            </button>
                          </div>

                          <div class="py-1">
                            <button
                              type="button"
                              class="w-full px-3.5 py-2 text-left text-xs font-bold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 flex items-center gap-2 transition-colors cursor-pointer"
                              @click="closeActionMenu(); store.promptDeleteShift(shift);"
                            >
                              <i class="mdi mdi-trash-can-outline text-red-500 text-sm"></i>
                              <span>Delete Shift</span>
                            </button>
                          </div>
                        </div>
                      </Transition>
                    </Teleport>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Card Grid View -->
      <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <div v-for="shift in store.shifts.value" :key="shift.id" class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="h-3 w-3 rounded-full" :class="chipClass(shift.color)"></span>
              <div>
                <div class="font-semibold text-slate-900 dark:text-white">{{ shift.name }}</div>
                <div class="text-xs text-slate-500">{{ shift.code }}</div>
              </div>
            </div>
            <StatusBadge :status="shift.status" :custom-label="capitalize(shift.status)" />
          </div>
          <div class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
            <div class="flex items-center justify-between"><span>Time</span><span>{{ format12Hr(shift.startTime) }} – {{ format12Hr(shift.endTime) }}</span></div>
            <div class="flex items-center justify-between"><span>Regular hours</span><span>{{ shift.regularHours }} hrs</span></div>
            <div class="flex items-center justify-between"><span>Break</span><span>{{ shift.breakMinutes || 60 }} mins</span></div>
            <div class="flex items-center justify-between"><span>Employees</span><span>{{ shift.assignedEmployees }}</span></div>
          </div>
          <div class="mt-4 flex justify-end gap-2">
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 cursor-pointer" @click="store.openEditModal(shift)">
              <i class="mdi mdi-pencil-outline"></i>
            </button>
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 cursor-pointer" @click="store.toggleShiftStatus(shift)">
              <i class="mdi mdi-power"></i>
            </button>
            <button type="button" class="rounded-lg border border-slate-200 px-2.5 py-2 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 cursor-pointer" @click="store.duplicateShift(shift)">
              <i class="mdi mdi-content-copy"></i>
            </button>
            <button type="button" class="rounded-lg border border-red-200 dark:border-red-900/50 px-2.5 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer" @click="store.promptDeleteShift(shift)">
              <i class="mdi mdi-trash-can-outline"></i>
            </button>
          </div>
        </div>
      </div>

      <div v-if="store.pagination.value.last_page > 1" class="mt-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm">
        <Pagination :data="store.pagination.value" :current-page="store.currentPage.value" :total-pages="store.pagination.value.last_page" :limit="5" @page-changed="store.goToPage" />
      </div>
    </div>

    <button type="button" class="fixed bottom-6 right-6 flex h-14 w-14 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg shadow-blue-600/30 lg:hidden" @click="store.openAddModal">
      <i class="mdi mdi-plus text-2xl"></i>
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';
import CSelect from '@/src/components/select/CSelect.vue';

defineProps({
  store: { type: Object, required: true }
});

const openActionMenuId = ref<string | number | null>(null);
const menuPosition = ref<{ top: number; left: number }>({ top: 0, left: 0 });

function toggleActionMenu(event: MouseEvent, shift: any) {
  event.stopPropagation();
  if (openActionMenuId.value === shift.id) {
    openActionMenuId.value = null;
  } else {
    const target = event.currentTarget as HTMLElement;
    if (target) {
      const rect = target.getBoundingClientRect();
      const menuWidth = 192;
      const menuHeight = 180;
      const spaceBelow = window.innerHeight - rect.bottom;

      // Auto-flip upwards if space below is insufficient
      const topPos = spaceBelow < menuHeight && rect.top > menuHeight
        ? rect.top - menuHeight - 6
        : rect.bottom + 6;

      menuPosition.value = {
        top: Math.max(10, topPos),
        left: Math.max(16, rect.right - menuWidth)
      };
    }
    openActionMenuId.value = shift.id;
  }
}

function closeActionMenu() {
  openActionMenuId.value = null;
}

onMounted(() => {
  window.addEventListener('click', closeActionMenu);
  window.addEventListener('scroll', closeActionMenu, true);
  window.addEventListener('resize', closeActionMenu);
});

onUnmounted(() => {
  window.removeEventListener('click', closeActionMenu);
  window.removeEventListener('scroll', closeActionMenu, true);
  window.removeEventListener('resize', closeActionMenu);
});

const statusOptions = [
  { value: 'All', label: 'All Status' },
  { value: 'Active', label: 'Active' },
  { value: 'Inactive', label: 'Inactive' },
];

const timeBandOptions = [
  { value: 'All', label: 'All Time Bands' },
  { value: 'Day', label: 'Day Shift' },
  { value: 'Evening', label: 'Evening Shift' },
  { value: 'Night', label: 'Night Shift' },
  { value: 'Rest', label: 'Rest Day' },
];

function format12Hr(timeStr?: string) {
  if (!timeStr || timeStr === '—') return '—';
  const parts = String(timeStr).split(':');
  if (parts.length < 2) return timeStr;
  let hrs = parseInt(parts[0], 10);
  const mins = parts[1];
  if (isNaN(hrs)) return timeStr;
  const ampm = hrs >= 12 ? 'PM' : 'AM';
  hrs = hrs % 12;
  if (hrs === 0) hrs = 12;
  return `${hrs}:${mins} ${ampm}`;
}

function chipClass(color?: string) {
  const classes: Record<string, string> = {
    emerald: 'bg-emerald-500',
    blue: 'bg-blue-500',
    indigo: 'bg-indigo-500',
    slate: 'bg-slate-500',
    amber: 'bg-amber-500'
  };
  return classes[color || ''] || 'bg-slate-400';
}

function getDayShiftText(shift: any, day: string) {
  const isRestShift = shift?.color === 'slate' || String(shift?.name).toLowerCase().includes('rest');
  if (isRestShift) {
    return 'Rest Day';
  }

  const dayKey = `${day}Shift`;
  if (shift[dayKey]) {
    return shift[dayKey];
  }

  if (day === 'sun') {
    return 'Rest Day';
  }
  
  const timeFormatted = `${format12Hr(shift.startTime)}–${format12Hr(shift.endTime)}`;
  return `${shift.name} (${timeFormatted})`;
}

function dayBadgeClass(shift: any, day: string) {
  const text = getDayShiftText(shift, day);
  if (text === 'Rest Day') {
    return 'bg-slate-100 dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-700';
  }
  if (shift.isNightShift || shift.color === 'indigo') {
    return 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 border border-indigo-200/50 dark:border-indigo-800/40';
  }
  return 'bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/40';
}

function isOvernight(shift: any) {
  return shift.endTime < shift.startTime;
}

function capitalize(value: any) {
  return String(value || '').charAt(0).toUpperCase() + String(value || '').slice(1);
}
</script>
