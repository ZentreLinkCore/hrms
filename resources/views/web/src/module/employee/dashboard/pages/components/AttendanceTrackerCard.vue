<template>
  <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300">

    <!-- Header Row -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-750">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#CB793A]/20 to-[#B5722F]/20 dark:from-[#CB793A]/30 dark:to-[#B5722F]/30 text-[#CB793A] dark:text-[#E2A35A] flex items-center justify-center font-bold shadow-inner">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">
              Today's Attendance & Shift Schedule
            </h3>
            <span
              v-if="attendance.is_restday"
              class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-md bg-purple-100 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/60"
            >
              Rest Day
            </span>
            <span
              v-else-if="attendance.is_holiday"
              class="px-2 py-0.5 text-[10px] font-extrabold uppercase rounded-md bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60"
            >
              {{ attendance.holiday_name || 'Special Holiday' }}
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            {{ attendance.shift_type }} &bull;
            <span class="font-semibold text-slate-700 dark:text-slate-300">
              {{ attendance.shift_start ? `${attendance.shift_start} - ${attendance.shift_end}` : 'No scheduled shift today' }}
            </span>
          </p>
        </div>
      </div>

      <router-link
        to="/employee/timekeeping-applications?type=aa"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-[#CB793A] dark:text-[#E2A35A] bg-[#CB793A]/10 hover:bg-[#CB793A]/20 dark:bg-[#E2A35A]/15 dark:hover:bg-[#E2A35A]/25 border border-[#CB793A]/20 dark:border-[#E2A35A]/30 transition-all active:scale-95"
      >
        <span>Missed Log?</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <!-- Attendance Live Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 my-5">
      <!-- Time In Block -->
      <div class="p-4 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-750/80 hover:border-emerald-500/30 transition-colors">
        <div class="flex items-center justify-between text-xs text-slate-400 mb-1.5">
          <span class="font-bold uppercase tracking-wider text-[10px]">Clock In</span>
          <span v-if="attendance.time_in_log" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Recorded
          </span>
        </div>
        <p class="text-xl font-black text-slate-900 dark:text-white font-mono tracking-tight">
          {{ attendance.time_in_log || '---' }}
        </p>
        <span class="text-[11px] text-slate-400 block mt-0.5 truncate">
          {{ attendance.time_in_date || 'Awaiting entry timestamp' }}
        </span>
      </div>

      <!-- Time Out Block -->
      <div class="p-4 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-750/80 hover:border-blue-500/30 transition-colors">
        <div class="flex items-center justify-between text-xs text-slate-400 mb-1.5">
          <span class="font-bold uppercase tracking-wider text-[10px]">Clock Out</span>
          <span v-if="attendance.time_out_log" class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-600 dark:text-blue-400">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Recorded
          </span>
          <span v-else-if="attendance.is_clocked_in" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Active Duty
          </span>
        </div>
        <p class="text-xl font-black text-slate-900 dark:text-white font-mono tracking-tight">
          {{ attendance.time_out_log || '---' }}
        </p>
        <span class="text-[11px] text-slate-400 block mt-0.5 truncate">
          {{ attendance.time_out_date || (attendance.is_clocked_in ? 'Shift in progress' : 'Not clocked out') }}
        </span>
      </div>

      <!-- Worked Duration Block -->
      <div class="p-4 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-750/80 hover:border-[#CB793A]/30 transition-colors">
        <div class="flex items-center justify-between text-xs text-slate-400 mb-1.5">
          <span class="font-bold uppercase tracking-wider text-[10px]">Shift Duration</span>
          <span class="text-xs font-black text-[#CB793A] dark:text-[#E2A35A]">{{ attendance.progress_percent }}%</span>
        </div>
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">
          {{ attendance.worked_hours }}
        </p>
        <span class="text-[11px] text-slate-400 block mt-0.5">
          Target: <strong class="text-slate-600 dark:text-slate-300">{{ attendance.total_hours }} regular</strong>
        </span>
      </div>
    </div>

    <!-- Progress Bar with Milestone Markers -->
    <div class="space-y-2">
      <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 font-medium">
        <span>Daily Shift Rendered</span>
        <span class="font-bold text-slate-800 dark:text-slate-200">{{ attendance.worked_hours }} of {{ attendance.total_hours }}</span>
      </div>
      <div class="h-2.5 w-full bg-slate-100 dark:bg-slate-750 rounded-full overflow-hidden p-0.5">
        <div
          class="h-full rounded-full bg-gradient-to-r from-[#CB793A] via-[#E2A35A] to-emerald-500 transition-all duration-700 ease-out shadow-sm"
          :style="{ width: `${Math.min(attendance.progress_percent, 100)}%` }"
        ></div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { AttendanceToday } from '../../types/dashboard.types';

defineProps<{
  attendance: AttendanceToday;
}>();
</script>
