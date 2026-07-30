<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Consolidating SSS Loan Repayments & ML2 Remittance File..."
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
      title="SSS Loan Remittance Report"
      description="Consolidated SSS Salary Loans (SSS-SAL) and SSS Calamity Loans (SSS-CAL) deducted from processed payroll. Generates official SSS ML2 Electronic Media Files."
      icon-class="mdi-card-account-details-outline"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            SSS ML2 Compliant
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
            <i class="mdi mdi-calendar-range text-sm"></i>
            {{ periodMode === 'monthly' ? 'Monthly Mode' : 'Cutoff Mode' }}
          </span>
        </div>
      </template>
    </HeaderBanner>

    <!-- Summary Metrics Cards -->
    <SssLoanRemittanceSummaryCards :summary="reportData?.summary" />

    <!-- SSS Filters Card -->
    <SssLoanRemittanceFilters
      v-model:selectedSssLoanType="selectedSssLoanType"
      v-model:periodMode="periodMode"
      v-model:selectedYear="selectedYear"
      v-model:selectedMonth="selectedMonth"
      v-model:selectedDepartment="selectedDepartment"
      v-model:searchQuery="searchQuery"
      v-model:itemsPerPage="itemsPerPage"
      :departments="reportData?.departments || []"
      @openExportModal="isExportModalOpen = true"
      @resetFilters="resetFilters"
    />

    <!-- Main SSS Loan Data Table -->
    <LoanRemittanceTable
      :isLoading="isLoading"
      :loans="reportData?.loans || []"
      :totalItems="reportData?.total || 0"
      :currentPage="currentPage"
      :itemsPerPage="itemsPerPage"
      @page-changed="handlePageChange"
      @resetFilters="resetFilters"
    />

    <!-- Export SSS ML2 Media File Modal -->
    <LoanRemittanceExportModal
      :isOpen="isExportModalOpen"
      :isExporting="isExporting"
      :selectedYear="selectedYear"
      activeCategory="SSS"
      @close="isExportModalOpen = false"
      @export="handleExport"
    />
  </div>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import SssLoanRemittanceSummaryCards from './components/SssLoanRemittanceSummaryCards.vue';
import SssLoanRemittanceFilters from './components/SssLoanRemittanceFilters.vue';
import LoanRemittanceTable from '../../loan_remittance/components/LoanRemittanceTable.vue';
import LoanRemittanceExportModal from '../../loan_remittance/components/LoanRemittanceExportModal.vue';

import { useSssLoanRemittance } from './composables/useSssLoanRemittance';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '#' },
  { label: 'SSS', link: '/payroll/sss' },
  { label: 'Loan Remittance', active: true }
];

const {
  isLoading,
  isExporting,
  isExportModalOpen,
  toastMessage,
  selectedSssLoanType,
  periodMode,
  selectedYear,
  selectedMonth,
  selectedDepartment,
  searchQuery,
  currentPage,
  itemsPerPage,
  reportData,
  fetchReport,
  handlePageChange,
  resetFilters,
  handleExport,
} = useSssLoanRemittance();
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