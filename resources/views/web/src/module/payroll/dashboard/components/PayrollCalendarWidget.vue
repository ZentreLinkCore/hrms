<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 md:p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
          <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          Payroll & Statutory Calendar
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pay dates, cutoffs & government remittance deadlines</p>
      </div>
      <span v-if="upcomingEvents.length > 0" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
        Active Schedule
      </span>
    </div>

    <div v-if="upcomingEvents.length > 0" class="space-y-3">
      <div
        v-for="event in upcomingEvents"
        :key="event.id"
        class="p-3.5 rounded-xl border transition-all duration-150 flex items-center justify-between gap-3"
        :class="[
          event.isUrgent
            ? 'bg-rose-50/70 dark:bg-rose-950/30 border-rose-200/80 dark:border-rose-800/60'
            : 'bg-slate-50/70 dark:bg-slate-750/50 border-slate-200/60 dark:border-slate-700/60 hover:bg-slate-100 dark:hover:bg-slate-700'
        ]"
      >
        <div class="flex items-center gap-3 min-w-0">
          <div
            class="p-2 rounded-lg shrink-0"
            :class="[
              event.category === 'pay_date'
                ? 'bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300'
                : event.category === 'government'
                ? 'bg-purple-100 dark:bg-purple-900/60 text-purple-700 dark:text-purple-300'
                : 'bg-cyan-100 dark:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300'
            ]"
          >
            <svg v-if="event.category === 'pay_date'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <svg v-else-if="event.category === 'government'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>

          <div class="min-w-0">
            <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ event.title }}</h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">{{ event.date }}</p>
          </div>
        </div>

        <div class="shrink-0 text-right">
          <span
            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider"
            :class="[
              event.isUrgent
                ? 'bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-200 border border-rose-300 dark:border-rose-800'
                : 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300'
            ]"
          >
            {{ event.daysRemaining === 0 ? 'Today' : `Due in ${event.daysRemaining} days` }}
          </span>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      title="No Scheduled Events"
      description="There are no upcoming pay dates, cutoffs, or statutory remittance deadlines."
      icon="mdi mdi-calendar-blank-outline"
    />
  </div>
</template>

<script setup lang="ts">
import type { CalendarEvent } from '../types/types.dashboard';

defineProps<{
  upcomingEvents: CalendarEvent[];
}>();
</script>
