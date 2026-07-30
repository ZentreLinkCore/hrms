<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState while fetching -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Leave Policies..." />

    <!-- Breadcrumb & Hero Banner Header -->
    <LeaveMasterHeader :store="store" />

    <!-- KPI Statistics Deck -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Policies -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-table-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.total }} <span class="text-[10px] text-slate-400 font-normal">rules</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Total Leave Policies
          </p>
        </div>
      </div>

      <!-- Paid Leave configurations count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-currency-usd-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.paid }} <span class="text-[10px] text-slate-400 font-normal">active</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Paid Leave Policies
          </p>
        </div>
      </div>

      <!-- Unpaid leave types count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-close-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.unpaid }} <span class="text-xs text-slate-400 font-normal">unpaid</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Unpaid Leave
            Policies</p>
        </div>
      </div>

      <!-- Average Credits Cap -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-chart-donut text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.averageCredits.toFixed(1) }} <span
              class="text-[10px] text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Average Credit Limit
          </p>
        </div>
      </div>
    </div>

    <!-- Active Leave Master list component -->
    <LeaveMasterList :store="store" />

    <!-- Policy Add/Edit Modal overlay -->
    <LeaveMasterModal :show="store.isPolicyModalOpen.value" :policy="store.selectedPolicy.value"
      :form="store.policyForm" :isLoading="store.isLoading.value"
      @update:show="(val) => store.isPolicyModalOpen.value = val" @submit-policy="store.submitPolicy" />
  </div>
</template>

<script setup>
import { useLeaveMaster } from "../composables/useLeaveMaster";
import LoadingState from "@/src/components/LoadingState.vue";
import LeaveMasterHeader from "../components/LeaveMasterHeader.vue";
import LeaveMasterList from "../components/LeaveMasterList.vue";
import LeaveMasterModal from "../components/LeaveMasterModal.vue";

const store = useLeaveMaster();
</script>