<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
    <!-- Active Pay Period Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 shadow-sm hover:shadow-md transition-all duration-200 relative overflow-hidden group">
      <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-500/5 dark:bg-cyan-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Current Pay Period</span>
        <div class="p-2 rounded-lg bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 dark:text-cyan-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div>
      <div class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight mb-1">
        {{ activePeriod?.period || 'No Active Period' }}
      </div>
      <div class="flex items-center gap-2 mt-2">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60">
          <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
          {{ activePeriod?.statusLabel || 'Draft / Pending Process Timekeeping' }}
        </span>
      </div>
    </div>

    <!-- Employees Processed Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 shadow-sm hover:shadow-md transition-all duration-200 relative overflow-hidden group">
      <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/5 dark:bg-emerald-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Headcount Processed</span>
        <div class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
      </div>
      <div class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight mb-1">
        {{ metrics.employeesProcessed.toLocaleString() }} <span class="text-xs font-normal text-slate-500 dark:text-slate-400">/ {{ metrics.totalActiveEmployees.toLocaleString() }}</span>
      </div>
      <div class="w-full bg-slate-100 dark:bg-slate-700/60 rounded-full h-2 mt-3 overflow-hidden">
        <div
          class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-500"
          :style="{ width: `${progressPercentage}%` }"
        ></div>
      </div>
      <div class="text-xs text-slate-500 dark:text-slate-400 mt-2 flex justify-between">
        <span>{{ progressPercentage }}% Calculated</span>
        <span>{{ Math.max(0, metrics.totalActiveEmployees - metrics.employeesProcessed) }} Pending</span>
      </div>
    </div>

    <!-- Monthly Net Payroll Total Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 shadow-sm hover:shadow-md transition-all duration-200 relative overflow-hidden group">
      <div class="absolute top-0 right-0 w-24 h-24 bg-sky-500/5 dark:bg-sky-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Monthly Net Payroll</span>
        <div class="p-2 rounded-lg bg-sky-50 dark:bg-sky-950/50 text-sky-600 dark:text-sky-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>
      <div class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight mb-1">
        ₱{{ formattedMonthlyNet }}
      </div>
      <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 mt-2">
        <span class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-0.5">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
          </svg>
          +{{ metrics.costChangeMoM }}%
        </span>
        <span>vs previous month</span>
      </div>
    </div>

    <!-- Upcoming Pay Date Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 shadow-sm hover:shadow-md transition-all duration-200 relative overflow-hidden group">
      <div class="absolute top-0 right-0 w-24 h-24 bg-purple-500/5 dark:bg-purple-500/10 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Upcoming Pay Date</span>
        <div class="p-2 rounded-lg bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>
      <div class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight mb-1">
        {{ activePeriod?.payDate || 'TBD' }}
      </div>
      <div class="flex items-center gap-2 mt-2">
        <span v-if="daysUntilPayDate !== null && daysUntilPayDate >= 0" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-950/60 text-purple-800 dark:text-purple-300">
          Disbursement in {{ daysUntilPayDate === 0 ? 'Today' : `${daysUntilPayDate} Days` }}
        </span>
        <span v-else class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
          Scheduled
        </span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PayrollPeriodSummary, DashboardMetrics } from '../types/types.dashboard';

const props = defineProps<{
  activePeriod: PayrollPeriodSummary | null;
  metrics: DashboardMetrics;
}>();

const progressPercentage = computed(() => {
  if (!props.metrics.totalActiveEmployees) return 0;
  return Math.round((props.metrics.employeesProcessed / props.metrics.totalActiveEmployees) * 100);
});

const formattedMonthlyNet = computed(() => {
  return (props.metrics.monthlyTotalNet || 0).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
});

const daysUntilPayDate = computed(() => {
  if (!props.activePeriod?.payDate) return null;
  const payDateObj = new Date(props.activePeriod.payDate);
  if (isNaN(payDateObj.getTime())) return null;
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  payDateObj.setHours(0, 0, 0, 0);
  const diffTime = payDateObj.getTime() - today.getTime();
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
});
</script>
