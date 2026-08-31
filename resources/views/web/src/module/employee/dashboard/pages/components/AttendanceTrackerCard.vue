<template>
  <div class="h-full rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 md:p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between">
    <!-- 1. Card Header: TODAY'S ATTENDANCE & Shift Type -->
    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 dark:border-slate-750">
      <div class="flex flex-col gap-0.5">
        <div class="flex items-center gap-2">
          <span class="text-[11px] font-extrabold tracking-wider uppercase text-slate-400 dark:text-slate-400">
            TODAY'S ATTENDANCE
          </span>
          <span
            v-if="attendance.is_restday"
            class="px-2 py-0.5 text-[9.5px] font-extrabold uppercase rounded-md bg-purple-100 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/60"
          >
            Rest Day
          </span>
          <span
            v-else-if="attendance.is_holiday"
            class="px-2 py-0.5 text-[9.5px] font-extrabold uppercase rounded-md bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60"
          >
            {{ attendance.holiday_name || 'Special Holiday' }}
          </span>
        </div>
        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">
          Shift: {{ attendance.shift_type }} &bull;
          <span class="text-slate-500 dark:text-slate-400 font-medium">
            {{ attendance.shift_start ? `${attendance.shift_start} - ${attendance.shift_end}` : 'No scheduled shift' }}
          </span>
        </p>
      </div>

      <router-link
        to="/employee/timekeeping-applications?type=aa"
        class="inline-flex items-center gap-1 text-xs font-extrabold text-[#CB793A] dark:text-[#E2A35A] hover:underline"
      >
        <span>Missed Log?</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <!-- 2. Time Row (3 Centered Columns with Subtle Dividers matching Mobile App) -->
    <div class="grid grid-cols-3 items-center my-auto py-4 bg-slate-50/60 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-750/80">
      <!-- Column 1: Time In -->
      <div class="flex flex-col items-center justify-center px-2 text-center">
        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 dark:text-slate-400 mb-1">
          Time In
        </span>
        <span
          class="text-lg md:text-xl font-black font-mono tracking-tight"
          :class="attendance.time_in_log ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'"
        >
          {{ attendance.time_in_log || '--:--' }}
        </span>
        <span class="text-[10.5px] text-slate-400 dark:text-slate-500 mt-0.5 truncate max-w-[120px]">
          {{ attendance.time_in_date || 'Awaiting log' }}
        </span>
      </div>

      <!-- Column 2: Time Out -->
      <div class="flex flex-col items-center justify-center px-2 text-center border-x border-slate-200 dark:border-slate-700">
        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 dark:text-slate-400 mb-1">
          Time Out
        </span>
        <span
          class="text-lg md:text-xl font-black font-mono tracking-tight"
          :class="attendance.time_out_log ? 'text-rose-500 dark:text-rose-400' : 'text-slate-400 dark:text-slate-500'"
        >
          {{ attendance.time_out_log || '--:--' }}
        </span>
        <span class="text-[10.5px] text-slate-400 dark:text-slate-500 mt-0.5 truncate max-w-[120px]">
          {{ attendance.time_out_date || (attendance.is_clocked_in ? 'In progress' : 'Not clocked out') }}
        </span>
      </div>

      <!-- Column 3: Worked -->
      <div class="flex flex-col items-center justify-center px-2 text-center">
        <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 dark:text-slate-400 mb-1">
          Worked
        </span>
        <span class="text-lg md:text-xl font-black text-slate-900 dark:text-white tracking-tight">
          {{ attendance.worked_hours || '0h 0m' }}
        </span>
        <span class="text-[10.5px] text-slate-400 dark:text-slate-500 mt-0.5">
          Target: {{ attendance.total_hours || '8h 00m' }}
        </span>
      </div>
    </div>

    <!-- 3. Progress Bar Row -->
    <div class="space-y-1.5 pt-2 border-t border-slate-100 dark:border-slate-750">
      <div class="flex items-center justify-between text-xs font-semibold">
        <span class="text-slate-500 dark:text-slate-400 text-[11.5px]">Daily Shift Progress</span>
        <span class="text-[#CB793A] dark:text-[#E2A35A] font-bold">{{ attendance.progress_percent }}%</span>
      </div>
      <div class="h-2.5 w-full bg-amber-500/15 dark:bg-slate-700 rounded-full overflow-hidden">
        <div
          class="h-full rounded-full bg-gradient-to-r from-[#CB793A] to-[#E2A35A] transition-all duration-500 ease-out shadow-xs"
          :style="{ width: `${Math.min(Math.max(attendance.progress_percent, 0), 100)}%` }"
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
