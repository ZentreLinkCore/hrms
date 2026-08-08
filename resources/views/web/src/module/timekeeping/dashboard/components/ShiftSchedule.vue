<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-calendar-week text-xl text-blue-600 dark:text-blue-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Weekly Roster &amp; Shift Coverage</h2>
      </div>
      <router-link :to="{ name: 'tk_applications_duty_roster' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>Duty Roster</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
      Headcount distribution per shift for week starting <span class="font-bold text-slate-700 dark:text-slate-300">{{ roster?.weekStart || 'current week' }}</span>
    </p>

    <!-- 7-Day Week Strip Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
      <div v-for="day in roster?.days || []" :key="day.date"
        class="rounded-2xl p-3 border flex flex-col justify-between transition-all duration-200"
        :class="isToday(day.date)
          ? 'bg-blue-50/40 dark:bg-blue-950/30 border-blue-300 dark:border-blue-700 shadow-sm ring-1 ring-blue-500/20'
          : 'bg-slate-50/70 dark:bg-slate-750/60 border-slate-200/50 dark:border-slate-700/60 hover:border-blue-300 dark:hover:border-blue-700'">
        
        <div>
          <!-- Day Header -->
          <div class="flex items-center justify-between border-b border-slate-200/60 dark:border-slate-700/60 pb-2 mb-2">
            <div>
              <span class="text-xs font-black uppercase tracking-wider block" :class="isToday(day.date) ? 'text-blue-600 dark:text-blue-400' : 'text-slate-800 dark:text-slate-200'">
                {{ day.dayLabel }}
              </span>
              <span class="text-[10px] font-medium text-slate-400 dark:text-slate-500">{{ formatDateShort(day.date) }}</span>
            </div>
            <span class="text-xs font-black px-2 py-0.5 rounded-lg"
              :class="isToday(day.date) ? 'bg-blue-600 text-white' : 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/60'">
              {{ day.total }}
            </span>
          </div>

          <!-- Shifts list for the day -->
          <div class="space-y-1.5 min-h-[70px]">
            <template v-if="day.shifts && day.shifts.length > 0">
              <div v-for="shift in day.shifts" :key="shift.name"
                class="flex items-center justify-between text-[11px] p-1.5 rounded-lg bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/70">
                <span class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-1.5 truncate">
                  <span class="w-2 h-2 rounded-full shrink-0" :class="getShiftDotColor(shift.color)"></span>
                  <span class="truncate" :title="shift.name">{{ shift.name }}</span>
                </span>
                <span class="font-bold text-slate-900 dark:text-slate-100 shrink-0 ml-1 font-mono">{{ shift.count }}</span>
              </div>
            </template>

            <!-- Fallback if no shifts -->
            <div v-else class="h-full flex items-center justify-center py-4 text-center">
              <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">No active shifts</span>
            </div>
          </div>
        </div>

        <!-- Holiday tag if any -->
        <div v-if="day.isHoliday" class="mt-2 pt-1.5 border-t border-slate-200/50 dark:border-slate-700/50">
          <span class="text-[10px] font-black text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-950/60 px-2 py-0.5 rounded-lg block truncate uppercase tracking-wide text-center" :title="day.holidayName || 'Holiday'">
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

function isToday(dateStr: string): boolean {
  if (!dateStr) return false;
  const todayStr = new Date().toISOString().split('T')[0];
  return dateStr === todayStr;
}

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
    default: return 'bg-slate-400';
  }
}
</script>
