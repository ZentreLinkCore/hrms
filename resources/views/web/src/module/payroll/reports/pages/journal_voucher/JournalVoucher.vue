<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Top Teleported Loading State for Exports -->
    <Teleport to="body">
      <LoadingState :is-visible="isExporting" :message="exportMessage" />
    </Teleport>

    <!-- 1. Header Banner -->
    <HeaderBanner
      portal="payroll"
      title="Journal Voucher (JV) & SAP Exporter"
      description="Consolidate processed payroll cutoff totals into double-entry accounting records (Debits & Credits) mapped by Chart of Accounts (COA) and SAP GL Codes for seamless SAP FI posting."
      iconClass="mdi-notebook-text"
      :breadcrumbs="[
        { label: 'Payroll Access' },
        { label: 'Reports' },
        { label: 'Journal Voucher' }
      ]"
    />

    <!-- 2. Metric Overview Cards -->
    <JvHeaderSummary :stats="summaryStats" />

    <!-- 3. Toolbar & Filters -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4 space-y-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Filters List -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search Input (Flex grow & fit) -->
          <div class="relative flex-1 min-w-[220px] max-w-md">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search JV number, reference..."
              class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-xs"
            />
          </div>

          <!-- Year Selector -->
          <div class="w-28 shrink-0">
            <c-select
              v-model="selectedYear"
              :options="yearOptions"
              placeholder="Year"
              :searchable="false"
            />
          </div>

          <!-- Period Selector -->
          <div class="w-full sm:w-80 grow min-w-[260px]">
            <c-select
              v-model="selectedPayPeriod"
              :options="periodOptions"
              placeholder="-- Select Pay Period --"
              clearable
            />
          </div>

          <!-- Status Selector -->
          <div class="w-40 shrink-0">
            <c-select
              v-model="selectedStatus"
              :options="statusOptions"
              placeholder="All Statuses"
              clearable
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer shrink-0"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Primary Action Button (Toolbar) -->
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            class="px-4 py-2 bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm hover:shadow-md cursor-pointer whitespace-nowrap"
            @click="openGenerateModal"
          >
            <i class="mdi mdi-notebook-plus text-base"></i>
            <span>Generate Journal Voucher</span>
          </button>
        </div>
      </div>
    </div>

    <!-- 4. Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">
      <!-- Loading Glass Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">
            Loading Journal Voucher Headers...
          </span>
        </div>
      </div>

      <!-- Card Sub-header -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Journal Voucher Postings Ledger
          </h5>
          <span class="bg-slate-200/65 dark:bg-slate-900 text-slate-650 dark:text-slate-450 px-2 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ totalItems }} headers
          </span>
        </div>
        <p class="text-[11px] text-slate-400 hidden sm:block">
          <i class="mdi mdi-information-outline"></i> Shift + Scroll or Drag horizontally to inspect complete ledger actions
        </p>
      </div>

      <!-- Table Component -->
      <JvTable
        :jvs="jvList"
        @view-detail="openDetailModal"
        @export-sap="handleExportSap"
        @export-excel="handleExportExcel"
      />

      <!-- Pagination Footer -->
      <div class="p-4 border-t border-slate-100 dark:border-slate-700/80 mt-auto">
        <Pagination
          :data="paginationData"
          :current-page="currentPage"
          :total-pages="totalPages"
          :is-loading="isLoading"
          @page-changed="handlePageChange"
        />
      </div>
    </div>

    <!-- 5. Detail Modal -->
    <JvDetailModal
      :is-open="isDetailModalOpen"
      :is-loading="isDetailLoading"
      :header="selectedJvHeader"
      :details="selectedJvDetails"
      @close="closeDetailModal"
      @export-sap="handleExportSap"
      @export-excel="handleExportExcel"
    />

    <!-- 6. Generate Modal -->
    <JvGenerateModal
      :is-open="isGenerateModalOpen"
      :is-generating="isGenerating"
      :eligible-runs="eligiblePayRuns"
      :selected-pay-run-id="selectedPayRunId"
      :form="generateForm"
      @close="closeGenerateModal"
      @select-run="(id) => (selectedPayRunId = id)"
      @submit="handleGenerateJv"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import JvHeaderSummary from './components/JvHeaderSummary.vue';
import JvTable from './components/JvTable.vue';
import JvDetailModal from './components/JvDetailModal.vue';
import JvGenerateModal from './components/JvGenerateModal.vue';

import { useJournalVoucher } from './composables/useJournalVoucher';

const {
  isLoading,
  isExporting,
  exportMessage,
  jvList,
  totalItems,
  currentPage,
  perPage,
  paginationData,
  totalPages,
  handlePageChange,

  // Filters
  searchQuery,
  selectedPayPeriod,
  selectedStatus,
  selectedYear,
  hasActiveFilters,
  yearOptions,
  periodOptions,
  statusOptions,
  summaryStats,

  // Modals
  isDetailModalOpen,
  isDetailLoading,
  selectedJvHeader,
  selectedJvDetails,
  openDetailModal,
  closeDetailModal,

  isGenerateModalOpen,
  isGenerating,
  eligiblePayRuns,
  selectedPayRunId,
  generateForm,
  openGenerateModal,
  closeGenerateModal,
  handleGenerateJv,

  // Handlers
  fetchJournalVouchers,
  resetFilters,
  handleExportExcel,
  handleExportSap,
} = useJournalVoucher();
</script>
