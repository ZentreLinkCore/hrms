<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while fetching -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Daily Monitoring..." />

    <!-- Breadcrumb & Hero Banner Header -->
    <DailyMonitoringHeader />

    <!-- Navigation Tab Toggles (Standardized for Timekeeping Portal - Blue Accent) -->
    <div class="border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-t-2xl px-2 flex gap-2 no-print">
      <!-- 1. Overview Dashboard Tab -->
      <button 
        type="button" 
        class="relative py-3 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'dashboard' 
          ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400' 
          : 'border-transparent text-slate-400 hover:text-slate-700 dark:hover:text-slate-250'"
        @click="store.activeTab.value = 'dashboard'"
      >
        <div class="flex items-center gap-1.5">
          <i class="mdi mdi-view-dashboard-outline text-sm"></i>
          <span>Dashboard Overview</span>
        </div>
      </button>

      <!-- 2. Real-Time Attendance Board Tab -->
      <button 
        type="button" 
        class="relative py-3 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'board' 
          ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400' 
          : 'border-transparent text-slate-400 hover:text-slate-700 dark:hover:text-slate-250'"
        @click="store.activeTab.value = 'board'"
      >
        <div class="flex items-center gap-1.5">
          <i class="mdi mdi-card-account-details-star-outline text-sm"></i>
          <span>Attendance Board</span>
        </div>
      </button>

      <!-- 3. DTR Explorer Tab -->
      <button 
        type="button" 
        class="relative py-3 px-4 text-xs font-black uppercase tracking-wider transition-all duration-200 border-b-2 cursor-pointer"
        :class="store.activeTab.value === 'dtr' 
          ? 'text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400' 
          : 'border-transparent text-slate-400 hover:text-slate-700 dark:hover:text-slate-250'"
        @click="store.activeTab.value = 'dtr'"
      >
        <div class="flex items-center gap-1.5">
          <i class="mdi mdi-calendar-text text-sm"></i>
          <span>DTR Explorer</span>
        </div>
      </button>
    </div>

    <!-- Main Tab Content Area with Smooth Transitions -->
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
            :is="getCurrentComponent()" 
            :store="store"
          />
        </KeepAlive>
      </Transition>
    </div>

    <!-- Log Adjustment Modal -->
    <DtrAdjustmentModal 
      :show="store.isAdjustmentModalOpen.value"
      :form="store.adjustmentForm"
      :isLoading="store.isAdjustmentSubmitting.value"
      @update:show="(val) => store.isAdjustmentModalOpen.value = val"
      @submit-adjustment="store.submitAdjustment"
    />
  </div>
</template>

<script setup>
import { useDailyMonitoring } from "../composables/useDailyMonitoring";
import LoadingState from "@/src/components/LoadingState.vue";
import DailyMonitoringHeader from "../components/DailyMonitoringHeader.vue";
import DailyMonitoringDashboard from "../components/DailyMonitoringDashboard.vue";
import AttendanceBoard from "../components/AttendanceBoard.vue";
import DtrReport from "../components/DtrReport.vue";
import DtrAdjustmentModal from "../components/DtrAdjustmentModal.vue";

const store = useDailyMonitoring();

const getCurrentComponent = () => {
  if (store.activeTab.value === "dashboard") return DailyMonitoringDashboard;
  if (store.activeTab.value === "board") return AttendanceBoard;
  if (store.activeTab.value === "dtr") return DtrReport;
  return DailyMonitoringDashboard;
};
</script>