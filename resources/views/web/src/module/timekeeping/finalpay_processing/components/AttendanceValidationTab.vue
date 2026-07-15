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
                :class="attendance.missingLogs > 0 ? 'text-rose-600 dark:text-rose-455' : 'text-slate-800 dark:text-white'">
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
        <div class="w-8 h-8 rounded-lg bg-red-500/10 text-red-650 dark:text-red-400 flex items-center justify-center shrink-0">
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
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 text-slate-600 dark:text-slate-350">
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
  </div>
</template>

<script setup lang="ts">
import type { AttendanceInfo } from "../types/types.finalpay_processing";

defineProps({
  attendance: {
    type: Object as () => AttendanceInfo,
    required: true
  },
  lwopDays: {
    type: Number,
    default: 0
  }
});

function formatDate(dateStr?: string) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    year: "numeric"
  });
}
</script>
