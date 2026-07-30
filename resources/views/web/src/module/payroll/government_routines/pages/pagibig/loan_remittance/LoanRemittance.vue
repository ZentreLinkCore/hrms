<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Consolidating Pag-IBIG Short-Term Loan Remittance STLRF File..."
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
      title="Pag-IBIG Loan Remittance Report"
      description="Consolidated Pag-IBIG Multi-Purpose Loans (MPL) and Calamity Loans deducted from processed payroll. Generates official Pag-IBIG STLRF / MCRF remittance files."
      icon-class="mdi-bank-transfer"
    >
      <template #actions>
        <div class="flex items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-amber-300 backdrop-blur-sm border border-amber-500/30">
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            Pag-IBIG STLRF Compliant
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
            <i class="mdi mdi-calendar-range text-sm"></i>
            {{ periodMode === 'monthly' ? 'Monthly Mode' : 'Cutoff Mode' }}
          </span>
        </div>
      </template>
    </HeaderBanner>

    <!-- Main Pag-IBIG Data Table -->
    <LoanRemittanceTable
      :isLoading="isLoading"
      :loans="reportData?.loans || []"
      :totalItems="reportData?.total || 0"
      :currentPage="currentPage"
      :itemsPerPage="perPage"
      @page-changed="handlePageChange"
      @resetFilters="resetFilters"
    />

    <!-- Export Pag-IBIG STLRF File Modal -->
    <LoanRemittanceExportModal
      :isOpen="isExportModalOpen"
      :isExporting="isExporting"
      :selectedYear="selectedYear"
      activeCategory="Pag-IBIG"
      @close="isExportModalOpen = false"
      @export="handleExport"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import LoanRemittanceTable from '../../loan_remittance/components/LoanRemittanceTable.vue';
import LoanRemittanceExportModal from '../../loan_remittance/components/LoanRemittanceExportModal.vue';

import { useLoanRemittance } from '../../../composables/useLoanRemittance';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '#' },
  { label: 'Pag-IBIG', link: '/payroll/pag-ibig' },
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
  periodMode,
  selectedYear,
  selectedMonth,
  currentPage,
  perPage,
  reportData,
  fetchReport,
  handlePageChange,
  handleExport,
} = useLoanRemittance('government');

function resetFilters() {
  fetchReport();
  showToast('Pag-IBIG filters reset', 'info');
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