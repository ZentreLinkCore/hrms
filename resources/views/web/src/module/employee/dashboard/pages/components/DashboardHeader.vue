<template>
  <div class="space-y-4 mb-6">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs text-slate-500 dark:text-slate-400">
      <span class="font-semibold text-slate-700 dark:text-slate-300">Employee Portal</span>
      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
      <span class="font-bold text-[#CB793A] dark:text-[#E2A35A]" aria-current="page">Dashboard</span>
    </nav>

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
          <span>Employee Dashboard</span>
          <span
            v-if="attendance.is_clocked_in"
            class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shadow-sm"
          >
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Clocked In ({{ attendance.time_in_log }})
          </span>
        </h1>
        <p class="mt-1 text-xs md:text-sm text-slate-500 dark:text-slate-400">
          Personal timekeeping, shift logs, leave balances, payslips, and self-service requests.
        </p>
      </div>

      <!-- Live Sync Controls -->
      <div class="flex items-center gap-3 self-start sm:self-auto">
        <div class="hidden sm:flex flex-col text-right">
          <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Last Synced</span>
          <span class="text-xs font-mono font-bold text-slate-600 dark:text-slate-300">{{ lastUpdated }}</span>
        </div>

        <button
          type="button"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-750 hover:border-[#CB793A]/50 dark:hover:border-[#E2A35A]/50 shadow-sm hover:shadow transition-all duration-200 active:scale-95 disabled:opacity-50"
          :disabled="isRefreshing"
          @click="$emit('refresh')"
        >
          <svg
            class="w-4 h-4 text-[#CB793A] dark:text-[#E2A35A]"
            :class="{ 'animate-spin': isRefreshing }"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          <span>{{ isRefreshing ? 'Refreshing...' : 'Refresh' }}</span>
        </button>
      </div>
    </div>

    <!-- Hero Welcome Banner -->
    <WelcomeBanner
      portal="employee"
      :user="user"
      :badges="bannerBadges"
      :holiday="holidaySummary"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import WelcomeBanner from '@/src/components/WelcomeBanner.vue';
import { EmployeeUser, CutoffPeriod, AttendanceToday, HolidayItem } from '../../types/dashboard.types';

const props = defineProps<{
  user: EmployeeUser;
  cutoffPeriod: CutoffPeriod;
  attendance: AttendanceToday;
  nextHoliday?: HolidayItem | null;
  pendingCount?: number;
  isRefreshing: boolean;
  lastUpdated: string;
}>();

defineEmits<{
  (e: 'refresh'): void;
}>();

const bannerBadges = computed(() => {
  const shiftText = props.attendance?.shift_start && props.attendance?.shift_end
    ? `Shift: ${props.attendance.shift_start} - ${props.attendance.shift_end}`
    : (props.attendance?.is_restday ? 'Shift: Rest Day' : (props.attendance?.shift_type ? `Shift: ${props.attendance.shift_type}` : 'Shift: 08:00 AM - 05:00 PM'));

  return [
    { label: props.user?.position || 'Regular Employee', icon: 'user' },
    { label: shiftText, icon: 'calendar' },
    { label: `ID: ${props.user?.empid || '---'}`, icon: 'user' },
    { label: `Cutoff: ${props.cutoffPeriod?.formatted || 'Active Period'}`, icon: 'calendar' },
    ...(props.pendingCount && props.pendingCount > 0
      ? [{ label: `${props.pendingCount} pending request${props.pendingCount !== 1 ? 's' : ''}`, icon: 'calendar', type: 'amber' }]
      : []),
  ];
});

const holidaySummary = computed(() => {
  if (!props.nextHoliday) return null;
  const rawDate = props.nextHoliday.date || props.nextHoliday.formatted_date;
  const d = new Date(rawDate);
  return {
    title: props.nextHoliday.name,
    date: rawDate,
    monthname: isNaN(d.getTime()) ? '' : d.toLocaleString('en-US', { month: 'short' }),
    day: isNaN(d.getTime()) ? '' : d.getDate(),
  };
});
</script>
