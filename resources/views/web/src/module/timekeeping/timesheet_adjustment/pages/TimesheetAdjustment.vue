<style scoped>
/* Custom animations & smooth transitions */
.group:hover .group-hover\:translate-x-1 {
  transform: translateX(4px);
}
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.tab-transition {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>

<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none text-slate-800 dark:text-slate-200">
    <!-- Render LoadingState while loading -->
    <LoadingState :isVisible="isLoading" message="Loading Timesheet Adjustments..." />

    <!-- Breadcrumb and Hero Banner -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-xs md:text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Timesheet Adjustment</span>
          </li>
        </ol>
      </nav>

      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-800 to-indigo-850 p-6 md:p-8 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.06%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-55"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-white">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
              <i class="mdi mdi-clock-edit-outline text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Timesheet Adjustment Console</h1>
              <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
                Review, process, and input timesheet corrections and schedule overrides. Log manual punch records, update shifts, audit overtime claims, and manage leaves.
              </p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Navigation Tabs / View Mode Switcher -->
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-px">
      <div class="flex gap-6">
        <button
          @click="currentTab = 'console'"
          class="pb-4 text-xs font-black uppercase tracking-wider relative cursor-pointer tab-transition flex items-center gap-2"
          :class="currentTab === 'console' 
            ? 'text-blue-600 dark:text-blue-400 font-extrabold border-b-2 border-blue-500 dark:border-blue-400' 
            : 'text-slate-450 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
        >
          <span>Adjustment Console</span>
          <span 
            v-if="statistics.pending > 0" 
            class="px-1.5 py-0.5 rounded-full bg-amber-500 text-white font-extrabold text-[8px] tracking-normal"
          >
            {{ statistics.pending }}
          </span>
        </button>
        <button
          @click="currentTab = 'reports'"
          class="pb-4 text-xs font-black uppercase tracking-wider relative cursor-pointer tab-transition"
          :class="currentTab === 'reports' 
            ? 'text-blue-600 dark:text-blue-400 font-extrabold border-b-2 border-blue-500 dark:border-blue-400' 
            : 'text-slate-450 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
        >
          Reports & Quick Links
        </button>
      </div>

      <!-- Quick refresh button -->
      <button 
        v-if="currentTab === 'console'"
        @click="refreshAll"
        class="pb-3 text-slate-400 hover:text-blue-600 dark:hover:text-blue-450 transition-colors flex items-center gap-1.5 cursor-pointer text-xs font-bold"
      >
        <i class="mdi mdi-refresh text-base" :class="{ 'animate-spin': isLoading }"></i>
        <span>Sync Logs</span>
      </button>
    </div>

    <!-- Active Tab Content -->
    <Transition name="fade" mode="out-in">
      <div v-if="currentTab === 'console'" class="space-y-6">
        <!-- KPI Dashboard Widgets -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Total Requests -->
          <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-sm flex items-center justify-between">
            <div class="space-y-1.5">
              <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Filings</span>
              <h3 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">{{ statistics.total }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700 flex items-center justify-center">
              <i class="mdi mdi-clipboard-text-outline text-xl text-slate-500 dark:text-slate-400"></i>
            </div>
          </div>

          <!-- Pending Requests -->
          <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-sm flex items-center justify-between">
            <div class="space-y-1.5">
              <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Pending Review</span>
              <h3 class="text-2xl font-black text-amber-500 tracking-tight">{{ statistics.pending }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/20 border border-amber-100 dark:border-amber-700/30 flex items-center justify-center">
              <i class="mdi mdi-clock-outline text-xl text-amber-500"></i>
            </div>
          </div>

          <!-- Approved Requests -->
          <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-sm flex items-center justify-between">
            <div class="space-y-1.5">
              <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Approved Filings</span>
              <h3 class="text-2xl font-black text-emerald-500 tracking-tight">{{ statistics.approved }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-700/30 flex items-center justify-center">
              <i class="mdi mdi-check-circle-outline text-xl text-emerald-500"></i>
            </div>
          </div>

          <!-- Rejected Requests -->
          <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-5 shadow-sm flex items-center justify-between">
            <div class="space-y-1.5">
              <span class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">Rejected Filings</span>
              <h3 class="text-2xl font-black text-rose-500 tracking-tight">{{ statistics.rejected }}</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-700/30 flex items-center justify-center">
              <i class="mdi mdi-close-circle-outline text-xl text-rose-500"></i>
            </div>
          </div>
        </div>

        <!-- Table Component -->
        <TimesheetAdjustmentTable
          :adjustments="adjustmentsList"
          :filters="filters"
          :isLoading="isLoading"
          @select-row="viewDetails"
          @open-create="isNewRequestModalOpen = true"
          @approve="triggerApprove"
          @reject="triggerReject"
        />
      </div>

      <!-- Quick Links Report Grid -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
        <div 
          v-for="(tsa, index) in tsadjustment" 
          :key="index" 
          class="group relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between hover:border-blue-500/50 dark:hover:border-blue-500/30 hover:shadow-blue-500/5"
        >
          <div>
            <!-- Icon -->
            <div class="flex items-start justify-between mb-4">
              <div class="w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300 bg-blue-50 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/30">
                <i :class="[tsa.icon, 'text-blue-600 dark:text-blue-400']" style="font-size: 26px;"></i>
              </div>
              <span class="px-2.5 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest bg-blue-500/10 text-blue-600 dark:text-blue-400">
                Report
              </span>
            </div>

            <!-- Report Name -->
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200 mb-2">
              {{ tsa.name }}
            </h3>
            <p class="text-xs text-slate-450 dark:text-slate-550 leading-relaxed mb-6 font-medium">
              {{ tsa.description }}
            </p>
          </div>

          <!-- Action Button -->
          <div class="mt-auto">
            <router-link 
              :to="tsa.path"
              class="w-full py-2.5 px-4 bg-slate-50 hover:bg-blue-600 dark:bg-slate-950 dark:hover:bg-blue-600 text-slate-655 hover:text-white dark:text-slate-400 dark:hover:text-white rounded-xl text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 border border-slate-100 dark:border-slate-850 hover:border-blue-600 dark:hover:border-blue-600 shadow-xs cursor-pointer"
            >
              <span>Open Report</span>
              <i class="mdi mdi-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
            </router-link>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Modals Mount -->
    
    <!-- 1. Adjustment Details Modal -->
    <AdjustmentDetailsModal
      :show="isDetailsModalOpen"
      @update:show="isDetailsModalOpen = $event"
      :request="selectedRequest"
      :isActionLoading="isActionLoading"
      @approve="confirmApproveFromDetails"
      @reject="confirmRejectFromDetails"
    />

    <!-- 2. File Adjustment Modal -->
    <NewAdjustmentModal
      :show="isNewRequestModalOpen"
      @update:show="isNewRequestModalOpen = $event"
      :employees="employeesList"
      :isActionLoading="isActionLoading"
      @submit="submitAdjustmentRequest"
    />

    <!-- 3. Confirm Approve Dialog -->
    <ConfirmAlert
      :show="showConfirmApprove"
      @update:show="showConfirmApprove = $event"
      type="success"
      title="Approve Adjustment Request"
      :message="`Are you sure you want to approve adjustment ${selectedRequest?.id} for ${selectedRequest?.fullname}?`"
      confirmText="Approve"
      @confirm="confirmApproveRequest"
    >
      <template #message>
        <p class="text-[13px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
          Approving this request will immediately apply the timesheet correction to the employee's logs for target date <strong>{{ selectedRequest?.date }}</strong>.
        </p>
        <div v-if="actionRemarks" class="mt-4 px-3 py-2 bg-slate-50 dark:bg-slate-950/40 rounded-xl text-xs text-left text-slate-600 dark:text-slate-350 italic">
          Remarks: "{{ actionRemarks }}"
        </div>
      </template>
    </ConfirmAlert>

    <!-- 4. Confirm Reject Dialog -->
    <ConfirmAlert
      :show="showConfirmReject"
      @update:show="showConfirmReject = $event"
      type="danger"
      title="Reject Adjustment Request"
      :message="`Are you sure you want to reject adjustment ${selectedRequest?.id} for ${selectedRequest?.fullname}?`"
      confirmText="Reject"
      @confirm="confirmRejectRequest"
    >
      <template #message>
        <p class="text-[13px] text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
          Rejecting this request will mark the filing as invalid. Rejection comments will be visible to the employee.
        </p>
        <div v-if="actionRemarks" class="mt-4 px-3 py-2 bg-slate-50 dark:bg-slate-950/40 rounded-xl text-xs text-left text-slate-600 dark:text-slate-350 italic border border-slate-100 dark:border-slate-800">
          Rejection Remarks: "{{ actionRemarks }}"
        </div>
      </template>
    </ConfirmAlert>

    <!-- Floating Action Button for Mobile -->
    <button
      @click="isNewRequestModalOpen = true"
      class="sm:hidden fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center shadow-lg shadow-blue-500/30 cursor-pointer active:scale-95"
    >
      <i class="mdi mdi-plus text-2xl"></i>
    </button>
  </div>
</template>

<script setup>
import { ref } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";
import ConfirmAlert from "@/src/components/ConfirmAlert.vue";
import TimesheetAdjustmentTable from "../components/TimesheetAdjustmentTable.vue";
import AdjustmentDetailsModal from "../components/AdjustmentDetailsModal.vue";
import NewAdjustmentModal from "../components/NewAdjustmentModal.vue";
import { useTimesheetAdjustment } from "../script/useTimesheetAdjustment";

const {
  currentTab,
  isLoading,
  isActionLoading,
  adjustmentsList,
  employeesList,
  statistics,
  filters,
  selectedRequest,
  isDetailsModalOpen,
  isNewRequestModalOpen,
  showConfirmApprove,
  showConfirmReject,
  actionRemarks,
  submitAdjustmentRequest,
  triggerApprove,
  confirmApproveRequest,
  triggerReject,
  confirmRejectRequest,
  viewDetails,
  refreshAll
} = useTimesheetAdjustment();

const tsadjustment = [
  { 
    name: "Change Shift", 
    icon: "mdi mdi-account-multiple-outline", 
    path: "reports/adj-change-shift",
    description: "Audit employee schedule modifications, swap request history, and roster overrides."
  },
  { 
    name: "Logsheet", 
    icon: "mdi mdi-file-document-edit-outline", 
    path: "reports/adj-logsheet",
    description: "Verify biometric punch corrections, manual check-in/out logs, and missed log histories."
  },
  { 
    name: "Overtime", 
    icon: "mdi mdi-file-clock-outline", 
    path: "reports/adj_overtime",
    description: "Audit overtime claims, night differential calculations, and special rest day logs."
  },
  { 
    name: "Official Business Trip", 
    icon: "mdi mdi-car", 
    path: "reports/adj_obtrip",
    description: "Review official travel approvals, offsite assignments, and client site service logs."
  },
  { 
    name: "Leaves", 
    icon: "mdi mdi-account-arrow-down-outline", 
    path: "reports/adj-leaves",
    description: "Examine leave balance overrides, vacation/sick leave encashment, and credit corrections."
  },
];

function confirmApproveFromDetails({ request, remarks }) {
  selectedRequest.value = request;
  actionRemarks.value = remarks;
  showConfirmApprove.value = true;
}

function confirmRejectFromDetails({ request, remarks }) {
  selectedRequest.value = request;
  actionRemarks.value = remarks;
  showConfirmReject.value = true;
}
</script>