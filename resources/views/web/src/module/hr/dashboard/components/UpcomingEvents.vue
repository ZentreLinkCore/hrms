<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Upcoming Events</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Company activities, orientations & milestones</p>
      </div>
      <router-link
        to="/hr/company-events"
        class="text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors"
      >
        View All &rarr;
      </router-link>
    </div>

    <!-- Events List Container -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[340px]">
      <!-- Empty State Guard (AC-17) -->
      <div v-if="safeEvents.length === 0" class="py-4">
        <EmptyState
          title="No Upcoming Events"
          description="There are no company events or activities scheduled in the near future."
          icon="mdi mdi-calendar-blank-outline"
        />
      </div>

      <!-- Event Cards -->
      <div
        v-else
        v-for="(event, index) in safeEvents"
        :key="event.id"
        class="flex items-start gap-3.5 p-3.5 rounded-xl border transition-all duration-200"
        :class="index === 0
          ? 'border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/40 dark:bg-emerald-950/20'
          : 'border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/20'"
      >
        <!-- Calendar Icon Block -->
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-2xs"
          :class="index === 0
            ? 'bg-emerald-600 text-white dark:bg-emerald-500'
            : 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 border border-slate-200 dark:border-slate-700'"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>

        <!-- Event Details -->
        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
              {{ event.title }}
            </h4>
            <span
              v-if="index === 0"
              class="shrink-0 px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide bg-emerald-600 text-white dark:bg-emerald-500"
            >
              Next
            </span>
          </div>

          <div class="flex flex-wrap items-center gap-2 mt-1">
            <span
              :class="[
                'inline-block text-[10px] font-bold px-2 py-0.5 rounded-md capitalize tracking-tight',
                formatTypeBadge(event.type)
              ]"
            >
              {{ event.type }}
            </span>
            <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400">
              {{ event.time }}
            </span>
          </div>

          <p v-if="event.location" class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 truncate">
            📍 {{ event.location }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { UpcomingEvent } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    events?: UpcomingEvent[];
  }>(),
  {
    events: () => []
  }
);

const safeEvents = computed(() => (Array.isArray(props.events) ? props.events : []));

function formatTypeBadge(type?: string): string {
  const t = (type || '').toLowerCase();
  if (t === 'onboarding') return 'bg-teal-100 dark:bg-teal-950/60 text-teal-700 dark:text-teal-400';
  if (t === 'company' || t === 'townhall') return 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400';
  if (t === 'deadline') return 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300';
}
</script>
