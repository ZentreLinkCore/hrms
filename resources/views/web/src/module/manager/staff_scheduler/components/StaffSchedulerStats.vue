<template>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">
    <!-- Total Employees Scheduled -->
    <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
      <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-account-multiple-outline text-blue-600 dark:text-blue-400 text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white">{{ metrics.totalScheduled }}</p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">Scheduled</p>
      </div>
    </div>

    <!-- Working Today -->
    <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
      <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-briefcase-check-outline text-emerald-600 dark:text-emerald-400 text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white">{{ metrics.workingToday }}</p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">Working Today</p>
      </div>
    </div>

    <!-- On Leave -->
    <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
      <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-account-off-outline text-amber-600 dark:text-amber-400 text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white">{{ metrics.onLeave }}</p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">On Leave</p>
      </div>
    </div>

    <!-- Rest Day -->
    <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
      <div class="w-10 h-10 rounded-lg bg-purple-50 dark:bg-purple-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-calendar-blank-outline text-purple-600 dark:text-purple-400 text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white">{{ metrics.restDay }}</p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">Rest Day</p>
      </div>
    </div>

    <!-- Missing Schedule -->
    <div
      class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border shadow-xs transition-all"
      :class="metrics.missingSchedule > 0
        ? 'border-rose-300 dark:border-rose-900/60 ring-1 ring-rose-300/30 dark:ring-rose-950/10'
        : 'border-slate-200/60 dark:border-slate-700'"
    >
      <div
        class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0"
        :class="metrics.missingSchedule > 0
          ? 'bg-rose-50 dark:bg-rose-900/40 animate-pulse'
          : 'bg-slate-50 dark:bg-slate-700/40'"
      >
        <i
          class="mdi mdi-alert-circle-outline text-xl"
          :class="metrics.missingSchedule > 0 ? 'text-rose-600' : 'text-slate-400'"
        ></i>
      </div>
      <div class="min-w-0">
        <p
          class="text-xl font-black"
          :class="metrics.missingSchedule > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white'"
        >
          {{ metrics.missingSchedule }}
        </p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">Missing Schedule</p>
      </div>
    </div>

    <!-- Open Shift Slots -->
    <div class="flex items-center gap-3 p-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-xs">
      <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-plus-box-outline text-teal-600 dark:text-teal-400 text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white">{{ metrics.openShifts }}</p>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider truncate">Open Shifts</p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  metrics: {
    type: Object,
    required: true,
    default: () => ({
      totalScheduled: 0,
      workingToday: 0,
      onLeave: 0,
      restDay: 0,
      missingSchedule: 0,
      openShifts: 0
    })
  }
});
</script>
