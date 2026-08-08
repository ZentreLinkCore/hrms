<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          Urgent Resolution Alerts
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Unresolved attendance exceptions and disputes
        </p>
      </div>

      <router-link :to="{ name: 'resolution_center' }"
        class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline">
        Resolution Center
      </router-link>
    </div>

    <!-- Alert Metrics Summary Bar -->
    <div class="grid grid-cols-3 gap-2 mb-4 p-2.5 rounded-lg bg-slate-50 dark:bg-slate-750/60 border border-slate-100 dark:border-slate-700/60 text-center">
      <div>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Exceptions</span>
        <span class="text-xs font-bold text-red-600 dark:text-red-400">{{ alerts?.unresolvedExceptions ?? 0 }}</span>
      </div>
      <div>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Disputes</span>
        <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{ alerts?.pendingDisputes ?? 0 }}</span>
      </div>
      <div>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Resolution SLA</span>
        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">{{ alerts?.slaRate ?? 100 }}%</span>
      </div>
    </div>

    <!-- Alerts Item List -->
    <div v-if="alerts?.items && alerts.items.length > 0" class="space-y-2.5">
      <div v-for="item in alerts.items" :key="item.id"
        class="p-2.5 rounded-lg bg-slate-50/70 dark:bg-slate-750/50 border border-slate-100 dark:border-slate-700/60 flex items-start justify-between gap-2.5">
        
        <div class="flex items-start gap-2">
          <!-- Initials avatar -->
          <div class="w-7 h-7 rounded-full bg-red-100 dark:bg-red-950/60 text-red-700 dark:text-red-300 font-bold text-[10px] flex items-center justify-center shrink-0 border border-red-200 dark:border-red-900/50 mt-0.5">
            {{ getInitials(item.employeeName) }}
          </div>

          <div>
            <div class="flex items-center gap-1.5 flex-wrap">
              <span class="font-semibold text-xs text-slate-800 dark:text-slate-200">{{ item.employeeName }}</span>
              <span class="px-1.5 py-0.2 rounded text-[10px] font-bold" :class="getSeverityBadgeClass(item.severity)">
                {{ item.severity }}
              </span>
            </div>
            <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400 block mt-0.5">
              {{ item.issueType }}
            </span>
            <span class="text-[10px] text-slate-400 dark:text-slate-500 block">
              Logged: {{ item.createdAt }}
            </span>
          </div>
        </div>

        <router-link :to="{ name: 'resolution_center' }"
          class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 shrink-0 self-center">
          Investigate →
        </router-link>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="py-6 text-center">
      <EmptyState title="No urgent alerts" description="All attendance exceptions and disputes have been resolved." />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UrgentAlertsData } from '../types/types.dashboard';

defineProps<{
  alerts: UrgentAlertsData | null;
}>();

function getInitials(name: string): string {
  if (!name) return 'EMP';
  return name.split(' ').map((n) => n[0]).join('').slice(0, 2).toUpperCase();
}

function getSeverityBadgeClass(severity: string): string {
  switch (severity) {
    case 'Critical':
      return 'bg-red-100 text-red-700 dark:bg-red-950/60 dark:text-red-300 border border-red-200 dark:border-red-900';
    case 'High':
      return 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-900';
    case 'Medium':
      return 'bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200 dark:border-purple-900';
    default:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300';
  }
}
</script>
