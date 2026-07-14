<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState 
        :isVisible="closingStore.isLoading.value" 
        message="Loading Payroll Closing..." 
      />
    </Teleport>

    <!-- 1. Header Banner -->
    <payroll-closing-header />

    <!-- Mock Simulation Toggle Panel (for Design-First Review) -->
    <div class="bg-cyan-50 dark:bg-cyan-950/20 border border-cyan-200/50 dark:border-cyan-800/50 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h5 class="text-xs font-black text-cyan-800 dark:text-cyan-400 uppercase tracking-wider">
          <i class="mdi mdi-flask-outline mr-1"></i> Mock Simulation Console
        </h5>
        <p class="text-[10px] text-cyan-600 dark:text-cyan-500 mt-0.5">
          Toggle gates to preview the warning banners, disabled states, and status changes defined in the spec.
        </p>
      </div>
      <div class="flex items-center gap-4 text-xs font-semibold text-slate-700 dark:text-slate-300">
        <label class="flex items-center gap-1.5 cursor-pointer">
          <input type="checkbox" v-model="closingStore.simulateTkOpen.value"
            class="rounded border-slate-300 dark:border-slate-700 text-cyan-650 focus:ring-cyan-500/20" />
          <span>Simulate Timekeeping Open (Blocks Lock Action)</span>
        </label>
      </div>
    </div>

    <!-- 2. Period Selector Header Row -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Closing Workspace
        </h5>
        <span class="bg-slate-200/60 dark:bg-slate-900 text-slate-655 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[9px] font-black uppercase font-mono">
          Finalize Lock
        </span>
      </div>

      <!-- Center Period selector component -->
      <div class="flex justify-end min-w-[220px]">
        <c-select
          v-model="selectedPeriodId"
          :options="periodsOptions"
          placeholder="-- Select Period --"
          :disabled="periodsOptions.length === 0"
          :searchable="false"
          @change="onPeriodSelect"
        />
      </div>
    </div>

    <!-- 3. Period Status Panel (Visible only after a period is selected) -->
    <period-status-card 
      v-if="closingStore.period.value.id"
      :period="closingStore.period.value"
      :status-data="closingStore.statusData.value"
      @openLockModal="openLockDialog"
      @openUnlockModal="openUnlockDialog"
    />

    <!-- 4. Grid of Exceptions and Audit History Logs (Always Visible) -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
      <!-- Exception Validation list -->
      <exception-tracker 
        v-if="closingStore.period.value.id" 
        :exceptions="closingStore.exceptions.value" 
      />
      <!-- Empty placeholder for Exception Validation when no period is selected -->
      <div v-else class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[300px]">
        <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center">
          <i class="mdi mdi-alert-circle-outline text-lg text-slate-400 dark:text-slate-500 mr-2"></i>
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Exception Validation Tracker
          </h5>
        </div>
        <div class="grow flex flex-col items-center justify-center py-10 p-6 text-center select-none" style="min-height: 250px;">
          <div class="w-12 h-12 bg-slate-500/10 dark:bg-slate-500/25 text-slate-500 dark:text-slate-400 rounded-2xl flex items-center justify-center text-2xl mb-3 border border-slate-250/20 dark:border-slate-800/30">
            <i class="mdi mdi-calendar-clock"></i>
          </div>
          <h6 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider mb-1">
            No Period Selected
          </h6>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-xs font-semibold leading-relaxed">
            Please select a processed payroll period from the dropdown filter above to inspect validation warnings.
          </p>
        </div>
      </div>

      <!-- Lock history logs list -->
      <closing-history-table 
        :history="closingStore.history.value" 
        :periods="closingStore.periodsList.value"
        :years="closingStore.availableYears.value"
        :active-year="closingStore.activeYear.value"
        @select-period="onPeriodChanged"
        @change-year="onYearChanged"
      />
    </div>

    <!-- 5. Lock Confirmation Modal Dialog -->
    <Modal 
      :show="closingStore.isLockModalActive.value" 
      @update:show="closingStore.isLockModalActive.value = $event"
      dialog-class="max-w-md"
    >
      <div class="p-6 space-y-5">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-lock text-xl"></i>
          </div>
          <div>
            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Confirm Period Lock</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">This locks calculation values for audit freeze.</p>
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
            placeholder="e.g. Completed July 1st Half audits. All items reconciled."
            rows="3"
            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
          ></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-1">
          <button 
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-55 dark:hover:bg-slate-800 text-slate-660 dark:text-slate-350 rounded-xl text-xs font-bold transition-all cursor-pointer"
            @click="closingStore.isLockModalActive.value = false"
          >
            Cancel
          </button>
          <button 
            type="button"
            class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer disabled:opacity-50"
            :disabled="!closingStore.commentsText.value"
            @click="submitLock"
          >
            Confirm Lock
          </button>
        </div>
      </div>
    </Modal>

    <!-- 6. Unlock Confirmation Modal Dialog -->
    <Modal 
      :show="closingStore.isUnlockModalActive.value" 
      @update:show="closingStore.isUnlockModalActive.value = $event"
      dialog-class="max-w-md"
    >
      <div class="p-6 space-y-5">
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
            placeholder="e.g. Unlocking to re-process John Doe rate calculations adjustments."
            rows="3"
            class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-sm"
          ></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-1">
          <button 
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-55 dark:hover:bg-slate-800 text-slate-660 dark:text-slate-350 rounded-xl text-xs font-bold transition-all cursor-pointer"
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

<script setup>
import { computed, ref, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { usePayrollClosing } from "../composables/usePayrollClosing";
import Modal from "@/src/components/Modal.vue";
import LoadingState from "@/src/components/LoadingState.vue";

import PayrollClosingHeader from "../components/PayrollClosingHeader.vue";
import PeriodStatusCard from "../components/PeriodStatusCard.vue";
import ExceptionTracker from "../components/ExceptionTracker.vue";
import ClosingHistoryTable from "../components/ClosingHistoryTable.vue";

const closingStore = usePayrollClosing();
const toast = useToast();

// Period dropdown selection state
const selectedPeriodId = ref(null);
const periodsOptions = computed(() =>
  closingStore.periodsList.value
    .filter(p => p.pay_process_status == 0)
    .map(p => ({
      value: p.id,
      label: `${p.period_start} to ${p.period_end}`
    }))
);

const onPeriodSelect = async (val) => {
  const periodId = val && typeof val === 'object' ? val.value : val;
  const selected = closingStore.periodsList.value.find(p => String(p.id) === String(periodId));
  if (!selected) return;
  closingStore.period.value.id = selected.id;
  closingStore.period.value.period_start = selected.period_start;
  closingStore.period.value.period_end = selected.period_end;
  await closingStore.loadPeriodData();
};

const onPeriodChanged = async (params) => {
  await closingStore.loadPeriodData(params);
};

// Sync selector value if store period ID is changed dynamically (e.g. from history click)
watch(() => closingStore.period.value.id, (newVal) => {
  selectedPeriodId.value = newVal;
}, { immediate: true });

const onYearChanged = async (year) => {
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
    summary: 'Payroll Period Locked',
    detail: 'Calculations are successfully closed and archived.',
    life: 3000
  });
};

const submitUnlock = async () => {
  await closingStore.handleUnlockPeriod();
  toast.add({
    severity: 'success',
    summary: 'Payroll Period Unlocked',
    detail: 'Roster files are open for calculations updates.',
    life: 3000
  });
};
</script>

<style scoped>
</style>
