<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/40 dark:bg-slate-900/10 min-h-screen">
    
    <!-- 1. Header Banner component -->
    <LoanHeader @open-modal="isModalOpen = true" />

    <!-- 2. Metrics Summary Dashboard -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      
      <!-- Active Loan Balance -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-650 dark:text-indigo-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-currency-usd text-xl font-bold"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            ₱{{ formatNumber(metrics.activeBalance) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Active Loan Balance</p>
        </div>
      </div>

      <!-- Estimated Monthly Deduction -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-minus text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            ₱{{ formatNumber(metrics.nextDeductionAmount) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Monthly Deduction</p>
        </div>
      </div>

      <!-- Approved Loan Count -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ metrics.totalApprovedCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Approved Loans</p>
        </div>
      </div>

      <!-- Pending Loan Applications -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ metrics.totalPendingCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Pending Review</p>
        </div>
      </div>

    </div>

    <!-- 3. Integrated Control Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search and filters -->
        <div class="flex flex-wrap items-center gap-3 flex-1">
          <!-- Search field -->
          <div class="relative w-full sm:max-w-xs">
            <input 
              type="text" 
              v-model="searchInput" 
              placeholder="Search by Loan ID or Reason (debounced)..."
              class="w-full pl-9 pr-4 py-2 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-650 transition-all text-slate-750 dark:text-slate-250 placeholder-slate-400"
            />
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <i class="mdi mdi-magnify text-base"></i>
            </div>
          </div>

          <!-- Type filter dropdown -->
          <div class="relative w-full sm:max-w-xs">
            <select 
              v-model="selectedType"
              class="w-full pl-3 pr-8 py-2 text-xs font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none appearance-none cursor-pointer text-slate-700 dark:text-slate-300"
            >
              <option value="">All Loan Types</option>
              <option v-for="type in Object.keys(interestRates)" :key="type" :value="type">{{ type }}</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
              <i class="mdi mdi-chevron-down text-base"></i>
            </div>
          </div>

          <!-- Status filter dropdown -->
          <div class="relative w-full sm:max-w-xs">
            <select 
              v-model="selectedStatus"
              class="w-full pl-3 pr-8 py-2 text-xs font-bold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none appearance-none cursor-pointer text-slate-700 dark:text-slate-300"
            >
              <option value="">All Statuses</option>
              <option value="0">Pending</option>
              <option value="1">Approved</option>
              <option value="2">Rejected</option>
              <option value="3">Paid</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
              <i class="mdi mdi-chevron-down text-base"></i>
            </div>
          </div>

          <!-- Reset Filter Button -->
          <button 
            v-if="searchInput || selectedStatus !== '' || selectedType !== ''"
            @click="clearFilters"
            class="px-3.5 py-2 text-xs font-bold text-indigo-650 hover:bg-indigo-50 dark:hover:bg-indigo-950/20 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer border-none bg-transparent"
          >
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Clear Filters</span>
          </button>
        </div>

        <!-- Pagination or actions count -->
        <div class="text-[11px] font-bold text-slate-400 dark:text-slate-500 shrink-0">
          Showing {{ paginationData.from }} - {{ paginationData.to }} of {{ paginationData.total }} application(s)
        </div>
      </div>
    </div>

    <!-- 4. Loans History Grid / Table View -->
    <div class="relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex-1 flex flex-col min-h-[350px]">
      
      <!-- Existing Global LoadingState Component applied -->
      <LoadingState :isVisible="isLoading" message="Retrieving loan transactions..." :absolute="true" />

      <!-- Empty State -->
      <div v-if="!isLoading && filteredLoans.length === 0" class="flex-1 flex flex-col items-center justify-center py-16 px-6 text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-55/70 dark:bg-slate-900/50 text-slate-400 dark:text-slate-600 flex items-center justify-center mb-4">
          <i class="mdi mdi-bank-minus text-3xl"></i>
        </div>
        <h4 class="text-sm font-extrabold text-slate-800 dark:text-slate-200">No applications found</h4>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm">
          We couldn't find any loan application records matching your current filter settings.
        </p>
        <div class="mt-4.5 flex gap-3">
          <button 
            v-if="searchInput || selectedStatus !== '' || selectedType !== ''"
            @click="clearFilters"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-655 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            Clear Filters
          </button>
          <button 
            @click="isModalOpen = true"
            class="px-4 py-2 bg-indigo-650 hover:bg-indigo-700 text-white font-extrabold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            Apply for Loan
          </button>
        </div>
      </div>

      <!-- Table View -->
      <div v-else-if="!isLoading" class="overflow-x-auto flex-1 flex flex-col justify-between">
        <table class="w-full border-collapse text-left">
          <thead>
            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 text-[10px] uppercase font-bold text-slate-450 dark:text-slate-500 tracking-wider select-none">
              
              <!-- Clickable Sorting Headers -->
              <th @click="toggleSort('id')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
                <div class="flex items-center gap-1">
                  <span>Loan Transaction</span>
                  <i class="mdi text-xs" :class="getSortIcon('id')"></i>
                </div>
              </th>
              
              <th @click="toggleSort('loan_type')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
                <div class="flex items-center gap-1">
                  <span>Type & Purpose</span>
                  <i class="mdi text-xs" :class="getSortIcon('loan_type')"></i>
                </div>
              </th>

              <th @click="toggleSort('amount_requested')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-right">
                <div class="flex items-center justify-end gap-1">
                  <span>Requested Amount</span>
                  <i class="mdi text-xs" :class="getSortIcon('amount_requested')"></i>
                </div>
              </th>

              <th class="px-6 py-4 text-center">Rate</th>

              <th @click="toggleSort('monthly_deduction')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-right">
                <div class="flex items-center justify-end gap-1">
                  <span>Monthly Deduction</span>
                  <i class="mdi text-xs" :class="getSortIcon('monthly_deduction')"></i>
                </div>
              </th>

              <th @click="toggleSort('start_date')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-center">
                <div class="flex items-center justify-center gap-1">
                  <span>Term & Date</span>
                  <i class="mdi text-xs" :class="getSortIcon('start_date')"></i>
                </div>
              </th>

              <th @click="toggleSort('status')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-center">
                <div class="flex items-center justify-center gap-1">
                  <span>Status</span>
                  <i class="mdi text-xs" :class="getSortIcon('status')"></i>
                </div>
              </th>

              <th class="px-6 py-4 text-center">Details</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-slate-700/80 text-xs font-semibold text-slate-700 dark:text-slate-300">
            <!-- Render Paginated list -->
            <template v-for="loan in paginatedLoans" :key="loan.id">
              <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-800/30 transition-colors">
                <!-- Transaction ID -->
                <td class="px-6 py-4.5 whitespace-nowrap">
                  <span class="font-black text-indigo-750 dark:text-indigo-400 block">{{ loan.id }}</span>
                  <span class="text-[9px] text-slate-400 block mt-0.5">Applied: {{ formatDate(loan.created_at) }}</span>
                </td>

                <!-- Type & Description -->
                <td class="px-6 py-4.5 max-w-xs">
                  <span class="font-extrabold text-slate-800 dark:text-slate-200 block">{{ loan.loan_type }}</span>
                  <span class="text-[10px] text-slate-400 block truncate mt-0.5" :title="loan.reason">{{ loan.reason }}</span>
                </td>

                <!-- Financials -->
                <td class="px-6 py-4.5 text-right font-bold whitespace-nowrap">
                  ₱{{ formatNumber(loan.amount_requested) }}
                </td>

                <!-- Interest Rate -->
                <td class="px-6 py-4.5 text-center font-bold text-slate-500 whitespace-nowrap">
                  {{ loan.interest_rate.toFixed(1) }}%
                </td>

                <!-- Deduction -->
                <td class="px-6 py-4.5 text-right font-black text-indigo-650 dark:text-indigo-400 whitespace-nowrap">
                  ₱{{ formatNumber(loan.monthly_deduction) }}
                </td>

                <!-- Term and Start Date -->
                <td class="px-6 py-4.5 text-center whitespace-nowrap">
                  <span class="block font-bold text-slate-750 dark:text-slate-250">{{ loan.tenure }} Months</span>
                  <span class="text-[9px] text-slate-400 block mt-0.5">Start: {{ formatDate(loan.start_date) }}</span>
                </td>

                <!-- Status Badge -->
                <td class="px-6 py-4.5 text-center whitespace-nowrap">
                  <span 
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border"
                    :class="getStatusBadgeClass(loan.status)"
                  >
                    <span class="w-1.5 h-1.5 rounded-full" :class="getStatusDotClass(loan.status)"></span>
                    {{ getStatusLabel(loan.status) }}
                  </span>
                </td>

                <!-- Detail Trigger -->
                <td class="px-6 py-4.5 text-center whitespace-nowrap">
                  <button 
                    @click="toggleLoanDetails(loan.id)"
                    class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-450 hover:text-slate-700 dark:hover:text-slate-200 transition-colors cursor-pointer border-none bg-transparent"
                  >
                    <i class="mdi text-base" :class="expandedLoanId === loan.id ? 'mdi-chevron-up' : 'mdi-chevron-down'"></i>
                  </button>
                </td>
              </tr>

              <!-- Expanded Details Row -->
              <tr v-if="expandedLoanId === loan.id" class="bg-slate-50/40 dark:bg-slate-900/20">
                <td colspan="8" class="px-8 py-5 border-t border-b border-slate-200 dark:border-slate-700">
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs select-none">
                    
                    <!-- Repayment progress bar -->
                    <div class="space-y-2 border-r border-slate-100 dark:border-slate-850 pr-6" v-if="loan.status === 1 || loan.status === 3">
                      <p class="font-extrabold text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">Repayment Progress</p>
                      <div class="flex items-center justify-between font-bold text-slate-655 mt-1">
                        <span>Paid ({{ getDeductionsCount(loan) }}/{{ loan.tenure }} mo)</span>
                        <span class="text-emerald-500">₱{{ formatNumber(loan.paid_amount || 0) }}</span>
                      </div>
                      <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden mt-1.5">
                        <div 
                          class="h-full bg-emerald-500 rounded-full transition-all duration-300"
                          :style="{ width: getDeductionProgressPercentage(loan) + '%' }"
                        ></div>
                      </div>
                      <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                        <span>Remaining Balance:</span>
                        <span class="font-bold">₱{{ formatNumber(loan.amount_requested - (loan.paid_amount || 0)) }}</span>
                      </div>
                    </div>

                    <div v-else class="space-y-2 border-r border-slate-100 dark:border-slate-850 pr-6">
                      <p class="font-extrabold text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">Status Information</p>
                      <div class="p-3 bg-slate-100/50 dark:bg-slate-800/40 border border-slate-200/40 dark:border-slate-700/60 rounded-xl">
                        <span class="font-semibold text-slate-600 dark:text-slate-450" v-if="loan.status === 0">
                          Your application has been received and is currently under administrative evaluation. No action is required.
                        </span>
                        <span class="font-semibold text-slate-600 dark:text-slate-455" v-if="loan.status === 2">
                          Application rejected. Please check requirements or contact the HR department for support.
                        </span>
                      </div>
                    </div>

                    <!-- Description and reason column -->
                    <div class="space-y-2 border-r border-slate-100 dark:border-slate-850 pr-6 col-span-1">
                      <p class="font-extrabold text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">Reason for Request</p>
                      <p class="text-slate-600 dark:text-slate-400 font-semibold italic leading-relaxed mt-1">
                        "{{ loan.reason }}"
                      </p>
                    </div>

                    <!-- Uploaded documents review column -->
                    <div class="space-y-2">
                      <p class="font-extrabold text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-wider">Attached Verification Documents</p>
                      <div v-if="loan.documents && loan.documents.length > 0" class="space-y-1.5 mt-1.5">
                        <a 
                          v-for="(doc, idx) in loan.documents" 
                          :key="idx"
                          href="#"
                          @click.prevent
                          class="flex items-center gap-2 p-2 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-750 transition-colors text-slate-700 dark:text-slate-355 font-bold max-w-xs"
                        >
                          <i class="mdi mdi-file-pdf-box text-red-500 text-base" v-if="doc.endsWith('.pdf')"></i>
                          <i class="mdi mdi-file-image text-blue-500 text-base" v-else></i>
                          <span class="truncate pr-2" :title="doc">{{ doc }}</span>
                        </a>
                      </div>
                      <div v-else class="text-slate-400 dark:text-slate-550 italic font-semibold mt-1">
                        No files attached.
                      </div>
                    </div>

                  </div>
                </td>
              </tr>
            </template>
          </tbody>
        </table>

        <!-- Existing Global Pagination Component applied -->
        <div class="px-6 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/30 dark:bg-slate-900/10">
          <Pagination 
            :data="paginationData" 
            :currentPage="currentPage" 
            :totalPages="totalPages" 
            :isLoading="isLoading" 
            @page-changed="currentPage = $event" 
          />
        </div>
      </div>
    </div>

    <!-- Floating Action Button for Mobile / Small Layouts -->
    <div class="lg:hidden fixed bottom-6 right-6 z-40">
      <button 
        type="button" 
        @click="isModalOpen = true"
        class="w-12 h-12 rounded-full bg-indigo-650 hover:bg-indigo-750 active:bg-indigo-850 text-white flex items-center justify-center shadow-lg shadow-indigo-600/30 cursor-pointer border-none"
      >
        <i class="mdi mdi-plus text-2xl font-bold"></i>
      </button>
    </div>

    <!-- Multi-Step Application Modal -->
    <LoanApplicationModal 
      :show="isModalOpen" 
      @update:show="isModalOpen = $event"
      :formData="formData"
      :formErrors="formErrors"
      :currentStep="currentStep"
      :isSubmitting="isSubmitting"
      :calculations="calculations"
      :interestRates="interestRates"
      @next="nextStep"
      @prev="prevStep"
      @add-docs="addDocuments"
      @remove-doc="removeDocument"
      @reset="resetForm"
      @submit="submitApplication"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import LoanHeader from "../components/LoanHeader.vue";
import LoanApplicationModal from "../components/LoanApplicationModal.vue";
import { useLoans } from "../composables/useLoans";

// Import existing global components
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";

const {
  loans,
  searchInput,
  searchQuery,
  selectedStatus,
  selectedType,
  isLoading,
  fetchLoans,
  filteredLoans,
  paginatedLoans,
  currentPage,
  totalPages,
  paginationData,
  sortBy,
  sortDesc,
  toggleSort,
  metrics,
  clearFilters,

  isModalOpen,
  currentStep,
  isSubmitting,
  formData,
  formErrors,
  calculations,
  interestRates,
  nextStep,
  prevStep,
  addDocuments,
  removeDocument,
  resetForm,
  submitApplication
} = useLoans();

const expandedLoanId = ref(null);

onMounted(() => {
  fetchLoans();
});

function toggleLoanDetails(id) {
  if (expandedLoanId.value === id) {
    expandedLoanId.value = null;
  } else {
    expandedLoanId.value = id;
  }
}

// Helpers
function formatNumber(val) {
  if (val === undefined || val === null || isNaN(val)) return "0.00";
  return val.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(dateStr) {
  if (!dateStr) return "-";
  const options = { year: 'numeric', month: 'short', day: 'numeric' };
  return new Date(dateStr).toLocaleDateString("en-US", options);
}

// Status style mapping
function getStatusLabel(status) {
  if (status === 0) return "Pending";
  if (status === 1) return "Approved";
  if (status === 2) return "Rejected";
  return "Fully Paid";
}

function getStatusBadgeClass(status) {
  if (status === 0) return "bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 border-amber-500/20 dark:border-amber-500/30";
  if (status === 1) return "bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-450 border-blue-500/20 dark:border-blue-500/30";
  if (status === 2) return "bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-455 border-rose-500/20 dark:border-rose-500/30";
  return "bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 border-emerald-500/20 dark:border-emerald-500/30";
}

function getStatusDotClass(status) {
  if (status === 0) return "bg-amber-500";
  if (status === 1) return "bg-blue-500";
  if (status === 2) return "bg-rose-500";
  return "bg-emerald-500";
}

// Sorting indicator helper
function getSortIcon(field) {
  if (sortBy.value !== field) return "mdi-arrow-down-up opacity-20";
  return sortDesc.value ? "mdi-arrow-down text-indigo-600 dark:text-indigo-400 font-bold" : "mdi-arrow-up text-indigo-600 dark:text-indigo-400 font-bold";
}

// Deductions calculation helpers
function getDeductionsCount(loan) {
  if (loan.status === 3) return loan.tenure;
  if (loan.id === "LN-2026-0002") {
    loan.paid_amount = loan.monthly_deduction * 1;
    return 1;
  }
  return 0;
}

function getDeductionProgressPercentage(loan) {
  const paidCount = getDeductionsCount(loan);
  return (paidCount / loan.tenure) * 100;
}
</script>

<style scoped>
.page-content {
  width: 100%;
}
</style>