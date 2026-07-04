<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  activities: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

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
  return list.slice(0, 6);
});

const getColorClass = (color) => {
  const map = {
    emerald: 'bg-emerald-500',
    teal: 'bg-teal-500',
    amber: 'bg-amber-500',
    slate: 'bg-slate-400 dark:bg-slate-500'
  };
  return map[color] || map.slate;
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Recent Activity</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Latest updates from your organization</p>
        </div>
        <div class="flex items-center gap-1 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all duration-200',
              activeFilter === filter.id
                ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400'
                : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="flex-1 divide-y divide-slate-100 dark:divide-slate-800 overflow-y-auto max-h-[480px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-40 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="filteredActivities.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No activity found</p>
      </div>

      <article
        v-else
        v-for="activity in filteredActivities"
        :key="activity.id"
        class="p-4 md:px-6 hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer group"
      >
        <div class="flex items-start gap-4">
          <div class="relative flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-700 dark:to-slate-800 flex items-center justify-center text-sm font-semibold text-slate-600 dark:text-slate-300">
              {{ activity.user?.avatar }}
            </div>
            <div :class="['absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full flex items-center justify-center ring-2 ring-white dark:ring-slate-900', getColorClass(activity.color)]">
              <svg v-if="activity.icon === 'check'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <svg v-else-if="activity.icon === 'user-plus'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
              </svg>
              <svg v-else-if="activity.icon === 'clock'" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg v-else class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </div>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div>
                <p class="text-sm font-medium text-slate-900 dark:text-white">
                  {{ activity.user?.name }}
                  <span class="font-normal text-slate-500">· {{ activity.user?.role }}</span>
                </p>
                <p class="text-sm text-slate-700 dark:text-slate-300 mt-0.5">{{ activity.action }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ activity.description }}</p>
              </div>
              <span class="flex-shrink-0 text-xs text-slate-400 whitespace-nowrap">{{ activity.time }}</span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</template>
