<template>
  <div class="space-y-6">
    <!-- Unresolved Issues Banner -->
    <div v-if="attendance.missingLogs > 0" 
         class="p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl text-xs text-amber-700 dark:text-amber-400 flex gap-3">
      <i class="mdi mdi-alert-circle text-lg shrink-0 mt-0.5"></i>
      <div>
        <h4 class="font-extrabold uppercase tracking-wide">Unresolved Attendance Gaps</h4>
        <p class="mt-1 text-[11px] opacity-90 leading-relaxed">
          This employee has **{{ attendance.missingLogs }} missing time logs** in the active cutoffs. HR/Timekeeping must resolve these gaps or obtain approved correction applications before final endorsement.
        </p>
      </div>
    </div>

    <div v-else class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-xs text-emerald-700 dark:text-emerald-400 flex gap-3">
      <i class="mdi mdi-checkbox-marked-circle text-lg shrink-0 mt-0.5"></i>
      <div>
        <h4 class="font-extrabold uppercase tracking-wide">Logs Validated Clean</h4>
        <p class="mt-1 text-[11px] opacity-90 leading-relaxed">
          No missing logs or unresolved anomalies detected. The employee's time tracking is clean for the separation period.
        </p>
      </div>
    </div>

    <!-- Attendance Grid Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
      <!-- Card: Last Date -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-check text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Last Log Date</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ formatDate(attendance.lastAttendanceDate) }}
          </span>
        </div>
      </div>

      <!-- Card: Missing Logs -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
             :class="attendance.missingLogs > 0 ? 'bg-rose-500/10 text-rose-600 dark:text-rose-400' : 'bg-slate-200 dark:bg-slate-800 text-slate-400'">
          <i class="mdi mdi-alert-octagon text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Missing Logs</span>
          <span class="text-xs font-black mt-0.5 block"
                :class="attendance.missingLogs > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-800 dark:text-white'">
            {{ attendance.missingLogs }} Gaps
          </span>
        </div>
      </div>

      <!-- Card: Attendance Exceptions -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-amber-500/10 text-amber-600 dark:text-amber-400">
          <i class="mdi mdi-calendar-alert text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Cutoff Exceptions</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ attendance.exceptions }} Items
          </span>
        </div>
      </div>

      <!-- Card: Tardiness -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-orange-500/10 text-orange-600 dark:text-orange-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-alert text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Total Tardiness</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ attendance.tardiness }} Hours
          </span>
        </div>
      </div>

      <!-- Card: Undertime -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-arrow-out text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Total Undertime</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ attendance.undertime }} Hours
          </span>
        </div>
      </div>

      <!-- Card: Absences -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-cancel text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Absence Count</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ attendance.absences }} Days
          </span>
        </div>
      </div>

      <!-- Card: LWOP Days -->
      <div class="bg-slate-50 dark:bg-slate-900/10 border border-slate-200/50 dark:border-slate-800 p-4 rounded-xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-minus text-lg"></i>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Leave Without Pay</span>
          <span class="text-xs font-black text-slate-800 dark:text-white mt-0.5 block">
            {{ lwopDays }} Days
          </span>
        </div>
      </div>
    </div>

    <!-- Extra Hours Table Summary -->
    <div class="border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden mt-6">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-900/20 text-slate-500 dark:text-slate-400 font-extrabold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[9.5px]">
            <th class="px-4 py-3">Premium Pay Code</th>
            <th class="px-4 py-3 text-right">Accumulated Hours</th>
            <th class="px-4 py-3 text-right">Multiplier</th>
            <th class="px-4 py-3 text-right">Computed Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 text-slate-600 dark:text-slate-300">
          <tr>
            <td class="px-4 py-3 font-semibold text-slate-800 dark:text-white">Overtime Hours (OT)</td>
            <td class="px-4 py-3 text-right font-black text-slate-800 dark:text-white">{{ attendance.overtime }} Hrs</td>
            <td class="px-4 py-3 text-right">1.25x / 1.30x</td>
            <td class="px-4 py-3 text-right text-emerald-500 font-bold uppercase text-[9px] tracking-wide">Approved</td>
          </tr>
          <tr>
            <td class="px-4 py-3 font-semibold text-slate-800 dark:text-white">Night Differential (ND)</td>
            <td class="px-4 py-3 text-right font-black text-slate-800 dark:text-white">{{ attendance.nightDiff }} Hrs</td>
            <td class="px-4 py-3 text-right">1.10x</td>
            <td class="px-4 py-3 text-right text-emerald-500 font-bold uppercase text-[9px] tracking-wide">Approved</td>
          </tr>
          <tr>
            <td class="px-4 py-3 font-semibold text-slate-800 dark:text-white">Holiday & Rest Day Work</td>
            <td class="px-4 py-3 text-right font-black text-slate-800 dark:text-white">{{ attendance.holidayWork }} Hrs</td>
            <td class="px-4 py-3 text-right">1.30x / 2.00x</td>
            <td class="px-4 py-3 text-right text-slate-400 font-bold uppercase text-[9px] tracking-wide">-</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Daily Time Records (DTR) — actual time-in/out per day -->
    <div class="mt-6">
      <div class="flex items-center justify-between mb-2 gap-2 flex-wrap">
        <h4 class="text-[11px] font-extrabold uppercase tracking-wide text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
          <i class="mdi mdi-clock-time-four-outline text-sm"></i> Daily Time Records
          <span v-if="attendance.cutoffStart" class="normal-case font-semibold text-slate-400 dark:text-slate-500 tracking-normal">
            · Final cutoff {{ formatDate(attendance.cutoffStart) }} – {{ formatDate(attendance.lastWorkingDay || attendance.cutoffEnd) }}
          </span>
        </h4>
        <div class="flex items-center gap-1.5 text-[10px]">
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400 font-bold">
            <i class="mdi mdi-briefcase-check-outline"></i> {{ dtrSummary.workedDays }} worked
          </span>
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400 font-bold">
            <i class="mdi mdi-clock-outline"></i> {{ dtrSummary.totalHours.toFixed(2) }} hrs
          </span>
          <span v-if="dtrSummary.absentDays" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400 font-bold">
            <i class="mdi mdi-account-cancel-outline"></i> {{ dtrSummary.absentDays }} absent
          </span>
        </div>
      </div>

      <div v-if="dailyLogs.length" class="border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden">
        <div class="max-h-80 overflow-y-auto overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse">
            <thead class="sticky top-0 z-10">
              <tr class="bg-slate-50 dark:bg-slate-900/40 text-slate-500 dark:text-slate-400 font-extrabold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[9.5px]">
                <th class="px-3 py-2.5">Date</th>
                <th class="px-3 py-2.5">Day</th>
                <th class="px-3 py-2.5 text-center">Time In</th>
                <th class="px-3 py-2.5 text-center">Time Out</th>
                <th class="px-3 py-2.5 text-right">Hours</th>
                <th class="px-3 py-2.5 text-right">Late</th>
                <th class="px-3 py-2.5 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 text-slate-600 dark:text-slate-300">
              <tr v-for="(log, i) in dailyLogs" :key="i" class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                <td class="px-3 py-2.5 font-semibold text-slate-800 dark:text-white whitespace-nowrap">{{ formatDate(log.date) }}</td>
                <td class="px-3 py-2.5 text-slate-500 dark:text-slate-400">{{ log.day || '-' }}</td>
                <td class="px-3 py-2.5 text-center tabular-nums" :class="log.timeIn ? 'text-slate-700 dark:text-slate-200' : 'text-rose-500'">{{ log.timeIn || '— —' }}</td>
                <td class="px-3 py-2.5 text-center tabular-nums" :class="log.timeOut ? 'text-slate-700 dark:text-slate-200' : 'text-rose-500'">{{ log.timeOut || '— —' }}</td>
                <td class="px-3 py-2.5 text-right font-bold tabular-nums text-slate-800 dark:text-white">{{ log.actualHours.toFixed(2) }}</td>
                <td class="px-3 py-2.5 text-right tabular-nums" :class="log.late > 0 ? 'text-orange-500 font-semibold' : 'text-slate-400'">{{ log.late > 0 ? log.late.toFixed(2) : '-' }}</td>
                <td class="px-3 py-2.5 text-center">
                  <span v-if="log.absent > 0" class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400">Absent</span>
                  <span v-else-if="!log.timeIn || !log.timeOut" class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">Incomplete</span>
                  <span v-else class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">Present</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-else class="border border-dashed border-slate-200 dark:border-slate-800 rounded-xl p-6 text-center text-xs text-slate-400 dark:text-slate-500">
        <i class="mdi mdi-clock-remove-outline text-2xl block mb-1 opacity-60"></i>
        No time records found for this employee.
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import type { AttendanceInfo, DailyLog } from "../types/types.finalpay_processing";

const props = defineProps({
  attendance: {
    type: Object as () => AttendanceInfo,
    required: true
  },
  lwopDays: {
    type: Number,
    default: 0
  }
});

const dailyLogs = computed<DailyLog[]>(() => props.attendance?.dailyLogs ?? []);

// Worked days/hours for the final cutoff — the basis for the last unpaid salary.
const dtrSummary = computed(() => {
  const logs = dailyLogs.value;
  return {
    workedDays: logs.filter((l) => l.timeIn && l.timeOut).length,
    totalHours: logs.reduce((s, l) => s + (l.actualHours || 0), 0),
    absentDays: logs.filter((l) => l.absent > 0).length,
  };
});

function formatDate(dateStr?: string | null) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    year: "numeric"
  });
}
</script>
