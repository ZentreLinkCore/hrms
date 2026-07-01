<script setup>
import { computed } from 'vue';

const props = defineProps({
  metrics: {
    type: Object,
    default: () => ({
      totalEmployees: 0,
      openPositions: 0,
      pendingLeaves: 0,
      attendanceRate: 0
    })
  }
});

const kpiCards = computed(() => [
  {
    id: 'employees',
    title: 'Total Employees',
    value: props.metrics.totalEmployees?.toLocaleString() || '0',
    subtitle: 'Active headcount company-wide',
    change: '+12 from last month',
    changeType: 'positive',
    progress: 85,
    icon: 'users',
    color: 'violet'
  },
  {
    id: 'positions',
    title: 'Open Positions',
    value: String(props.metrics.openPositions || 0),
    subtitle: 'Roles currently hiring',
    change: '+5 new this week',
    changeType: 'positive',
    progress: 72,
    icon: 'briefcase',
    color: 'purple'
  },
  {
    id: 'leaves',
    title: 'Pending Leaves',
    value: String(props.metrics.pendingLeaves || 0),
    subtitle: 'Awaiting HR approval',
    change: props.metrics.pendingLeaves > 0 ? 'Review needed' : 'All clear',
    changeType: props.metrics.pendingLeaves > 0 ? 'warning' : 'positive',
    progress: props.metrics.pendingLeaves > 0 ? 45 : 0,
    icon: 'calendar',
    color: 'amber'
  },
  {
    id: 'attendance',
    title: 'Attendance Rate',
    value: `${props.metrics.attendanceRate || 0}%`,
    subtitle: 'Company-wide this period',
    change: '+2.1% vs last month',
    changeType: 'positive',
    progress: Math.round(props.metrics.attendanceRate || 0),
    icon: 'clock',
    color: 'emerald'
  }
]);
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
    <article
      v-for="card in kpiCards"
      :key="card.id"
      class="card p-5 md:p-6 group cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight truncate">{{ card.value }}</p>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ card.subtitle }}</p>
          <div class="flex items-center gap-1.5 mt-2">
            <span
              :class="[
                'inline-flex items-center px-1.5 py-0.5 rounded-md text-xs font-semibold',
                card.changeType === 'positive'
                  ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400'
                  : 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400'
              ]"
            >
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110',
            card.color === 'violet' ? 'bg-violet-50 dark:bg-violet-900/50 text-violet-600 dark:text-violet-400' : '',
            card.color === 'purple' ? 'bg-purple-50 dark:bg-purple-900/50 text-purple-600 dark:text-purple-400' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : ''
          ]"
        >
          <svg v-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <svg v-else-if="card.icon === 'briefcase'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <svg v-else-if="card.icon === 'calendar'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <svg v-else-if="card.icon === 'clock'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.id === 'attendance' ? 'Target attainment' : 'Progress' }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'violet' ? 'bg-violet-500' : '',
              card.color === 'purple' ? 'bg-purple-500' : '',
              card.color === 'amber' ? 'bg-amber-500' : '',
              card.color === 'emerald' ? 'bg-emerald-500' : ''
            ]"
            :style="{ width: `${card.progress}%` }"
          />
        </div>
      </div>
    </article>
  </div>
</template>
