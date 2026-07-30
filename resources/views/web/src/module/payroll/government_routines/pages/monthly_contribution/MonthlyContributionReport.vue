<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Generating Consolidated Monthly Statutory Contribution & Remittance Report..."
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
      title="Monthly Statutory Contribution & Remittance Report"
      description="Consolidated monthly statutory remittance compliance report covering SSS (RA 11199), PhilHealth (RA 11223), and Pag-IBIG (HDMF Circular 460). Non-recomputing historical audit records directly from finalized payroll runs."
      icon-class="mdi-file-document-multiple-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              SSS, PHIC & HDMF Remittances
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-range text-sm"></i>
              {{ periodMode === 'monthly' ? 'Monthly Mode' : 'Cutoff Mode' }}
            </span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Summary Metrics Cards -->
    <MonthlyContributionSummaryCards
      :summary="reportData?.summary"
      :activeAgency="activeAgency"
    />

    <!-- Filters & Toolbar Card -->
    <MonthlyContributionFilters
      v-model:activeAgency="activeAgency"
      v-model:periodMode="periodMode"
      v-model:selectedYear="selectedYear"
      v-model:selectedMonth="selectedMonth"
      v-model:selectedDepartment="selectedDepartment"
      v-model:searchQuery="searchQuery"
      v-model:includeDraft="includeDraft"
      v-model:itemsPerPage="itemsPerPage"
      :departments="reportData?.departments || []"
      @openExport="isExportModalOpen = true"
      @resetFilters="resetFilters"
    />

    <!-- Multi-Agency Data Table -->
    <MonthlyContributionTable
      :isLoading="isLoading"
      :activeAgency="activeAgency"
      :employees="reportData?.employees || []"
      :summaryTotals="reportData?.summary || {}"
      :agencyTotals="reportData?.agency_breakdowns || {}"
      :totalItems="reportData?.total || 0"
      :currentPage="currentPage"
      :itemsPerPage="itemsPerPage"
      @page-changed="fetchReport"
      @resetFilters="resetFilters"
    />

    <!-- Export Remittance Files Modal -->
    <MonthlyContributionExportModal
      :isOpen="isExportModalOpen"
      :activeAgency="activeAgency"
      :selectedYear="selectedYear"
      @close="isExportModalOpen = false"
      @export="handleExport"
    />
  </div>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import MonthlyContributionSummaryCards from './components/MonthlyContributionSummaryCards.vue';
import MonthlyContributionFilters from './components/MonthlyContributionFilters.vue';
import MonthlyContributionTable from './components/MonthlyContributionTable.vue';
import MonthlyContributionExportModal from './components/MonthlyContributionExportModal.vue';

import { useMonthlyContribution } from '../../composables/useMonthlyContribution';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '/payroll/government-routines' },
  { label: 'Monthly Contribution Report', active: true }
];

const {
  isLoading,
  activeAgency,
  periodMode,
  selectedYear,
  selectedMonth,
  selectedDepartment,
  searchQuery,
  includeDraft,
  currentPage,
  itemsPerPage,
  isExportModalOpen,
  toastMessage,
  reportData,
  fetchReport,
  handleExport,
  resetFilters,
} = useMonthlyContribution('all');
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
