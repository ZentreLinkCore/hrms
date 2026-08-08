<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <div class="mb-4">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>
        Timekeeper Quick Actions
      </h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
        Direct navigation hub to operational timekeeping pages
      </p>
    </div>

    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-2 gap-2.5">
      <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Daily Monitoring</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Attendance board</span>
      </router-link>

      <router-link :to="{ name: 'timesheet_processing' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-emerald-100 dark:bg-emerald-900/60 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Timesheet Processing</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Calculate hours</span>
      </router-link>

      <router-link :to="{ name: 'tk_timesheet_adjustment' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-amber-100 dark:bg-amber-900/60 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
          </span>
          <span v-if="pendingTotal > 0" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/80 dark:text-amber-300">
            {{ pendingTotal }}
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Adjustments</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Punch & OT queue</span>
      </router-link>

      <router-link :to="{ name: 'tk_applications_duty_roster' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-purple-100 dark:bg-purple-900/60 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Duty Roster</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Manage shift schedules</span>
      </router-link>

      <router-link :to="{ name: 'resolution_center' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-red-100 dark:bg-red-900/60 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </span>
          <span v-if="alertCount > 0" class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-red-100 text-red-700 dark:bg-red-900/80 dark:text-red-300">
            {{ alertCount }}
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Resolution Center</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Resolve disputes</span>
      </router-link>

      <router-link :to="{ name: 'timesheet_closing' }"
        class="group p-3 rounded-lg bg-slate-50/70 dark:bg-slate-750/60 border border-slate-200/50 dark:border-slate-700/60 hover:bg-blue-50/60 dark:hover:bg-blue-950/40 hover:border-blue-300 dark:hover:border-blue-800 transition-all flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
          <span class="p-1.5 rounded-md bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </span>
        </div>
        <span class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 block">Timesheet Closing</span>
        <span class="text-[10px] text-slate-400 dark:text-slate-500 block">Lock cutoff period</span>
      </router-link>
    </div>
  </div>
</template>

<script setup lang="ts">
defineProps<{
  pendingTotal: number;
  alertCount: number;
}>();
</script>
