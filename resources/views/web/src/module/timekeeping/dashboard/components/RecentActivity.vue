<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          Recent Timekeeping Audit Activity
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Audit trail of actions taken by timekeepers in this cutoff
        </p>
      </div>

      <router-link :to="{ name: 'transaction_logs' }"
        class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline">
        Transaction Logs
      </router-link>
    </div>

    <!-- Activity Items List -->
    <div v-if="activities.length > 0" class="space-y-3 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-700">
      <div v-for="act in activities" :key="act.id" class="flex items-start gap-3 relative pl-6">
        <!-- Bullet dot -->
        <span class="w-2.5 h-2.5 rounded-full bg-blue-500 ring-4 ring-white dark:ring-slate-800 absolute left-2 top-1.5 shrink-0"></span>

        <div class="flex-1 bg-slate-50/70 dark:bg-slate-750/50 p-2.5 rounded-lg border border-slate-100 dark:border-slate-700/60">
          <div class="flex items-center justify-between gap-2">
            <span class="font-bold text-xs text-slate-800 dark:text-slate-200">{{ act.module }}</span>
            <span class="text-[10px] text-slate-400 dark:text-slate-500">{{ act.createdAt }}</span>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">
            <span class="font-semibold text-blue-600 dark:text-blue-400">[{{ act.action }}]</span>
            {{ act.description }}
          </p>

          <span class="text-[10px] text-slate-400 dark:text-slate-500 block mt-1">
            By: <span class="font-medium text-slate-700 dark:text-slate-300">{{ act.user }}</span>
          </span>
        </div>
      </div>
    </div>

    <!-- Empty state -->
    <div v-else class="py-6 text-center">
      <EmptyState title="No recent activity" description="No audit log entries recorded for timekeeping operations yet." />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ActivityItem } from '../types/types.dashboard';

defineProps<{
  activities: ActivityItem[];
}>();
</script>
