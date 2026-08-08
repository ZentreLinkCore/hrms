<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          Clocked In Employees
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Active shift logs registered on the floor today
        </p>
      </div>

      <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
        class="text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline">
        Attendance Board
      </router-link>
    </div>

    <!-- Clocked-in Employees List -->
    <div v-if="employees.length > 0" class="space-y-3">
      <div v-for="emp in employees" :key="emp.empId"
        class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50/70 dark:bg-slate-750/50 border border-slate-100 dark:border-slate-700/60 hover:border-emerald-200 dark:hover:border-emerald-800 transition-colors">
        
        <!-- Employee details -->
        <div class="flex items-center gap-2.5">
          <!-- Initials Avatar Fallback (Decision 6A) -->
          <div v-if="!emp.profile"
            class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-200 dark:border-emerald-800">
            {{ getInitials(emp.fullname) }}
          </div>
          <img v-else :src="emp.profile" :alt="emp.fullname" class="w-8 h-8 rounded-full object-cover shrink-0" />

          <div>
            <span class="font-semibold text-xs text-slate-800 dark:text-slate-100 block">{{ emp.fullname }}</span>
            <span class="text-[10px] text-slate-400 dark:text-slate-500 block truncate max-w-[140px]">
              {{ emp.position }} · {{ emp.shift }}
            </span>
          </div>
        </div>

        <!-- Time In & Warning Badge -->
        <div class="text-right shrink-0">
          <span class="font-mono font-bold text-xs text-emerald-600 dark:text-emerald-400 block">
            {{ emp.timein }}
          </span>
          <span v-if="emp.warning" class="text-[10px] font-semibold text-amber-600 dark:text-amber-400 block">
            {{ emp.warning }}
          </span>
          <span v-else class="text-[10px] text-slate-400 dark:text-slate-500 block">
            On time
          </span>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="py-6 text-center">
      <EmptyState title="No active attendance logs" description="No employees have clocked in for today yet." />
    </div>
  </div>
</template>

<script setup lang="ts">
import type { ClockedInEmployee } from '../types/types.dashboard';

defineProps<{
  employees: ClockedInEmployee[];
}>();

function getInitials(name: string): string {
  if (!name) return 'EMP';
  return name.split(' ').map((n) => n[0]).join('').slice(0, 2).toUpperCase();
}
</script>
