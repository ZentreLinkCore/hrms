<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">
    <!-- Header Banner (Global Component) -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Payroll Entries', link: '/payroll/payroll-entries' },
        { label: 'Bonus Special' }
      ]"
      title="Bonus & Special Pay"
      description="Manage one-time incentives, 13th month pay, performance bonuses, and special pay adjustments."
      icon-class="mdi-gift-outline"
    />

    <!-- Quick Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Runs -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-format-list-bulleted-square text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ totalRuns }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Total Incentive Runs</p>
        </div>
      </div>

      <!-- Draft Runs Pool -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-timer-sand text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(totalDraftAmount) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">
            {{ totalDraftCount }} Draft Run(s) Pending
          </p>
        </div>
      </div>

      <!-- Posted Runs Pool -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-checkbox-marked-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(totalPostedAmount) }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">
            {{ totalPostedCount }} Posted Run(s)
          </p>
        </div>
      </div>

      <!-- Active Period Disbursed -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-sm font-bold text-slate-900 dark:text-white truncate">
            {{ payPeriodOptions.find(p => !p.is_closed)?.period_name || 'July 1-15, 2026' }}
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Target Pay Cutoff</p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Search & CSelect Filter Dropdowns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 flex-1">
          <!-- Text Search -->
          <div class="relative w-full">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="filters.search"
              type="search"
              placeholder="Search run name or type..."
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm search-input"
            />
          </div>

          <!-- Pay Period Filter (CSelect Global Component) -->
          <div class="w-full">
            <CSelect
              v-model="filters.idpayperiod"
              :options="payPeriodOptions.map(p => ({ value: p.id, label: p.period_name }))"
              placeholder="All Pay Periods"
              clearable
            />
          </div>

          <!-- Transaction Type Filter (CSelect Global Component) -->
          <div class="w-full">
            <CSelect
              v-model="filters.idtranstype"
              :options="transactionTypeOptions.map(tt => ({ value: tt.id, label: `${tt.name} (${tt.code})` }))"
              placeholder="All Transaction Types"
              clearable
            />
          </div>

          <!-- Status Filter (CSelect Global Component) -->
          <div class="w-full">
            <CSelect
              v-model="filters.status"
              :options="[
                { value: 0, label: 'Draft' },
                { value: 1, label: 'Posted' }
              ]"
              placeholder="All Statuses"
              clearable
            />
          </div>
        </div>

        <!-- Reset Button -->
        <button
          @click="resetFilters"
          class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-restore text-sm"></i>
          <span>Reset</span>
        </button>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[400px]">
      <!-- Table Sub-Header Banner with Action Button -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Bonus & Special Pay Runs
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ totalRuns }} batches
          </span>
        </div>

        <!-- Action Button beside Bonus & Special Pay Runs -->
        <button
          @click="openCreateModal"
          class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-2 cursor-pointer shrink-0"
        >
          <i class="mdi mdi-plus-circle text-base"></i>
          <span>Create Bonus Run</span>
        </button>
      </div>

      <!-- Bonus Runs Table Component -->
      <BonusRunsTable
        :runs="runs"
        :isLoading="isLoading"
        class="flex-1"
        @view="openDetailModal"
        @edit="openEditModal"
        @post="postRun"
        @delete="deleteRun"
      />

      <!-- Pagination Footer (Global Component) -->
      <div v-if="totalRuns > 0" class="mt-auto px-5 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
        <Pagination
          :data="{ from: paginationData.from, to: paginationData.to, total: paginationData.total }"
          :currentPage="paginationData.currentPage"
          :totalPages="paginationData.lastPage"
          :isLoading="isLoading"
          @page-changed="handlePageChange"
        />
      </div>
    </div>

    <!-- Create / Edit Form Modal -->
    <BonusRunFormModal
      v-model:show="isFormModalOpen"
      v-model:name="formName"
      v-model:idpayperiod="formIdPayPeriod"
      v-model:idtranstype="formIdTransType"
      v-model:kind="formKind"
      v-model:mode="formMode"
      v-model:defaultFixedAmount="formDefaultFixedAmount"
      :runId="formId"
      :isSaving="isSaving"
      :isFetchingCandidates="isFetchingCandidates"
      :payPeriods="payPeriodOptions"
      :transactionTypes="transactionTypeOptions"
      :departments="availableDepartments"
      :candidates="formCandidates"
      :selectedCandidateCount="selectedCandidateCount"
      :calculatedTotalAmount="calculatedFormTotalAmount"
      @save="saveRun"
      @applyFixedAmount="applyFixedAmountToAll"
    />

    <!-- Run Detail View Modal -->
    <BonusRunDetailModal
      v-model:show="isDetailModalOpen"
      :run="selectedRun"
      :entries="selectedRunEntries"
    />
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { useBonusSpecial } from './composables/useBonusSpecial';
import BonusRunsTable from './components/BonusRunsTable.vue';
import BonusRunFormModal from './components/BonusRunFormModal.vue';
import BonusRunDetailModal from './components/BonusRunDetailModal.vue';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  isSaving,
  isFetchingCandidates,
  runs,
  totalRuns,
  payPeriodOptions,
  transactionTypeOptions,
  filters,

  isFormModalOpen,
  isDetailModalOpen,
  selectedRun,
  selectedRunEntries,

  formId,
  formIdPayPeriod,
  formIdTransType,
  formName,
  formKind,
  formMode,
  formDefaultFixedAmount,
  formCandidates,
  availableDepartments,

  totalDraftAmount,
  totalDraftCount,
  totalPostedAmount,
  totalPostedCount,
  selectedCandidateCount,
  calculatedFormTotalAmount,
  paginationData,

  openCreateModal,
  openEditModal,
  openDetailModal,
  saveRun,
  postRun,
  deleteRun,
  applyFixedAmountToAll,
  handlePageChange,
  resetFilters,
} = useBonusSpecial();
</script>