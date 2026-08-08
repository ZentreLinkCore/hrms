<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          Weekly Roster & Shift Coverage
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Headcount distribution per shift for week starting {{ roster?.weekStart || 'current week' }}
        </p>
      </div>

      <div class="flex items-center gap-2">
        <router-link :to="{ name: 'tk_applications_duty_roster' }"
          class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline flex items-center gap-1">
          Duty Roster
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>
    </div>

    <!-- 7-Day Week Strip Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
      <div v-for="day in roster?.days || []" :key="day.date"
        class="bg-slate-50/70 dark:bg-slate-750/60 rounded-xl p-3 border border-slate-200/50 dark:border-slate-700/60 flex flex-col justify-between hover:border-blue-300 dark:hover:border-blue-700 transition-colors">
        
        <div>
          <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-700/60 pb-2 mb-2">
            <div>
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block">{{ day.dayLabel }}</span>
              <span class="text-[10px] text-slate-400 dark:text-slate-500">{{ formatDateShort(day.date) }}</span>
            </div>
            <span class="text-xs font-black text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60 px-1.5 py-0.5 rounded">
              {{ day.total }}
            </span>
          </div>

          <!-- Shifts list for the day -->
          <div class="space-y-1.5 min-h-[70px]">
            <div v-for="shift in day.shifts" :key="shift.name"
              class="flex items-center justify-between text-[11px] p-1 rounded bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
              <span class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-1 truncate">
                <span class="w-2 h-2 rounded-full shrink-0" :class="getShiftDotColor(shift.color)"></span>
                <span class="truncate">{{ shift.name }}</span>
              </span>
              <span class="font-bold text-slate-900 dark:text-slate-100 shrink-0 ml-1">{{ shift.count }}</span>
            </div>
          </div>
        </div>

        <!-- Holiday tag if any -->
        <div v-if="day.isHoliday" class="mt-2 pt-1.5 border-t border-slate-200/50 dark:border-slate-700/50">
          <span class="text-[10px] font-semibold text-purple-700 dark:text-purple-300 bg-purple-100 dark:bg-purple-950/60 px-1.5 py-0.5 rounded block truncate" :title="day.holidayName || 'Holiday'">
            🎉 {{ day.holidayName }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { RosterData } from '../types/types.dashboard';

defineProps<{
  roster: RosterData | null;
}>();

function formatDateShort(dateStr: string): string {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

function getShiftDotColor(color: string): string {
  switch (color) {
    case 'emerald': return 'bg-emerald-500';
    case 'blue': return 'bg-blue-500';
    case 'indigo': return 'bg-indigo-500';
    case 'amber': return 'bg-amber-500';
    case 'purple': return 'bg-purple-500';
    default: return 'bg-slate-400';
  }
}
</script>
