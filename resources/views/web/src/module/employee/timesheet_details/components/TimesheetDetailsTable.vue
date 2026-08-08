<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto w-full scrollbar-thin cursor-grab active:cursor-grabbing select-none"
    @mousedown="startDrag"
  >
    <table class="w-full text-left border-collapse">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <th
            class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-16 bg-slate-100 dark:bg-slate-900">
            Date</th>
          <th
            class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider w-16 bg-slate-100 dark:bg-slate-900">
            Status</th>
          <th
            class="p-3 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[120px] bg-slate-100 dark:bg-slate-900">
            Shift Type</th>

          <!-- Tab 1: Work Hours columns -->
          <template v-if="showColumns === 1">
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Shift Hrs</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Time In</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Time Out</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Actual</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Excess</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Late</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Undertime</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              NP</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              NPOT</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              OT</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900">
              Absent</th>
          </template>

          <!-- Tab 2: Applications columns -->
          <template v-if="showColumns === 2">
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[130px] bg-slate-100 dark:bg-slate-900">
              Leaves</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[130px] bg-slate-100 dark:bg-slate-900">
              Change Shift</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[150px] bg-slate-100 dark:bg-slate-900">
              Attendance Adj.</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[135px] bg-slate-100 dark:bg-slate-900">
              Overtime</th>
            <th
              class="p-3 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider min-w-[130px] bg-slate-100 dark:bg-slate-900">
              Official Business</th>
          </template>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="(entry, index) in props.timesheet.timesheets?.timesheet_records" :key="index"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
          <!-- Date Column with modern calendar badge -->
          <td class="p-3 text-center">
            <div
              class="inline-flex flex-col items-center bg-white dark:bg-slate-850 border border-slate-200 dark:border-slate-700 rounded-lg w-11 overflow-hidden shadow-sm">
              <div
                class="bg-amber-600 dark:bg-amber-700 text-white dark:text-amber-100 text-[9px] font-black uppercase py-0.5 w-full text-center">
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
                <i class="mdi mdi-arrow-right-thin text-amber-500"></i>
                {{ entry.application.cs?.newshift_str }}
              </span>
            </div>
            <span v-else class="text-slate-800 dark:text-slate-200 text-xs font-semibold">{{ entry.shift }}</span>
          </td>

          <!-- Tab 1: Work Hours data cells -->
          <template v-if="showColumns === 1">
            <td class="p-3 text-center text-xs font-medium text-slate-600 dark:text-slate-350">{{ entry.whrs?.hrs ?? '-'
              }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-800 dark:text-slate-200">{{ entry.timein ?? '-'
              }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-800 dark:text-slate-200">{{ entry.timeout ?? '-'
              }}</td>
            <td class="p-3 text-center text-xs font-bold text-amber-600 dark:text-amber-400">{{ entry.acthrs?.hrs ?? '-'
              }}</td>
            <td class="p-3 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">{{ entry.excess?.hrs ??
              '-' }}</td>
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
            <td class="p-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400">{{ entry.np?.hrs ?? '-'
              }}</td>
            <td class="p-3 text-center text-xs font-medium text-slate-500 dark:text-slate-400">{{ entry.npot?.hrs ?? '-'
              }}</td>
            <td
              class="p-3 text-center text-xs font-bold text-purple-650 dark:text-purple-400 bg-purple-500/10 dark:bg-purple-500/15 rounded-lg px-1.5 py-0.5">
              {{ entry.ot?.hrs ?? '-' }}</td>
            <td class="p-3 text-center text-xs font-bold">
              <span
                :class="entry.absent > 0 ? 'text-red-650 dark:text-red-400 font-extrabold' : 'text-slate-450 dark:text-slate-500'">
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
                      class="font-bold text-slate-800 dark:text-slate-200">{{ formatAppTime(entry.application.aa.stime) }}</span></div>
                  <div class="flex justify-between gap-1.5"><span class="text-slate-400">OUT:</span> <span
                      class="font-bold text-slate-800 dark:text-slate-200">{{ formatAppTime(entry.application.aa.etime) }}</span></div>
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
            {{ timesheet.timesheets?.grandtotal?.reghrs ?? '-' }}</td>
          <td class="p-3 text-center text-xs font-bold text-slate-450 bg-slate-100 dark:bg-slate-900">-</td>
          <td class="p-3 text-center text-xs font-bold text-slate-450 bg-slate-100 dark:bg-slate-900">-</td>
          <td
            class="p-3 text-center text-xs font-black text-amber-600 dark:text-amber-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.acthrs ?? '-' }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.excess ?? '-' }}</td>
          <td
            class="p-3 text-center text-xs font-black text-rose-600 dark:text-rose-450 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.late ?? '-' }}</td>
          <td
            class="p-3 text-center text-xs font-black text-amber-600 dark:text-amber-450 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.ut ?? '-' }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.np ?? '-' }}</td>
          <td class="p-3 text-center text-xs font-black text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.npot ?? '-' }}</td>
          <td
            class="p-3 text-center text-xs font-black text-purple-650 dark:text-purple-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.ot ?? '-' }}</td>
          <td class="p-3 text-center text-xs font-black text-red-650 dark:text-red-400 bg-slate-100 dark:bg-slate-900">
            {{ timesheet.timesheets?.grandtotal?.absent ?? '-' }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { format, parse } from 'date-fns';

const props = defineProps({
  timesheet: {
    type: Object,
    required: true
  },
  showColumns: {
    type: Number,
    default: 1
  }
});

const tableContainer = ref(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
  if (!tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  const onMouseMove = (e) => {
    if (!isDragging || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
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

function formatAppTime(timeStr) {
  if (!timeStr) return '-';
  try {
    const time = parse(timeStr, 'HH:mm:ss', new Date());
    return format(time, 'hh:mm a');
  } catch {
    return timeStr;
  }
}

// Helper for mapping status codes to badge CSS
function getStatusBadgeClass(status) {
  const base = "inline-flex items-center justify-center text-[10px] font-black uppercase px-2 py-0.5 rounded-full w-7 h-7 shadow-sm border ";
  switch (status) {
    case 'W': // Working / Work Day
      return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30";
    case 'N': // No Shift / Rest Day
      return base + "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30";
    case 'A': // Absent
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/15 dark:text-rose-400 dark:border-rose-500/30";
    case 'H': // Holiday
      return base + "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-500/10 dark:text-purple-400 dark:border-purple-500/30";
    default:
      return base + "bg-slate-100 text-slate-650 border-slate-200 dark:bg-slate-800 dark:text-slate-350 dark:border-slate-700";
  }
}

// Helper for mapping application status values to badge CSS
function getAppBadgeClass(status) {
  const base = "inline-flex items-center gap-1 text-[10px] font-black px-2.5 py-0.5 rounded-full border shadow-sm ";
  switch (status) {
    case 1: // Approved
      return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
    case 2: // Rejected
      return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
    case 0: // Pending
    default:
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/25";
  }
}
</script>

