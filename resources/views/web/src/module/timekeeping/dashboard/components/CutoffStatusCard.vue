<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <!-- Period details & status badge -->
      <div class="space-y-2">
        <div class="flex items-center gap-2.5 flex-wrap">
          <!-- Cutoff Status Badge -->
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider border shadow-2xs"
            :class="statusBadgeClasses">
            <span class="w-2 h-2 rounded-full" :class="statusDotClasses"></span>
            {{ statusBadgeText }}
          </span>

          <span v-if="period?.label" class="text-xs font-bold text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
            <i class="mdi mdi-calendar-month-outline text-base text-blue-600 dark:text-blue-400"></i>
            {{ period.label }}
          </span>
        </div>

        <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wide">
          Timesheet Cutoff Processing Status
        </h2>

        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
          <span class="font-bold text-slate-800 dark:text-slate-200">{{ closing?.processedCount ?? 0 }}</span> of
          <span class="font-bold text-slate-800 dark:text-slate-200">{{ closing?.totalEmployees ?? 0 }}</span> employee timesheets calculated &amp; verified
          <span v-if="(closing?.exceptionsCount ?? 0) > 0" class="text-amber-600 dark:text-amber-400 font-semibold ml-1.5">
            ({{ closing?.exceptionsCount }} active exception{{ closing?.exceptionsCount !== 1 ? 's' : '' }} pending)
          </span>
        </p>
      </div>

      <!-- Action deep-links -->
      <div class="flex items-center gap-2.5 shrink-0">
        <router-link :to="{ name: 'timesheet_processing' }"
          class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white shadow-sm shadow-blue-500/20 transition-all duration-150 cursor-pointer">
          <i class="mdi mdi-clipboard-check-outline text-base"></i>
          <span>Timesheet Processing</span>
        </router-link>

        <router-link :to="{ name: 'timesheet_closing' }"
          class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-750 transition-all duration-150 cursor-pointer">
          <i class="mdi mdi-lock-outline text-base text-slate-500 dark:text-slate-400"></i>
          <span>Cutoff Closing</span>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PeriodInfo, ClosingInfo } from '../types/types.dashboard';

const props = defineProps<{
  period: PeriodInfo | null;
  closing: ClosingInfo | null;
}>();

const isFullyProcessed = computed(() => {
  const processed = props.closing?.processedCount ?? 0;
  const total = props.closing?.totalEmployees ?? 0;
  return total > 0 && processed >= total;
});

const statusBadgeText = computed(() => {
  if (props.closing?.status === 'Locked') {
    return 'Cutoff Locked';
  }
  if (isFullyProcessed.value) {
    return 'Processing Complete';
  }
  if ((props.closing?.processedCount ?? 0) > 0) {
    return 'Processing In Progress';
  }
  return 'Cutoff Open';
});

const statusBadgeClasses = computed(() => {
  if (props.closing?.status === 'Locked') {
    return 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60';
  }
  if (isFullyProcessed.value) {
    return 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800/60';
  }
  if ((props.closing?.processedCount ?? 0) > 0) {
    return 'bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800/60';
  }
  return 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60';
});

const statusDotClasses = computed(() => {
  if (props.closing?.status === 'Locked') {
    return 'bg-rose-500';
  }
  if (isFullyProcessed.value) {
    return 'bg-emerald-500';
  }
  return 'bg-blue-500 animate-pulse';
});
</script>
