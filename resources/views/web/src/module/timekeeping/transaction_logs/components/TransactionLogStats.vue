<template>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 no-print">
    <!-- Total Audits -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clipboard-text-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-455 dark:text-slate-400 uppercase tracking-widest truncate">Total Audit Logs</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.totalAudits }} <span class="text-[10px] text-slate-400 font-normal">records</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Timesheet Processing -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-455 dark:text-slate-400 uppercase tracking-widest truncate">Period Finalizations</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.timesheetClosing }} <span class="text-[10px] text-slate-400 font-normal">actions</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Adjustments -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-edit-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-455 dark:text-slate-400 uppercase tracking-widest truncate">Log Adjustments</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.adjustments }} <span class="text-[10px] text-slate-400 font-normal">changes</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Biometric Syncs -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-fingerprint text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-455 dark:text-slate-400 uppercase tracking-widest truncate">Biometric Syncs</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.biometricSyncs }} <span class="text-[10px] text-slate-400 font-normal">completed</span>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
