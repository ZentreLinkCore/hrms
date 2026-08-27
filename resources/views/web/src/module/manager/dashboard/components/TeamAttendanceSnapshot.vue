<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 flex flex-col h-full shadow-xs">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/80">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Team Attendance Snapshot</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Real-time daily presence & shift distribution</p>
      </div>
      <router-link
        to="/manager/myteam/attendance"
        class="text-xs font-bold text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 transition-colors"
      >
        View Logs &rarr;
      </router-link>
    </div>

    <!-- Content Area -->
    <div class="flex-1 mt-4">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="space-y-3.5">
        <div v-for="i in 4" :key="i" class="space-y-1.5 animate-pulse">
          <div class="flex justify-between">
            <div class="h-3.5 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3.5 w-12 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <!-- Zero Team Empty State -->
      <div v-else-if="stats.total === 0" class="py-6">
        <EmptyState
          title="No Team Assigned"
          description="You are currently not registered as department head or supervisor for active units."
          icon="mdi mdi-account-group-outline"
        />
      </div>

      <!-- Distribution List -->
      <div v-else class="space-y-3">
        <div
          v-for="item in attendanceItems"
          :key="item.id"
          class="p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-red-200 dark:hover:border-red-800 transition-colors group"
        >
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors">
              {{ item.label }}
            </span>
            <div class="flex items-center gap-2">
              <span class="text-sm font-bold text-slate-900 dark:text-white font-mono">
                {{ item.value }}
              </span>
              <span
                :class="['text-[10px] font-bold px-1.5 py-0.5 rounded border', item.badge]"
              >
                {{ getProgress(item.value) }}%
              </span>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="h-2 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
            <div
              :class="['h-full rounded-full bg-gradient-to-r transition-all duration-500', item.color]"
              :style="{ width: `${getProgress(item.value)}%` }"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { AttendanceStat } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    stats?: AttendanceStat;
    loading?: boolean;
  }>(),
  {
    stats: () => ({ total: 0, present: 0, late: 0, absent: 0, leave: 0 }),
    loading: false,
  }
);

const attendanceItems = computed(() => [
  {
    id: 'present',
    label: 'Present (On Time)',
    value: props.stats.present || 0,
    color: 'from-emerald-500 to-teal-500',
    badge: 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/60',
  },
  {
    id: 'late',
    label: 'Late In',
    value: props.stats.late || 0,
    color: 'from-amber-400 to-amber-500',
    badge: 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/60',
  },
  {
    id: 'absent',
    label: 'Absent',
    value: props.stats.absent || 0,
    color: 'from-rose-500 to-rose-600',
    badge: 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/60',
  },
  {
    id: 'leave',
    label: 'On Approved Leave',
    value: props.stats.leave || 0,
    color: 'from-indigo-500 to-indigo-600',
    badge: 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/60',
  }
]);

const getProgress = (value: number) => {
  const total = props.stats.total || 1;
  return Math.min(Math.round((value / total) * 100), 100);
};
</script>
