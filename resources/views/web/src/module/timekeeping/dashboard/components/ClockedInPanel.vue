<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-account-group-outline text-xl text-emerald-600 dark:text-emerald-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Clocked In Employees</h2>
      </div>

      <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
        class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
        <span>Attendance Board</span>
        <i class="mdi mdi-arrow-right"></i>
      </router-link>
    </div>

    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Active shift logs registered on the floor today</p>

    <!-- Clocked-in Employees List -->
    <div v-if="employees.length > 0" class="space-y-3">
      <div v-for="emp in employees" :key="emp.empId"
        class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-100 dark:border-slate-700/60 hover:border-emerald-200 dark:hover:border-emerald-800 transition-colors">
        
        <!-- Employee details -->
        <div class="flex items-center gap-2.5">
          <img v-if="hasCustomProfile(emp.profile)" :src="getProfileImage(emp.profile)" :alt="emp.fullname" class="w-8 h-8 rounded-full object-cover shrink-0" />
          <div v-else
            class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/60 text-emerald-700 dark:text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-200 dark:border-emerald-800">
            {{ getInitials(emp.fullname) }}
          </div>

          <div>
            <span class="font-bold text-xs text-slate-800 dark:text-slate-100 block">{{ emp.fullname }}</span>
            <span class="text-[10px] text-slate-400 dark:text-slate-500 block truncate max-w-[140px]">
              {{ emp.position }} · {{ emp.shift }}
            </span>
          </div>
        </div>

        <!-- Time In & Warning Badge -->
        <div class="text-right shrink-0">
          <span class="font-mono font-black text-xs text-emerald-600 dark:text-emerald-400 block">
            {{ emp.timein }}
          </span>
          <span v-if="emp.warning" class="text-[10px] font-semibold text-amber-600 dark:text-amber-400 block">
            {{ emp.warning }}
          </span>
          <span v-else class="text-[10px] text-slate-400 dark:text-slate-500 block">On time</span>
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
import { useInitialProfile } from '@/src/composables/useInitialProfile';

defineProps<{
  employees: ClockedInEmployee[];
}>();

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();
</script>
