<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Consolidating BIR Monthly Income Tax Withheld (ITW) Records..."
      />
    </Teleport>

    <!-- Toast Notification -->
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
      title="BIR Monthly ITW (Income Tax Withheld) Summary Report"
      description="Consolidated monthly withholding tax summary retrieved directly from posted or finalized payrolls within the selected month. Verifies monthly withholding tax liabilities, tax reconciliation, and audit reports."
      icon-class="mdi-file-percent-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.15em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              BIR Monthly ITW
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.15em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-calendar-check text-sm"></i>
              {{ reportData?.summary?.reporting_period || 'Reporting Period' }}
            </span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Summary Metrics Cards -->
    <MonthlyITWSummaryCards :summary="reportData?.summary" />

    <!-- Filter & Controls Toolbar -->
    <MonthlyITWFilters
      v-model:selectedYear="selectedYear"
      v-model:selectedMonth="selectedMonth"
      v-model:selectedCompany="selectedCompany"
      v-model:selectedPayGroup="selectedPayGroup"
      v-model:selectedDepartment="selectedDepartment"
      v-model:searchQuery="searchQuery"
      v-model:includeDraft="includeDraft"
      v-model:itemsPerPage="itemsPerPage"
      :companies="reportData?.companies || []"
      :paygroups="reportData?.paygroups || []"
      :departments="reportData?.departments || []"
      @openExport="isExportModalOpen = true"
      @resetFilters="resetFilters"
    />

    <!-- Main Data Table -->
    <MonthlyITWTable
      :isLoading="isLoading"
      :employees="reportData?.data || []"
      :cutoffHeaders="reportData?.cutoff_headers || []"
      :summaryTotals="reportData?.summary"
      :totalItems="reportData?.pagination?.total || 0"
      :currentPage="currentPage"
      :itemsPerPage="itemsPerPage"
      :includeDraft="includeDraft"
      @page-changed="fetchReport"
      @openDetail="openDetailModal"
      @resetFilters="resetFilters"
    />

    <!-- Cutoff Transaction Detail Modal -->
    <MonthlyITWDetailModal
      :isOpen="isDetailModalOpen"
      :employee="selectedEmployeeForDetail"
      @close="closeDetailModal"
    />

    <!-- Statutory Export Remittance File Modal -->
    <MonthlyITWExportModal
      :isOpen="isExportModalOpen"
      :isExporting="isExporting"
      :selectedYear="selectedYear"
      :selectedMonth="selectedMonth"
      @close="isExportModalOpen = false"
      @export="onExportSubmit"
    />
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import MonthlyITWSummaryCards from './components/MonthlyITWSummaryCards.vue';
import MonthlyITWFilters from './components/MonthlyITWFilters.vue';
import MonthlyITWTable from './components/MonthlyITWTable.vue';
import MonthlyITWDetailModal from './components/MonthlyITWDetailModal.vue';
import MonthlyITWExportModal from './components/MonthlyITWExportModal.vue';

import { useBirMonthlyItw } from '../../../composables/useBirMonthlyItw';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '/payroll/government-routines' },
  { label: 'BIR Monthly ITW Summary', active: true },
];

const isExportModalOpen = ref(false);

const {
  isLoading,
  isExporting,
  toastMessage,
  selectedYear,
  selectedMonth,
  selectedCompany,
  selectedPayGroup,
  selectedDepartment,
  searchQuery,
  includeDraft,
  itemsPerPage,
  currentPage,
  reportData,
  selectedEmployeeForDetail,
  isDetailModalOpen,
  fetchReport,
  resetFilters,
  openDetailModal,
  closeDetailModal,
  handleExport,
} = useBirMonthlyItw();

function onExportSubmit(format: 'excel' | 'pdf' | 'csv') {
  isExportModalOpen.value = false;
  handleExport(format);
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