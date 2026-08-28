<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Grid Header / Legend Row -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20">
      <div class="flex items-center gap-2">
        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Legend:</span>
        <div class="flex flex-wrap gap-1.5 ml-1">
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1 inline-block"></span> Scheduled
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 inline-block"></span> Approved
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1 inline-block"></span> Pending
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-900/40">
            <span class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1 inline-block"></span> WFH
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40">
            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1 inline-block"></span> Leave
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800">
            <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1 inline-block"></span> Rest Day
          </span>
          <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold flex items-center shrink-0 bg-slate-100 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 border border-slate-300 dark:border-slate-700">
            <i class="mdi mdi-lock text-xs mr-0.5 text-blue-600 dark:text-blue-400"></i> Locked Cell
          </span>
        </div>
      </div>
      <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 font-medium">
        <i class="mdi mdi-cursor-default-click-outline text-base text-blue-500"></i>
        <span>Read-only view. Click any schedule cell for shift inspection.</span>
      </div>
    </div>

    <!-- SKELETON LOADING STATE -->
    <div v-if="isLoading" class="p-6 space-y-4">
      <div class="flex items-center gap-4 border-b border-slate-200 dark:border-slate-800 pb-4">
        <div class="w-60 h-4 bg-slate-200 dark:bg-slate-800 rounded animate-pulse"></div>
        <div class="grow grid grid-cols-7 gap-2">
          <div v-for="i in 7" :key="i" class="h-4 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
        </div>
      </div>
      <div v-for="r in 4" :key="r" class="flex items-center gap-4 py-3 border-b border-slate-100 dark:border-slate-800">
        <div class="w-60 flex items-center gap-3">
          <div class="w-9 h-9 rounded-full bg-slate-200 dark:bg-slate-800 animate-pulse"></div>
          <div class="space-y-2">
            <div class="w-28 h-3 bg-slate-200 dark:bg-slate-800 rounded animate-pulse"></div>
            <div class="w-16 h-2 bg-slate-200 dark:bg-slate-700 rounded animate-pulse"></div>
          </div>
        </div>
        <div class="grow grid grid-cols-7 gap-2">
          <div v-for="c in 7" :key="c" class="h-16 bg-slate-100 dark:bg-slate-900 rounded-xl animate-pulse"></div>
        </div>
      </div>
    </div>

    <!-- EMPTY STATE -->
    <div v-else-if="employees.length === 0" class="p-8">
      <EmptyState
        title="No Employees Found"
        description="Your current search filters did not match any workforce records. Try clearing filters or searching another department."
        icon="mdi mdi-account-search-outline"
      />
    </div>

    <!-- ROSTER TABLE (DESKTOP & TABLET VIEW) -->
    <div
      v-else
      ref="gridContainer"
      class="overflow-x-auto grow max-w-full cursor-grab active:cursor-grabbing select-none scrollbar-thin"
      @mousedown="startDrag"
      @mousemove="onDrag"
      @mouseup="stopDrag"
      @mouseleave="stopDrag"
    >
      <table class="w-full table-fixed border-collapse min-w-240">
        <!-- Table Head -->
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200/80 dark:border-slate-700">
            <!-- Sticky Employee Column Header -->
            <th class="sticky left-0 z-20 w-60 bg-slate-50 dark:bg-slate-900 border-r border-slate-200 dark:border-slate-700 p-3.5 text-left text-xs font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider shadow-sm">
              Employee Details
            </th>
            <!-- Horizontal Day Columns Headers -->
            <th
              v-for="date in activePeriodDays"
              :key="date"
              class="w-35 p-2.5 text-center border-r border-slate-200/80 dark:border-slate-700"
              :class="{ 'bg-blue-50/50 dark:bg-blue-950/20': isToday(date) }"
            >
              <div class="text-[11px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                {{ formatDayName(date) }}
              </div>
              <div
                class="text-xs font-black mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full font-mono"
                :class="isToday(date) ? 'bg-blue-600 text-white' : 'text-slate-700 dark:text-slate-300'"
              >
                {{ formatDayNumber(date) }}
              </div>
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
          <tr
            v-for="emp in employees"
            :key="emp.id"
            class="hover:bg-slate-50/40 dark:hover:bg-slate-700/20 transition-colors"
          >
            <!-- Sticky Employee Info Column -->
            <td class="sticky left-0 z-10 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 p-3 shadow-sm">
              <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-xs font-black text-blue-700 dark:text-blue-300 shrink-0">
                  {{ getInitials(emp.fullname) }}
                </div>
                <div class="min-w-0">
                  <div class="flex items-center gap-1">
                    <p class="text-xs font-bold text-slate-850 dark:text-white truncate">
                      {{ emp.fullname }}
                    </p>
                    <i
                      v-if="emp.is_locked"
                      class="mdi mdi-lock text-blue-600 dark:text-blue-400 text-xs shrink-0"
                      title="Unit roster is locked for this period"
                    ></i>
                  </div>
                  <p class="text-[10px] font-mono font-bold text-slate-400 dark:text-slate-400 truncate">
                    {{ emp.empid }} • {{ emp.department }}
                  </p>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                    {{ emp.position }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Date Cells -->
            <td
              v-for="date in activePeriodDays"
              :key="date"
              class="p-1.5 border-r border-slate-100 dark:border-slate-700/60 align-top transition-colors relative"
              :class="{
                'bg-blue-50/20 dark:bg-blue-950/10': isToday(date),
                'bg-slate-50/50 dark:bg-slate-900/30': isLockedCell(emp.id, date)
              }"
            >
              <!-- Cell Shift Card -->
              <div
                v-if="roster[emp.id]?.[date]"
                class="shift-card roster-cell-card flex flex-col justify-between p-2.5 rounded-xl border transition-all duration-200 cursor-pointer hover:shadow-md min-h-20.5"
                :class="getShiftCardClass(roster[emp.id][date].shiftCode)"
                @click="$emit('inspect-shift', emp, date, roster[emp.id][date])"
              >
                <!-- Row 1: Icon + Shift Title + Lock & Dot Indicator -->
                <div class="flex items-center justify-between gap-1.5 min-w-0">
                  <div class="flex items-center gap-1.5 min-w-0">
                    <i class="mdi text-sm shrink-0" :class="getShiftIcon(roster[emp.id][date].shiftCode)"></i>
                    <span class="text-[11px] font-black truncate leading-tight tracking-tight font-sans" :title="roster[emp.id][date].shiftName">
                      {{ roster[emp.id][date].shiftName }}
                    </span>
                  </div>
                  <div class="flex items-center gap-1 shrink-0">
                    <i
                      v-if="isLockedCell(emp.id, date)"
                      class="mdi mdi-lock text-xs text-blue-600 dark:text-blue-400"
                      title="Locked roster cell"
                    ></i>
                    <span
                      class="w-1.5 h-1.5 rounded-full shrink-0"
                      :class="getShiftDotClass(roster[emp.id][date].shiftCode)"
                    ></span>
                  </div>
                </div>

                <!-- Row 2: Time Range -->
                <div class="text-[10px] font-bold text-slate-500 dark:text-slate-400 truncate my-1">
                  {{ roster[emp.id][date].timeRange }}
                </div>

                <!-- Row 3: Location (Left) and Status Badge (Right) -->
                <div class="flex items-center justify-between gap-1 pt-1.5 border-t border-black/5 dark:border-white/5 min-w-0">
                  <div class="text-[9px] font-semibold text-slate-500 dark:text-slate-400 flex items-center gap-0.5 truncate min-w-0" :title="roster[emp.id][date].location">
                    <i class="mdi mdi-map-marker-outline text-[11px] shrink-0 text-slate-400"></i>
                    <span class="truncate">{{ roster[emp.id][date].location || 'Main Office' }}</span>
                  </div>
                  <span
                    v-if="roster[emp.id][date].status"
                    class="text-[8px] px-1.5 py-0.5 rounded font-black uppercase tracking-wider border shrink-0"
                    :class="getStatusBadgeClass(roster[emp.id][date].status)"
                  >
                    {{ roster[emp.id][date].status }}
                  </span>
                </div>
              </div>

              <!-- Empty Cell (No Schedule) -->
              <div
                v-else
                class="min-h-20.5 rounded-xl border border-dashed border-slate-200 dark:border-slate-700/60 flex items-center justify-center text-slate-300 dark:text-slate-600 text-xs font-mono"
              >
                —
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Grid Footer with Global Pagination.vue -->
    <div class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20">
      <Pagination
        :data="pagination"
        :current-page="pagination.current_page"
        :total-pages="pagination.last_page"
        :is-loading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Pagination from '@/src/components/Pagination.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { RosterEmployee, RosterCell, PaginationInfo } from '../types/types.duty_roster';

const props = defineProps<{
  isLoading: boolean;
  employees: RosterEmployee[];
  roster: Record<string, Record<string, RosterCell>>;
  activePeriodDays: string[];
  pagination: PaginationInfo;
  isLockedForCell: (empId: number, date: string) => boolean;
}>();

const emit = defineEmits<{
  (e: 'inspect-shift', emp: RosterEmployee, date: string, details: RosterCell): void;
  (e: 'page-changed', page: number): void;
}>();

// Drag to scroll logic
const gridContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if ((e.target as HTMLElement).closest('.roster-cell-card')) return;
  if (!gridContainer.value) return;
  isDragging = true;
  startX = e.pageX - gridContainer.value.offsetLeft;
  scrollLeft = gridContainer.value.scrollLeft;
}

function onDrag(e: MouseEvent) {
  if (!isDragging || !gridContainer.value) return;
  e.preventDefault();
  const x = e.pageX - gridContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  gridContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
}

function isLockedCell(empId: number, date: string): boolean {
  return props.isLockedForCell ? props.isLockedForCell(empId, date) : false;
}

function isToday(dateStr: string): boolean {
  const today = new Date().toISOString().split('T')[0];
  return dateStr === today;
}

function formatDayName(dateStr: string): string {
  const d = new Date(dateStr);
  return d.toLocaleDateString('en-US', { weekday: 'short' });
}

function formatDayNumber(dateStr: string): string {
  const d = new Date(dateStr);
  return String(d.getDate());
}

function getInitials(name: string): string {
  if (!name) return 'EMP';
  const parts = name.split(' ');
  return parts.length > 1
    ? `${parts[0].charAt(0)}${parts[1].charAt(0)}`
    : parts[0].substring(0, 2).toUpperCase();
}

function getShiftDotClass(code?: string): string {
  switch (code) {
    case 'MORN': return 'bg-blue-500';
    case 'NGHT': return 'bg-indigo-500';
    case 'MID': return 'bg-cyan-500';
    case 'WFH': return 'bg-purple-500';
    case 'LEAV': return 'bg-rose-500';
    case 'REST': return 'bg-slate-400';
    default: return 'bg-blue-500';
  }
}

function getShiftIcon(code?: string): string {
  switch (code) {
    case 'MORN': return 'mdi-weather-sunny text-amber-500';
    case 'EVEN': return 'mdi-weather-sunset text-purple-500';
    case 'NIGH':
    case 'NGHT': return 'mdi-weather-night text-indigo-400';
    case 'REST': return 'mdi-coffee-to-go-outline text-slate-400';
    case 'LEAV': return 'mdi-calendar-remove text-rose-500';
    case 'WFH': return 'mdi-home-outline text-blue-500';
    default: return 'mdi-clock-outline text-slate-500';
  }
}

function getShiftCardClass(code?: string): string {
  switch (code) {
    case 'MORN':
      return 'bg-blue-50/70 border-blue-200/80 dark:bg-blue-950/40 dark:border-blue-800 text-blue-950 dark:text-blue-200';
    case 'EVEN':
      return 'bg-purple-50/70 border-purple-200/80 dark:bg-purple-950/40 dark:border-purple-800 text-purple-950 dark:text-purple-200';
    case 'NIGH':
    case 'NGHT':
      return 'bg-indigo-50/70 border-indigo-200/80 dark:bg-indigo-950/40 dark:border-indigo-800 text-indigo-950 dark:text-indigo-200';
    case 'REST':
      return 'bg-slate-100/80 border-slate-200 dark:bg-slate-800/60 dark:border-slate-700 text-slate-700 dark:text-slate-300';
    case 'LEAV':
      return 'bg-rose-50/70 border-rose-200/80 dark:bg-rose-950/40 dark:border-rose-800 text-rose-950 dark:text-rose-200';
    case 'WFH':
      return 'bg-cyan-50/70 border-cyan-200/80 dark:bg-cyan-950/40 dark:border-cyan-800 text-cyan-950 dark:text-cyan-200';
    default:
      return 'bg-slate-50 border-slate-200 dark:bg-slate-800/60 dark:border-slate-700 text-slate-800 dark:text-slate-200';
  }
}

function getStatusBadgeClass(status?: string): string {
  switch (status) {
    case 'Draft':
      return 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20';
    case 'Pending':
      return 'bg-amber-500/15 text-amber-600 dark:text-amber-300 border-amber-500/30';
    case 'Scheduled':
      return 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20';
    case 'Approved':
    case 'Published':
      return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20';
    case 'Disapproved':
      return 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20';
    default:
      return 'bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20';
  }
}
</script>
