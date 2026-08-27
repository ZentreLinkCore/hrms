<template>
  <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div v-for="n in 2" :key="n" class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-4.5 flex items-center gap-3.5 animate-pulse">
      <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
      <div class="flex-1 space-y-2">
        <div class="h-3.5 w-36 bg-slate-200 dark:bg-slate-700 rounded"></div>
        <div class="h-3 w-56 bg-slate-200 dark:bg-slate-700 rounded"></div>
      </div>
    </div>
  </div>

  <div v-else-if="alerts && alerts.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-label="Operational Action Alerts">
    <div
      v-for="(alert, index) in alerts"
      :key="index"
      class="border rounded-2xl p-4.5 flex items-start gap-3.5 shadow-xs transition-colors group"
      :class="getAlertStyles(alert.type).card"
    >
      <div
        class="p-2.5 rounded-xl shrink-0 group-hover:scale-105 transition-transform"
        :class="getAlertStyles(alert.type).iconBg"
      >
        <svg v-if="alert.type === 'danger'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <svg v-else-if="alert.type === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>

      <div class="flex-1 min-w-0">
        <div class="flex items-center justify-between gap-2">
          <h4 class="text-xs font-bold uppercase tracking-wider" :class="getAlertStyles(alert.type).title">
            {{ alert.title }}
          </h4>
          <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold" :class="getAlertStyles(alert.type).badge">
            {{ alert.type === 'danger' ? 'Urgent' : alert.type === 'warning' ? 'Action Req.' : 'Notice' }}
          </span>
        </div>
        <p class="text-xs mt-1 leading-relaxed" :class="getAlertStyles(alert.type).text" v-html="alert.message"></p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { DashboardAlertItem } from '../types/types.dashboard';

defineProps<{
  alerts?: DashboardAlertItem[];
  loading?: boolean;
}>();

const getAlertStyles = (type: 'danger' | 'warning' | 'info') => {
  switch (type) {
    case 'danger':
      return {
        card: 'bg-rose-50/80 dark:bg-rose-950/30 border-rose-200/80 dark:border-rose-800/60 hover:border-rose-300 dark:hover:border-rose-700',
        badge: 'bg-rose-200/80 dark:bg-rose-800 text-rose-900 dark:text-rose-100',
        iconBg: 'bg-rose-100 dark:bg-rose-900/60 text-rose-700 dark:text-rose-300',
        title: 'text-rose-900 dark:text-rose-200',
        text: 'text-rose-800 dark:text-rose-300/90',
      };
    case 'warning':
      return {
        card: 'bg-amber-50/80 dark:bg-amber-950/30 border-amber-200/80 dark:border-amber-800/60 hover:border-amber-300 dark:hover:border-amber-700',
        badge: 'bg-amber-200/80 dark:bg-amber-800 text-amber-900 dark:text-amber-100',
        iconBg: 'bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300',
        title: 'text-amber-900 dark:text-amber-200',
        text: 'text-amber-800 dark:text-amber-300/90',
      };
    case 'info':
    default:
      return {
        card: 'bg-blue-50/80 dark:bg-blue-950/30 border-blue-200/80 dark:border-blue-800/60 hover:border-blue-300 dark:hover:border-blue-700',
        badge: 'bg-blue-200/80 dark:bg-blue-800 text-blue-900 dark:text-blue-100',
        iconBg: 'bg-blue-100 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300',
        title: 'text-blue-900 dark:text-blue-200',
        text: 'text-blue-800 dark:text-blue-300/90',
      };
  }
};
</script>
