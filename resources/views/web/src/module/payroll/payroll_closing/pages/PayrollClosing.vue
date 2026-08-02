<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- PrimeVue Toast Component -->
    <Toast />

    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Payroll Closing..." />
    </Teleport>

    <!-- ── 1. Header Banner ── -->
    <PayrollClosingHeader />

    <!-- ── 2. Filters & Cycle Tabs Bar Card ── -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      
      <!-- Cycle Selector Tabs Bar (Matching timesheet-adjustment / RegularCycle design) -->
      <div class="flex flex-wrap items-center gap-1.5 bg-slate-100 dark:bg-slate-700/60 p-1.5 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 shrink-0">
        <button
          type="button"
          @click="activeTab = 'regular'"
          class="h-9 px-3.5 rounded-xl text-xs font-black tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer"
          :class="activeTab === 'regular'
            ? 'bg-linear-to-r from-cyan-600 to-sky-600 text-white shadow-md shadow-cyan-500/20'
            : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/50 dark:hover:bg-slate-700/50'"
        >
          <i class="mdi mdi-sync text-base shrink-0"></i>
          <span>Regular Cycle</span>
        </button>

        <button
          type="button"
          @click="activeTab = '13th'"
          class="h-9 px-3.5 rounded-xl text-xs font-black tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer"
          :class="activeTab === '13th'
            ? 'bg-linear-to-r from-cyan-600 to-sky-600 text-white shadow-md shadow-cyan-500/20'
            : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/50 dark:hover:bg-slate-700/50'"
        >
          <i class="mdi mdi-gift-outline text-base shrink-0"></i>
          <span>13th Month Pay</span>
        </button>

        <button
          type="button"
          @click="activeTab = 'year_end'"
          class="h-9 px-3.5 rounded-xl text-xs font-black tracking-wider uppercase flex items-center justify-center gap-2 transition-all duration-200 cursor-pointer"
          :class="activeTab === 'year_end'
            ? 'bg-linear-to-r from-cyan-600 to-sky-600 text-white shadow-md shadow-cyan-500/20'
            : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/50 dark:hover:bg-slate-700/50'"
        >
          <i class="mdi mdi-calculator-variant-outline text-base shrink-0"></i>
          <span>Year End</span>
        </button>
      </div>

      <!-- Status Emblem Badge -->
      <div class="flex items-center gap-3 shrink-0">
        <span
          v-if="period.id"
          class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl text-xs font-black uppercase tracking-wider border shadow-xs"
          :class="statusData.status === 'Closed'
            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200 border-emerald-200 dark:border-emerald-800/60'
            : 'bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-200 border-amber-200 dark:border-amber-800/60'"
        >
          <span class="relative flex h-2.5 w-2.5">
            <span
              class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75"
              :class="statusData.status === 'Closed' ? 'bg-emerald-400' : 'bg-amber-400'"
            ></span>
            <span
              class="relative inline-flex rounded-full h-2.5 w-2.5"
              :class="statusData.status === 'Closed' ? 'bg-emerald-500' : 'bg-amber-500'"
            ></span>
          </span>
          <span>{{ statusData.status === 'Closed' ? 'Payroll is Closed' : 'Payroll is Open' }}</span>
        </span>
      </div>

    </div>

    <!-- ── 3. Period Status Panel Cards ── -->
    <PeriodStatusCard
      v-if="period.id"
      :period="period"
      :status-data="statusData"
      @open-lock-modal="openLockDialog"
      @open-unlock-modal="openUnlockDialog"
    />

    <!-- ── 4. Grid of Exception Validation & Audit History Logs ── -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
      <!-- Exception Validation list -->
      <ExceptionTracker
        v-if="period.id"
        :exceptions="exceptions"
        :pagination-data="exceptionsPaginationData"
        :current-page="exceptionsPage"
        :total-pages="exceptionsTotalPages"
        v-model:per-page="exceptionsPerPage"
        @page-changed="(page) => exceptionsPage = page"
      />
      
      <!-- Empty placeholder for Exception Validation when no period is selected -->
      <div
        v-else
        class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[350px]"
      >
        <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-alert-circle-outline text-lg text-slate-400"></i>
            <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
              Exception Validation Tracker
            </h5>
          </div>
        </div>
        <div class="grow flex flex-col items-center justify-center py-12 text-center">
          <div class="w-12 h-12 bg-slate-500/10 text-slate-500 dark:text-slate-400 rounded-2xl flex items-center justify-center text-2xl mb-3">
            <i class="mdi mdi-calendar-clock"></i>
          </div>
          <h6 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider mb-1">
            No Cutoff Period Selected
          </h6>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-xs font-semibold leading-relaxed">
            Select an active cutoff period from the dropdown filter above to inspect period gate warnings and exception items.
          </p>
        </div>
      </div>

      <!-- Lock History & Audit Logs -->
      <ClosingHistoryTable
        :history="history"
        :periods="periodsList"
        :years="availableYears"
        :active-year="activeYear"
        :cycle="activeTab"
        @select-period="onPeriodChanged"
        @change-year="onYearChanged"
      />
    </div>

    <!-- ── 5. Lock Confirmation Modal Dialog ── -->
    <Modal
      :show="isLockModalActive"
      @update:show="isLockModalActive = $event"
      dialog-class="max-w-md"
    >
      <div class="p-6 space-y-5">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-lock text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
              Confirm Period Lock
            </h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              This locks calculation values for audit freeze.
            </p>
          </div>
        </div>

        <!-- Exception Warning in Modal -->
        <div
          v-if="statusData.exceptionsCount > 0"
          class="p-3 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-800 dark:text-amber-400 text-xs font-semibold leading-relaxed"
        >
          <strong>Warning:</strong> Locking this period will override <strong>{{ statusData.exceptionsCount }}</strong> pending exception items. They will be frozen as is.
        </div>

        <div class="space-y-1.5">
          <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">
            Locking Comments / Audit Reason
          </label>
          <textarea
            v-model="commentsText"
            placeholder="e.g. Completed July 1st Half audits. All items reconciled."
            rows="3"
            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
          ></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-1">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all cursor-pointer"
            @click="isLockModalActive = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
            :disabled="!commentsText"
            @click="submitLock"
          >
            Confirm Lock
          </button>
        </div>
      </div>
    </Modal>

    <!-- ── 6. Unlock Confirmation Modal Dialog ── -->
    <Modal
      :show="isUnlockModalActive"
      @update:show="isUnlockModalActive = $event"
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
          <label class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">
            Unlocking Comments / Audit Reason
          </label>
          <textarea
            v-model="commentsText"
            placeholder="e.g. Unlocking to re-process John Doe rate calculations adjustments."
            rows="3"
            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-sm"
          ></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-1">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all cursor-pointer"
            @click="isUnlockModalActive = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
            :disabled="!commentsText"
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
import Modal from "@/src/components/Modal.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import { usePayrollClosing } from "../composables/usePayrollClosing";
import PayrollClosingHeader from "../components/PayrollClosingHeader.vue";
import PeriodStatusCard from "../components/PeriodStatusCard.vue";
import ExceptionTracker from "../components/ExceptionTracker.vue";
import ClosingHistoryTable from "../components/ClosingHistoryTable.vue";

const toast = useToast();
const {
  activeTab,
  period,
  statusData,
  exceptions,
  exceptionsPage,
  exceptionsPerPage,
  exceptionsTotalPages,
  exceptionsPaginationData,
  history,
  periodsList,
  selectedPeriodId,
  periodsOptions,
  onPeriodSelect,
  availableYears,
  activeYear,
  isLoading,
  isLockModalActive,
  isUnlockModalActive,
  commentsText,
  loadPeriodData,
  handleLockPeriod,
  handleUnlockPeriod,
  fetchPeriodsList
} = usePayrollClosing();

const onPeriodChanged = async (params: any) => {
  await loadPeriodData(params);
};

const onYearChanged = async (year: string) => {
  await fetchPeriodsList(year);
};

const openLockDialog = () => {
  commentsText.value = "";
  isLockModalActive.value = true;
};

const openUnlockDialog = () => {
  commentsText.value = "";
  isUnlockModalActive.value = false;
};

const submitLock = async () => {
  await handleLockPeriod();
  toast.add({
    severity: 'success',
    summary: 'Payroll Period Locked',
    detail: 'Calculations are successfully closed and archived.',
    life: 3000
  });
};

const submitUnlock = async () => {
  await handleUnlockPeriod();
  toast.add({
    severity: 'success',
    summary: 'Payroll Period Unlocked',
    detail: 'Roster files are open for calculations updates.',
    life: 3000
  });
};
</script>
