<template>
  <div class="page-content p-6 space-y-6 relative overflow-hidden min-h-screen">
    <!-- Loading Screen -->
    <LoadingState :isVisible="isLoading" message="Updating resolution center..." />

    <!-- Toast Notification (Self-implemented inline toast for premium experience) -->
    <transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="toastMessage" class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-slate-100 dark:border-slate-700/60 p-4 flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-950/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
          <i class="mdi mdi-checkbox-marked-circle text-lg"></i>
        </div>
        <div class="flex-1">
          <p class="text-sm font-bold text-slate-800 dark:text-white">Action Successful</p>
          <p class="text-xs text-slate-500 dark:text-slate-400">{{ toastMessage }}</p>
        </div>
        <button @click="toastMessage = ''" class="text-slate-400 hover:text-slate-600 dark:hover:text-white cursor-pointer">
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>
    </transition>

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <nav class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-sm mb-2 font-medium">
          <span class="hover:text-teal-600 cursor-pointer">Manager Portal</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="hover:text-teal-600 cursor-pointer">Management Reports</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="text-teal-600 dark:text-teal-400">Resolution Center</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
          Resolution Center
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
          Review and resolve team attendance disputes, missing punch logs, and shift discrepancies.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-wrap items-center gap-2">
        <button 
          @click="refresh" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
          title="Sync Tickets"
        >
          <i class="mdi mdi-sync text-lg"></i>
          <span>Refresh</span>
        </button>
        <button 
          @click="print" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-printer text-lg"></i>
          <span>Print</span>
        </button>
        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
        <button 
          @click="exportToExcel('resolutionsTable', 'ResolutionTickets.xlsx')" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 hover:text-emerald-600 dark:hover:text-emerald-400 border border-transparent hover:border-emerald-200 dark:hover:border-emerald-800"
        >
          <i class="mdi mdi-file-excel text-lg text-emerald-600 dark:text-emerald-400"></i>
          <span>Export Excel</span>
        </button>
      </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Tickets Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Tickets</p>
            <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">
              {{ statistics.total_tickets || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-slate-100 dark:bg-slate-700/50 rounded-xl flex items-center justify-center text-slate-600 dark:text-slate-300">
            <i class="mdi mdi-ticket-confirmation text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-400 dark:bg-slate-600"></div>
      </div>

      <!-- Pending Tickets Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300 bg-amber-500/5 border-amber-200/50 dark:border-amber-900/20">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-amber-600 dark:text-amber-450 uppercase tracking-wider">Pending Review</p>
            <h3 class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-1">
              {{ statistics.pending_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-amber-550/10 rounded-xl flex items-center justify-center text-amber-600 dark:text-amber-405">
            <i class="mdi mdi-clock-alert text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
      </div>

      <!-- Approved Adjustments Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300 bg-emerald-500/5 border-emerald-200/50 dark:border-emerald-900/20">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-450 uppercase tracking-wider">Approved Disputes</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">
              {{ statistics.approved_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-emerald-550/10 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-405">
            <i class="mdi mdi-check-decagram text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
      </div>

      <!-- Rejected Disputes Card -->
      <div class="card p-5 relative overflow-hidden group hover:scale-[1.02] duration-300 bg-rose-500/5 border-rose-200/50 dark:border-rose-900/20">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold text-rose-600 dark:text-rose-450 uppercase tracking-wider">Rejected Disputes</p>
            <h3 class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 mt-1">
              {{ statistics.rejected_count || 0 }}
            </h3>
          </div>
          <div class="w-12 h-12 bg-rose-550/10 rounded-xl flex items-center justify-center text-rose-600 dark:text-rose-405">
            <i class="mdi mdi-close-octagon text-2xl"></i>
          </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
      </div>
    </div>

    <!-- Filter toolbar -->
    <div class="card p-4 flex flex-col md:flex-row gap-4 items-center justify-between bg-white dark:bg-slate-800">
      <!-- Search Field -->
      <div class="relative w-full md:w-80">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
          <i class="mdi mdi-magnify text-xl"></i>
        </span>
        <input 
          v-model="searchQuery" 
          type="search" 
          placeholder="Search employee, issue details..." 
          class="input-field pl-10 pr-8"
        />
        <button 
          v-if="searchQuery" 
          @click="searchQuery = ''"
          class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
        >
          <i class="mdi mdi-close-circle text-lg"></i>
        </button>
      </div>

      <!-- Filters Group -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full md:w-auto">
        <!-- Pay Period Filter -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Cutoff:</span>
          <select v-model="selectedPeriodId" class="input-field py-2 text-sm w-full sm:w-52">
            <option v-for="period in payPeriods" :key="period.id" :value="period.id">
              {{ period.label }}
            </option>
          </select>
        </div>

        <!-- Status Filter -->
        <div class="flex items-center gap-2">
          <span class="text-sm font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Status:</span>
          <select v-model="statusFilter" class="input-field py-2 text-sm w-full sm:w-44">
            <option value="all">All Tickets</option>
            <option value="pending">Pending Review</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="card overflow-hidden bg-white dark:bg-slate-800">
      <div class="overflow-x-auto scrollbar-thin">
        <table id="resolutionsTable" class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
              <th class="py-4 px-6">Ticket ID</th>
              <th class="py-4 px-6">Employee</th>
              <th class="py-4 px-6">Date of Issue</th>
              <th class="py-4 px-6">Discrepancy Type</th>
              <th class="py-4 px-6">Submitted At</th>
              <th class="py-4 px-6">Attached Proof</th>
              <th class="py-4 px-6 text-center">Status</th>
              <th class="py-4 px-6 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr 
              v-for="item in dataList" 
              :key="item.id"
              class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors duration-150"
            >
              <!-- Ticket ID -->
              <td class="py-4 px-6 font-mono text-xs font-bold text-slate-655 dark:text-slate-350">
                #RES-00{{ item.id }}
              </td>

              <!-- Employee -->
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div :class="[item.avatar_bg, 'w-10 h-10 rounded-full flex items-center justify-center text-white font-extrabold text-sm shadow-inner shrink-0']">
                    {{ item.initials }}
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-850 dark:text-white text-sm">
                      {{ item.name }}
                    </h4>
                    <p class="text-xs text-slate-400 dark:text-slate-500">{{ item.position }}</p>
                  </div>
                </div>
              </td>

              <!-- Date of Issue -->
              <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-300">
                {{ formatDate(item.date) }}
              </td>

              <!-- Discrepancy Type -->
              <td class="py-4 px-6">
                <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-700 dark:text-slate-300">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                  {{ item.discrepancy_type }}
                </span>
              </td>

              <!-- Submitted At -->
              <td class="py-4 px-6 text-xs text-slate-500 dark:text-slate-400">
                {{ item.submitted_at }}
              </td>

              <!-- Attached Proof -->
              <td class="py-4 px-6 text-sm text-teal-600 dark:text-teal-400 font-semibold">
                <a href="#" @click.prevent class="inline-flex items-center gap-1 hover:underline cursor-pointer">
                  <i class="mdi mdi-paperclip text-base"></i>
                  <span>{{ item.attached_file }}</span>
                </a>
              </td>

              <!-- Status Badge -->
              <td class="py-4 px-6 text-center">
                <span :class="[
                  statusBadgeClass(item.status),
                  'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider'
                ]">
                  <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                  {{ item.status }}
                </span>
              </td>

              <!-- Actions -->
              <td class="py-4 px-6 text-right whitespace-nowrap">
                <button 
                  v-if="item.status === 'pending'"
                  @click="openDetailsDrawer(item)"
                  class="btn-primary py-1.5 px-3.5 text-xs gap-1 cursor-pointer font-bold shrink-0"
                >
                  <i class="mdi mdi-gavel text-sm"></i>
                  <span>Review Dispute</span>
                </button>
                <button 
                  v-else
                  @click="openDetailsDrawer(item)"
                  class="btn-secondary py-1 px-3 text-xs gap-1 cursor-pointer shrink-0"
                >
                  <span>View Details</span>
                </button>
              </td>
            </tr>

            <!-- Empty State -->
            <tr v-if="!dataList.length">
              <td colspan="8" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center space-y-3">
                  <i class="mdi mdi-ticket-outline text-slate-300 dark:text-slate-600 text-5xl"></i>
                  <p class="text-slate-500 dark:text-slate-400 font-semibold text-sm">No discrepancy tickets found matching selected filters.</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- DETAILS DRAWER (Slide-over Detail Panel) -->
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="translate-x-full opacity-0"
      enter-to-class="translate-x-0 opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="translate-x-0 opacity-100"
      leave-to-class="translate-x-full opacity-0"
    >
      <div v-if="isDrawerOpen" class="fixed inset-y-0 right-0 z-40 w-full sm:max-w-md bg-white dark:bg-slate-900 shadow-2xl border-l border-slate-205 dark:border-slate-800 flex flex-col">
        <!-- Drawer Header -->
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/30">
          <div>
            <span class="text-xs font-mono font-bold text-slate-400">TICKET DETAILS</span>
            <h3 class="text-lg font-black text-slate-850 dark:text-white mt-0.5">#RES-00{{ selectedTicket.id }}</h3>
          </div>
          <button @click="closeDrawer" class="w-8 h-8 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 dark:text-slate-400 cursor-pointer">
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>

        <!-- Drawer Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
          <!-- Employee Details Card -->
          <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800/60 bg-slate-50/30 dark:bg-slate-950/20 flex items-center gap-3">
            <div :class="[selectedTicket.avatar_bg, 'w-12 h-12 rounded-full flex items-center justify-center text-white font-extrabold text-base shadow-inner shrink-0']">
              {{ selectedTicket.initials }}
            </div>
            <div>
              <h4 class="font-bold text-slate-900 dark:text-white text-base">{{ selectedTicket.name }}</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">{{ selectedTicket.position }} • {{ selectedTicket.department }}</p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">Emp ID: {{ selectedTicket.emp_id }}</p>
            </div>
          </div>

          <!-- Dispute Details -->
          <div class="space-y-4">
            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Log / Event Date</label>
              <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ formatDate(selectedTicket.date) }}</p>
            </div>

            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Discrepancy Category</label>
              <p class="text-sm font-bold text-teal-600 dark:text-teal-400">{{ selectedTicket.discrepancy_type }}</p>
            </div>

            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Dispute Explanation / Details</label>
              <p class="text-xs bg-slate-50 dark:bg-slate-950/30 p-3 rounded-lg border border-slate-100 dark:border-slate-800/60 leading-relaxed text-slate-655 dark:text-slate-300">
                {{ selectedTicket.details }}
              </p>
            </div>

            <div>
              <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Attachments</label>
              <div class="flex items-center gap-2 border border-slate-100 dark:border-slate-800/80 rounded-lg p-2.5 bg-white dark:bg-slate-950/10">
                <i class="mdi mdi-file-document-outline text-teal-500 text-xl"></i>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 truncate">{{ selectedTicket.attached_file }}</p>
                  <p class="text-[9px] text-slate-400">PDF Document • 1.2 MB</p>
                </div>
                <button @click.prevent class="text-teal-650 hover:text-teal-700 text-xs font-bold cursor-pointer hover:underline whitespace-nowrap">
                  Download
                </button>
              </div>
            </div>
          </div>

          <!-- Decision Panel -->
          <div class="pt-4 border-t border-slate-100 dark:border-slate-800/80 space-y-4">
            <h4 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Manager Resolution</h4>
            
            <div v-if="selectedTicket.status === 'pending'" class="space-y-4">
              <!-- Resolution Option buttons -->
              <div class="grid grid-cols-2 gap-3">
                <button 
                  type="button"
                  @click="resolutionDecision = 'approved'"
                  :class="[
                    resolutionDecision === 'approved' 
                      ? 'bg-emerald-500/10 border-emerald-500 text-emerald-600 dark:text-emerald-400' 
                      : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 bg-transparent hover:bg-slate-50 dark:hover:bg-slate-850',
                    'py-2.5 px-4 rounded-xl border font-bold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer'
                  ]"
                >
                  <i class="mdi mdi-check-circle-outline text-base"></i>
                  <span>Approve Claim</span>
                </button>

                <button 
                  type="button"
                  @click="resolutionDecision = 'rejected'"
                  :class="[
                    resolutionDecision === 'rejected' 
                      ? 'bg-rose-500/10 border-rose-500 text-rose-600 dark:text-rose-450' 
                      : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 bg-transparent hover:bg-slate-50 dark:hover:bg-slate-850',
                    'py-2.5 px-4 rounded-xl border font-bold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer'
                  ]"
                >
                  <i class="mdi mdi-close-circle-outline text-base"></i>
                  <span>Reject Claim</span>
                </button>
              </div>

              <!-- Notes Area -->
              <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Resolution Comments</label>
                <textarea 
                  v-model="resolutionComments" 
                  rows="3"
                  placeholder="Enter comments or adjustment instruction notes..."
                  class="input-field py-2 text-xs w-full resize-none"
                ></textarea>
              </div>
            </div>

            <!-- Historical Log (If ticket already closed) -->
            <div v-else class="p-3 bg-slate-50 dark:bg-slate-950/20 border border-slate-100 dark:border-slate-850 rounded-lg space-y-1.5">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Ticket Status:</span>
                <span :class="[
                  statusBadgeClass(selectedTicket.status),
                  'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider'
                ]">
                  {{ selectedTicket.status }}
                </span>
              </div>
              <div class="text-xs text-slate-600 dark:text-slate-350">
                <span class="font-semibold text-slate-500">Resolved comments:</span>
                <p class="italic mt-0.5">"Discrepancy verified and adjusted automatically on timesheet record. Leave applied successfully."</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Drawer Footer (Sticky at bottom) -->
        <div v-if="selectedTicket.status === 'pending'" class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30 flex justify-end gap-2 shrink-0">
          <button @click="closeDrawer" class="btn-secondary px-4 py-2.5 text-xs font-bold cursor-pointer">
            Cancel
          </button>
          <button 
            @click="submitResolution" 
            :disabled="!resolutionDecision"
            class="btn-primary px-5 py-2.5 text-xs font-bold gap-1 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
          >
            <i class="mdi mdi-checkbox-marked-circle text-base"></i>
            <span>Submit Resolution</span>
          </button>
        </div>
      </div>
    </transition>

    <!-- Background dark overlay when drawer open -->
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="isDrawerOpen" @click="closeDrawer" class="fixed inset-0 z-30 bg-slate-950/40 backdrop-blur-xs"></div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useManagementReports } from "../../composables/useManagementReports";
import LoadingState from "@/src/components/LoadingState.vue";

const route = useRoute();
const {
  isLoading,
  dataList,
  statistics,
  payPeriods,
  selectedPeriodId,
  searchQuery,
  statusFilter,
  fetchPayPeriods,
  fetchResolutions,
  resolveTicket,
  exportToExcel,
  print
} = useManagementReports();

// Drawer & Resolution Specific State
const isDrawerOpen = ref(false);
const selectedTicket = ref({});
const resolutionDecision = ref("");
const resolutionComments = ref("");
const toastMessage = ref("");

// Pre-fill query search if redirected from another report
onMounted(() => {
  if (route.query.search) {
    searchQuery.value = route.query.search;
  }
  fetchPayPeriods().then(() => {
    fetchResolutions();
  });
});

watch([searchQuery, statusFilter, selectedPeriodId], () => {
  fetchResolutions();
});

function refresh() {
  fetchResolutions();
}

function formatDate(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr);
  return d.toLocaleDateString("en-US", { year: 'numeric', month: 'short', day: 'numeric' });
}

function statusBadgeClass(status) {
  switch (status.toLowerCase()) {
    case "pending":
      return "bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-450 border border-amber-200 dark:border-amber-900/30";
    case "approved":
      return "bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-450 border border-emerald-200 dark:border-emerald-900/30";
    case "rejected":
      return "bg-rose-50 dark:bg-rose-950/20 text-rose-700 dark:text-rose-450 border border-rose-250 dark:border-rose-900/40";
    default:
      return "bg-slate-50 dark:bg-slate-900 text-slate-655 dark:text-slate-400 border border-slate-200 dark:border-slate-800";
  }
}

function openDetailsDrawer(item) {
  selectedTicket.value = item;
  resolutionDecision.value = "";
  resolutionComments.value = "";
  isDrawerOpen.value = true;
}

function closeDrawer() {
  isDrawerOpen.value = false;
}

async function submitResolution() {
  if (!resolutionDecision.value) return;

  closeDrawer();
  const ticketId = selectedTicket.value.id;
  const status = resolutionDecision.value;
  const comments = resolutionComments.value;

  try {
    const res = await resolveTicket(ticketId, status, comments);
    
    // Simulate updating database locally in memory so UI reflects immediately
    const foundIndex = dataList.value.findIndex(x => x.id === ticketId);
    if (foundIndex !== -1) {
      dataList.value[foundIndex].status = status;
    }
    
    // Recalculate stats counts
    if (statistics.value) {
      statistics.value.pending_count = Math.max(0, statistics.value.pending_count - 1);
      if (status === "approved") {
        statistics.value.approved_count++;
      } else {
        statistics.value.rejected_count++;
      }
    }

    toastMessage.value = res.message;
    setTimeout(() => {
      toastMessage.value = "";
    }, 4000);
  } catch (err) {
    console.error("Resolution submit failure", err);
  }
}
</script>