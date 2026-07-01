<script setup>
import { computed } from 'vue';

const props = defineProps({
  metrics: {
    type: Object,
    default: () => ({
      employeesIncluded: 0,
      grossPayroll: 0,
      netPayroll: 0,
      pendingApprovals: 0,
      payrollProgress: 0,
      costChangeMoM: 0,
      employeesExcluded: 0
    })
  }
});

function fmtMillions(n) {
  if (!n) return '₱0';
  return '₱' + (n / 1e6).toFixed(1) + 'M';
}

const kpiCards = computed(() => [
  {
    id: 'gross',
    title: 'Gross Payroll',
    value: fmtMillions(props.metrics.grossPayroll),
    subtitle: `${props.metrics.employeesIncluded?.toLocaleString() || 0} employees included`,
    change: `+${props.metrics.costChangeMoM || 0}% vs last period`,
    changeType: 'warning',
    progress: props.metrics.payrollProgress || 0,
    icon: 'currency',
    color: 'sky'
  },
  {
    id: 'net',
    title: 'Net Payroll',
    value: fmtMillions(props.metrics.netPayroll),
    subtitle: 'After all deductions',
    change: '+2.8% vs last period',
    changeType: 'positive',
    progress: 92,
    icon: 'wallet',
    color: 'blue'
  },
  {
    id: 'approvals',
    title: 'Pending Approvals',
    value: String(props.metrics.pendingApprovals || 0),
    subtitle: 'OT, adjustments & reviews',
    change: props.metrics.pendingApprovals > 0 ? 'Action needed' : 'All clear',
    changeType: props.metrics.pendingApprovals > 0 ? 'warning' : 'positive',
    progress: props.metrics.pendingApprovals > 0 ? 40 : 100,
    icon: 'clipboard',
    color: 'amber'
  },
  {
    id: 'progress',
    title: 'Payroll Progress',
    value: `${props.metrics.payrollProgress || 0}%`,
    subtitle: `${props.metrics.employeesExcluded || 0} employees excluded`,
    change: 'On track for cutoff',
    changeType: 'positive',
    progress: Math.round(props.metrics.payrollProgress || 0),
    icon: 'chart',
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
                  : card.changeType === 'warning'
                    ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400'
                    : 'bg-rose-100 dark:bg-rose-900/50 text-rose-700 dark:text-rose-400'
              ]"
            >
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110',
            card.color === 'sky' ? 'bg-sky-50 dark:bg-sky-900/50 text-sky-600 dark:text-sky-400' : '',
            card.color === 'blue' ? 'bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : ''
          ]"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.id === 'progress' ? 'Processing complete' : 'Progress' }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'sky' ? 'bg-sky-500' : '',
              card.color === 'blue' ? 'bg-blue-500' : '',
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
