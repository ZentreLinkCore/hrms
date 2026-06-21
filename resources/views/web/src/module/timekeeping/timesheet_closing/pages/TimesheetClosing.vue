<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- 1. Header Banner -->
    <timesheet-closing-header />

    <!-- 2. Period Selector Header Row -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Closing Workspace
        </h5>
        <span class="bg-slate-200/60 dark:bg-slate-900 text-slate-655 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[9px] font-black uppercase font-mono">
          Lock Manager
        </span>
      </div>

      <!-- Center Period selector component -->
      <div class="flex justify-center w-full sm:w-auto">
        <period-component
          :change_period_flag="closingStore.period.value.check_period_flag" 
          :data="{
            period: closingStore.period.value,
            selectedCutoffPeriod: closingStore.selectedCutoffPeriod.value
          }" 
          @periodChanged="onPeriodChanged" 
        />
      </div>

      <div class="hidden sm:block w-32"></div>
    </div>

    <!-- 3. Period Status Panel -->
    <period-status-card 
      :period="closingStore.period.value"
      :status-data="closingStore.statusData.value"
      @openLockModal="openLockDialog"
      @openUnlockModal="openUnlockDialog"
    />

    <!-- 4. Grid of Exceptions and Audit History Logs -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
      <!-- Exception Validation list -->
      <exception-tracker :exceptions="closingStore.exceptions.value" />

      <!-- Lock history logs list -->
      <closing-history-table :history="closingStore.history.value" />
    </div>

    <!-- 5. Lock Confirmation Modal Dialog -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div 
        v-if="closingStore.isLockModalActive.value"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/75 backdrop-blur-sm"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full border border-slate-200 dark:border-slate-700 shadow-2xl p-6 space-y-5" @click.stop>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 flex items-center justify-center shrink-0">
              <i class="mdi mdi-lock text-xl"></i>
            </div>
            <div>
              <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Confirm Period Lock</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">This locks entries for calculation updates.</p>
            </div>
          </div>

          <!-- Exception Warning in Modal -->
          <div 
            v-if="closingStore.statusData.value.exceptionsCount > 0"
            class="p-3 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-800 dark:text-amber-400 text-xs font-semibold leading-relaxed"
          >
            <strong>Warning:</strong> Locking this period will override <strong>{{ closingStore.statusData.value.exceptionsCount }}</strong> pending exception items. They will be frozen as is.
          </div>

          <div class="space-y-1.5">
            <label class="text-[10px] font-black text-slate-400 dark:text-slate-550 uppercase tracking-widest">
              Locking Comments / Audit Reason
            </label>
            <textarea 
              v-model="closingStore.commentsText.value"
              placeholder="e.g. Completed June 1st Half audits. All items reconciled."
              rows="3"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all shadow-sm"
            ></textarea>
          </div>

          <div class="flex justify-end gap-2.5 pt-1">
            <button 
              type="button"
              class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all cursor-pointer"
              @click="closingStore.isLockModalActive.value = false"
            >
              Cancel
            </button>
            <button 
              type="button"
              class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
              :disabled="!closingStore.commentsText.value"
              @click="submitLock"
            >
              Confirm Lock
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- 6. Unlock Confirmation Modal Dialog -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div 
        v-if="closingStore.isUnlockModalActive.value"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 dark:bg-slate-950/75 backdrop-blur-sm"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full border border-slate-200 dark:border-slate-700 shadow-2xl p-6 space-y-5" @click.stop>
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-450 flex items-center justify-center shrink-0">
              <i class="mdi mdi-lock-open-variant text-xl"></i>
            </div>
            <div>
              <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Confirm Period Unlock</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">This unlocks calculation tables for corrections.</p>
            </div>
          </div>

          <div class="space-y-1.5">
            <label class="text-[10px] font-black text-slate-400 dark:text-slate-550 uppercase tracking-widest">
              Unlocking Comments / Audit Reason
            </label>
            <textarea 
              v-model="closingStore.commentsText.value"
              placeholder="e.g. Unlocking to re-process John Doe shift adjustments."
              rows="3"
              class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-sm"
            ></textarea>
          </div>

          <div class="flex justify-end gap-2.5 pt-1">
            <button 
              type="button"
              class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all cursor-pointer"
              @click="closingStore.isUnlockModalActive.value = false"
            >
              Cancel
            </button>
            <button 
              type="button"
              class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
              :disabled="!closingStore.commentsText.value"
              @click="submitUnlock"
            >
              Confirm Unlock
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { useToast } from "primevue/usetoast";
import { useTimesheetClosing } from "../script/useTimesheetClosing";

import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import TimesheetClosingHeader from "../components/TimesheetClosingHeader.vue";
import PeriodStatusCard from "../components/PeriodStatusCard.vue";
import ExceptionTracker from "../components/ExceptionTracker.vue";
import ClosingHistoryTable from "../components/ClosingHistoryTable.vue";

const closingStore = useTimesheetClosing();
const toast = useToast();

const onPeriodChanged = async (params) => {
  if (params && params.period_start) {
    closingStore.period.value.period_start = params.period_start;
    closingStore.period.value.period_end = params.period_end;
  }
};

const openLockDialog = () => {
  closingStore.commentsText.value = "";
  closingStore.isLockModalActive.value = true;
};

const openUnlockDialog = () => {
  closingStore.commentsText.value = "";
  closingStore.isUnlockModalActive.value = true;
};

const submitLock = async () => {
  await closingStore.handleLockPeriod();
  toast.add({
    severity: 'success',
    summary: 'Timesheet Period Locked',
    detail: 'Hourly records are successfully closed and archived.',
    life: 3000
  });
};

const submitUnlock = async () => {
  await closingStore.handleUnlockPeriod();
  toast.add({
    severity: 'success',
    summary: 'Timesheet Period Unlocked',
    detail: 'Roster files are open for calculations updates.',
    life: 3000
  });
};
</script>

<style scoped>
/* Scoped overrides if necessary */
</style>