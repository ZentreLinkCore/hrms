<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState while fetching -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Daily Monitoring..." />

    <!-- Breadcrumb & Hero Banner Header -->
    <DailyMonitoringHeader />

    <!-- Premium Navigation Segmented Tab Deck Container -->
    <div
      class="bg-white dark:bg-slate-800 p-1.5 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-1.5 no-print select-none"
    >
      <!-- 1. Overview Dashboard Tab -->
      <button 
        type="button"
        @click="store.activeTab.value = 'dashboard'"
        :class="[
          'flex-1 py-2.5 px-4 text-xs font-bold rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-center gap-2',
          store.activeTab.value === 'dashboard'
            ? 'bg-blue-600 dark:bg-blue-600 text-white shadow-md shadow-blue-500/20 font-black'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-slate-700/60'
        ]"
      >
        <i class="mdi mdi-view-dashboard-outline text-base"></i>
        <span class="uppercase tracking-wider">Dashboard Overview</span>
        <span 
          v-if="store.exceptionsList.value.length > 0"
          class="ml-1 px-1.5 py-0.5 text-[9px] font-black rounded-full transition-colors"
          :class="store.activeTab.value === 'dashboard' 
            ? 'bg-rose-500 text-white' 
            : 'bg-rose-100 dark:bg-rose-950/80 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800'"
        >
          {{ store.exceptionsList.value.length }}
        </span>
      </button>

      <!-- 2. Real-Time Attendance Board Tab -->
      <button 
        type="button"
        @click="store.activeTab.value = 'board'"
        :class="[
          'flex-1 py-2.5 px-4 text-xs font-bold rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-center gap-2',
          store.activeTab.value === 'board'
            ? 'bg-blue-600 dark:bg-blue-600 text-white shadow-md shadow-blue-500/20 font-black'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-slate-700/60'
        ]"
      >
        <i class="mdi mdi-card-account-details-star-outline text-base"></i>
        <span class="uppercase tracking-wider">Attendance Board</span>
        <span 
          class="ml-1 px-1.5 py-0.5 text-[9px] font-black rounded-full transition-colors"
          :class="store.activeTab.value === 'board' 
            ? 'bg-white/20 text-white' 
            : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400'"
        >
          {{ store.boardList.value.length }}
        </span>
      </button>

      <!-- 3. DTR Explorer Tab -->
      <button 
        type="button"
        @click="store.activeTab.value = 'dtr'"
        :class="[
          'flex-1 py-2.5 px-4 text-xs font-bold rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-center gap-2',
          store.activeTab.value === 'dtr'
            ? 'bg-blue-600 dark:bg-blue-600 text-white shadow-md shadow-blue-500/20 font-black'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100/80 dark:hover:bg-slate-700/60'
        ]"
      >
        <i class="mdi mdi-calendar-text text-base"></i>
        <span class="uppercase tracking-wider">DTR Explorer</span>
      </button>
    </div>

    <!-- Main Tab Content Area with Smooth Transitions -->
    <div class="mt-0">
      <Transition mode="out-in" enter-active-class="transition duration-150 ease-out"
        enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-100 ease-in" leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 translate-y-1">
        <KeepAlive>
          <component :is="getCurrentComponent()" :store="store" />
        </KeepAlive>
      </Transition>
    </div>
  </div>
</template>

<script setup>
import { useDailyMonitoring } from "../composables/useDailyMonitoring";
import LoadingState from "@/src/components/LoadingState.vue";
import DailyMonitoringHeader from "../components/DailyMonitoringHeader.vue";
import DailyMonitoringDashboard from "../components/DailyMonitoringDashboard.vue";
import AttendanceBoard from "../components/AttendanceBoard.vue";
import DtrReport from "../components/DtrReport.vue";

const store = useDailyMonitoring();

const getCurrentComponent = () => {
  if (store.activeTab.value === "dashboard") return DailyMonitoringDashboard;
  if (store.activeTab.value === "board") return AttendanceBoard;
  if (store.activeTab.value === "dtr") return DtrReport;
  return DailyMonitoringDashboard;
};
</script>