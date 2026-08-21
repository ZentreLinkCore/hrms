<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6" aria-label="Workforce Key Performance Indicators">
    <article
      v-for="card in kpiCards"
      :key="card.id"
      class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group flex flex-col justify-between"
    >
      <div class="flex items-start justify-between gap-3">
        <div class="flex-1 min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight truncate">{{ card.value }}</p>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 leading-snug truncate" :title="card.subtitle">{{ card.subtitle }}</p>
          
          <div class="flex items-center gap-1.5 mt-2.5">
            <span
              :class="[
                'inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold tracking-tight',
                card.changeType === 'positive'
                  ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400'
                  : card.changeType === 'warning'
                  ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400'
                  : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
              ]"
            >
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 shadow-xs',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/50' : '',
            card.color === 'teal' ? 'bg-teal-50 dark:bg-teal-950/50 text-teal-600 dark:text-teal-400 border border-teal-100 dark:border-teal-900/50' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50' : '',
            card.color === 'blue' ? 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/50' : ''
          ]"
        >
          <!-- Users Icon -->
          <svg v-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <!-- Briefcase / Position Slots Icon -->
          <svg v-else-if="card.icon === 'briefcase'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <!-- Calendar / Pending Leaves Icon -->
          <svg v-else-if="card.icon === 'calendar'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <!-- Clock / Attendance Icon -->
          <svg v-else-if="card.icon === 'clock'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-3.5 border-t border-slate-100 dark:border-slate-700/80">
        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.progressLabel }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'emerald' ? 'bg-emerald-500' : '',
              card.color === 'teal' ? 'bg-teal-500' : '',
              card.color === 'amber' ? 'bg-amber-500' : '',
              card.color === 'blue' ? 'bg-blue-500' : ''
            ]"
            :style="{ width: `${card.progress}%` }"
          />
        </div>
      </div>
    </article>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { DashboardMetrics } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    metrics?: Partial<DashboardMetrics>;
  }>(),
  {
    metrics: () => ({
      totalEmployees: 0,
      activePositionSlots: 0,
      pendingLeaves: 0,
      attendanceRate: 0,
    })
  }
);

const kpiCards = computed(() => {
  const m = props.metrics || {};
  const totalEmployees = Number(m.totalEmployees) || 0;
  const activePositionSlots = Number(m.activePositionSlots) || 0;
  const pendingLeaves = Number(m.pendingLeaves) || 0;
  const attendanceRate = Number(m.attendanceRate) || 0;

  return [
    {
      id: 'employees',
      title: 'Total Employees',
      value: totalEmployees.toLocaleString(),
      subtitle: 'Active headcount company-wide',
      change: '+12 this period',
      changeType: 'positive' as const,
      progress: 88,
      progressLabel: 'Capacity ratio',
      icon: 'users',
      color: 'emerald'
    },
    {
      id: 'positions',
      title: 'Active Position Slots',
      value: String(activePositionSlots),
      subtitle: 'Defined in org structure',
      change: 'Active catalog slots',
      changeType: 'positive' as const,
      progress: 75,
      progressLabel: 'Org structure fill',
      icon: 'briefcase',
      color: 'teal'
    },
    {
      id: 'leaves',
      title: 'Pending Leaves',
      value: String(pendingLeaves),
      subtitle: 'Awaiting HR approval',
      change: pendingLeaves > 0 ? `${pendingLeaves} need review` : 'All caught up',
      changeType: pendingLeaves > 0 ? ('warning' as const) : ('positive' as const),
      progress: pendingLeaves > 0 ? Math.min(100, pendingLeaves * 20) : 0,
      progressLabel: 'Queue pressure',
      icon: 'calendar',
      color: 'amber'
    },
    {
      id: 'attendance',
      title: 'Attendance Rate',
      value: `${attendanceRate}%`,
      subtitle: 'Company-wide this period',
      change: '+2.1% vs last period',
      changeType: 'positive' as const,
      progress: Math.min(100, Math.round(attendanceRate)),
      progressLabel: 'Target attainment',
      icon: 'clock',
      color: 'blue'
    }
  ];
});
</script>
