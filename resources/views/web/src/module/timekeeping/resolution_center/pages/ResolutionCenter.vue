<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Full-screen loader layout -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Resolution Records..." />

    <!-- Breadcrumb & Banner Header component -->
    <ResolutionCenterHeader :store="store" />

    <!-- Metrics KPI Stats Deck -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Unresolved Exceptions -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-alert-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.unresolvedExceptions }} <span class="text-[10px] text-slate-400 font-normal">cases</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Unresolved Exceptions</p>
        </div>
      </div>

      <!-- Pending Claim Disputes -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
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
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.resolvedCases }} <span class="text-[10px] text-slate-400 font-normal">fixed</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Total Resolved Cases</p>
        </div>
      </div>

      <!-- Resolution SLA rate -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-speedometer text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.slaRate }}%
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Resolution SLA Compliance</p>
        </div>
      </div>
    </div>

    <!-- Navigation Tab Toggles (Standardized for Timekeeping - Blue Accent) -->
    <div class="border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-t-2xl px-2 flex gap-2 no-print">
      <!-- 1. System-identified Exceptions Tab -->
      <button 
        type="button" 
        class="relative py-3 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'exceptions' 
          ? 'text-blue-600 dark:text-blue-450 border-blue-600 dark:border-blue-450 font-black' 
          : 'border-transparent text-slate-450 hover:text-slate-700 dark:hover:text-slate-200'"
        @click="store.activeTab.value = 'exceptions'"
      >
        <div class="flex items-center gap-2">
          <i class="mdi mdi-alert-octagram-outline text-sm"></i>
          <span>System Exceptions</span>
          <span 
            v-if="store.stats.value.unresolvedExceptions > 0"
            class="text-[9px] font-bold bg-rose-500 text-white px-1.5 py-0.5 rounded-full"
          >
            {{ store.stats.value.unresolvedExceptions }}
          </span>
        </div>
      </button>

      <!-- 2. Employee disputes Tab -->
      <button 
        type="button" 
        class="relative py-3 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'disputes' 
          ? 'text-blue-600 dark:text-blue-450 border-blue-600 dark:border-blue-450 font-black' 
          : 'border-transparent text-slate-450 hover:text-slate-750 dark:hover:text-slate-200'"
        @click="store.activeTab.value = 'disputes'"
      >
        <div class="flex items-center gap-2">
          <i class="mdi mdi-message-bulleted text-sm"></i>
          <span>Employee Disputes</span>
          <span 
            v-if="store.stats.value.pendingDisputes > 0"
            class="text-[9px] font-bold bg-amber-500 text-white px-1.5 py-0.5 rounded-full"
          >
            {{ store.stats.value.pendingDisputes }}
          </span>
        </div>
      </button>
    </div>

    <!-- Active Tab Component view -->
    <div class="mt-0">
      <Transition 
        mode="out-in" 
        enter-active-class="transition duration-150 ease-out" 
        enter-from-class="opacity-0 translate-y-1" 
        enter-to-class="opacity-100 translate-y-0" 
        leave-active-class="transition duration-100 ease-in" 
        leave-from-class="opacity-100 translate-y-0" 
        leave-to-class="opacity-0 translate-y-1"
      >
        <KeepAlive>
          <component 
            :is="store.activeTab.value === 'exceptions' ? ExceptionsTab : DisputesTab" 
            :store="store"
          />
        </KeepAlive>
      </Transition>
    </div>

    <!-- Modal Dialogs -->
    <ResolutionModal 
      :show="store.isResolutionOpen.value"
      :exception="store.selectedException.value"
      :form="store.resolutionForm"
      :isLoading="store.isLoading.value"
      @update:show="(val) => store.isResolutionOpen.value = val"
      @submit-resolution="store.submitResolution"
    />

    <DisputeDetailsModal 
      :show="store.isDisputeDetailsOpen.value"
      :dispute="store.selectedDispute.value"
      :isLoading="store.isDisputeSubmitting.value"
      @update:show="(val) => store.isDisputeDetailsOpen.value = val"
      @dispute-action="store.submitDisputeAction"
      @send-message="store.sendDisputeMessage"
    />
  </div>
</template>

<script setup>
import { useResolutionCenter } from "../composables/useResolutionCenter";
import LoadingState from "@/src/components/LoadingState.vue";
import ResolutionCenterHeader from "../components/ResolutionCenterHeader.vue";
import ExceptionsTab from "../components/ExceptionsTab.vue";
import DisputesTab from "../components/DisputesTab.vue";
import ResolutionModal from "../components/ResolutionModal.vue";
import DisputeDetailsModal from "../components/DisputeDetailsModal.vue";

const store = useResolutionCenter();
</script>