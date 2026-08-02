<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 md:p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
          <svg class="w-5 h-5 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          Recent Payroll Activities
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">System audit log of recent payroll calculations & batch edits</p>
      </div>
      <span v-if="activities.length > 0" class="text-xs text-slate-400 dark:text-slate-500">Real-time Feed</span>
    </div>

    <div v-if="activities.length > 0" class="space-y-3.5 relative before:absolute before:inset-0 before:left-4 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-700/60">
      <div
        v-for="act in activities"
        :key="act.id"
        class="relative flex items-start gap-3.5 pl-2 group"
      >
        <!-- Icon dot -->
        <div
          class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 shadow-xs z-10 text-white font-bold text-[10px]"
          :class="[
            act.category === 'payroll'
              ? 'bg-sky-500'
              : act.category === 'entry'
              ? 'bg-emerald-500'
              : act.category === 'report'
              ? 'bg-cyan-600'
              : 'bg-amber-500'
          ]"
        >
          <svg v-if="act.icon === 'play-circle'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
          </svg>
          <svg v-else-if="act.icon === 'upload'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
          </svg>
          <svg v-else-if="act.icon === 'file-text'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>

        <div class="flex-1 min-w-0 bg-slate-50/70 dark:bg-slate-750/40 p-3 rounded-lg border border-slate-200/50 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-colors">
          <div class="flex items-center justify-between gap-2">
            <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ act.action }}</h4>
            <span class="text-[10px] text-slate-400 dark:text-slate-500 whitespace-nowrap">{{ act.timeAgo }}</span>
          </div>
          <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-0.5 line-clamp-2 leading-relaxed">
            {{ act.description }}
          </p>
          <div class="flex items-center gap-1.5 mt-2 text-[10px] text-slate-400 dark:text-slate-500">
            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ act.userName }}</span>
            <span>&bull;</span>
            <span>{{ act.userRole }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      title="No Recent Activity"
      description="System audit logs for payroll runs, uploads, and exports will appear here."
      icon="mdi mdi-history"
    />
  </div>
</template>

<script setup lang="ts">
import type { RecentActivityItem } from '../types/types.dashboard';

defineProps<{
  activities: RecentActivityItem[];
}>();
</script>
