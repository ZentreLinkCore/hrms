<template>
  <main class="flex-1 p-4 md:p-6 lg:p-8 w-full">
    <div class="max-w-[1600px] mx-auto space-y-6">
      
      <!-- Top Header & Breadcrumb -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-5">
        <div>
          <!-- Flat Breadcrumb Navigation -->
          <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
            <span class="hover:text-slate-800 dark:hover:text-slate-300 cursor-pointer transition-colors">Portal</span>
            <i class="mdi mdi-chevron-right text-xs"></i>
            <span class="hover:text-slate-800 dark:hover:text-slate-300 cursor-pointer transition-colors">Timekeeping</span>
            <i class="mdi mdi-chevron-right text-xs"></i>
            <span class="text-emerald-600 dark:text-emerald-400 font-extrabold">Dashboard</span>
          </div>
          
          <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
            <span>Roster & Attendance Control</span>
            <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/25">
              Live Operation
            </span>
          </h1>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Real-time shift matching, roster logs, and pending adjustments.</p>
        </div>

        <!-- Right action utilities -->
        <div class="flex items-center gap-2.5">
          <button 
            type="button" 
            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-slate-400 dark:hover:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-all flex items-center gap-1.5 shadow-sm"
            @click="fetchDashboardData"
          >
            <i class="mdi mdi-refresh text-sm" :class="{ 'animate-spin': isLoading }"></i>
            Sync Data
          </button>
          
          <button 
            type="button" 
            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 border border-emerald-500/30 transition-all flex items-center gap-1.5 shadow-sm"
            @click="triggerToast('Mock shift scheduler modal opened.', 'info')"
          >
            <i class="mdi mdi-plus text-sm"></i>
            Assign Shift
          </button>
        </div>
      </div>

      <!-- Loading State Overlay -->
      <div v-if="isLoading && !metrics.pendingShifts" class="py-20 flex flex-col items-center justify-center text-slate-500 dark:text-slate-400">
        <div class="w-10 h-10 border-2 border-slate-200 dark:border-slate-800 border-t-emerald-500 rounded-full animate-spin"></div>
        <p class="text-xs mt-4">Retrieving real-time roster matrices...</p>
      </div>

      <!-- Main Content Layout Grid -->
      <div v-else class="grid grid-cols-1 xl:grid-cols-4 gap-6 items-start">
        
        <!-- Main Left/Center Column (3/4 Width) -->
        <div class="xl:col-span-3 space-y-6">
          
          <!-- Top Metrics Cards -->
          <MetricsBar :metrics="metrics" />

          <!-- Interactive Roster Calendar Grid -->
          <ShiftSchedule 
            v-model:selectedDate="selectedDate"
            :shifts="shifts"
            @toast="triggerToast"
          />

          <!-- Approvals Queuing Table List -->
          <ApprovalQueue 
            :queue="filteredQueue"
            v-model:search="searchQuery"
            v-model:filterType="selectedFilterType"
            @approve="approveRequest"
            @reject="rejectRequest"
          />

        </div>

        <!-- Right Side Panel Column (1/4 Width) -->
        <div class="xl:col-span-1">
          <DashboardSidebar 
            :clocked-in-list="clockedIn"
            :alert-list="alerts"
            @resolveAlert="handleResolveAlert"
            @toast="triggerToast"
          />
        </div>
      </div>
    </div>

    <!-- Premium Toast Notifications Container (Top Right) -->
    <div class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none w-full max-w-sm">
      <TransitionGroup 
        enter-active-class="transform ease-out duration-300 transition"
        enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
        leave-active-class="transition ease-in duration-100"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div 
          v-for="note in notifications" 
          :key="note.id"
          class="pointer-events-auto p-4 rounded-lg border flex items-center justify-between gap-3 shadow-lg"
          :class="[
            note.type === 'success' ? 'bg-[#0b1716] border-emerald-500/20 text-emerald-400' :
            note.type === 'warning' ? 'bg-[#1a1205] border-amber-500/20 text-amber-400' :
            note.type === 'error' ? 'bg-[#1a050b] border-rose-500/20 text-rose-400' :
            'bg-slate-900 border-slate-800 text-slate-300'
          ]"
        >
          <div class="flex items-center gap-2">
            <i 
              class="mdi text-base shrink-0" 
              :class="[
                note.type === 'success' ? 'mdi-check-circle' :
                note.type === 'warning' ? 'mdi-alert' :
                note.type === 'error' ? 'mdi-alert-circle' :
                'mdi-information'
              ]"
            ></i>
            <span class="text-xs font-semibold tracking-tight">{{ note.message }}</span>
          </div>
          
          <button 
            type="button" 
            class="text-slate-400 hover:text-white transition-colors"
            @click="notifications = notifications.filter(n => n.id !== note.id)"
          >
            <i class="mdi mdi-close text-xs"></i>
          </button>
        </div>
      </TransitionGroup>
    </div>
  </main>
</template>

<script setup>
import { useDashboard } from "../script/useDashboard";
import MetricsBar from "../components/MetricsBar.vue";
import ShiftSchedule from "../components/ShiftSchedule.vue";
import ApprovalQueue from "../components/ApprovalQueue.vue";
import DashboardSidebar from "../components/DashboardSidebar.vue";

const {
  isLoading,
  metrics,
  filteredQueue,
  clockedIn,
  alerts,
  shifts,
  selectedDate,
  searchQuery,
  selectedFilterType,
  notifications,
  fetchDashboardData,
  approveRequest,
  rejectRequest,
  triggerToast
} = useDashboard();

// Resolve sidebar notifications
function handleResolveAlert(id) {
  // Update internal states
  alerts.value = alerts.value.filter(a => a.id !== id);
  // Decrease metrics discrepancy count
  metrics.value.unresolvedDiscrepancies = Math.max(0, metrics.value.unresolvedDiscrepancies - 1);
}
</script>

<style>

/* CSS Scrollbar adaptations according to guidance and custom styling specs */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}
.dark ::-webkit-scrollbar-thumb {
  background: #1e293b;
}
::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
.dark ::-webkit-scrollbar-thumb:hover {
  background: #334155;
}
</style>