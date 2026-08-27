<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Upcoming Holidays</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Statutory non-working days & company breaks</p>
      </div>

      <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 font-mono">
        {{ displayedHolidays.length }} Holidays
      </span>
    </div>

    <!-- Events List Container -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-85">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-3.5 p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60">
          <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <!-- Empty State Guard -->
      <div v-else-if="displayedHolidays.length === 0" class="py-6">
        <EmptyState
          title="No Upcoming Holidays"
          description="There are no statutory or special holidays recorded for this month."
          icon="mdi mdi-calendar-blank-outline"
        />
      </div>

      <!-- Holiday Cards -->
      <div
        v-else
        v-for="(holiday, index) in displayedHolidays"
        :key="holiday.id || index"
        class="flex items-start gap-3.5 p-3.5 rounded-xl border transition-all duration-200 group"
        :class="index === 0
          ? 'border-red-200/90 dark:border-red-900/60 bg-red-50/40 dark:bg-red-950/20 shadow-2xs hover:border-red-300'
          : 'border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-slate-300 dark:hover:border-slate-600'"
      >
        <!-- Calendar Date Tile -->
        <div
          class="w-11 h-11 rounded-xl flex flex-col items-center justify-center shrink-0 shadow-2xs border"
          :class="index === 0
            ? 'bg-linear-to-br from-red-600 to-rose-600 text-white border-red-500 shadow-red-500/20'
            : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700'"
        >
          <span
            :class="[
              'text-[8px] font-extrabold uppercase leading-none tracking-wider',
              index === 0 ? 'text-red-100' : 'text-red-600 dark:text-red-400'
            ]"
          >
            {{ getMonthAndDay(holiday).month }}
          </span>
          <span class="text-sm font-extrabold font-mono leading-none mt-0.5">
            {{ getMonthAndDay(holiday).day }}
          </span>
        </div>

        <!-- Details -->
        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <h4
              class="text-xs font-bold truncate transition-colors"
              :class="index === 0 ? 'text-red-950 dark:text-red-200 group-hover:text-red-600' : 'text-slate-900 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400'"
            >
              {{ holiday.name }}
            </h4>
            <span
              v-if="index === 0"
              class="shrink-0 px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide bg-red-600 text-white shadow-2xs"
            >
              Next Up
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-2 mt-1">
            <span
              :class="[
                'inline-block text-[9px] font-bold px-2 py-0.5 rounded-md tracking-tight uppercase',
                holiday.type === 'Regular'
                  ? 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/60'
                  : 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/60'
              ]"
            >
              {{ holiday.type }}
            </span>
            <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400 flex items-center gap-1">
              <i class="mdi mdi-clock-outline text-[10px]"></i>
              <span>{{ formatCountdown(holiday.days_away) }}</span>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { Holiday } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    holidays?: Holiday[];
    loading?: boolean;
  }>(),
  {
    holidays: () => [],
    loading: false,
  }
);

const displayedHolidays = computed(() => {
  const list = Array.isArray(props.holidays) ? props.holidays : [];
  return list.slice(0, 4);
});

const formatCountdown = (days: number) => {
  if (days === 0) return 'Today!';
  if (days === 1) return 'Tomorrow';
  if (days <= 7) return `In ${days} days`;
  if (days <= 30) return `In ${days} days`;
  const weeks = Math.floor(days / 7);
  return `~${weeks} weeks away`;
};

const getMonthAndDay = (holiday: Holiday) => {
  if (holiday.date) {
    const d = new Date(holiday.date);
    if (!isNaN(d.getTime())) {
      return {
        month: d.toLocaleString('en-US', { month: 'short' }).toUpperCase(),
        day: String(d.getDate()).padStart(2, '0'),
      };
    }
  }
  return { month: 'HOL', day: '--' };
};
</script>
