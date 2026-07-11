<style scoped>
/* Custom animations & transitions */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.25s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.tab-transition {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>

<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Render Spinner while loading -->
    <Spinner v-if="isLoading" :isVisible="isLoading" />

    <!-- Breadcrumb and Hero Banner -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-xs md:text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Leave Conversion</span>
          </li>
        </ol>
      </nav>

      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-teal-700 via-teal-800 to-slate-800 p-6 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
              <i class="mdi mdi-swap-horizontal-bold text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Leave Credit Cash Conversion</h1>
              <p class="mt-1 text-xs md:text-sm text-teal-50/90 max-w-2xl leading-normal">
                Encash unused vacation or sick leave credits accumulated over the fiscal year. Review conversion rates, calculate potential payouts, and track disbursements.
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
          @click="currentTab = 'employee'"
          class="pb-4 text-xs font-black uppercase tracking-wider relative cursor-pointer tab-transition"
          :class="currentTab === 'employee' 
            ? 'text-teal-600 dark:text-teal-400 font-extrabold border-b-2 border-teal-500 dark:border-teal-400' 
            : 'text-slate-450 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
        >
          My Leave Conversion
        </button>
        <button
          @click="currentTab = 'admin'"
          class="pb-4 text-xs font-black uppercase tracking-wider relative cursor-pointer tab-transition flex items-center gap-2"
          :class="currentTab === 'admin' 
            ? 'text-teal-600 dark:text-teal-400 font-extrabold border-b-2 border-teal-500 dark:border-teal-400' 
            : 'text-slate-450 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
        >
          <span>Admin Console</span>
          <span 
            v-if="adminPendingCount > 0" 
            class="px-1.5 py-0.5 rounded-full bg-amber-500 text-white font-extrabold text-[8px] tracking-normal"
          >
            {{ adminPendingCount }}
          </span>
        </button>
        <button
          @click="currentTab = 'settings'"
          class="pb-4 text-xs font-black uppercase tracking-wider relative cursor-pointer tab-transition flex items-center gap-2"
          :class="currentTab === 'settings' 
            ? 'text-teal-600 dark:text-teal-400 font-extrabold border-b-2 border-teal-500 dark:border-teal-400' 
            : 'text-slate-450 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
        >
          Leave Settings
        </button>
      </div>

      <!-- Quick Status Display -->
      <div class="hidden sm:flex items-center gap-3 text-[10px] uppercase font-bold text-slate-450 tracking-wider">
        <span>Period:</span>
        <span 
          class="px-2 py-0.5 rounded-md border text-[9px] font-black"
          :class="activePeriod.status === 'Open' 
            ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20' 
            : 'bg-rose-500/10 text-rose-600 dark:text-rose-455 border-rose-500/20'"
        >
          {{ activePeriod.status }}
        </span>
      </div>
    </div>

    <!-- Active Tab Component Rendering -->
    <Transition name="fade" mode="out-in">
      <div v-if="currentTab === 'employee'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Leave Conversion Request Form (Left Column) -->
        <div class="lg:col-span-5">
          <RequestForm
            :form="form"
            :employeeProfile="employeeProfile"
            :allEmployees="allEmployees"
            :activePeriod="activePeriod"
            :isAdminMode="false"
            :isActionLoading="isActionLoading"
            :convertibleLimit="convertibleLimit"
            :grossAmount="grossAmount"
            :taxDeduction="taxDeduction"
            :netAmount="netAmount"
            :remainingBalance="remainingBalance"
            :availableBalance="availableBalance"
            :convertibleLeaveTypes="convertibleLeaveTypes"
            @submit="submitConversionRequest"
          />
        </div>

        <!-- Employee Info & History (Right Column) -->
        <div class="lg:col-span-7 space-y-6">
          <!-- Active Conversion Policy Period Banner -->
          <div class="bg-linear-to-br from-teal-500/3 to-slate-500/2 dark:from-teal-500/5 dark:to-slate-900/10 border border-slate-200/50 dark:border-slate-800/80 rounded-2xl p-5 shadow-xs">
            <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider mb-2">Current Conversion Period</h4>
            <div class="flex items-center justify-between flex-wrap gap-2 text-xs">
              <div>
                <p class="font-bold text-slate-700 dark:text-slate-300">{{ activePeriod.title }}</p>
                <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Duration: {{ activePeriod.range }}</p>
              </div>
              <span 
                class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border"
                :class="activePeriod.status === 'Open' 
                  ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20' 
                  : 'bg-rose-500/10 text-rose-600 dark:text-rose-455 border-rose-500/20'"
              >
                {{ activePeriod.status === 'Open' ? 'Active' : 'Closed' }}
              </span>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-200/40 dark:border-slate-800/50 grid grid-cols-2 gap-4 text-[10px] uppercase font-bold text-slate-500">
              <div>
                <span>Max conversion limit:</span>
                <p class="text-xs font-black text-slate-800 dark:text-white mt-1">{{ activePeriod.maxConvertibleCredits }} Credits</p>
              </div>
              <div>
                <span>Retained credits minimum:</span>
                <p class="text-xs font-black text-slate-800 dark:text-white mt-1">{{ activePeriod.minLeaveRetain }} Credits</p>
              </div>
            </div>
          </div>

          <!-- Employee Personal Leave Cash-Out History -->
          <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">My Conversion Requests</h3>
              <span class="text-[10px] text-slate-450 font-bold uppercase tracking-wider">{{ myRequests.length }} requests</span>
            </div>

            <!-- List of My Requests -->
            <div class="space-y-3.5">
              <div 
                v-for="req in myRequests" 
                :key="req.id"
                class="p-4 bg-slate-50/50 dark:bg-slate-900/10 rounded-xl border border-slate-200/40 dark:border-slate-850 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
              >
                <div class="space-y-1">
                  <div class="flex items-center gap-2">
                    <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded bg-slate-200 dark:bg-slate-750 text-slate-650 dark:text-slate-350">
                      {{ req.leaveType }}
                    </span>
                    <span class="text-xs font-black text-slate-800 dark:text-slate-200">
                      {{ req.creditsToConvert.toFixed(1) }} Credits
                    </span>
                  </div>
                  <p class="text-[10px] text-slate-450 dark:text-slate-500">Filed on {{ formatDate(req.dateSubmitted) }}</p>
                  <p v-if="req.remarks" class="text-[11px] text-slate-550 dark:text-slate-400 italic">"{{ req.remarks }}"</p>
                </div>

                <div class="flex sm:flex-col items-start sm:items-end justify-between sm:justify-center gap-2 border-t sm:border-t-0 border-slate-200/45 dark:border-slate-800/45 pt-2 sm:pt-0">
                  <div class="text-right">
                    <span class="text-[10px] text-slate-450 dark:text-slate-500 block sm:inline">Net Payout: </span>
                    <span class="text-xs font-black text-slate-800 dark:text-white">₱{{ formatCurrency(req.netAmount) }}</span>
                  </div>

                  <div class="flex items-center gap-2">
                    <span 
                      class="px-2 py-0.5 rounded-full text-[8px] font-black uppercase tracking-wider inline-flex items-center gap-1 border"
                      :class="getStatusClass(req.status)"
                    >
                      {{ req.status }}
                    </span>
                    <button 
                      @click="viewDetails(req)" 
                      class="p-1 border border-slate-200 dark:border-slate-700 text-slate-450 hover:text-slate-700 dark:hover:text-slate-300 rounded-md cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800/40"
                    >
                      <i class="mdi mdi-eye text-xs"></i>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Empty personal history state -->
              <div v-if="myRequests.length === 0" class="text-center py-8 text-slate-450 dark:text-slate-500">
                <i class="mdi mdi-history text-3xl opacity-30"></i>
                <p class="text-[11px] font-bold mt-1">No Conversion History</p>
                <p class="text-[10px] opacity-80 mt-0.5">Submit your first cash-out request using the calculator form.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Admin View Console -->
      <div v-else-if="currentTab === 'admin'">
        <AdminConsole
          :requests="filteredRequests"
          :activePeriod="activePeriod"
          :filters="filters"
          @review="openApprovalModal"
          @payout="markRequestAsPaid"
          @viewDetails="viewDetails"
          @togglePeriod="togglePeriodStatus"
        />
      </div>

      <!-- Leave Type Configurations tab -->
      <div v-else-if="currentTab === 'settings'">
        <LeaveTypeConfig
          :leaveTypes="leaveTypesList"
          :auditLogs="leaveTypeAuditLogs"
          @configChanged="handleConfigChange"
        />
      </div>
    </Transition>

    <!-- Standard Details Popover Modal -->
    <Modal :show="isDetailsModalOpen" @update:show="isDetailsModalOpen = $event" dialogClass="max-w-md">
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-text-box-search-outline text-teal-600"></i>
          Request Details
        </h3>
        <button @click="isDetailsModalOpen = false" class="text-slate-400 hover:text-slate-655 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="px-6 py-5 space-y-4 text-xs" v-if="activeDetailsRequest">
        <!-- Profile Banner -->
        <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/30 rounded-xl border border-slate-200/50 dark:border-slate-800/60">
          <div class="w-8 h-8 rounded-full bg-teal-500/10 text-teal-650 dark:text-teal-400 font-extrabold flex items-center justify-center text-xs">
            {{ getInitials(activeDetailsRequest.fullname) }}
          </div>
          <div>
            <h4 class="font-bold text-slate-850 dark:text-white">{{ activeDetailsRequest.fullname }}</h4>
            <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">{{ activeDetailsRequest.empid }} • {{ activeDetailsRequest.unit }}</p>
          </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-2 gap-4 border-b border-slate-100 dark:border-slate-800/60 pb-4">
          <div>
            <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Date Filed</span>
            <p class="text-slate-800 dark:text-slate-200 font-semibold mt-1">{{ formatDate(activeDetailsRequest.dateSubmitted) }}</p>
          </div>
          <div>
            <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Request ID</span>
            <p class="text-slate-800 dark:text-slate-200 font-semibold mt-1">{{ activeDetailsRequest.id }}</p>
          </div>
          <div>
            <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Leave Credit Type</span>
            <p class="text-slate-800 dark:text-slate-200 font-semibold mt-1 uppercase">{{ activeDetailsRequest.leaveType }}</p>
          </div>
          <div>
            <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Credits Converted</span>
            <p class="text-slate-850 dark:text-slate-150 font-bold mt-1">{{ activeDetailsRequest.creditsToConvert.toFixed(1) }} Days</p>
          </div>
        </div>

        <!-- Financial Computations -->
        <div class="space-y-2 border-b border-slate-100 dark:border-slate-800/60 pb-4">
          <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider block">Financial Audit</span>
          <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
            <span>Employee Daily Rate</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(activeDetailsRequest.dailyRate) }}</span>
          </div>
          <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
            <span>Gross Amount</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(activeDetailsRequest.grossAmount) }}</span>
          </div>
          <div class="flex items-center justify-between text-slate-550 dark:text-slate-450">
            <span>Withholding Tax Deduction</span>
            <span class="font-bold text-red-500">- ₱{{ formatCurrency(activeDetailsRequest.deductions) }}</span>
          </div>
          <div class="flex items-center justify-between bg-teal-500/4 dark:bg-teal-500/8 border border-teal-500/10 rounded-lg p-2 mt-1">
            <span class="text-[9px] uppercase font-bold text-teal-700 dark:text-teal-400 tracking-wider">Net Amount</span>
            <span class="font-black text-teal-600 dark:text-teal-400 text-sm">₱{{ formatCurrency(activeDetailsRequest.netAmount) }}</span>
          </div>
        </div>

        <!-- Remarks -->
        <div class="space-y-1">
          <span class="text-[9px] uppercase font-bold text-slate-400 tracking-wider">Employee Remarks</span>
          <p class="text-slate-700 dark:text-slate-300 italic">"{{ activeDetailsRequest.remarks || 'No remarks provided.' }}"</p>
        </div>

        <!-- HR Actions & Status -->
        <div class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 space-y-2 border border-slate-100 dark:border-slate-800">
          <div class="flex items-center justify-between">
            <span class="font-bold text-slate-550 dark:text-slate-450">Approval Status</span>
            <span 
              class="px-2 py-0.5 rounded-full text-[8px] font-black uppercase tracking-wider inline-flex items-center gap-1 border"
              :class="getStatusClass(activeDetailsRequest.status)"
            >
              {{ activeDetailsRequest.status }}
            </span>
          </div>
          <div v-if="activeDetailsRequest.approvedBy" class="flex items-center justify-between text-[11px] text-slate-450 dark:text-slate-500">
            <span>Reviewed By</span>
            <span class="font-bold text-slate-700 dark:text-slate-350">{{ activeDetailsRequest.approvedBy }}</span>
          </div>
          <div v-if="activeDetailsRequest.paymentDate" class="flex items-center justify-between text-[11px] text-slate-455 dark:text-slate-500">
            <span>Disbursement Date</span>
            <span class="font-bold text-slate-700 dark:text-slate-350">{{ formatDate(activeDetailsRequest.paymentDate) }}</span>
          </div>
          <div v-if="activeDetailsRequest.adminRemarks" class="text-[11px] text-slate-500 pt-1.5 border-t border-dashed border-slate-200 dark:border-slate-800">
            <span class="font-bold uppercase text-[9px] tracking-wider text-slate-400 block mb-1">HR Remarks</span>
            <p class="italic text-slate-650 dark:text-slate-350">"{{ activeDetailsRequest.adminRemarks }}"</p>
          </div>
        </div>
      </div>

      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button 
          @click="isDetailsModalOpen = false"
          class="px-4 py-2 text-xs font-extrabold text-slate-700 dark:text-slate-300 hover:bg-slate-150 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
        >
          Close View
        </button>
      </div>
    </Modal>

    <!-- Administrative Approval Popup Modal -->
    <Modal :show="isApprovalModalOpen" @update:show="isApprovalModalOpen = $event" dialogClass="max-w-md">
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-shield-check-outline text-teal-650"></i>
          HR Request Review
        </h3>
        <button @click="isApprovalModalOpen = false" class="text-slate-455 hover:text-slate-650 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="px-6 py-5 space-y-4 text-xs" v-if="selectedRequestForReview">
        <!-- Review Summary -->
        <div class="space-y-2">
          <p class="text-slate-500 dark:text-slate-400 leading-normal">
            You are auditing the leave credit encashment request submitted by <span class="font-bold text-slate-850 dark:text-slate-150">{{ selectedRequestForReview.fullname }}</span>.
          </p>
          <div class="bg-slate-50 dark:bg-slate-900/30 rounded-xl p-3 border border-slate-200/50 dark:border-slate-800/60 grid grid-cols-2 gap-3 mt-2">
            <div>
              <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Leave Type</span>
              <p class="text-slate-800 dark:text-slate-200 font-bold uppercase mt-0.5">{{ selectedRequestForReview.leaveType }}</p>
            </div>
            <div>
              <span class="text-[9px] uppercase font-bold text-slate-455 tracking-wider">Requested Cash-out</span>
              <p class="text-slate-800 dark:text-slate-200 font-bold mt-0.5">{{ selectedRequestForReview.creditsToConvert.toFixed(1) }} Days</p>
            </div>
            <div>
              <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Gross Value</span>
              <p class="text-slate-800 dark:text-slate-200 font-bold mt-0.5">₱{{ formatCurrency(selectedRequestForReview.grossAmount) }}</p>
            </div>
            <div>
              <span class="text-[9px] uppercase font-bold text-slate-455 tracking-wider">Net Disbursement</span>
              <p class="text-teal-600 dark:text-teal-400 font-extrabold mt-0.5">₱{{ formatCurrency(selectedRequestForReview.netAmount) }}</p>
            </div>
          </div>
        </div>

        <!-- Approval Remarks Textarea -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
            Approval / Rejection Remarks
          </label>
          <textarea
            v-model="adminRemarks"
            rows="3"
            placeholder="Provide HR evaluation notes or reason for rejection here..."
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
          ></textarea>
        </div>
      </div>

      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
        <!-- Reject action -->
        <button 
          @click="rejectRequest"
          class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-colors border border-rose-650 cursor-pointer disabled:opacity-50"
          :disabled="isActionLoading"
        >
          <i class="mdi mdi-close-circle-outline"></i> Reject Request
        </button>

        <div class="flex gap-2">
          <button 
            @click="isApprovalModalOpen = false"
            class="px-4 py-2 text-xs font-bold text-slate-750 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors border border-slate-250 dark:border-slate-700 cursor-pointer"
            :disabled="isActionLoading"
          >
            Cancel
          </button>
          <!-- Approve action -->
          <button 
            @click="approveRequest"
            class="px-4 py-2 text-xs font-bold bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors border border-teal-650 cursor-pointer disabled:opacity-50"
            :disabled="isActionLoading"
          >
            <i class="mdi mdi-checkbox-marked-circle-outline"></i> Approve Request
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useLeaveConversion } from "../composables/useLeaveConversion";
import Modal from "@/src/components/Modal.vue";
import RequestForm from "../components/RequestForm.vue";
import AdminConsole from "../components/AdminConsole.vue";
import LeaveTypeConfig from "../components/LeaveTypeConfig.vue";

// Use Composable State Machine
const {
  currentTab,
  isLoading,
  isActionLoading,
  activePeriod,
  employeeProfile,
  allEmployees,
  form,
  filters,
  isApprovalModalOpen,
  selectedRequestForReview,
  adminRemarks,
  availableBalance,
  convertibleLimit,
  grossAmount,
  taxDeduction,
  netAmount,
  remainingBalance,
  filteredRequests,
  handleEmployeeSelectionChange,
  submitConversionRequest,
  togglePeriodStatus,
  openApprovalModal,
  handleApprove,
  handleReject,
  markRequestAsPaid,
  refreshRequests,
  leaveTypesList,
  leaveTypeAuditLogs,
  convertibleLeaveTypes,
  updateLeaveTypeConfig
} = useLeaveConversion();

// Personal View Requests (only requests matching current employee logged-in)
const myRequests = computed(() => {
  return filteredRequests.value.filter(r => r.empid === employeeProfile.value.empid);
});

// Admin Pending Approvals Counter
const adminPendingCount = computed(() => {
  return filteredRequests.value.filter(r => r.status === "Submitted" || r.status === "Under Review").length;
});

// Detailed View Modal state
const isDetailsModalOpen = ref(false);
const activeDetailsRequest = ref(null);

function viewDetails(req) {
  activeDetailsRequest.value = req;
  isDetailsModalOpen.value = true;
}

function handleEmployeeChange(empid) {
  handleEmployeeSelectionChange(empid);
}

function approveRequest() {
  handleApprove();
}

function rejectRequest() {
  handleReject();
}

function handleConfigChange({ id, field, value }) {
  updateLeaveTypeConfig(id, field, value);
}

// Helpers
function getInitials(name) {
  if (!name) return "";
  return name.split(" ").map(n => n[0]).join("").slice(0, 2);
}

function formatDate(dateStr) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    year: "numeric",
    month: "short",
    day: "numeric"
  });
}

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return "0.00";
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function getStatusClass(status) {
  switch (status) {
    case "Paid":
      return "bg-emerald-500/10 text-emerald-600 dark:text-emerald-450 border-emerald-550/20";
    case "Approved":
      return "bg-teal-500/10 text-teal-600 dark:text-teal-400 border-teal-555/20";
    case "Submitted":
      return "bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-550/20";
    case "Under Review":
      return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-550/20";
    case "Rejected":
      return "bg-rose-500/10 text-rose-600 dark:text-rose-455 border-rose-550/20";
    default:
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-550/20";
  }
}
</script>