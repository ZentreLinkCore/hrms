<template>
  <div class="space-y-6">
    <!-- Admin Statistics Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <!-- Card 1: Total Payout -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Total Projected Payout</span>
          <div class="w-8 h-8 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center">
            <i class="mdi mdi-cash-multiple text-lg"></i>
          </div>
        </div>
        <div class="mt-4">
          <h3 class="text-xl font-black text-slate-900 dark:text-white">₱{{ formatCurrency(stats.totalPayout) }}</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-400 mt-1">Across all approved & active requests</p>
        </div>
      </div>

      <!-- Card 2: Pending Approvals -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Pending HR Review</span>
          <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
            <i class="mdi mdi-clock-outline text-lg"></i>
          </div>
        </div>
        <div class="mt-4">
          <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ stats.pendingCount }} Requests</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-400 mt-1">Require immediate administrative review</p>
        </div>
      </div>

      <!-- Card 3: Paid/Disbursed -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Total Disbursed Cash</span>
          <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
            <i class="mdi mdi-checkbox-marked-circle-outline text-lg"></i>
          </div>
        </div>
        <div class="mt-4">
          <h3 class="text-xl font-black text-slate-900 dark:text-white">₱{{ formatCurrency(stats.disbursedAmount) }}</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-400 mt-1">Processed and paid out via payroll</p>
        </div>
      </div>

      <!-- Card 4: Avg Credits Converted -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Average Cash-out</span>
          <div class="w-8 h-8 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
            <i class="mdi mdi-chart-bar text-lg"></i>
          </div>
        </div>
        <div class="mt-4">
          <h3 class="text-xl font-black text-slate-900 dark:text-white">{{ stats.avgCredits.toFixed(1) }} Days</h3>
          <p class="text-[10px] text-slate-450 dark:text-slate-400 mt-1">Average credits cashed per employee</p>
        </div>
      </div>
    </div>

    <!-- Active Management period Banner -->
    <div class="bg-slate-50 dark:bg-slate-900/30 rounded-2xl border border-slate-200/50 dark:border-slate-850 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cog-outline text-xl"></i>
        </div>
        <div>
          <h4 class="text-xs font-bold text-slate-800 dark:text-white">{{ activePeriod.title }}</h4>
          <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Active schedule: {{ activePeriod.range }}</p>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-[10px] font-extrabold uppercase text-slate-450 dark:text-slate-500 mr-1">Period Status:</span>
        <span 
          class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider flex items-center gap-1.5 border"
          :class="activePeriod.status === 'Open' 
            ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20' 
            : 'bg-rose-500/10 text-rose-600 dark:text-rose-450 border-rose-500/20'"
        >
          <span class="w-1.5 h-1.5 rounded-full bg-current" :class="{ 'animate-pulse': activePeriod.status === 'Open' }"></span>
          {{ activePeriod.status }}
        </span>
        <button 
          @click="togglePeriod"
          class="px-3.5 py-1.5 border border-slate-250 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-355 rounded-xl text-xs font-bold cursor-pointer transition-all duration-200"
        >
          {{ activePeriod.status === 'Open' ? 'Close Submissions' : 'Open Submissions' }}
        </button>
      </div>
    </div>

    <!-- Request Search & Filter Console -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm">
      <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
        <!-- Search bar -->
        <div class="relative w-full md:max-w-xs">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search by name, ID or unit..."
            class="w-full pl-10 pr-4 py-2 border border-slate-200 dark:border-slate-750 bg-slate-50/50 dark:bg-slate-900/10 text-slate-850 dark:text-slate-150 rounded-xl text-xs focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
          />
        </div>

        <!-- Filter group -->
        <div class="flex flex-wrap gap-4 items-center w-full md:w-auto justify-end">
          <div class="flex items-center gap-2">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Leave</span>
            <div class="w-32">
              <CSelect
                v-model="filters.leaveType"
                :options="leaveTypeOptions"
                placeholder="Leave Type"
              />
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Status</span>
            <div class="w-36">
              <CSelect
                v-model="filters.status"
                :options="statusOptions"
                placeholder="All Status"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Requests Queue Table -->
      <div class="mt-5 border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full border-collapse text-left text-xs">
            <thead>
              <tr class="bg-slate-50/60 dark:bg-slate-900/20 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[10px]">
                <th class="px-5 py-3.5">Employee</th>
                <th class="px-5 py-3.5">Date Filed</th>
                <th class="px-5 py-3.5">Leave Type</th>
                <th class="px-5 py-3.5 text-right">Credits</th>
                <th class="px-5 py-3.5 text-right">Computed Payout</th>
                <th class="px-5 py-3.5 text-center">Status</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
              <tr 
                v-for="req in paginatedRequests" 
                :key="req.id" 
                class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors duration-150"
              >
                <!-- Employee Profile info -->
                <td class="px-5 py-3.5">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-black flex items-center justify-center text-[10px] uppercase">
                      {{ getInitials(req.fullname) }}
                    </div>
                    <div>
                      <h4 class="font-bold text-slate-800 dark:text-white leading-normal">{{ req.fullname }}</h4>
                      <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">{{ req.empid }} • {{ req.unit }}</p>
                    </div>
                  </div>
                </td>

                <!-- Date Submitted -->
                <td class="px-5 py-3.5 text-slate-600 dark:text-slate-400 whitespace-nowrap">
                  {{ formatDate(req.dateSubmitted) }}
                </td>

                <!-- Leave Type -->
                <td class="px-5 py-3.5 whitespace-nowrap uppercase tracking-wider text-[9px] font-black">
                  <span 
                    class="px-2 py-0.5 rounded-md"
                    :class="req.leaveType === 'vacation' 
                      ? 'bg-teal-500/10 text-teal-600 dark:text-teal-400' 
                      : 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400'"
                  >
                    {{ req.leaveType }}
                  </span>
                </td>

                <!-- Credits -->
                <td class="px-5 py-3.5 text-right font-semibold text-slate-800 dark:text-slate-200">
                  {{ req.creditsToConvert.toFixed(1) }} Days
                </td>

                <!-- Computed Payout -->
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <div class="font-black text-slate-850 dark:text-slate-150">₱{{ formatCurrency(req.netAmount) }}</div>
                  <p class="text-[9px] text-slate-450 dark:text-slate-500 mt-0.5">Gross: ₱{{ formatCurrency(req.grossAmount) }}</p>
                </td>

                <!-- Status Badges -->
                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                  <span 
                    class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider inline-flex items-center gap-1 border"
                    :class="getStatusClass(req.status)"
                  >
                    <span class="w-1 h-1 rounded-full bg-current"></span>
                    {{ req.status }}
                  </span>
                </td>

                <!-- Row Actions -->
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <!-- HR Review actions -->
                    <template v-if="req.status === 'Submitted' || req.status === 'Under Review'">
                      <button
                        @click="reviewRequest(req)"
                        class="px-2.5 py-1.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg text-[10px] font-extrabold cursor-pointer border border-teal-650 flex items-center gap-1 shadow-sm"
                        title="Audit Conversion"
                      >
                        <i class="mdi mdi-checkbox-marked-circle-outline"></i> Review
                      </button>
                    </template>

                    <!-- Payout Processing action -->
                    <template v-else-if="req.status === 'Approved'">
                      <button
                        @click="processPayment(req)"
                        class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[10px] font-extrabold cursor-pointer border border-emerald-650 flex items-center gap-1 shadow-sm"
                        title="Release Payout"
                      >
                        <i class="mdi mdi-credit-card-outline"></i> Process Paid
                      </button>
                    </template>

                    <!-- View Request Details -->
                    <button
                      @click="viewDetails(req)"
                      class="p-1.5 border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-900/50 rounded-lg cursor-pointer"
                      title="View Details"
                    >
                      <i class="mdi mdi-eye text-sm"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Empty state -->
              <tr v-if="requests.length === 0">
                <td colspan="7" class="px-5 py-12 text-center text-slate-450 dark:text-slate-500">
                  <div class="flex flex-col items-center justify-center gap-2">
                    <i class="mdi mdi-file-document-outline text-4xl opacity-30 text-slate-400"></i>
                    <span class="font-bold">No Cash Conversion Requests Found</span>
                    <p class="text-[10px] opacity-85 max-w-xs mt-0.5">There are no leave cash-out requests submitted that match the active search filters.</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Table footer with pagination -->
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/20 dark:bg-slate-900/5">
          <Pagination
            :data="paginationData"
            :currentPage="filters.page"
            :totalPages="totalPages"
            @page-changed="filters.page = $event"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  requests: {
    type: Array,
    required: true
  },
  activePeriod: {
    type: Object,
    required: true
  },
  filters: {
    type: Object,
    required: true
  }
});

const emit = defineEmits([
  "review",
  "payout",
  "viewDetails",
  "togglePeriod",
  "update:filters"
]);

// Selection Options
const leaveTypeOptions = [
  { value: "All", label: "All Leave Types" },
  { value: "vacation", label: "Vacation Leave" },
  { value: "sick", label: "Sick Leave" }
];

const statusOptions = [
  { value: "All", label: "All Statuses" },
  { value: "Submitted", label: "Submitted" },
  { value: "Under Review", label: "Under Review" },
  { value: "Approved", label: "Approved" },
  { value: "Rejected", label: "Rejected" },
  { value: "Paid", label: "Paid" }
];

// Stats computed logic
const stats = computed(() => {
  const allReqs = props.requests;
  const pending = allReqs.filter(r => r.status === "Submitted" || r.status === "Under Review");
  const approved = allReqs.filter(r => r.status === "Approved");
  const paid = allReqs.filter(r => r.status === "Paid");

  const totalPayout = approved.reduce((sum, r) => sum + r.netAmount, 0);
  const disbursedAmount = paid.reduce((sum, r) => sum + r.netAmount, 0);

  const totalCredits = allReqs.reduce((sum, r) => sum + r.creditsToConvert, 0);
  const avgCredits = allReqs.length > 0 ? totalCredits / allReqs.length : 0;

  return {
    totalPayout,
    pendingCount: pending.length,
    disbursedAmount,
    avgCredits
  };
});

// Client-side pagination matching active filter inputs
const paginatedRequests = computed(() => {
  const start = (props.filters.page - 1) * props.filters.pageSize;
  const end = start + props.filters.pageSize;
  return props.requests.slice(start, end);
});

const requestRangeStart = computed(() => {
  if (props.requests.length === 0) return 0;
  return (props.filters.page - 1) * props.filters.pageSize + 1;
});

const requestRangeEnd = computed(() => {
  const end = props.filters.page * props.filters.pageSize;
  return Math.min(end, props.requests.length);
});

const totalPages = computed(() => {
  return Math.ceil(props.requests.length / props.filters.pageSize) || 1;
});

const paginationData = computed(() => {
  return {
    from: requestRangeStart.value,
    to: requestRangeEnd.value,
    total: props.requests.length
  };
});

// Actions
function togglePeriod() {
  emit("togglePeriod");
}

function reviewRequest(req) {
  emit("review", req);
}

function processPayment(req) {
  emit("payout", req.id);
}

function viewDetails(req) {
  emit("viewDetails", req);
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
      return "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20";
    case "Approved":
      return "bg-teal-500/10 text-teal-600 dark:text-teal-400 border-teal-500/20";
    case "Submitted":
      return "bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20";
    case "Under Review":
      return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20";
    case "Rejected":
      return "bg-rose-500/10 text-rose-600 dark:text-rose-455 border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20";
  }
}
</script>
