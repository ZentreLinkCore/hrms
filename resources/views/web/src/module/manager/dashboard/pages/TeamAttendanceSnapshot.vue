<script setup>
import { computed } from 'vue';

const props = defineProps({
  stats: {
    type: Object,
    default: () => ({ total: 0, present: 0, late: 0, absent: 0, leave: 0 })
  },
  loading: { type: Boolean, default: false }
});

const attendanceItems = computed(() => [
  {
    id: 'present',
    label: 'Present',
    value: props.stats.present || 0,
    color: 'from-emerald-500 to-teal-500',
    bg: 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400'
  },
  {
    id: 'late',
    label: 'Late',
    value: props.stats.late || 0,
    color: 'from-amber-400 to-amber-500',
    bg: 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'
  },
  {
    id: 'absent',
    label: 'Absent',
    value: props.stats.absent || 0,
    color: 'from-rose-400 to-rose-500',
    bg: 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400'
  },
  {
    id: 'leave',
    label: 'On Leave',
    value: props.stats.leave || 0,
    color: 'from-indigo-400 to-indigo-500',
    bg: 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400'
  }
]);

const getProgress = (value) => {
  const total = props.stats.total || 1;
  return Math.min(Math.round((value / total) * 100), 100);
};
</script>

<template>
  <div class="card p-5 md:p-6 flex flex-col h-full">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700">
      <div>
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Team Attendance Today</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
          {{ stats.total || 0 }} team member{{ stats.total !== 1 ? 's' : '' }} tracked
        </p>
      </div>
      <router-link
        to="/manager/myteam/attendance"
        class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 transition-colors"
      >
        View All
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <div class="flex-1 mt-5">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 4" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-800">
          <div class="flex justify-between mb-3">
            <div class="h-4 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-6 w-8 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="item in attendanceItems"
          :key="item.id"
          class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-900/10"
        >
          <div class="flex items-center justify-between mb-2.5">
            <span :class="['inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider', item.bg]">
              {{ item.label }}
            </span>
            <span class="text-lg font-bold text-slate-900 dark:text-white font-mono">{{ item.value }}</span>
          </div>
          <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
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
