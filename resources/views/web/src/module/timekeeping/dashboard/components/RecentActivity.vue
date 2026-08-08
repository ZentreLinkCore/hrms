<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-history text-xl text-slate-600 dark:text-slate-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Recent Timekeeping Audit Activity</h2>
      </div>

      <router-link :to="{ name: 'transaction_logs' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>Transaction Logs</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
      Audit trail of actions taken by timekeepers in this cutoff
    </p>

    <!-- Activity Items List -->
    <div v-if="activities.length > 0" class="space-y-3 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-700">
      <div v-for="act in activities" :key="act.id" class="flex items-start gap-3 relative pl-6">
        <!-- Bullet dot -->
        <span class="w-2.5 h-2.5 rounded-full bg-blue-500 ring-4 ring-white dark:ring-slate-800 absolute left-2 top-1.5 shrink-0"></span>

        <div class="flex-1 bg-slate-50/70 dark:bg-slate-750/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-700/60">
          <div class="flex items-center justify-between gap-2">
            <span class="font-bold text-xs text-slate-800 dark:text-slate-200">{{ act.module }}</span>
            <span class="text-[10px] text-slate-400 dark:text-slate-500">{{ act.createdAt }}</span>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">
            <span class="font-bold text-blue-600 dark:text-blue-400">[{{ act.action }}]</span>
            {{ act.description }}
          </p>

          <span class="text-[10px] text-slate-400 dark:text-slate-500 block mt-1">
            By: <span class="font-semibold text-slate-700 dark:text-slate-300">{{ act.user }}</span>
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
