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
            {{ stat.formatValue(grandtotal) }}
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
import type { TimesheetGrandtotal } from '../../../types/types.myteam';

defineProps<{
  grandtotal?: TimesheetGrandtotal;
}>();

interface StatCardConfig {
  key: string;
  label: string;
  icon: string;
  iconBg: string;
  iconColor: string;
  valueColor: string;
  activeBarColor: string;
  formatValue: (totals?: TimesheetGrandtotal) => string | number;
}

const statCards: StatCardConfig[] = [
  {
    key: 'reghrs',
    label: 'Regular Hrs',
    icon: 'mdi-clock-outline',
    iconBg: 'bg-blue-50 dark:bg-blue-950/30',
    iconColor: 'text-blue-600 dark:text-blue-400',
    valueColor: 'text-slate-900 dark:text-white',
    activeBarColor: 'bg-blue-500',
    formatValue: (gt) => gt?.reghrs ?? 0,
  },
  {
    key: 'acthrs',
    label: 'Actual Worked',
    icon: 'mdi-briefcase-check-outline',
    iconBg: 'bg-emerald-50 dark:bg-emerald-950/30',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    valueColor: 'text-emerald-600 dark:text-emerald-400',
    activeBarColor: 'bg-emerald-500',
    formatValue: (gt) => gt?.acthrs ?? 0,
  },
  {
    key: 'ot',
    label: 'Overtime Hrs',
    icon: 'mdi-clock-fast',
    iconBg: 'bg-purple-50 dark:bg-purple-950/30',
    iconColor: 'text-purple-600 dark:text-purple-400',
    valueColor: 'text-purple-600 dark:text-purple-400',
    activeBarColor: 'bg-purple-500',
    formatValue: (gt) => gt?.ot ?? 0,
  },
  {
    key: 'late_ut',
    label: 'Late / UT Hrs',
    icon: 'mdi-alert-circle-outline',
    iconBg: 'bg-amber-50 dark:bg-amber-950/30',
    iconColor: 'text-amber-600 dark:text-amber-400',
    valueColor: 'text-amber-600 dark:text-amber-400',
    activeBarColor: 'bg-amber-500',
    formatValue: (gt) => `${gt?.late ?? 0} / ${gt?.ut ?? 0}`,
  },
  {
    key: 'absent',
    label: 'Absent Days',
    icon: 'mdi-account-off-outline',
    iconBg: 'bg-rose-50 dark:bg-rose-950/30',
    iconColor: 'text-rose-600 dark:text-rose-400',
    valueColor: 'text-rose-600 dark:text-rose-400',
    activeBarColor: 'bg-rose-500',
    formatValue: (gt) => gt?.absent ?? 0,
  },
];
</script>
