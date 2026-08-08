<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-flash text-xl text-blue-600 dark:text-blue-400"></i>
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Timekeeper Quick Actions</h2>
      </div>
      <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 bg-slate-100 dark:bg-slate-750 px-2 py-0.5 rounded-full">
        6 Hubs
      </span>
    </div>

    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <!-- 1. Daily Monitoring -->
      <router-link :to="{ name: 'timekeeping_daily_monitoring' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-blue-400 dark:hover:border-blue-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-check-circle-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Daily Monitoring</h3>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Attendance board</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 group-hover:translate-x-0.5 transition-all"></i>
      </router-link>

      <!-- 2. Timesheet Processing -->
      <router-link :to="{ name: 'timesheet_processing' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-emerald-400 dark:hover:border-emerald-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-calculator text-xl"></i>
          </div>
          <div class="min-w-0">
            <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Timesheet Processing</h3>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Calculate hours</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 group-hover:translate-x-0.5 transition-all"></i>
      </router-link>

      <!-- 3. Adjustments -->
      <router-link :to="{ name: 'tk_timesheet_adjustment' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-amber-400 dark:hover:border-amber-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform relative">
            <i class="mdi mdi-pencil-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-1.5">
              <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">Adjustments</h3>
              <span v-if="pendingTotal > 0" class="text-[9px] font-black px-1.5 py-0.2 rounded-full bg-amber-100 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-900/50">
                {{ pendingTotal }}
              </span>
            </div>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Punch &amp; OT queue</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-amber-600 dark:group-hover:text-amber-400 group-hover:translate-x-0.5 transition-all"></i>
      </router-link>

      <!-- 4. Duty Roster -->
      <router-link :to="{ name: 'tk_applications_duty_roster' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-sky-400 dark:hover:border-sky-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-calendar-month-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">Duty Roster</h3>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Shift schedules</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-sky-600 dark:group-hover:text-sky-400 group-hover:translate-x-0.5 transition-all"></i>
      </router-link>

      <!-- 5. Resolution Center -->
      <router-link :to="{ name: 'resolution_center' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-rose-400 dark:hover:border-rose-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-alert-circle-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <div class="flex items-center gap-1.5">
              <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">Resolution Center</h3>
              <span v-if="alertCount > 0" class="text-[9px] font-black px-1.5 py-0.2 rounded-full bg-rose-100 dark:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-900/50">
                {{ alertCount }}
              </span>
            </div>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Resolve disputes</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-rose-600 dark:group-hover:text-rose-400 group-hover:translate-x-0.5 transition-all"></i>
      </router-link>

      <!-- 6. Timesheet Closing -->
      <router-link :to="{ name: 'timesheet_closing' }"
        class="group relative p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-750/50 border border-slate-200/60 dark:border-slate-700/60 hover:bg-white dark:hover:bg-slate-800 hover:border-indigo-400 dark:hover:border-indigo-500 hover:shadow-md transition-all duration-200 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
            <i class="mdi mdi-lock-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <h3 class="font-bold text-xs text-slate-800 dark:text-slate-100 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Timesheet Closing</h3>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">Lock cutoff period</p>
          </div>
        </div>
        <i class="mdi mdi-chevron-right text-base text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all"></i>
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
