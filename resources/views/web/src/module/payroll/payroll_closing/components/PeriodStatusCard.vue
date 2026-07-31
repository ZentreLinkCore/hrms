<template>
  <div
    class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-5 space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">
      <!-- Left Column: Period Scope and Status -->
      <div class="space-y-3.5">
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-550 tracking-widest mb-1">
            Current Cutoff Scope
          </label>
          <div class="flex items-center gap-2.5">
            <i class="mdi mdi-calendar-range text-xl text-cyan-600 dark:text-cyan-400"></i>
            <span class="text-sm font-black text-slate-800 dark:text-white">
              {{ period.period_start }} ~ {{ period.period_end }}
            </span>
          </div>
        </div>

        <div>
          <label
            class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-550 tracking-widest mb-1.5">
            Locking Status
          </label>
          <span :class="getStatusBadgeClass(statusData.status)">
            <i class="mdi mr-1.5 text-base"
              :class="statusData.status === 'Closed' ? 'mdi-lock' : 'mdi-lock-open-variant'"></i>
            <span>Payroll is {{ statusData.status }}</span>
          </span>
        </div>
      </div>

      <!-- Center Column: Processing Ratios & Totals -->
      <div
        class="border-t lg:border-t-0 lg:border-x border-slate-100 dark:border-slate-700/80 px-0 lg:px-6 py-4 lg:py-0 space-y-3.5">
        <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-555 tracking-widest mb-1">
          Locking Metrics & Totals
        </label>

        <div class="space-y-3">
          <div class="grid grid-cols-3 gap-2 text-center">
            <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
              <p class="text-sm font-black text-slate-900 dark:text-white leading-tight">
                {{ statusData.totalEmployees }}
              </p>
              <p class="text-[8px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">Roster
              </p>
            </div>

            <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
              <p class="text-sm font-black text-emerald-600 dark:text-emerald-450 leading-tight">
                {{ statusData.processedCount }}
              </p>
              <p class="text-[8px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">
                Processed</p>
            </div>

            <div class="bg-slate-50 dark:bg-slate-900/40 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
              <p class="text-sm font-black text-blue-600 dark:text-blue-400 leading-tight">
                {{ statusData.pendingCount }}
              </p>
              <p class="text-[8px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">Pending
              </p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-2 text-center">
            <div
              class="bg-slate-50 dark:bg-slate-900/40 p-1.5 rounded-xl border border-slate-100 dark:border-slate-800 flex justify-between px-3 items-center">
              <span
                class="text-[9px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Gross:</span>
              <span class="text-xs font-black text-slate-700 dark:text-slate-300 font-mono">
                ₱{{ formatCurrency(statusData.totalGross) }}
              </span>
            </div>
            <div
              class="bg-slate-50 dark:bg-slate-900/40 p-1.5 rounded-xl border border-slate-100 dark:border-slate-800 flex justify-between px-3 items-center">
              <span class="text-[9px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Net:</span>
              <span class="text-xs font-black text-cyan-650 dark:text-cyan-400 font-mono">
                ₱{{ formatCurrency(statusData.totalNet) }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Contextual Action Actions -->
      <div class="flex flex-col gap-3 justify-center items-stretch lg:items-end">
        <button v-if="statusData.status !== 'Closed'" type="button"
          class="px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-teal-555 hover:from-cyan-700 hover:to-teal-650 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer hover:shadow-md disabled:opacity-40 disabled:cursor-not-allowed"
          :disabled="statusData.tk_status !== 'Closed' || statusData.exceptionsCount > 0 || statusData.pendingCount > 0"
          @click="$emit('openLockModal')">
          <i class="mdi mdi-lock text-base"></i>
          <span>Lock Payroll Period</span>
        </button>

        <button v-else type="button"
          class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer hover:shadow-md"
          @click="$emit('openUnlockModal')">
          <i class="mdi mdi-lock-open-variant text-base"></i>
          <span>Unlock Payroll Period</span>
        </button>

        <router-link
          :to="{ path: '/payroll/regular-cycle', query: { from: period.period_start, to: period.period_end } }"
          class="px-5 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-650 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer">
          <i class="mdi mdi-cog-sync-outline text-base text-cyan-650 dark:text-cyan-400"></i>
          <span>Compute Payroll Roster</span>
        </router-link>

        <p class="text-[10px] text-slate-400 dark:text-slate-550 font-semibold leading-relaxed text-left lg:text-right">
          {{ statusData.status === 'Closed'
            ? 'This period is finalized. Pay entries are frozen downstream.'
            : statusData.pendingCount > 0
              ? 'All employees must be computed before locking. Process pending records first.'
              : 'Click Lock to finalize payroll once calculation discrepancies are cleared.' }}
        </p>
      </div>
    </div>

    <!-- Warnings: Pending Calculations Block -->
    <transition enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0 max-h-0"
      enter-to-class="transform translate-y-0 opacity-100 max-h-[120px]">
      <div v-if="period.tk_process_status === 1 && statusData.status === 'Open' && statusData.pendingCount > 0"
        class="flex items-start gap-3.5 p-4 bg-blue-500/5 border border-blue-500/20 rounded-2xl text-blue-700 dark:text-blue-400">
        <i class="mdi mdi-timer-sand text-lg leading-none mt-0.5"></i>
        <div class="text-xs">
          <h5 class="font-black uppercase tracking-wider mb-0.5">Pending Calculations Detected</h5>
          <p class="font-semibold text-[11px] text-blue-600 dark:text-blue-400/90 leading-relaxed">
            <strong>{{ statusData.pendingCount }}</strong> employee{{ statusData.pendingCount === 1 ? '' : 's' }} still
            have unprocessed payroll calculations. Process all pending records before locking this period.
          </p>
        </div>
      </div>
    </transition>

    <!-- Warnings: Alert if exceptions are found in open period -->
    <transition enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0 max-h-0"
      enter-to-class="transform translate-y-0 opacity-100 max-h-[120px]">
      <div v-if="period.tk_process_status === 1 && statusData.status === 'Open' && statusData.exceptionsCount > 0"
        class="flex items-start gap-3.5 p-4 bg-amber-500/5 border border-amber-500/20 rounded-2xl text-amber-700 dark:text-amber-400">
        <i class="mdi mdi-alert-circle text-lg leading-none mt-0.5"></i>
        <div class="text-xs">
          <h5 class="font-black uppercase tracking-wider mb-0.5">Unresolved Exceptions Found</h5>
          <p class="font-semibold text-[11px] text-amber-600 dark:text-amber-400/90 leading-relaxed">
            There are <strong>{{ statusData.exceptionsCount }}</strong> pending exception items that block finalizing
            payroll. Resolve them in the exception list below to enable locking.
          </p>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { formatCurrency } from "@/src/utils/currency";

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
  const base = "inline-flex items-center text-xs font-black uppercase px-3 py-1 rounded-xl shadow-sm border ";
  if (status === 'Closed') {
    return base + "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-450 dark:border-rose-500/25";
  } else {
    return base + "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/25";
  }
}
</script>
