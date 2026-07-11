<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <LoadingState :isVisible="store.isLoading.value && !store.logs.value.length" message="Loading Night Differential…" />

    <NightDifferentialHeader :store="store" />

    <!-- KPI cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.totalNsdHours }} <span class="text-[10px] text-slate-400 font-normal">hrs</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Total NSD Hours</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-group-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.monitoredEmployees }}
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Monitored Employees</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-pencil-box-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.overriddenCases }}
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Overridden Cases</p>
        </div>
      </div>

      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-chart-timeline-variant text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.avgNightHours }} <span class="text-[10px] text-slate-400 font-normal">avg</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Avg Night Hrs / Shift</p>
        </div>
      </div>
    </div>

    <!-- Tabs -->
    <div class="border-b border-slate-200 dark:border-slate-700">
      <nav class="flex gap-6 -mb-px">
        <button
          type="button"
          :class="[
            'pb-3 text-sm font-bold uppercase tracking-wider transition-colors relative',
            store.activeTab.value === 'logs'
              ? 'text-blue-600 dark:text-blue-400'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
          ]"
          @click="store.activeTab.value = 'logs'"
        >
          NSD Logs
          <span v-if="store.activeTab.value === 'logs'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 rounded-full"></span>
        </button>
        <button
          type="button"
          :class="[
            'pb-3 text-sm font-bold uppercase tracking-wider transition-colors relative',
            store.activeTab.value === 'settings'
              ? 'text-blue-600 dark:text-blue-400'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
          ]"
          @click="store.activeTab.value = 'settings'"
        >
          Policy Settings
          <span v-if="store.activeTab.value === 'settings'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 rounded-full"></span>
        </button>
      </nav>
    </div>

    <NightDifferentialLogs v-if="store.activeTab.value === 'logs'" :store="store" />
    <NightDifferentialSettings v-else :store="store" />

    <NsdOverrideModal
      :show="store.isOverrideModalOpen.value"
      :log="store.selectedLog.value"
      :form="store.overrideForm"
      :is-loading="store.isLoading.value"
      @update:show="(v) => { if (!v) store.closeOverrideModal(); }"
      @update:override-hours="store.overrideForm.overrideHours = $event"
      @update:remarks="store.overrideForm.remarks = $event"
      @submit="store.submitOverride"
    />
  </div>
</template>

<script setup>
import LoadingState from '@/src/components/LoadingState.vue';
import NightDifferentialHeader from '../components/NightDifferentialHeader.vue';
import NightDifferentialLogs from '../components/NightDifferentialLogs.vue';
import NightDifferentialSettings from '../components/NightDifferentialSettings.vue';
import NsdOverrideModal from '../components/NsdOverrideModal.vue';
import { useNightDifferential } from '../composables/useNightDifferential';

const store = useNightDifferential();
</script>
