<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto w-full grow cursor-grab active:cursor-grabbing select-none scrollbar-thin"
    @mousedown="startDrag"
    @mouseleave="stopDrag"
    @mouseup="stopDrag"
    @mousemove="onDrag"
  >
    <table class="w-full text-left border-collapse min-w-[1000px]">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr class="bg-slate-100 dark:bg-slate-900 text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          <th class="p-3 text-center w-16">Date</th>
          <th class="p-3 text-center w-16">Status</th>
          <th class="p-3 text-left min-w-[140px]">Shift Type</th>

          <!-- Tab 1: Work Hours columns -->
          <template v-if="showColumns === 1">
            <th class="p-3 text-center">Shift Hrs</th>
            <th class="p-3 text-center">Time In</th>
            <th class="p-3 text-center">Time Out</th>
            <th class="p-3 text-center">Actual</th>
            <th class="p-3 text-center">Excess</th>
            <th class="p-3 text-center">Late</th>
            <th class="p-3 text-center">Undertime</th>
            <th class="p-3 text-center">NP</th>
            <th class="p-3 text-center">NPOT</th>
            <th class="p-3 text-center">OT</th>
            <th class="p-3 text-center">Absent</th>
          </template>

          <!-- Tab 2: Applications columns -->
          <template v-if="showColumns === 2">
            <th class="p-3 text-center min-w-[140px]">Leaves</th>
            <th class="p-3 text-center min-w-[140px]">Change Shift</th>
            <th class="p-3 text-center min-w-[160px]">Attendance Adj.</th>
            <th class="p-3 text-center min-w-[140px]">Overtime</th>
            <th class="p-3 text-center min-w-[140px]">Official Business</th>
          </template>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="(entry, index) in props.timesheet.timesheets?.timesheet_records" :key="index"
          class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors">
          <!-- Date Column with modern teal calendar badge -->
          <td class="p-3 text-center">
            <div
              class="inline-flex flex-col items-center bg-white dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-lg w-11 overflow-hidden shadow-sm">
              <div
                class="bg-teal-600 dark:bg-teal-800 text-white dark:text-teal-100 text-[9px] font-black uppercase py-0.5 w-full text-center">
                {{ entry.monthstr }}
              </div>
              <div
                class="text-xs font-black py-0.5 text-slate-800 dark:text-slate-100 text-center w-full bg-slate-50 dark:bg-slate-900/50">
                {{ entry.daynum }}
              </div>
            </div>
          </td>

          <!-- Status badge -->
          <td class="p-3 text-center">
            <span :class="getStatusBadgeClass(entry.status)">
              {{ entry.status }}
            </span>
          </td>

          <!-- Shift Type -->
          <td class="p-3 text-left">
            <div class="flex flex-col" v-if="entry.application.cs?.status && entry.application.cs?.status === 1">
              <s class="text-rose-500 dark:text-rose-450 text-[11px] font-semibold leading-none">{{ entry.shift }}</s>
              <span class="text-slate-800 dark:text-slate-200 text-xs font-bold mt-1 inline-flex items-center gap-1">
                <i class="mdi mdi-arrow-right-thin text-teal-500"></i>
                {{ entry.application.cs?.newshift_str }}
              </span>
            </div>
            <span v-else class="text-slate-800 dark:text-slate-200 text-xs font-semibold">{{ entry.shift }}</span>
          </td>

          <!-- Tab 1: Work Hours data cells -->
          <template v-if="showColumns === 1">
            <td class="p-3 text-center text-xs font-medium text-slate-600 dark:text-slate-350">{{ entry.whrs?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-800 dark:text-slate-200">{{ entry.timein ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-800 dark:text-slate-200">{{ entry.timeout ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-bold text-teal-600 dark:text-teal-400">{{ entry.acthrs?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">{{ entry.excess?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-black">
              <span
                :class="entry.late?.hrs ? 'text-rose-600 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/15 px-1.5 py-0.5 rounded-md' : 'text-slate-400 dark:text-slate-600'">
                {{ entry.late?.hrs ?? '-' }}
              </span>
            </td>
            <td class="p-3 text-center text-xs font-black">
              <span
                :class="entry.ut?.hrs ? 'text-amber-600 dark:text-amber-450 bg-amber-500/10 dark:bg-amber-500/15 px-1.5 py-0.5 rounded-md' : 'text-slate-400 dark:text-slate-600'">
                {{ entry.ut?.hrs ?? '-' }}
              </span>
            </td>
            <td class="p-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400">{{ entry.np?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400">{{ entry.npot?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-bold text-purple-600 dark:text-purple-400 bg-purple-500/10 dark:bg-purple-500/15 rounded-lg px-1.5 py-0.5">
              {{ entry.ot?.hrs ?? '-' }}
            </td>
            <td class="p-3 text-center text-xs font-bold">
              <span
                :class="entry.absent > 0 ? 'text-rose-600 dark:text-rose-400 font-extrabold' : 'text-slate-450 dark:text-slate-500'">
                {{ entry.absent ?? '-' }}
              </span>
            </td>
          </template>

          <!-- Tab 2: Applications data cells -->
          <template v-if="showColumns === 2">
            <!-- Leaves -->
            <td class="p-3 text-center">
              <div v-if="entry.application.leave" class="flex flex-col items-center gap-1">
                <span :class="getAppBadgeClass(entry.application.leave?.status)">
                  {{ entry.application.leave.statusStr }}
                </span>
                <div class="text-[10px] text-slate-500 dark:text-slate-400 text-center font-semibold mt-1">
                  <div class="text-slate-700 dark:text-slate-200 font-bold">{{ entry.application.leave.type }}</div>
                  <div>{{ entry.application.leave.hrs === '8' ? 'Full Day' : 'Half Day' }}</div>
                </div>
              </div>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Change Shift -->
            <td class="p-3 text-center">
              <div v-if="entry.application.cs" class="flex flex-col items-center gap-1">
                <span :class="getAppBadgeClass(entry.application.cs?.status)">
                  {{ entry.application.cs.statusStr }}
                </span>
                <div
                  class="text-[10px] text-slate-700 dark:text-slate-300 text-center font-bold mt-1 truncate max-w-[130px]">
                  {{ entry.application.cs.newshift_str }}
                </div>
              </div>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Attendance Adjustment -->
            <td class="p-3 text-center">
              <div v-if="entry.application.aa" class="flex flex-col items-center gap-1">
                <span :class="getAppBadgeClass(entry.application.aa?.status)">
                  {{ entry.application.aa.statusStr }}
                </span>
                <div
                  class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold mt-1 space-y-0.5 text-left bg-slate-50 dark:bg-slate-900/60 p-1.5 rounded-lg border border-slate-100 dark:border-slate-700">
                  <div class="flex justify-between gap-1.5"><span class="text-slate-400">IN:</span> <span
                      class="font-bold text-slate-800 dark:text-slate-200">{{ formatTime(entry.application.aa.stime) }}</span></div>
                  <div class="flex justify-between gap-1.5"><span class="text-slate-400">OUT:</span> <span
                      class="font-bold text-slate-800 dark:text-slate-200">{{ formatTime(entry.application.aa.etime) }}</span></div>
                </div>
              </div>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Overtime -->
            <td class="p-3 text-center">
              <div v-if="entry.application.ot" class="flex flex-col items-center gap-1">
                <span :class="getAppBadgeClass(entry.application.ot?.status)">
                  {{ entry.application.ot.statusStr }}
                </span>
                <div
                  class="text-[10px] text-slate-600 dark:text-slate-300 font-bold mt-1 inline-flex items-center gap-1 bg-purple-500/10 dark:bg-purple-500/15 px-2 py-0.5 rounded-md text-purple-700 dark:text-purple-400 border border-purple-200/20 dark:border-purple-800/30">
                  <i class="mdi mdi-clock-outline"></i>
                  <span>{{ entry.application.ot.planhrs }} hrs</span>
                </div>
              </div>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>

            <!-- Official Business -->
            <td class="p-3 text-center">
              <div v-if="entry.application.obt" class="flex flex-col items-center gap-1">
                <span :class="getAppBadgeClass(entry.application.obt?.status)">
                  {{ entry.application.obt.statusStr }}
                </span>
                <div class="text-[10px] text-slate-700 dark:text-slate-300 text-center font-bold mt-1">
                  {{ entry.application.obt.obt_type }}
                </div>
              </div>
              <span v-else class="text-slate-300 dark:text-slate-600">-</span>
            </td>
          </template>
        </tr>
      </tbody>

      <!-- Table Footer / Sticky Totals -->
      <tfoot v-if="showColumns === 1"
        class="bg-slate-100/90 dark:bg-slate-900 border-t-2 border-slate-200 dark:border-slate-700 sticky bottom-0 z-10 font-bold">
        <tr class="divide-x divide-slate-200/50 dark:divide-slate-700/50">
          <td colspan="3"
            class="p-3 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
            Total Summary:</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.reghrs ?? 0 }}</td>
          <td class="p-3 text-center text-xs font-bold text-slate-450 bg-slate-100 dark:bg-slate-900">-</td>
          <td class="p-3 text-center text-xs font-bold text-slate-450 bg-slate-100 dark:bg-slate-900">-</td>
          <td
            class="p-3 text-center text-xs font-black text-teal-600 dark:text-teal-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.acthrs ?? 0 }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.excess ?? 0 }}</td>
          <td
            class="p-3 text-center text-xs font-black text-rose-600 dark:text-rose-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.late ?? 0 }}</td>
          <td
            class="p-3 text-center text-xs font-black text-amber-600 dark:text-amber-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.ut ?? 0 }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.np ?? 0 }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.npot ?? 0 }}</td>
          <td
            class="p-3 text-center text-xs font-black text-purple-600 dark:text-purple-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.ot ?? 0 }}</td>
          <td class="p-3 text-center text-xs font-black text-rose-600 dark:text-rose-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.absent ?? 0 }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { ref, onUnmounted } from 'vue';
import { format, parse } from 'date-fns';

const props = withDefaults(defineProps<{
  timesheet: Record<string, any>;
  showColumns?: number;
}>(), {
  timesheet: () => ({}),
  showColumns: 1
});

// Drag to scroll functionality
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e: MouseEvent) => {
  if (!tableContainer.value) return;
  const target = e.target as HTMLElement;
  if (['BUTTON', 'A', 'INPUT', 'SELECT', 'I'].includes(target.tagName)) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
};

const onDrag = (e: MouseEvent) => {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
  isDragging = false;
};

onUnmounted(() => {
  stopDrag();
});

function formatTime(timeStr: string) {
  if (!timeStr) return '-';
  try {
    return format(parse(timeStr, 'HH:mm:ss', new Date()), 'hh:mm a');
  } catch {
    return timeStr;
  }
}

// Helper for mapping status codes to badge CSS
function getStatusBadgeClass(status: string) {
  const base = "inline-flex items-center justify-center text-[10px] font-black uppercase px-2 py-0.5 rounded-full w-7 h-7 shadow-sm border ";
  switch (status) {
    case 'W':
      return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30";
    case 'N':
      return base + "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30";
    case 'A':
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-400 dark:border-rose-500/30";
    case 'H':
      return base + "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/30";
    default:
      return base + "bg-slate-100 text-slate-650 border-slate-200 dark:bg-slate-800 dark:text-slate-350 dark:border-slate-700";
  }
}

// Helper for mapping application status values to badge CSS
function getAppBadgeClass(status: number) {
  const base = "inline-flex items-center gap-1 text-[10px] font-black px-2.5 py-0.5 rounded-full border shadow-sm ";
  switch (status) {
    case 1:
      return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
    case 2:
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/25";
    case 0:
    default:
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/25";
  }
}
</script>

<style scoped></style>