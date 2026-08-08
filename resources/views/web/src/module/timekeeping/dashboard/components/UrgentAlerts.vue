<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-alert-circle text-xl text-rose-500"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Urgent Resolution Alerts</h2>
        <span class="px-2 py-0.5 bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 rounded-full text-[10px] font-black uppercase border border-rose-100 dark:border-rose-900/30">
          {{ (alerts?.unresolvedExceptions ?? 0) + (alerts?.pendingDisputes ?? 0) }} Open
        </span>
      </div>

      <router-link :to="{ name: 'resolution_center' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>Resolution Center</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <!-- Alert Metrics Summary Bar -->
    <div class="grid grid-cols-3 gap-2 mb-4 p-2.5 rounded-xl bg-slate-50 dark:bg-slate-750/60 border border-slate-100 dark:border-slate-700/60 text-center">
      <div>
        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 block uppercase tracking-widest">Exceptions</span>
        <span class="text-xs font-black text-rose-600 dark:text-rose-400">{{ alerts?.unresolvedExceptions ?? 0 }}</span>
      </div>
      <div>
        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 block uppercase tracking-widest">Disputes</span>
        <span class="text-xs font-black text-amber-600 dark:text-amber-400">{{ alerts?.pendingDisputes ?? 0 }}</span>
      </div>
      <div>
        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 block uppercase tracking-widest">SLA Rate</span>
        <span class="text-xs font-black text-emerald-600 dark:text-emerald-400">{{ alerts?.slaRate ?? 100 }}%</span>
      </div>
    </div>

    <!-- Alerts Item List -->
    <div v-if="alerts?.items && alerts.items.length > 0" class="space-y-2.5">
      <div v-for="item in alerts.items" :key="item.id"
        class="flex items-start gap-4 p-3 rounded-xl border transition-colors duration-150"
        :class="item.severity === 'Critical' || item.severity === 'High'
          ? 'bg-rose-50/20 dark:bg-rose-950/10 border-rose-200/40 dark:border-rose-900/20'
          : 'bg-amber-50/20 dark:bg-amber-950/10 border-amber-200/40 dark:border-amber-900/20'">

        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 font-black text-xs"
          :class="item.severity === 'Critical' || item.severity === 'High'
            ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-600'
            : 'bg-amber-100 dark:bg-amber-900/30 text-amber-600'">
          {{ getInitials(item.employeeName) }}
        </div>

        <div class="min-w-0 flex-1">
          <div class="flex items-center justify-between gap-2">
            <h3 class="text-xs font-bold text-slate-800 dark:text-slate-100">
              {{ item.employeeName }}
              <span class="font-normal text-slate-500 dark:text-slate-400">({{ item.empId }})</span>
            </h3>
            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded-md" :class="getSeverityBadgeClass(item.severity)">
              {{ item.severity }}
            </span>
          </div>
          <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">{{ item.issueType }}</p>
          <div class="mt-2 flex items-center justify-between">
            <span class="text-[10px] font-mono text-slate-500 dark:text-slate-400">Logged: {{ item.createdAt }}</span>
            <router-link :to="{ name: 'resolution_center' }"
              class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors cursor-pointer">
              <span>Investigate</span>
              <i class="mdi mdi-open-in-new text-xs"></i>
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="py-6 text-center">
      <EmptyState title="No urgent alerts" description="All attendance exceptions and disputes have been resolved." icon="mdi mdi-check-decagram-outline" />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UrgentAlertsData } from '../types/types.dashboard';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

defineProps<{
  alerts: UrgentAlertsData | null;
}>();

const { getInitials } = useInitialProfile();

function getSeverityBadgeClass(severity: string): string {
  switch (severity) {
    case 'Critical':
      return 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-900';
    case 'High':
      return 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-900';
    case 'Medium':
      return 'bg-amber-50 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50';
    default:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300';
  }
}
</script>
