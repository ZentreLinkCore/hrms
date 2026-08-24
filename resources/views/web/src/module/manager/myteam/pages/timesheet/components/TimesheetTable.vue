<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs overflow-hidden flex flex-col min-h-[500px]">
    <!-- Selected Member Context Card Subheader -->
    <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3.5" v-if="selectedEmployee">
        <div class="relative shrink-0">
          <div
            class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center text-sm font-black overflow-hidden shadow-xs"
          >
            <img
              v-if="hasCustomProfile(selectedEmployee.profile)"
              :src="getProfileImage(selectedEmployee.profile)"
              :alt="selectedEmployee.fullname"
              class="w-full h-full object-cover"
            />
            <span v-else>{{ getInitials(selectedEmployee.fullname) }}</span>
          </div>
          <span
            v-if="selectedEmployee.status === 1"
            class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 border-2 border-white dark:border-slate-800"
            title="Active Employee"
          ></span>
        </div>

        <div class="min-w-0">
          <h4 class="text-sm font-black text-slate-800 dark:text-white truncate leading-snug">
            {{ selectedEmployee.fullname }}
          </h4>
          <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-400 dark:text-slate-500 font-semibold uppercase mt-0.5">
            <span class="tracking-wider text-red-600 dark:text-red-400 font-mono">{{ selectedEmployee.empid }}</span>
            <span>•</span>
            <span class="truncate">{{ selectedEmployee.position }}</span>
            <span v-if="selectedEmployee.unit">•</span>
            <span v-if="selectedEmployee.unit" class="text-slate-600 dark:text-slate-300">{{ selectedEmployee.unit }}</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-2" v-else>
        <i class="mdi mdi-account-question-outline text-2xl text-slate-300 dark:text-slate-600"></i>
        <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">No Member Selected</span>
      </div>

      <!-- Cutoff Period Meta Display -->
      <div v-if="period?.period_start && period?.period_end" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 font-medium shrink-0">
        <i class="mdi mdi-calendar-range text-red-500 text-sm"></i>
        <span>Period: <strong class="font-mono text-slate-800 dark:text-slate-200">{{ period.period_start }}</strong> ~ <strong class="font-mono text-slate-800 dark:text-slate-200">{{ period.period_end }}</strong></span>
      </div>
    </div>

    <!-- Table Content Area -->
    <div class="grow flex flex-col relative">
      <!-- Loading Skeleton State -->
      <div v-if="isLoading" class="p-4">
        <TableSkeleton :columns="showColumns === 1 ? 12 : 6" :rows="8" />
      </div>

      <!-- Empty State -->
      <div v-else-if="!records || records.length === 0" class="grow flex flex-col items-center justify-center p-8 text-center" style="min-height: 380px;">
        <EmptyState
          title="No Timesheet Records Found"
          description="There are no attendance or application records for the selected team member in this cutoff period."
          icon="mdi mdi-calendar-blank-outline"
        />
      </div>

      <!-- Data Table Container with Drag-to-Scroll -->
      <div
        v-else
        ref="tableContainer"
        class="overflow-x-auto grow scrollbar-thin cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table id="timesheetTable" class="w-full text-left border-collapse min-w-[1000px]">
          <!-- Table Head -->
          <thead class="sticky top-0 z-10 bg-slate-50/90 dark:bg-slate-900/90 border-b border-slate-200/80 dark:border-slate-700/80 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 backdrop-blur-xs">
            <tr>
              <th scope="col" class="py-3 px-4 text-center w-16">Date</th>
              <th scope="col" class="py-3 px-4 text-center w-16">Status</th>
              <th scope="col" class="py-3 px-4 text-left min-w-[140px]">Shift Schedule</th>

              <!-- Tab 1: Work Hours Columns -->
              <template v-if="showColumns === 1">
                <th scope="col" class="py-3 px-3 text-center">Shift Hrs</th>
                <th scope="col" class="py-3 px-3 text-center">Time In</th>
                <th scope="col" class="py-3 px-3 text-center">Time Out</th>
                <th scope="col" class="py-3 px-3 text-center">Actual</th>
                <th scope="col" class="py-3 px-3 text-center">Excess</th>
                <th scope="col" class="py-3 px-3 text-center">Late</th>
                <th scope="col" class="py-3 px-3 text-center">Undertime</th>
                <th scope="col" class="py-3 px-3 text-center">NP</th>
                <th scope="col" class="py-3 px-3 text-center">NPOT</th>
                <th scope="col" class="py-3 px-3 text-center">OT</th>
                <th scope="col" class="py-3 px-3 text-center">Absent</th>
              </template>

              <!-- Tab 2: Applications Columns -->
              <template v-if="showColumns === 2">
                <th scope="col" class="py-3 px-4 text-center min-w-[140px]">Leaves</th>
                <th scope="col" class="py-3 px-4 text-center min-w-[140px]">Change Shift</th>
                <th scope="col" class="py-3 px-4 text-center min-w-[160px]">Attendance Adj.</th>
                <th scope="col" class="py-3 px-4 text-center min-w-[140px]">Overtime</th>
                <th scope="col" class="py-3 px-4 text-center min-w-[140px]">Official Business</th>
              </template>
            </tr>
          </thead>

          <!-- Table Body -->
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800 text-xs">
            <tr
              v-for="(entry, index) in records"
              :key="index"
              class="hover:bg-slate-50/80 dark:hover:bg-slate-750/40 transition-colors duration-150 group"
            >
              <!-- Date Column with Calendar Box -->
              <td class="py-2.5 px-4 text-center whitespace-nowrap">
                <div class="inline-flex flex-col items-center bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg w-10 overflow-hidden shadow-2xs">
                  <div class="bg-slate-700 dark:bg-slate-750 text-white text-[9px] font-black uppercase py-0.5 w-full text-center tracking-tighter">
                    {{ entry.monthstr }}
                  </div>
                  <div class="text-xs font-black py-0.5 text-slate-800 dark:text-slate-100 text-center w-full">
                    {{ entry.daynum }}
                  </div>
                </div>
              </td>

              <!-- Status Code Badge -->
              <td class="py-2.5 px-4 text-center whitespace-nowrap">
                <span :class="getStatusBadgeClass(entry.status)">
                  {{ entry.status }}
                </span>
              </td>

              <!-- Shift Schedule Column -->
              <td class="py-2.5 px-4 text-left whitespace-nowrap">
                <div v-if="entry.application?.cs?.status === 1" class="flex flex-col">
                  <s class="text-rose-500/80 dark:text-rose-450/80 text-[11px] font-semibold leading-none">{{ entry.shift }}</s>
                  <span class="text-slate-800 dark:text-slate-200 text-xs font-bold mt-1 inline-flex items-center gap-1">
                    <i class="mdi mdi-arrow-right-thin text-red-500"></i>
                    {{ entry.application.cs?.newshift_str }}
                  </span>
                </div>
                <span v-else class="text-slate-700 dark:text-slate-200 font-semibold">{{ entry.shift }}</span>
              </td>

              <!-- Tab 1: Work Hours Data Cells -->
              <template v-if="showColumns === 1">
                <td class="py-2.5 px-3 text-center text-slate-600 dark:text-slate-400 font-mono">{{ entry.whrs?.hrs ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">{{ entry.timein ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap">{{ entry.timeout ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center font-mono font-bold text-emerald-600 dark:text-emerald-400">{{ entry.acthrs?.hrs ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center font-mono text-slate-500 dark:text-slate-400">{{ entry.excess?.hrs ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center">
                  <span
                    v-if="entry.late?.hrs"
                    class="font-mono text-xs font-black text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/30 border border-rose-200/60 dark:border-rose-900/40 px-1.5 py-0.5 rounded-md"
                  >
                    {{ entry.late.hrs }}
                  </span>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>
                <td class="py-2.5 px-3 text-center">
                  <span
                    v-if="entry.ut?.hrs"
                    class="font-mono text-xs font-black text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/40 px-1.5 py-0.5 rounded-md"
                  >
                    {{ entry.ut.hrs }}
                  </span>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>
                <td class="py-2.5 px-3 text-center font-mono text-slate-500 dark:text-slate-400">{{ entry.np?.hrs ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center font-mono text-slate-500 dark:text-slate-400">{{ entry.npot?.hrs ?? '—' }}</td>
                <td class="py-2.5 px-3 text-center">
                  <span
                    v-if="entry.ot?.hrs"
                    class="font-mono text-xs font-bold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/30 border border-purple-200/60 dark:border-purple-900/40 px-1.5 py-0.5 rounded-md"
                  >
                    {{ entry.ot.hrs }}
                  </span>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>
                <td class="py-2.5 px-3 text-center">
                  <span
                    v-if="Number(entry.absent) > 0"
                    class="font-mono text-xs font-black text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/30 px-1.5 py-0.5 rounded-md"
                  >
                    {{ entry.absent }}
                  </span>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>
              </template>

              <!-- Tab 2: Applications Data Cells -->
              <template v-if="showColumns === 2">
                <!-- Leaves -->
                <td class="py-2.5 px-4 text-center">
                  <div v-if="entry.application?.leave" class="flex flex-col items-center gap-1">
                    <span :class="getAppBadgeClass(entry.application.leave.status)">
                      {{ entry.application.leave.statusStr }}
                    </span>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 text-center font-semibold mt-0.5">
                      <div class="text-slate-700 dark:text-slate-200 font-bold">{{ entry.application.leave.type }}</div>
                      <div>{{ entry.application.leave.hrs === '8' ? 'Full Day' : 'Half Day' }}</div>
                    </div>
                  </div>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>

                <!-- Change Shift -->
                <td class="py-2.5 px-4 text-center">
                  <div v-if="entry.application?.cs" class="flex flex-col items-center gap-1">
                    <span :class="getAppBadgeClass(entry.application.cs.status)">
                      {{ entry.application.cs.statusStr }}
                    </span>
                    <div class="text-[10px] text-slate-700 dark:text-slate-300 text-center font-bold mt-0.5 truncate max-w-[130px]">
                      {{ entry.application.cs.newshift_str }}
                    </div>
                  </div>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>

                <!-- Attendance Adjustment -->
                <td class="py-2.5 px-4 text-center">
                  <div v-if="entry.application?.aa" class="flex flex-col items-center gap-1">
                    <span :class="getAppBadgeClass(entry.application.aa.status)">
                      {{ entry.application.aa.statusStr }}
                    </span>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold mt-0.5 space-y-0.5 text-left bg-slate-50 dark:bg-slate-900/60 p-1.5 rounded-lg border border-slate-100 dark:border-slate-700">
                      <div class="flex justify-between gap-1.5 font-mono">
                        <span class="text-slate-400">IN:</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatTime(entry.application.aa.stime) }}</span>
                      </div>
                      <div class="flex justify-between gap-1.5 font-mono">
                        <span class="text-slate-400">OUT:</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatTime(entry.application.aa.etime) }}</span>
                      </div>
                    </div>
                  </div>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>

                <!-- Overtime -->
                <td class="py-2.5 px-4 text-center">
                  <div v-if="entry.application?.ot" class="flex flex-col items-center gap-1">
                    <span :class="getAppBadgeClass(entry.application.ot.status)">
                      {{ entry.application.ot.statusStr }}
                    </span>
                    <div class="text-[10px] text-purple-700 dark:text-purple-400 font-bold mt-0.5 inline-flex items-center gap-1 bg-purple-50 dark:bg-purple-950/30 px-2 py-0.5 rounded-md border border-purple-200/40 dark:border-purple-800/40 font-mono">
                      <i class="mdi mdi-clock-outline"></i>
                      <span>{{ entry.application.ot.planhrs }} hrs</span>
                    </div>
                  </div>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>

                <!-- Official Business -->
                <td class="py-2.5 px-4 text-center">
                  <div v-if="entry.application?.obt" class="flex flex-col items-center gap-1">
                    <span :class="getAppBadgeClass(entry.application.obt.status)">
                      {{ entry.application.obt.statusStr }}
                    </span>
                    <div class="text-[10px] text-slate-700 dark:text-slate-300 text-center font-bold mt-0.5">
                      {{ entry.application.obt.obt_type }}
                    </div>
                  </div>
                  <span v-else class="text-slate-300 dark:text-slate-600 font-mono">—</span>
                </td>
              </template>
            </tr>
          </tbody>

          <!-- Table Sticky Footer / Summary Totals -->
          <tfoot
            v-if="showColumns === 1 && records.length > 0"
            class="bg-slate-100/95 dark:bg-slate-900/95 border-t-2 border-slate-200 dark:border-slate-700 sticky bottom-0 z-10 font-bold text-xs backdrop-blur-xs"
          >
            <tr class="divide-x divide-slate-200/60 dark:divide-slate-700/60">
              <td colspan="3" class="py-3 px-4 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
                Total Summary:
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-slate-800 dark:text-white">
                {{ grandtotal?.reghrs ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center text-slate-400 font-mono">—</td>
              <td class="py-3 px-3 text-center text-slate-400 font-mono">—</td>
              <td class="py-3 px-3 text-center font-mono font-black text-emerald-600 dark:text-emerald-400">
                {{ grandtotal?.acthrs ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-slate-800 dark:text-white">
                {{ grandtotal?.excess ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-rose-600 dark:text-rose-400">
                {{ grandtotal?.late ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-amber-600 dark:text-amber-400">
                {{ grandtotal?.ut ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-slate-800 dark:text-white">
                {{ grandtotal?.np ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-slate-800 dark:text-white">
                {{ grandtotal?.npot ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-purple-600 dark:text-purple-400">
                {{ grandtotal?.ot ?? 0 }}
              </td>
              <td class="py-3 px-3 text-center font-mono font-black text-rose-600 dark:text-rose-400">
                {{ grandtotal?.absent ?? 0 }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import { format, parse } from 'date-fns';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type {
  EmployeeListItem,
  TimesheetPeriod,
  TimesheetRecord,
  TimesheetGrandtotal,
} from '../../../types/types.myteam';

withDefaults(
  defineProps<{
    records?: TimesheetRecord[];
    grandtotal?: TimesheetGrandtotal;
    selectedEmployee?: EmployeeListItem | null;
    period?: TimesheetPeriod;
    showColumns?: number;
    isLoading?: boolean;
  }>(),
  {
    records: () => [],
    showColumns: 1,
    isLoading: false,
  }
);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

// Drag-to-scroll implementation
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

function formatTime(timeStr?: string): string {
  if (!timeStr) return '—';
  try {
    return format(parse(timeStr, 'HH:mm:ss', new Date()), 'hh:mm a');
  } catch {
    return timeStr;
  }
}

function getStatusBadgeClass(status?: string): string {
  const base = 'inline-flex items-center justify-center text-[10px] font-black uppercase px-2 py-0.5 rounded-full w-7 h-7 shadow-2xs border ';
  switch (status) {
    case 'W':
      return base + 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30';
    case 'N':
      return base + 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30';
    case 'A':
      return base + 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-400 dark:border-rose-500/30';
    case 'H':
      return base + 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/30';
    default:
      return base + 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700';
  }
}

function getAppBadgeClass(status?: number): string {
  const base = 'inline-flex items-center gap-1 text-[10px] font-black px-2.5 py-0.5 rounded-full border shadow-2xs ';
  switch (status) {
    case 1:
      return base + 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25';
    case 2:
      return base + 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/25';
    case 0:
    default:
      return base + 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/25';
  }
}
</script>
