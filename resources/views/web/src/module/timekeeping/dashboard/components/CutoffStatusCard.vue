<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <!-- Period details & status badge -->
      <div class="space-y-1.5">
        <div class="flex items-center gap-2.5">
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"
            :class="closing?.status === 'Locked' ? 'bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800/50' : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50'">
            <span class="w-1.5 h-1.5 rounded-full" :class="closing?.status === 'Locked' ? 'bg-red-500' : 'bg-emerald-500 animate-pulse'"></span>
            Cutoff {{ closing?.status || 'Open' }}
          </span>

          <span v-if="period?.label" class="text-xs font-medium text-slate-500 dark:text-slate-400 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ period.label }}
          </span>
        </div>

        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
          Timesheet Cutoff Processing Status
        </h2>

        <p class="text-xs text-slate-500 dark:text-slate-400">
          {{ closing?.processedCount ?? 0 }} of {{ closing?.totalEmployees ?? 0 }} employee timesheets calculated & verified
          <span v-if="(closing?.exceptionsCount ?? 0) > 0" class="text-amber-600 dark:text-amber-400 font-semibold ml-1">
            ({{ closing?.exceptionsCount }} active exception{{ closing?.exceptionsCount !== 1 ? 's' : '' }} pending)
          </span>
        </p>
      </div>

      <!-- Action deep-links -->
      <div class="flex items-center gap-2.5 shrink-0">
        <router-link :to="{ name: 'timesheet_processing' }"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white shadow-sm transition-all duration-150">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
          </svg>
          Timesheet Processing
        </router-link>

        <router-link :to="{ name: 'timesheet_closing' }"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-750 transition-all duration-150">
          <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          Cutoff Closing
        </router-link>
      </div>
    </div>

    <!-- Progress bar -->
    <div class="mt-4 space-y-1.5">
      <div class="flex justify-between text-xs font-semibold">
        <span class="text-slate-600 dark:text-slate-400">Processing Progress</span>
        <span class="text-blue-600 dark:text-blue-400 font-bold">{{ closing?.processedPct ?? 0 }}% Complete</span>
      </div>
      <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
        <div class="bg-blue-600 dark:bg-blue-500 h-2.5 rounded-full transition-all duration-500"
          :style="{ width: `${closing?.processedPct ?? 0}%` }"></div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PeriodInfo, ClosingInfo } from '../types/types.dashboard';

defineProps<{
  period: PeriodInfo | null;
  closing: ClosingInfo | null;
}>();
</script>
