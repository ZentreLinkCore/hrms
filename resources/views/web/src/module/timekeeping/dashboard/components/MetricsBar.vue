<template>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <!-- Card 1: Pending Shift Changes -->
    <div class="card p-5 border-l-4 border-l-amber-500 bg-amber-50 dark:bg-amber-950/30 hover:bg-amber-100/50 dark:hover:bg-amber-950/50 flex flex-col justify-between transition-all duration-200">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase">Pending Shift Changes</span>
        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
          Awaiting Action
        </span>
      </div>
      <div class="mt-4 flex items-baseline gap-2">
        <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ metrics.pendingShifts }}</span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">requests</span>
      </div>
      <div class="mt-3 text-[11px] text-slate-600 dark:text-slate-400 flex items-center gap-1.5 font-medium">
        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
        <span>Requires manager sign-off</span>
      </div>
    </div>

    <!-- Card 2: Attendance Adjustments -->
    <div class="card p-5 border-l-4 border-l-blue-500 bg-blue-50 dark:bg-blue-950/30 hover:bg-blue-100/50 dark:hover:bg-blue-950/50 flex flex-col justify-between transition-all duration-200">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase">Attendance Adjustments</span>
        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
          Review Queue
        </span>
      </div>
      <div class="mt-4 flex items-baseline gap-2">
        <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ metrics.attendanceAdjustments }}</span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">submitted</span>
      </div>
      <div class="mt-3 text-[11px] text-slate-600 dark:text-slate-400 flex items-center gap-1.5 font-medium">
        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
        <span>Missed punches & late justifications</span>
      </div>
    </div>

    <!-- Card 3: Total Unresolved Discrepancies -->
    <div class="card p-5 border-l-4 border-l-rose-500 bg-rose-50 dark:bg-rose-950/30 hover:bg-rose-100/50 dark:hover:bg-rose-950/50 flex flex-col justify-between transition-all duration-200">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase">Total Unresolved Discrepancies</span>
        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20">
          High Priority
        </span>
      </div>
      <div class="mt-4 flex items-baseline gap-2">
        <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ metrics.unresolvedDiscrepancies }}</span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">unresolved</span>
      </div>
      <div class="mt-3 text-[11px] text-slate-600 dark:text-slate-400 flex items-center gap-1.5 font-medium">
        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
        <span>Clock-in anomalies or absent alerts</span>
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
      pendingShifts: 0,
      attendanceAdjustments: 0,
      unresolvedDiscrepancies: 0
    })
  }
});
</script>
