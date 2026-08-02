<template>
  <div class="relative bg-white dark:bg-slate-800 rounded-3xl border border-slate-200/80 dark:border-slate-700/80 shadow-md p-5 md:p-6 space-y-6 overflow-hidden">
    
    <!-- Background subtle gradient accent blur -->
    <div class="absolute -right-20 -top-20 w-64 h-64 bg-cyan-500/10 dark:bg-cyan-500/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-teal-500/10 dark:bg-teal-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <!-- ── 1. Top Bar: Scope & Primary Actions (All Same Height h-10) ── -->
    <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-3 pb-5 border-b border-slate-100 dark:border-slate-700/60">
      
      <!-- Left: Active Cutoff Scope Display (h-10) -->
      <div class="h-10 px-4 flex items-center gap-3 bg-slate-100/80 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl shadow-xs shrink-0">
        <i class="mdi mdi-calendar-range text-cyan-600 dark:text-cyan-400 text-base shrink-0"></i>
        <div class="flex items-center gap-1.5 leading-none">
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Cutoff:
          </span>
          <span class="text-xs font-mono font-black text-slate-900 dark:text-white">
            {{ formatDate(period.period_start) }} &ndash; {{ formatDate(period.period_end) }}
          </span>
        </div>
      </div>

      <!-- Right: Primary Actions (Both h-10) -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Compute Roster Button (h-10) -->
        <router-link
          :to="{ path: '/payroll/regular-cycle', query: { from: period.period_start, to: period.period_end } }"
          class="h-10 px-4 bg-slate-100/80 dark:bg-slate-700/60 hover:bg-slate-200/80 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-xs cursor-pointer"
        >
          <i class="mdi mdi-cog-sync-outline text-cyan-600 dark:text-cyan-400 text-base"></i>
          <span>Compute Roster</span>
        </router-link>

        <!-- Lock/Unlock Button (h-10) -->
        <button
          v-if="statusData.status !== 'Closed'"
          type="button"
          class="h-10 px-5 bg-linear-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-2xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg disabled:opacity-40 disabled:hover:from-cyan-600 disabled:hover:to-sky-600 disabled:cursor-not-allowed cursor-pointer"
          :disabled="statusData.tk_status !== 'Closed' || statusData.exceptionsCount > 0 || statusData.pendingCount > 0"
          @click="$emit('openLockModal')"
        >
          <i class="mdi mdi-lock text-base"></i>
          <span>Lock Payroll Period</span>
        </button>

        <button
          v-else
          type="button"
          class="h-10 px-5 bg-linear-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-2xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md hover:shadow-lg cursor-pointer"
          @click="$emit('openUnlockModal')"
        >
          <i class="mdi mdi-lock-open-variant text-base"></i>
          <span>Unlock Payroll Period</span>
        </button>
      </div>

    </div>

    <!-- ── 2. Modern 4-Hero KPI Metrics Grid ── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      
      <!-- KPI 1: Roster Headcount -->
      <div class="relative bg-slate-50/70 dark:bg-slate-900/40 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 p-4 flex items-center justify-between shadow-xs">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Total Headcount
          </span>
          <span class="text-xl font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ statusData.totalEmployees }}
          </span>
          <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-1 block">
            Active Cutoff Roster
          </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center text-2xl shrink-0">
          <i class="mdi mdi-account-group"></i>
        </div>
      </div>

      <!-- KPI 2: Calculation Progress Ratio -->
      <div class="relative bg-slate-50/70 dark:bg-slate-900/40 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 p-4 flex flex-col justify-between shadow-xs space-y-3">
        <div class="flex items-center justify-between">
          <div>
            <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Calculation Progress
            </span>
            <span class="text-xl font-black text-emerald-600 dark:text-emerald-400 font-mono mt-0.5 block">
              {{ statusData.processedCount }} <span class="text-xs text-slate-400 font-normal">/ {{ statusData.totalEmployees }}</span>
            </span>
          </div>
          <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
            <i class="mdi mdi-check-all"></i>
          </div>
        </div>

        <!-- Progress Bar Fill -->
        <div>
          <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 mb-1">
            <span>{{ processedPct }}% Completed</span>
            <span class="text-amber-600 dark:text-amber-400">{{ statusData.pendingCount }} Pending</span>
          </div>
          <div class="w-full h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
            <div
              class="h-full bg-linear-to-r from-teal-500 to-emerald-500 transition-all duration-500 rounded-full"
              :style="{ width: `${processedPct}%` }"
            ></div>
          </div>
        </div>
      </div>

      <!-- KPI 3: Gross Payroll Disbursement -->
      <div class="relative bg-slate-50/70 dark:bg-slate-900/40 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 p-4 flex items-center justify-between shadow-xs">
        <div>
          <span class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Gross Disbursement
          </span>
          <span class="text-lg font-black text-slate-900 dark:text-white font-mono mt-0.5 block">
            {{ formatCurrency(statusData.totalGross) }}
          </span>
          <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-1 block">
            Pre-Deductions Gross
          </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center text-2xl shrink-0">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>

      <!-- KPI 4: Net Disbursement Hero -->
      <div class="relative bg-linear-to-br from-cyan-500/10 to-teal-600/10 dark:from-cyan-950/40 dark:to-teal-950/40 rounded-2xl border border-cyan-500/30 dark:border-cyan-500/20 p-4 flex items-center justify-between shadow-xs">
        <div>
          <span class="block text-[10px] font-black uppercase text-cyan-700 dark:text-cyan-300 tracking-wider">
            Net Take-Home Pay
          </span>
          <span class="text-xl font-black text-cyan-600 dark:text-cyan-400 font-mono mt-0.5 block">
            {{ formatCurrency(statusData.totalNet) }}
          </span>
          <span class="text-[10px] font-bold text-teal-600 dark:text-teal-400 mt-1 block">
            Final Net Payable Total
          </span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-cyan-500/20 text-cyan-600 dark:text-cyan-300 flex items-center justify-center text-2xl shrink-0 shadow-xs">
          <i class="mdi mdi-wallet"></i>
        </div>
      </div>

    </div>

    <!-- ── 3. Interactive Context Alert Banners ── -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0"
      enter-to-class="transform translate-y-0 opacity-100"
    >
      <div
        v-if="period.tk_process_status === 1 && statusData.status === 'Open' && statusData.pendingCount > 0"
        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-blue-50/80 dark:bg-blue-950/40 border border-blue-200/80 dark:border-blue-800/60 rounded-2xl text-blue-900 dark:text-blue-200 shadow-xs"
      >
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shrink-0">
            <i class="mdi mdi-timer-sand"></i>
          </div>
          <div>
            <h5 class="text-xs font-black uppercase tracking-wider text-blue-900 dark:text-blue-100">
              Pending Calculations Gate Blocker
            </h5>
            <p class="text-xs font-medium text-blue-700 dark:text-blue-300 mt-0.5">
              <strong>{{ statusData.pendingCount }}</strong> employee(s) still have unprocessed payroll calculations. Process all pending records to unlock the period lock action.
            </p>
          </div>
        </div>

        <router-link
          :to="{ path: '/payroll/regular-cycle', query: { from: period.period_start, to: period.period_end } }"
          class="h-9 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1 shadow-xs shrink-0 cursor-pointer"
        >
          <span>Process Roster</span>
          <i class="mdi mdi-chevron-right text-sm"></i>
        </router-link>
      </div>
    </Transition>

    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0"
      enter-to-class="transform translate-y-0 opacity-100"
    >
      <div
        v-if="period.tk_process_status === 1 && statusData.status === 'Open' && statusData.exceptionsCount > 0"
        class="flex items-center gap-3 p-4 bg-amber-50/80 dark:bg-amber-950/40 border border-amber-200/80 dark:border-amber-800/60 rounded-2xl text-amber-900 dark:text-amber-200 shadow-xs"
      >
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
          <i class="mdi mdi-alert-circle"></i>
        </div>
        <div>
          <h5 class="text-xs font-black uppercase tracking-wider text-amber-900 dark:text-amber-100">
            Unresolved Exception Items
          </h5>
          <p class="text-xs font-medium text-amber-700 dark:text-amber-300 mt-0.5">
            There are <strong>{{ statusData.exceptionsCount }}</strong> pending exception warnings. Review and fix them in the Exception Tracker list below.
          </p>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { formatCurrency } from "@/src/utils/currency";
import { formatDate } from "@/src/utils/dateFormatter";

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

const processedPct = computed(() => {
  if (!props.statusData?.totalEmployees) return 0;
  return Math.round((props.statusData.processedCount / props.statusData.totalEmployees) * 100);
});
</script>
