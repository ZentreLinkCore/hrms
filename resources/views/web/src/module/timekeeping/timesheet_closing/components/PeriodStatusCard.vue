<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-5 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
      <!-- Left Column: Period Scope and Status -->
      <div class="space-y-3.5">
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-1">
            Current Cutoff Scope
          </label>
          <div class="flex items-center gap-2.5">
            <i class="mdi mdi-calendar-range text-xl text-teal-600 dark:text-teal-400"></i>
            <span class="text-sm font-black text-slate-800 dark:text-white">
              {{ period.period_start }} ~ {{ period.period_end }}
            </span>
          </div>
        </div>

        <div>
          <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-1.5">
            Locking Status
          </label>
          <span :class="getStatusBadgeClass(statusData.status)">
            <i class="mdi mr-1.5 text-base" :class="statusData.status === 'Locked' ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
            <span>Period is {{ statusData.status }}</span>
          </span>
        </div>
      </div>

      <!-- Center Column: Processing Ratios -->
      <div class="border-t md:border-t-0 md:border-x border-slate-100 dark:border-slate-700/80 px-0 md:px-6 py-4 md:py-0 space-y-3">
        <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-1">
          Locking Metrics
        </label>
        
        <div class="grid grid-cols-3 gap-2 text-center">
          <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
            <p class="text-base font-black text-slate-900 dark:text-white leading-tight">
              {{ statusData.totalEmployees }}
            </p>
            <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">Roster</p>
          </div>

          <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
            <p class="text-base font-black text-emerald-600 dark:text-emerald-450 leading-tight">
              {{ statusData.processedCount }}
            </p>
            <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">Processed</p>
          </div>

          <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
            <p class="text-base font-black text-blue-600 dark:text-blue-405 leading-tight">
              {{ statusData.lockedCount }}
            </p>
            <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">Locked</p>
          </div>
        </div>
      </div>

      <!-- Right Column: Contextual Action Actions -->
      <div class="flex flex-col gap-3 justify-center items-stretch md:items-end">
        <button 
          v-if="statusData.status !== 'Locked'"
          type="button"
          class="px-5 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer hover:shadow-md"
          @click="$emit('openLockModal')"
        >
          <i class="mdi mdi-lock text-base"></i>
          <span>Lock Period Roster</span>
        </button>

        <button 
          v-else
          type="button"
          class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer hover:shadow-md"
          @click="$emit('openUnlockModal')"
        >
          <i class="mdi mdi-lock-open-variant text-base"></i>
          <span>Unlock Period Roster</span>
        </button>

        <router-link 
          :to="{ path: '/timekeeping/timesheet-processing', query: { from: period.period_start, to: period.period_end } }"
          class="px-5 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-55 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer"
        >
          <i class="mdi mdi-cog-sync-outline text-base text-teal-650 dark:text-teal-400"></i>
          <span>Process Timesheets</span>
        </router-link>

        <p class="text-[10px] text-slate-400 dark:text-slate-550 font-semibold leading-relaxed text-left md:text-right">
          {{ statusData.status === 'Locked' 
            ? 'This period is locked. No calculations or shift modifications can be executed.' 
            : 'Timesheet records are editable. Click Lock when calculations are done.' }}
        </p>
      </div>
    </div>

    <!-- Warnings: Alert if exceptions are found in open period -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0 max-h-0"
      enter-to-class="transform translate-y-0 opacity-100 max-h-[100px]"
    >
      <div 
        v-if="statusData.status === 'Open' && statusData.exceptionsCount > 0"
        class="flex items-start gap-3.5 p-4 bg-amber-500/5 border border-amber-500/20 rounded-2xl text-amber-700 dark:text-amber-400"
      >
        <i class="mdi mdi-alert-circle text-lg leading-none mt-0.5"></i>
        <div class="text-xs">
          <h5 class="font-black uppercase tracking-wider mb-0.5">Unresolved Exceptions Found</h5>
          <p class="font-semibold text-[11px] text-amber-600 dark:text-amber-400/90 leading-relaxed">
            There are <strong>{{ statusData.exceptionsCount }}</strong> pending requests or missing punches in this period. Review and approve exceptions in the exception table below before locking the period to avoid payroll calculations discrepancies.
          </p>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
const props = defineProps({
  period: {
    type: Object,
    required: true
  },
  statusData: {
    type: Object,
    required: true
  }
});

defineEmits(["openLockModal", "openUnlockModal"]);

function getStatusBadgeClass(status) {
  const base = "inline-flex items-center text-xs font-black uppercase px-3 py-1 rounded-xl shadow-sm border select-none ";
  if (status === 'Locked') {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}
</script>
