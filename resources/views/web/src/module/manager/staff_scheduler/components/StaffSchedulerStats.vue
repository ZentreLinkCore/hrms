<template>
  <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 md:gap-4">
    <!-- Total Scheduled -->
    <div class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-800/50 flex items-center justify-center shrink-0 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-200">
        <i class="mdi mdi-account-multiple-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ metrics.totalScheduled }}</p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Scheduled</p>
      </div>
    </div>

    <!-- Working Today -->
    <div class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/50 flex items-center justify-center shrink-0 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-200">
        <i class="mdi mdi-briefcase-check-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ metrics.workingToday }}</p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Working Today</p>
      </div>
    </div>

    <!-- On Leave -->
    <div class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200/60 dark:border-amber-800/50 flex items-center justify-center shrink-0 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-200">
        <i class="mdi mdi-account-off-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ metrics.onLeave }}</p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">On Leave</p>
      </div>
    </div>

    <!-- Rest Day -->
    <div class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="w-11 h-11 rounded-xl bg-purple-50 dark:bg-purple-950/40 border border-purple-200/60 dark:border-purple-800/50 flex items-center justify-center shrink-0 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-200">
        <i class="mdi mdi-calendar-blank-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ metrics.restDay }}</p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Rest Day</p>
      </div>
    </div>

    <!-- Missing Schedule -->
    <div
      class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden"
      :class="metrics.missingSchedule > 0
        ? 'border-rose-300 dark:border-rose-900/60 ring-1 ring-rose-300/40 dark:ring-rose-950/20'
        : 'border-slate-200/70 dark:border-slate-700/80'"
    >
      <div
        class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-200"
        :class="metrics.missingSchedule > 0
          ? 'bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800/60 text-rose-600 dark:text-rose-400 animate-pulse'
          : 'bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-600 text-slate-400'"
      >
        <i class="mdi mdi-alert-circle-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p
          class="text-xl font-black tracking-tight"
          :class="metrics.missingSchedule > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white'"
        >
          {{ metrics.missingSchedule }}
        </p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Missing Schedule</p>
      </div>
    </div>

    <!-- Open Shift Slots -->
    <div class="group relative flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden">
      <div class="w-11 h-11 rounded-xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200/60 dark:border-teal-800/50 flex items-center justify-center shrink-0 text-teal-600 dark:text-teal-400 group-hover:scale-110 transition-transform duration-200">
        <i class="mdi mdi-plus-box-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-xl font-black text-slate-900 dark:text-white tracking-tight">{{ metrics.openShifts }}</p>
        <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Open Shifts</p>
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
