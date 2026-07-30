<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Consolidating Loan Repayments & Remittance Records..."
      />
    </Teleport>

    <!-- Floating Feedback Toast -->
    <Transition name="fade">
      <div
        v-if="toastMessage"
        :class="[
          'fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold shadow-xl border backdrop-blur-md transition-all',
          toastMessage.type === 'success'
            ? 'bg-emerald-900/90 text-emerald-100 border-emerald-500/40'
            : toastMessage.type === 'error'
            ? 'bg-rose-900/90 text-rose-100 border-rose-500/40'
            : 'bg-cyan-900/90 text-cyan-100 border-cyan-500/40'
        ]"
      >
        <i
          :class="[
            'mdi text-lg',
            toastMessage.type === 'success'
              ? 'mdi-check-circle-outline text-emerald-400'
              : toastMessage.type === 'error'
              ? 'mdi-alert-circle-outline text-rose-400'
              : 'mdi-information-outline text-cyan-400'
          ]"
        ></i>
        <span>{{ toastMessage.text }}</span>
      </div>
    </Transition>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Loan Remittance Report"
      description="Consolidated statutory (SSS, Pag-IBIG), company, and cooperative loan repayments from processed payroll. Generates official agency upload files and deduction registers."
      icon-class="mdi-cash-register"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            Agency Compliant
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
            <i class="mdi mdi-calendar-range text-sm"></i>
            {{ periodMode === 'monthly' ? 'Monthly Mode' : 'Cutoff Mode' }}
          </span>
        </div>
      </template>
    </HeaderBanner>

    <!-- Summary Metrics Cards -->
    <LoanRemittanceSummaryCards
      :summary="reportData?.summary"
    />

    <!-- Filters & Toolbar Card -->
    <LoanRemittanceFilters
      v-model:activeCategory="activeCategory"
      v-model:selectedLoanTypeId="selectedLoanTypeId"
      v-model:periodMode="periodMode"
      v-model:selectedYear="selectedYear"
      v-model:selectedMonth="selectedMonth"
      v-model:selectedDepartment="selectedDepartment"
      v-model:searchQuery="searchQuery"
      v-model:perPage="perPage"
      :loanTypes="reportData?.loan_types || []"
      :departments="reportData?.departments || []"
      @openExportModal="isExportModalOpen = true"
      @resetFilters="resetFilters"
    />

    <!-- Main Data Table -->
    <LoanRemittanceTable
      :isLoading="isLoading"
      :loans="reportData?.loans || []"
      :totalItems="reportData?.total || 0"
      :currentPage="currentPage"
      :itemsPerPage="perPage"
      @page-changed="handlePageChange"
      @resetFilters="resetFilters"
    />

    <!-- Export Agency File Modal -->
    <LoanRemittanceExportModal
      :isOpen="isExportModalOpen"
      :isExporting="isExporting"
      :selectedYear="selectedYear"
      :activeCategory="activeCategory"
      @close="isExportModalOpen = false"
      @export="onExport"
    />
  </div>
</template>

<script setup>
import { ref } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import LoanRemittanceSummaryCards from './components/LoanRemittanceSummaryCards.vue';
import LoanRemittanceFilters from './components/LoanRemittanceFilters.vue';
import LoanRemittanceTable from './components/LoanRemittanceTable.vue';
import LoanRemittanceExportModal from './components/LoanRemittanceExportModal.vue';

import { useLoanRemittance } from '../../composables/useLoanRemittance';

const props = defineProps({
  defaultCategory: { type: String, default: 'all' },
  defaultLoanTypeId: { type: [Number, String], default: null }
});

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '#' },
  { label: 'Loan Remittance', active: true }
];

const toastMessage = ref(null);

function showToast(text, type = 'success') {
  toastMessage.value = { text, type };
  setTimeout(() => {
    toastMessage.value = null;
  }, 3500);
}

const {
  isLoading,
  isExporting,
  isExportModalOpen,
  activeCategory,
  selectedLoanTypeId,
  periodMode,
  selectedYear,
  selectedMonth,
  selectedDepartment,
  searchQuery,
  currentPage,
  perPage,
  reportData,
  fetchReport,
  handlePageChange,
  handleExport,
} = useLoanRemittance(props.defaultCategory, props.defaultLoanTypeId);

function resetFilters() {
  activeCategory.value = props.defaultCategory;
  selectedLoanTypeId.value = props.defaultLoanTypeId;
  periodMode.value = 'monthly';
  selectedYear.value = 2026;
  selectedMonth.value = 7;
  selectedDepartment.value = '';
  searchQuery.value = '';
  currentPage.value = 1;
  fetchReport({ page: 1 });
  showToast('Filters reset to default values', 'info');
}

async function onExport(format) {
  await handleExport(format);
  showToast(`Loan remittance report downloaded (${format.toUpperCase()})`, 'success');
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}
</style>
