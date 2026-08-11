<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 bg-slate-50/50 dark:bg-slate-950/50 min-h-screen">

    <!-- 1. Global HeaderBanner Component -->
    <HeaderBanner
      portal="employee"
      :breadcrumbs="[
        { label: 'Compensation' },
        { label: 'Company Loans' }
      ]"
      title="Company Loans"
      description="Apply for company financial assistance, track amortization schedules, and monitor active repayment balances."
      iconClass="mdi-cash-multiple"
    >
      <template #actions>
        <button 
          type="button" 
          @click="isModalOpen = true"
          class="px-5 py-2.5 bg-white hover:bg-amber-50 active:bg-amber-100 text-amber-950 font-extrabold rounded-xl text-xs transition-all flex items-center gap-2 shadow-sm hover:shadow-md cursor-pointer border-none"
        >
          <i class="mdi mdi-plus text-base font-black"></i>
          <span>Apply for Loan</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- 2. Metrics Summary Dashboard -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

      <!-- Active Loan Balance -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-500/20 dark:border-amber-500/30">
          <i class="mdi mdi-currency-usd text-2xl font-bold"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight truncate">
            ₱{{ formatCurrency(metrics.activeBalance) }}
          </p>
          <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">
            Active Loan Balance
          </p>
        </div>
      </div>

      <!-- Estimated Monthly Amortization -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 border border-rose-500/20 dark:border-rose-500/30">
          <i class="mdi mdi-calendar-minus text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight truncate">
            ₱{{ formatCurrency(metrics.nextDeductionAmount) }}
          </p>
          <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">
            Monthly Amortization
          </p>
        </div>
      </div>

      <!-- Approved Loan Count -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20 dark:border-emerald-500/30">
          <i class="mdi mdi-checkbox-marked-circle-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ metrics.totalApprovedCount }}
          </p>
          <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">
            Approved Loans
          </p>
        </div>
      </div>

      <!-- Pending Applications -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs transition-all hover:shadow-md">
        <div class="w-11 h-11 rounded-xl bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0 border border-sky-500/20 dark:border-sky-500/30">
          <i class="mdi mdi-clock-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-xl font-black text-slate-900 dark:text-white leading-tight">
            {{ metrics.totalPendingCount }}
          </p>
          <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">
            Pending Review
          </p>
        </div>
      </div>

    </div>

    <!-- 3. Integrated Control Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-4">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search and filters -->
        <div class="flex flex-wrap items-center gap-3 flex-1">
          <!-- Search field -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
            <input
              type="text"
              v-model="searchInput"
              placeholder="Search loan ID or reason..."
              class="w-full pl-9 pr-8 py-2 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-all text-slate-800 dark:text-slate-100 placeholder-slate-400"
            />
            <button
              v-if="searchInput"
              @click="searchInput = ''"
              class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs border-none bg-transparent cursor-pointer"
            >
              <i class="mdi mdi-close-circle text-base"></i>
            </button>
          </div>

          <!-- Type filter dropdown using CSelect -->
          <div class="w-full sm:w-48">
            <CSelect
              v-model="selectedType"
              :options="typeFilterOptions"
              placeholder="All Loan Types"
              :clearable="true"
              :searchable="false"
            />
          </div>

          <!-- Status filter dropdown using CSelect -->
          <div class="w-full sm:w-44">
            <CSelect
              v-model="selectedStatus"
              :options="statusFilterOptions"
              placeholder="All Statuses"
              :clearable="true"
              :searchable="false"
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="searchInput || selectedStatus !== '' || selectedType !== ''"
            @click="clearFilters"
            class="px-3 py-2 text-xs font-bold text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/30 rounded-xl transition-all flex items-center gap-1.5 cursor-pointer border border-amber-200/60 dark:border-amber-900/40 bg-amber-50/50 dark:bg-amber-950/20"
          >
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Clear Filters</span>
          </button>
        </div>

        <!-- Pagination / record count summary -->
        <div class="text-xs font-bold text-slate-400 dark:text-slate-500 shrink-0">
          Showing {{ paginationData.from }} - {{ paginationData.to }} of {{ paginationData.total }} application(s)
        </div>
      </div>
    </div>

    <!-- 4. Loans History Grid / Drag-to-Scroll Table View -->
    <div class="relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs overflow-hidden flex-1 flex flex-col min-h-90">

      <!-- Existing Global LoadingState Component applied -->
      <LoadingState :isVisible="isLoading" message="Retrieving loan transactions..." :absolute="true" />

      <!-- Empty State -->
      <div v-if="!isLoading && filteredLoans.length === 0" class="flex-1 flex flex-col items-center justify-center py-16 px-6 text-center">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-900 text-slate-400 dark:text-slate-600 flex items-center justify-center mb-4">
          <i class="mdi mdi-bank-minus text-3xl"></i>
        </div>
        <h4 class="text-sm font-extrabold text-slate-800 dark:text-slate-200">No applications found</h4>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm">
          We couldn't find any loan application records matching your current search or filter criteria.
        </p>
        <div class="mt-4.5 flex gap-3">
          <button
            v-if="searchInput || selectedStatus !== '' || selectedType !== ''"
            @click="clearFilters"
            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            Clear Filters
          </button>
          <button
            @click="isModalOpen = true"
            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs rounded-xl transition-all cursor-pointer border-none shadow-sm shadow-amber-600/20"
          >
            Apply for Loan
          </button>
        </div>
      </div>

      <!-- Table View with Mouse Drag-to-Scroll Container -->
      <div
        v-else-if="!isLoading"
        ref="scrollContainerRef"
        class="overflow-x-auto flex-1 flex flex-col justify-between cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table class="w-full border-collapse text-left min-w-180">
          <thead>
            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 tracking-wider">

              <!-- Clickable Sorting Headers -->
              <th @click="toggleSort('id')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
                <div class="flex items-center gap-1">
                  <span>Transaction Reference</span>
                  <i class="mdi text-xs" :class="getSortIcon('id')"></i>
                </div>
              </th>

              <th @click="toggleSort('loan_type')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors">
                <div class="flex items-center gap-1">
                  <span>Loan Category</span>
                  <i class="mdi text-xs" :class="getSortIcon('loan_type')"></i>
                </div>
              </th>

              <th @click="toggleSort('amount_requested')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-right">
                <div class="flex items-center justify-end gap-1">
                  <span>Requested Amount</span>
                  <i class="mdi text-xs" :class="getSortIcon('amount_requested')"></i>
                </div>
              </th>

              <th @click="toggleSort('monthly_deduction')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-right">
                <div class="flex items-center justify-end gap-1">
                  <span>Monthly Amortization</span>
                  <i class="mdi text-xs" :class="getSortIcon('monthly_deduction')"></i>
                </div>
              </th>

              <th @click="toggleSort('status')" class="px-6 py-4 cursor-pointer hover:text-slate-700 dark:hover:text-slate-300 transition-colors text-center">
                <div class="flex items-center justify-center gap-1">
                  <span>Status</span>
                  <i class="mdi text-xs" :class="getSortIcon('status')"></i>
                </div>
              </th>

              <th class="px-6 py-4 text-center">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200/80 dark:divide-slate-700/80 text-xs font-semibold text-slate-700 dark:text-slate-300">
            <tr v-for="loan in paginatedLoans" :key="loan.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
              
              <!-- 1. Transaction Reference ID (Monospace statutory styling standard) -->
              <td class="px-6 py-4.5 whitespace-nowrap">
                <div class="font-mono text-xs font-bold text-amber-700 dark:text-amber-400 flex items-center gap-1.5">
                  <i class="mdi mdi-file-document-outline text-slate-400 shrink-0"></i>
                  <span>{{ loan.id }}</span>
                </div>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 block mt-0.5 font-sans">
                  Applied: {{ formatDate(loan.created_at) }}
                </span>
              </td>

              <!-- 2. Loan Category -->
              <td class="px-6 py-4.5 whitespace-nowrap">
                <span class="font-extrabold text-slate-800 dark:text-slate-100 block">{{ loan.loan_type }}</span>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 block mt-0.5">
                  Start Period: {{ formatDate(loan.start_date) }}
                </span>
              </td>

              <!-- 3. Requested Amount -->
              <td class="px-6 py-4.5 text-right font-black text-slate-900 dark:text-white whitespace-nowrap">
                ₱{{ formatCurrency(loan.amount_requested) }}
              </td>

              <!-- 4. Monthly Amortization -->
              <td class="px-6 py-4.5 text-right font-black text-amber-600 dark:text-amber-400 whitespace-nowrap">
                ₱{{ formatCurrency(loan.monthly_deduction) }}
              </td>

              <!-- 5. Status Badge (Using Global StatusBadge) -->
              <td class="px-6 py-4.5 text-center whitespace-nowrap">
                <StatusBadge :status="getMappedStatusKey(loan.status)" :customLabel="getStatusLabel(loan.status)" />
              </td>

              <!-- 6. Details Modal Trigger Action Button -->
              <td class="px-6 py-4.5 text-center whitespace-nowrap">
                <button
                  type="button"
                  @click.stop="openLoanDetailModal(loan)"
                  class="px-3.5 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/60 text-amber-700 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800/50 font-extrabold text-xs transition-all inline-flex items-center gap-1.5 cursor-pointer shadow-2xs hover:shadow-xs"
                  title="View Full Loan Details & Amortization Breakdown"
                >
                  <i class="mdi mdi-eye text-sm"></i>
                  <span>Details</span>
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Existing Global Pagination Component applied -->
        <div class="px-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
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
        class="w-13 h-13 rounded-full bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white flex items-center justify-center shadow-lg shadow-amber-600/30 cursor-pointer border-none"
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
      :dbLoanTypes="dbLoanTypes"
      :dbPayPeriods="dbPayPeriods"
      @next="nextStep"
      @prev="prevStep"
      @add-docs="addDocuments"
      @remove-doc="removeDocument"
      @reset="resetForm"
      @submit="submitApplication"
    />

    <!-- Loan Detail Schedule & Audit Modal -->
    <LoanDetailsModal
      :show="isDetailModalOpen"
      :loan="selectedLoanForDetail"
      @close="isDetailModalOpen = false"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from "vue";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoanApplicationModal from "../components/LoanApplicationModal.vue";
import LoanDetailsModal from "../components/LoanDetailsModal.vue";
import CSelect from "@/src/components/select/CSelect.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import Pagination from "@/src/components/Pagination.vue";
import { useLoans } from "../composables/useLoans";
import type { LoanRecord } from "../types/types.loans";

const {
  loans,
  dbLoanTypes,
  dbPayPeriods,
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

const expandedLoanId = ref<string | null>(null);
const scrollContainerRef = ref<HTMLElement | null>(null);

const selectedLoanForDetail = ref<LoanRecord | null>(null);
const isDetailModalOpen = ref(false);

function openLoanDetailModal(loan: LoanRecord) {
  selectedLoanForDetail.value = loan;
  isDetailModalOpen.value = true;
}

// CSelect filter options
const typeFilterOptions = computed(() => {
  const options = [{ value: "", label: "All Loan Types" }];
  Object.keys(interestRates || {}).forEach((type) => {
    options.push({ value: type, label: type });
  });
  return options;
});

const statusFilterOptions = [
  { value: "", label: "All Statuses" },
  { value: "0", label: "Pending" },
  { value: "1", label: "Approved" },
  { value: "2", label: "Rejected" },
  { value: "3", label: "Fully Paid" }
];

// Mouse Drag-to-Scroll for Table Container
let isMouseDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  const container = scrollContainerRef.value;
  if (!container) return;
  // Ignore clicks on buttons/inputs/links
  const target = e.target as HTMLElement;
  if (target.closest("button") || target.closest("a") || target.closest("input") || target.closest("select")) return;

  isMouseDown = true;
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;

  window.addEventListener("mousemove", onMouseMove);
  window.addEventListener("mouseup", stopDrag);
}

function onMouseMove(e: MouseEvent) {
  if (!isMouseDown || !scrollContainerRef.value) return;
  e.preventDefault();
  const x = e.pageX - scrollContainerRef.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  scrollContainerRef.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isMouseDown = false;
  window.removeEventListener("mousemove", onMouseMove);
  window.removeEventListener("mouseup", stopDrag);
}

onMounted(() => {
  fetchLoans();
});

onUnmounted(() => {
  stopDrag();
});

function toggleLoanDetails(id: string) {
  expandedLoanId.value = expandedLoanId.value === id ? null : id;
}

// Formatting helpers
function formatCurrency(val: any) {
  if (val === undefined || val === null || isNaN(val)) return "0.00";
  return Number(val).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(dateStr: string) {
  if (!dateStr) return "-";
  if (typeof dateStr === "string" && (dateStr.includes("–") || dateStr.includes("Paydate:"))) {
    return dateStr;
  }
  const d = new Date(dateStr);
  if (isNaN(d.getTime()) || d.getFullYear() <= 1970) return dateStr;
  const options: Intl.DateTimeFormatOptions = { year: 'numeric', month: 'short', day: 'numeric' };
  return d.toLocaleDateString("en-US", options);
}

// Status mapping helpers for StatusBadge and Labels
function getMappedStatusKey(status: number): string {
  if (status === 0) return "pending";
  if (status === 1) return "approved";
  if (status === 2) return "rejected";
  return "active"; // 3 = Fully Paid
}

function getStatusLabel(status: number): string {
  if (status === 0) return "Pending";
  if (status === 1) return "Approved";
  if (status === 2) return "Rejected";
  return "Fully Paid";
}

// Sorting indicator helper
function getSortIcon(field: string) {
  if (sortBy.value !== field) return "mdi-arrow-down-up opacity-25";
  return sortDesc.value ? "mdi-arrow-down text-amber-600 dark:text-amber-400 font-bold" : "mdi-arrow-up text-amber-600 dark:text-amber-400 font-bold";
}

// Deductions calculation helpers
function getDeductionsCount(loan: any) {
  if (loan.status === 3) return loan.tenure;
  if (loan.paid_amount && loan.monthly_deduction && loan.monthly_deduction > 0) {
    return Math.min(loan.tenure, Math.floor(loan.paid_amount / loan.monthly_deduction));
  }
  return 0;
}

function getRemainingBalance(loan: any) {
  if (loan.status === 3) return 0;
  const rate = loan.interest_rate || 0;
  const tenureMos = loan.tenure || 12;
  const totalRepayment = loan.amount_requested + (loan.amount_requested * (rate / 100) * (tenureMos / 12));
  const paid = loan.paid_amount || 0;
  return Math.max(0, totalRepayment - paid);
}

function getDeductionProgressPercentage(loan: any) {
  if (loan.status === 3) return 100;
  const rate = loan.interest_rate || 0;
  const tenureMos = loan.tenure || 12;
  const totalRepayment = loan.amount_requested + (loan.amount_requested * (rate / 100) * (tenureMos / 12));
  const paid = loan.paid_amount || 0;
  if (totalRepayment <= 0) return 0;
  return Math.min(100, Math.round((paid / totalRepayment) * 100));
}
</script>