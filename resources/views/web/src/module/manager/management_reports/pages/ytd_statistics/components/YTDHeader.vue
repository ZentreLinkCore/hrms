<template>
  <div class="space-y-4">
    <!-- 1. Top Header Banner -->
    <HeaderBanner
      portal="manager"
      title="Year-to-Date Attendance Statistics"
      description="Annual historical overview of team attendance trends, department benchmarks, and compliance alerts."
      icon-class="mdi-chart-timeline-variant-shimmer"
      :breadcrumbs="breadcrumbs"
    />

    <!-- 2. Actions & Toolbar Banner -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/40 flex items-center justify-center text-teal-600 dark:text-teal-400 shrink-0">
          <i class="mdi mdi-calendar-clock text-xl"></i>
        </div>
        <div>
          <h2 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-white flex items-center gap-1.5">
            <span>Annual Fiscal Tracking</span>
            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 dark:bg-teal-900/60 text-teal-700 dark:text-teal-300">
              {{ currentYear }} YTD
            </span>
          </h2>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
            Aggregated analytics across all managed units and subordinates.
          </p>
        </div>
      </div>

      <!-- Quick Action Buttons -->
      <div class="flex flex-wrap items-center gap-2">
        <!-- Refresh Button -->
        <button
          type="button"
          class="h-10 px-3.5 inline-flex items-center gap-1.5 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer disabled:opacity-50"
          :disabled="isLoading"
          title="Refresh Data"
          @click="$emit('refresh')"
        >
          <i class="mdi mdi-sync text-sm text-slate-500 dark:text-slate-400" :class="{ 'animate-spin': isLoading }"></i>
          <span>Refresh</span>
        </button>

        <!-- Print Button -->
        <button
          type="button"
          class="h-10 px-3.5 inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
          @click="$emit('print')"
        >
          <i class="mdi mdi-printer text-slate-500 dark:text-slate-400 text-sm"></i>
          <span>Print Summary</span>
        </button>

        <!-- Export PDF -->
        <button
          type="button"
          class="h-10 px-3.5 inline-flex items-center gap-1.5 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/60 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800/80 rounded-xl text-xs font-bold transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
          @click="$emit('export-pdf')"
        >
          <i class="mdi mdi-file-pdf-box text-rose-600 dark:text-rose-400 text-sm"></i>
          <span>Export PDF</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps<{
  isLoading?: boolean;
}>();

defineEmits<{
  (e: 'refresh'): void;
  (e: 'print'): void;
  (e: 'export-pdf'): void;
}>();

const currentYear = computed(() => new Date().getFullYear());

const breadcrumbs = [
  { label: 'Manager Portal', to: '/manager/dashboard' },
  { label: 'Management Reports', to: '/manager/management-reports/tardiness-report' },
  { label: 'YTD Statistics' }
];
</script>
