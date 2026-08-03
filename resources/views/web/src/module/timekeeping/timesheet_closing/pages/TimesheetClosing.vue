<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- PrimeVue Toast Component -->
    <Toast />

    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="closingStore.isLoading.value" message="Loading Timesheet Closing..." />
    </Teleport>

    <!-- ── 1. Header Banner ── -->
    <TimesheetClosingHeader />

    <!-- ── 2. Filters & Status Emblem Card ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2.5">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Closing Workspace
        </h5>
        <span class="bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-500/20 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase font-mono">
          Period Lock Manager
        </span>
      </div>

      <!-- Status Emblem Badge -->
      <div class="flex items-center gap-3 shrink-0">
        <span
          v-if="closingStore.period.value.id || closingStore.period.value.period_start"
          class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl text-xs font-black uppercase tracking-wider border shadow-xs"
          :class="closingStore.statusData.value.status === 'Locked'
            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200 border-emerald-200 dark:border-emerald-800/60'
            : 'bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-800/60'"
        >
          <span class="relative flex h-2.5 w-2.5">
            <span
              class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
              :class="closingStore.statusData.value.status === 'Locked' ? 'bg-emerald-400' : 'bg-amber-400'"
            ></span>
            <span
              class="relative inline-flex rounded-full h-2.5 w-2.5"
              :class="closingStore.statusData.value.status === 'Locked' ? 'bg-emerald-500' : 'bg-amber-500'"
            ></span>
          </span>
          <span>{{ closingStore.statusData.value.status === 'Locked' ? 'Timesheet is Locked' : 'Timesheet is Open' }}</span>
        </span>
      </div>
    </div>

    <!-- ── 3. Period Status Panel Card ── -->
    <PeriodStatusCard
      :period="closingStore.period.value"
      :status-data="closingStore.statusData.value"
      @open-lock-modal="openLockDialog"
      @open-unlock-modal="openUnlockDialog"
    />

    <!-- ── 4. Grid of Exception Validation & Audit History Logs ── -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
      <!-- Exception Validation list -->
      <ExceptionTracker :exceptions="closingStore.exceptions.value" />

      <!-- Lock history logs list -->
      <ClosingHistoryTable
        :history="closingStore.history.value"
        :periods="closingStore.periodsList.value"
        :years="closingStore.availableYears.value"
        :active-year="closingStore.activeYear.value"
        @select-period="onPeriodChanged"
        @change-year="onYearChanged"
      />
    </div>

    <!-- ── 5. Lock Confirmation Modal Dialog ── -->
    <Modal
      :show="closingStore.isLockModalActive.value"
      @update:show="closingStore.isLockModalActive.value = $event"
      dialog-class="max-w-md"
    >
      <div class="p-6 space-y-5">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-lock text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Confirm Period Lock
            </h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              This locks entries for calculation updates.
            </p>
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
          <label class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest">
            Locking Comments / Audit Reason
          </label>
          <textarea
            v-model="closingStore.commentsText.value"
            placeholder="e.g. Completed June 1st Half audits. All items reconciled."
            rows="3"
            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-sm"
          ></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-1">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all cursor-pointer"
            @click="closingStore.isLockModalActive.value = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
            :disabled="!closingStore.commentsText.value"
            @click="submitLock"
          >
            Confirm Lock
          </button>
        </div>
      </div>
    </Modal>

    <!-- ── 6. Unlock Confirmation Modal Dialog ── -->
    <Modal
      :show="closingStore.isUnlockModalActive.value"
      @update:show="closingStore.isUnlockModalActive.value = $event"
      dialog-class="max-w-md"
    >
      <div class="p-6 space-y-5">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-lock-open-variant text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Confirm Period Unlock
            </h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              This unlocks calculation tables for corrections.
            </p>
          </div>
        </div>

        <div class="space-y-1.5">
          <label class="text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest">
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
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all cursor-pointer"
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
    </Modal>
  </div>
</template>

<script setup lang="ts">
import Toast from "primevue/toast";
import { useToast } from "primevue/usetoast";
import { useTimesheetClosing } from "../composables/useTimesheetClosing";
import Modal from "@/src/components/Modal.vue";
import LoadingState from "@/src/components/LoadingState.vue";

import TimesheetClosingHeader from "../components/TimesheetClosingHeader.vue";
import PeriodStatusCard from "../components/PeriodStatusCard.vue";
import ExceptionTracker from "../components/ExceptionTracker.vue";
import ClosingHistoryTable from "../components/ClosingHistoryTable.vue";

const closingStore = useTimesheetClosing();
const toast = useToast();

const onPeriodChanged = async (params: any) => {
  await closingStore.loadPeriodData(params);
};

const onYearChanged = async (year: string) => {
  await closingStore.fetchPeriodsList(year);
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