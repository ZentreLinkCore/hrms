<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Full-screen loader layout -->
    <LoadingState :isVisible="store.isInitialLoading.value" message="Syncing Resolution Records..." />

    <!-- Breadcrumb & Banner Header component -->
    <ResolutionCenterHeader :store="store" />

    <!-- Metrics KPI Stats Deck -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Unresolved Exceptions -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.unresolvedExceptions }} <span
              class="text-[10px] text-slate-400 font-normal">cases</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Unresolved
            Exceptions</p>
        </div>
      </div>

      <!-- Pending Claim Disputes -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-comment-question-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.pendingDisputes }} <span class="text-[10px] text-slate-400 font-normal">claims</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Pending Disputes</p>
        </div>
      </div>

      <!-- Resolved Cases YTD -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.resolvedCases }} <span class="text-[10px] text-slate-400 font-normal">fixed</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Total Resolved Cases
          </p>
        </div>
      </div>

      <!-- Resolution SLA rate -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-speedometer text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.slaRate }}%
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Resolution SLA
            Compliance</p>
        </div>
      </div>
    </div>

    <!-- Active Tab Component view - v-show keeps DOM alive, no unmount on switch -->
    <div class="mt-0">
      <ExceptionsTab v-show="store.activeTab.value === 'exceptions'" :store="store" />
      <DisputesTab   v-show="store.activeTab.value === 'disputes'"   :store="store" />
    </div>

    <!-- Modal Dialogs -->
    <ManualScanModal :show="store.isScanModalOpen.value" :form="store.scanForm" :isLoading="store.isScanning.value"
      @update:show="(val) => store.isScanModalOpen.value = val" @submit-scan="store.runAuditScan" />

    <ResolutionModal :show="store.isResolutionOpen.value" :exception="store.selectedException.value"
      :form="store.resolutionForm" :isLoading="store.isLoading.value"
      @update:show="(val) => store.isResolutionOpen.value = val" @submit-resolution="store.submitResolution" />

    <DisputeDetailsModal :show="store.isDisputeDetailsOpen.value" :dispute="store.selectedDispute.value"
      :isLoading="store.isDisputeSubmitting.value" @update:show="(val) => store.isDisputeDetailsOpen.value = val"
      @dispute-action="store.submitDisputeAction" @send-message="store.sendDisputeMessage" />
  </div>
</template>

<script setup>
import { useResolutionCenter } from "../composables/useResolutionCenter";
import LoadingState from "@/src/components/LoadingState.vue";
import ResolutionCenterHeader from "../components/ResolutionCenterHeader.vue";
import ExceptionsTab from "../components/ExceptionsTab.vue";
import DisputesTab from "../components/DisputesTab.vue";
import ManualScanModal from "../components/ManualScanModal.vue";
import ResolutionModal from "../components/ResolutionModal.vue";
import DisputeDetailsModal from "../components/DisputeDetailsModal.vue";

const store = useResolutionCenter();
</script>