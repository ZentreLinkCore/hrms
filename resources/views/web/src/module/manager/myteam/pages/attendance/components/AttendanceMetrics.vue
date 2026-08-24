<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 md:gap-4">
    <div
      v-for="stat in statCards"
      :key="stat.key"
      class="relative overflow-hidden p-4 md:p-4.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/70 shadow-xs hover:shadow-md transition-all duration-200 group"
    >
      <div class="flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 truncate">
            {{ stat.label }}
          </p>
          <h3 :class="['text-2xl md:text-3xl font-black mt-1 tracking-tight leading-none', stat.valueColor]">
            {{ statistics[stat.key] ?? 0 }}
          </h3>
        </div>
        <div :class="['w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105 shadow-xs', stat.iconBg, stat.iconColor]">
          <i :class="['mdi text-xl', stat.icon]"></i>
        </div>
      </div>

      <!-- Bottom colored accent bar -->
      <div :class="['absolute bottom-0 left-0 right-0 h-1', stat.activeBarColor]"></div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { AttendanceStatistics } from '../../../types/types.myteam';

defineProps<{
  statistics: AttendanceStatistics;
}>();

interface StatCardConfig {
  key: keyof AttendanceStatistics;
  label: string;
  icon: string;
  iconBg: string;
  iconColor: string;
  valueColor: string;
  activeBarColor: string;
}

const statCards: StatCardConfig[] = [
  {
    key: 'total',
    label: 'Total Members',
    icon: 'mdi-account-group',
    iconBg: 'bg-slate-100 dark:bg-slate-700/60',
    iconColor: 'text-slate-600 dark:text-slate-300',
    valueColor: 'text-slate-900 dark:text-white',
    activeBarColor: 'bg-slate-400 dark:bg-slate-600',
  },
  {
    key: 'present',
    label: 'Present Today',
    icon: 'mdi-account-check',
    iconBg: 'bg-emerald-50 dark:bg-emerald-950/30',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    valueColor: 'text-emerald-600 dark:text-emerald-400',
    activeBarColor: 'bg-emerald-500',
  },
  {
    key: 'late',
    label: 'Late Arrivals',
    icon: 'mdi-clock-alert-outline',
    iconBg: 'bg-amber-50 dark:bg-amber-950/30',
    iconColor: 'text-amber-600 dark:text-amber-400',
    valueColor: 'text-amber-600 dark:text-amber-400',
    activeBarColor: 'bg-amber-500',
  },
  {
    key: 'absent',
    label: 'Absent Today',
    icon: 'mdi-account-remove',
    iconBg: 'bg-rose-50 dark:bg-rose-950/30',
    iconColor: 'text-rose-600 dark:text-rose-400',
    valueColor: 'text-rose-600 dark:text-rose-400',
    activeBarColor: 'bg-rose-500',
  },
  {
    key: 'leave',
    label: 'On Leave',
    icon: 'mdi-account-off',
    iconBg: 'bg-indigo-50 dark:bg-indigo-950/30',
    iconColor: 'text-indigo-600 dark:text-indigo-400',
    valueColor: 'text-indigo-600 dark:text-indigo-400',
    activeBarColor: 'bg-indigo-500',
  },
];
</script>
