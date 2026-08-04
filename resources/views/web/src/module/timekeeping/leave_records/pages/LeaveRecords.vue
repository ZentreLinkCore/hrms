<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState while loading -->
    <LoadingState :isVisible="store.isLoading.value" message="Loading Leave Records..." />

    <!-- Header & Breadcrumbs Banner -->
    <LeaveRecordsHeader />

    <!-- Summary Stats Card Deck -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Allocated Credits -->
      <div
        class="flex items-center gap-4 p-4.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs transition-all duration-200 hover:shadow-md">
        <div
          class="w-11 h-11 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clipboard-text-clock-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ store.stats.value.allocated.toFixed(1) }} <span class="text-xs text-slate-400 font-sans font-normal">days</span>
          </p>
          <p class="text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Total Allocated Credits
          </p>
        </div>
      </div>

      <!-- Leaves Availed YTD -->
      <div
        class="flex items-center gap-4 p-4.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs transition-all duration-200 hover:shadow-md">
        <div
          class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ store.stats.value.availed.toFixed(1) }} <span class="text-xs text-slate-400 font-sans font-normal">days</span>
          </p>
          <p class="text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Leaves Availed (Approved)
          </p>
        </div>
      </div>

      <!-- Pending Applications -->
      <div
        class="flex items-center gap-4 p-4.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs transition-all duration-200 hover:shadow-md">
        <div
          class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-decagram-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ store.stats.value.pending }} <span class="text-xs text-slate-400 font-sans font-normal">files</span>
          </p>
          <p class="text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Pending Applications
          </p>
        </div>
      </div>

      <!-- Headcount Monitored -->
      <div
        class="flex items-center gap-4 p-4.5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs transition-all duration-200 hover:shadow-md">
        <div
          class="w-11 h-11 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-cog text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ store.stats.value.headcount }} <span class="text-xs text-slate-400 font-sans font-normal">employees</span>
          </p>
          <p class="text-[10px] font-black text-slate-450 dark:text-slate-400 uppercase tracking-wider truncate mt-0.5">
            Monitored Headcount
          </p>
        </div>
      </div>
    </div>

    <!-- Navigation Tab Toggles -->
    <div
      class="border-b border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 rounded-t-2xl px-3 flex gap-2">
      <button type="button"
        class="relative py-3.5 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'balance'
          ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400 font-extrabold'
          : 'border-transparent text-slate-450 hover:text-slate-700 dark:hover:text-slate-200'"
        @click="store.activeTab.value = 'balance'">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-account-file-text text-base"></i>
          <span>Leave Balance Report</span>
        </div>
      </button>

      <button type="button"
        class="relative py-3.5 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'usage'
          ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400 font-extrabold'
          : 'border-transparent text-slate-450 hover:text-slate-700 dark:hover:text-slate-200'"
        @click="store.activeTab.value = 'usage'">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-account-box-minus-outline text-base"></i>
          <span>Leave Usage Logs</span>
        </div>
      </button>
    </div>

    <!-- Main Reports Content View -->
    <div class="mt-0">
      <Transition mode="out-in" enter-active-class="transition duration-150 ease-out"
        enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-100 ease-in" leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-1">
        <KeepAlive>
          <component :is="store.activeTab.value === 'balance' ? LeaveBalanceReport : LeaveUsageReport" :store="store" />
        </KeepAlive>
      </Transition>
    </div>

    <!-- Dialog Modal components -->
    <LeaveAdjustModal :show="store.isAdjustModalOpen.value" :employee="store.selectedEmployee.value"
      :form="store.adjustmentForm" :isLoading="store.isLoading.value"
      @update:show="(val) => store.isAdjustModalOpen.value = val" @submit-adjustment="store.submitAdjustment" />

    <LeaveHistoryLedger :show="store.isHistoryLedgerOpen.value" :employee="store.selectedEmployee.value"
      :history="store.ledgerHistory.value" @update:show="(val) => store.isHistoryLedgerOpen.value = val" />
  </div>
</template>

<script setup lang="ts">
import { useLeaveRecords } from "../composables/useLeaveRecords";
import LoadingState from "@/src/components/LoadingState.vue";
import LeaveRecordsHeader from "../components/LeaveRecordsHeader.vue";
import LeaveBalanceReport from "../components/LeaveBalanceReport.vue";
import LeaveUsageReport from "../components/LeaveUsageReport.vue";
import LeaveAdjustModal from "../components/LeaveAdjustModal.vue";
import LeaveHistoryLedger from "../components/LeaveHistoryLedger.vue";

const store = useLeaveRecords();
</script>