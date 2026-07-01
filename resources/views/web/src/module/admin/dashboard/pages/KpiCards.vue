<script setup>
import { computed } from 'vue';

const props = defineProps({
  metrics: {
    type: Object,
    default: () => ({
      totalEmployees: 0,
      activeEmployees: 0,
      pendingApprovals: 0,
      payrollCost: 0,
      newHires: 0,
      attendanceRate: 0
    })
  }
});

function fmtMillions(n) {
  if (!n) return '₱0';
  return '₱' + (n / 1e6).toFixed(1) + 'M';
}

const kpiCards = computed(() => [
  {
    id: 'employees',
    title: 'Total Employees',
    value: props.metrics.totalEmployees?.toLocaleString() || '0',
    subtitle: `${props.metrics.activeEmployees?.toLocaleString() || 0} currently active`,
    change: `+${props.metrics.newHires || 0} new hires`,
    changeType: 'positive',
    progress: 92,
    icon: 'users',
    color: 'rose'
  },
  {
    id: 'payroll',
    title: 'Payroll Cost',
    value: fmtMillions(props.metrics.payrollCost),
    subtitle: 'Total this month',
    change: '+3.2% vs last month',
    changeType: 'warning',
    progress: 78,
    icon: 'currency',
    color: 'pink'
  },
  {
    id: 'approvals',
    title: 'Pending Approvals',
    value: String(props.metrics.pendingApprovals || 0),
    subtitle: 'Across all modules',
    change: props.metrics.pendingApprovals > 0 ? 'Action needed' : 'All clear',
    changeType: props.metrics.pendingApprovals > 0 ? 'warning' : 'positive',
    progress: props.metrics.pendingApprovals > 0 ? 45 : 100,
    icon: 'clipboard',
    color: 'amber'
  },
  {
    id: 'attendance',
    title: 'Attendance Rate',
    value: `${props.metrics.attendanceRate || 0}%`,
    subtitle: 'Company-wide this period',
    change: '+1.2% vs last month',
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
            card.color === 'rose' ? 'bg-rose-50 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400' : '',
            card.color === 'pink' ? 'bg-pink-50 dark:bg-pink-900/50 text-pink-600 dark:text-pink-400' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : ''
          ]"
        >
          <svg v-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <svg v-else-if="card.icon === 'currency'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="card.icon === 'clipboard'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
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
              card.color === 'rose' ? 'bg-rose-500' : '',
              card.color === 'pink' ? 'bg-pink-500' : '',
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
