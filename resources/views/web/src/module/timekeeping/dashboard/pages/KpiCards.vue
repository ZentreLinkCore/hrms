<script setup>
import { computed } from 'vue';

const props = defineProps({
  metrics: {
    type: Object,
    default: () => ({
      pendingShifts: 0,
      attendanceAdjustments: 0,
      unresolvedDiscrepancies: 0,
      clockedIn: 0
    })
  }
});

const totalQueue = computed(() =>
  props.metrics.pendingShifts + props.metrics.attendanceAdjustments
);

const kpiCards = computed(() => [
  {
    id: 'shifts',
    title: 'Pending Shift Changes',
    value: String(props.metrics.pendingShifts),
    subtitle: 'Awaiting manager sign-off',
    change: props.metrics.pendingShifts > 0 ? 'Action needed' : 'All clear',
    changeType: props.metrics.pendingShifts > 0 ? 'warning' : 'positive',
    progress: totalQueue.value > 0 ? Math.round((props.metrics.pendingShifts / totalQueue.value) * 100) : 0,
    icon: 'swap',
    color: 'amber'
  },
  {
    id: 'adjustments',
    title: 'Attendance Adjustments',
    value: String(props.metrics.attendanceAdjustments),
    subtitle: 'Missed punches & late justifications',
    change: props.metrics.attendanceAdjustments > 0 ? 'Review queue' : 'None pending',
    changeType: props.metrics.attendanceAdjustments > 0 ? 'warning' : 'positive',
    progress: totalQueue.value > 0 ? Math.round((props.metrics.attendanceAdjustments / totalQueue.value) * 100) : 0,
    icon: 'clock',
    color: 'blue'
  },
  {
    id: 'discrepancies',
    title: 'Unresolved Discrepancies',
    value: String(props.metrics.unresolvedDiscrepancies),
    subtitle: 'Clock-in anomalies & absences',
    change: props.metrics.unresolvedDiscrepancies > 0 ? 'High priority' : 'Roster healthy',
    changeType: props.metrics.unresolvedDiscrepancies > 0 ? 'warning' : 'positive',
    progress: props.metrics.unresolvedDiscrepancies > 0 ? 75 : 0,
    icon: 'alert',
    color: 'rose'
  },
  {
    id: 'clocked-in',
    title: 'Clocked In Today',
    value: String(props.metrics.clockedIn || 0),
    subtitle: 'Employees active on shift',
    change: 'Live headcount',
    changeType: 'positive',
    progress: Math.min((props.metrics.clockedIn || 0) * 10, 100),
    icon: 'users',
    color: 'emerald'
  }
]);
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
    <article
      v-for="card in kpiCards"
      :key="card.id"
      class="card p-5 md:p-6 group transition-all duration-200 hover:shadow-md hover:-translate-y-0.5"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ card.value }}</p>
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
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
            card.color === 'blue' ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400' : '',
            card.color === 'rose' ? 'bg-rose-50 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400' : ''
          ]"
        >
          <svg v-if="card.icon === 'swap'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
          </svg>
          <svg v-else-if="card.icon === 'clock'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="card.icon === 'alert'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          <svg v-else-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>Share of queue</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'emerald' ? 'bg-emerald-500' : '',
              card.color === 'amber' ? 'bg-amber-500' : '',
              card.color === 'blue' ? 'bg-blue-500' : '',
              card.color === 'rose' ? 'bg-rose-500' : ''
            ]"
            :style="{ width: `${card.progress}%` }"
          />
        </div>
      </div>
    </article>
  </div>
</template>
