<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Card Header with Category Filter Pills -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Recent Activity</h3>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Audit log of human resources operations & changes</p>
        </div>

        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            type="button"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-semibold rounded-lg whitespace-nowrap transition-all duration-200 cursor-pointer',
              activeFilter === filter.id
                ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shadow-2xs'
                : 'bg-slate-50 dark:bg-slate-900/60 text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 border border-transparent'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <!-- Activity Stream -->
    <div class="flex-1 divide-y divide-slate-100 dark:divide-slate-700/60 overflow-y-auto max-h-[440px]">
      <!-- Empty State -->
      <div v-if="filteredActivities.length === 0" class="py-8">
        <EmptyState
          title="No Recent Activity"
          description="There are no recorded transaction log entries for the selected filter."
          icon="mdi mdi-history"
        />
      </div>

      <!-- Activity Items -->
      <article
        v-else
        v-for="activity in filteredActivities"
        :key="activity.id"
        class="p-4 md:px-6 hover:bg-slate-50/60 dark:hover:bg-slate-750 transition-colors group"
      >
        <div class="flex items-start gap-3.5">
          <!-- Avatar with Indicator -->
          <div class="relative shrink-0">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-950 dark:to-teal-950 text-emerald-800 dark:text-emerald-200 border border-emerald-200/60 dark:border-emerald-800/60 flex items-center justify-center text-xs font-bold font-mono shadow-2xs">
              {{ activity.user?.avatar || 'HR' }}
            </div>
            <div
              :class="[
                'absolute -bottom-1 -right-1 w-4.5 h-4.5 rounded-full flex items-center justify-center ring-2 ring-white dark:ring-slate-800 text-[10px]',
                getColorBadge(activity.color)
              ]"
            >
              <svg v-if="activity.icon === 'check'" class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
              </svg>
              <svg v-else-if="activity.icon === 'user-plus'" class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
              </svg>
              <svg v-else-if="activity.icon === 'clock'" class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg v-else class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </div>
          </div>

          <!-- Activity Description -->
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div>
                <p class="text-xs font-bold text-slate-900 dark:text-white">
                  {{ activity.user?.name }}
                  <span class="font-normal text-slate-400 dark:text-slate-500"> &middot; {{ activity.user?.role }}</span>
                </p>
                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 mt-0.5">{{ activity.action }}</p>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ activity.description }}</p>
              </div>
              <span class="shrink-0 text-[11px] font-mono text-slate-400 dark:text-slate-500 whitespace-nowrap">{{ activity.time }}</span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { Activity } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    activities?: Activity[];
  }>(),
  {
    activities: () => []
  }
);

const activeFilter = ref('all');

const filters = [
  { id: 'all', label: 'All Activity' },
  { id: 'leaves', label: 'Leaves' },
  { id: 'hiring', label: 'Hiring' },
  { id: 'updates', label: 'Updates' }
];

const safeActivities = computed(() => (Array.isArray(props.activities) ? props.activities : []));

const filteredActivities = computed(() => {
  let list = safeActivities.value;
  if (activeFilter.value !== 'all') {
    list = list.filter((a) => a.category === activeFilter.value);
  }
  return list;
});

function getColorBadge(color?: string): string {
  const map: Record<string, string> = {
    emerald: 'bg-emerald-500',
    teal: 'bg-teal-500',
    amber: 'bg-amber-500',
    violet: 'bg-violet-500',
    blue: 'bg-blue-500',
    slate: 'bg-slate-500',
  };
  return map[color || ''] || 'bg-slate-500';
}
</script>
