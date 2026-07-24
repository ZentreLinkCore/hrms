<template>
  <div class="min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 p-4 md:p-6 space-y-6">
    <!-- Breadcrumb & Header Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
          <span class="hover:text-cyan-600 transition-colors">Payroll</span>
          <span>/</span>
          <span class="text-cyan-600 dark:text-cyan-400">Recurring Entries</span>
        </nav>
        <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-cyan-500 to-sky-600 flex items-center justify-center text-white text-base shadow-md shadow-cyan-500/20">
            <i class="mdi mdi-repeat"></i>
          </div>
          Recurring Entries
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Manage fixed, repeating payroll line items that apply every pay cycle.
        </p>
      </div>

      <!-- Header Action Buttons -->
      <div class="flex items-center gap-2.5">
        <button
          type="button"
          @click="openGenerateModal"
          class="px-4 py-2 text-xs font-bold text-cyan-700 dark:text-cyan-300 bg-cyan-50 dark:bg-cyan-950/50 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 border border-cyan-200 dark:border-cyan-800 rounded-xl transition-all flex items-center gap-2 cursor-pointer shadow-sm"
        >
          <i class="mdi mdi-flash text-cyan-600 dark:text-cyan-400"></i>
          Generate for Period
        </button>

        <button
          type="button"
          @click="openCreateModal"
          class="px-4 py-2 text-xs font-bold bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-xl transition-all flex items-center gap-2 shadow-md shadow-cyan-600/20 cursor-pointer"
        >
          <i class="mdi mdi-plus text-base"></i>
          New Recurring Entry
        </button>
      </div>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Templates -->
      <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Templates</span>
          <span class="text-2xl font-black text-slate-900 dark:text-white mt-1 font-mono block">
            {{ totalTemplatesCount }}
          </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800 flex items-center justify-center text-cyan-600 dark:text-cyan-400 text-2xl">
          <i class="mdi mdi-text-box-multiple-outline"></i>
        </div>
      </div>

      <!-- Active Earnings -->
      <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider block">Active Earnings</span>
          <span class="text-2xl font-black text-emerald-700 dark:text-emerald-300 mt-1 font-mono block">
            {{ activeEarningsCount }}
          </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-2xl">
          <i class="mdi mdi-arrow-up-circle-outline"></i>
        </div>
      </div>

      <!-- Active Deductions -->
      <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-semibold text-rose-600 dark:text-rose-400 uppercase tracking-wider block">Active Deductions</span>
          <span class="text-2xl font-black text-rose-700 dark:text-rose-300 mt-1 font-mono block">
            {{ activeDeductionsCount }}
          </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 flex items-center justify-center text-rose-600 dark:text-rose-400 text-2xl">
          <i class="mdi mdi-arrow-down-circle-outline"></i>
        </div>
      </div>

      <!-- Active Volume Amount -->
      <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex items-center justify-between">
        <div>
          <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Active Monthly Value</span>
          <span class="text-xl font-black text-slate-900 dark:text-white mt-1 font-mono block">
            {{ formatCurrency(totalActiveMonthlyAmount) }}
          </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/60 border border-purple-200 dark:border-purple-800 flex items-center justify-center text-purple-600 dark:text-purple-400 text-2xl">
          <i class="mdi mdi-cash-multiple"></i>
        </div>
      </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm space-y-3">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Search Input -->
        <div class="lg:col-span-2 relative">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Search employee, ID, or item..."
            class="w-full pl-9 pr-8 py-2 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition-all"
          />
          <button
            v-if="searchQuery"
            @click="searchQuery = ''"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
          >
            <i class="mdi mdi-close-circle text-sm"></i>
          </button>
        </div>

        <!-- Transaction Type Filter -->
        <div>
          <CSelect
            v-model="selectedTransType"
            :options="transTypeFilterOptions"
            placeholder="All Transaction Items"
          />
        </div>

        <!-- Kind Filter -->
        <div>
          <CSelect
            v-model="selectedKind"
            :options="kindFilterOptions"
            placeholder="All Kinds"
          />
        </div>

        <!-- Frequency Filter -->
        <div>
          <CSelect
            v-model="selectedFrequency"
            :options="frequencyFilterOptions"
            placeholder="All Frequencies"
          />
        </div>

        <!-- Active Status Filter -->
        <div class="flex items-center gap-2">
          <div class="flex-1">
            <CSelect
              v-model="selectedActive"
              :options="activeFilterOptions"
              placeholder="All Statuses"
            />
          </div>

          <button
            v-if="hasActiveFilters"
            @click="resetFilters"
            class="px-2.5 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 rounded-xl border border-rose-200 dark:border-rose-800 transition-colors shrink-0 cursor-pointer"
            title="Reset Filters"
          >
            <i class="mdi mdi-filter-off-outline text-base"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Table Section -->
    <div class="space-y-4">
      <TableSkeleton v-if="isLoading" :rows="5" :columns="8" />

      <EmptyState
        v-else-if="entries.length === 0"
        title="No Recurring Entries Found"
        description="No repeating payroll line items match your current filter criteria. Try adjusting filters or create a new recurring entry template."
      />

      <RecurringEntriesTable
        v-else
        :entries="entries"
        @edit="openEditModal"
        @delete="handleDeleteEntry"
        @toggleActive="handleToggleActive"
      />

      <!-- Pagination -->
      <div v-if="entries.length > 0" class="flex justify-end pt-2">
        <Pagination
          :data="{ from: paginationData.from, to: paginationData.to, total: paginationData.total }"
          :currentPage="paginationData.currentPage"
          :totalPages="paginationData.lastPage"
          :isLoading="isLoading"
          @page-changed="currentPage = $event"
        />
      </div>
    </div>

    <!-- Form Modal (Create / Edit) -->
    <RecurringEntryFormModal
      v-model:show="isFormModalOpen"
      :isSaving="isSaving"
      :isEditing="!!editingEntry"
      :formState="formState"
      :transactionTypes="transactionTypes"
      :employees="employees"
      :periods="periods"
      @save="handleSaveEntry"
    />

    <!-- Generate for Period Modal -->
    <GenerateForPeriodModal
      v-model:show="isGenerateModalOpen"
      v-model:selectedPeriodId="selectedPeriodId"
      :isGenerating="isGenerating"
      :periods="periods"
      :activeTemplatesCount="activeEarningsCount + activeDeductionsCount"
      :generateResult="generateResult"
      @generate="handleGenerateEntries"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRecurringEntries } from './composables/useRecurringEntries';
import RecurringEntriesTable from './components/RecurringEntriesTable.vue';
import RecurringEntryFormModal from './components/RecurringEntryFormModal.vue';
import GenerateForPeriodModal from './components/GenerateForPeriodModal.vue';
import { formatCurrency } from '@/src/utils/currency';

const {
  isLoading,
  isSaving,
  isGenerating,
  entries,
  totalItems,
  transactionTypes,
  employees,
  periods,

  // Filters
  searchQuery,
  selectedTransType,
  selectedKind,
  selectedFrequency,
  selectedActive,
  currentPage,
  perPage,

  // Modals & Form
  isFormModalOpen,
  editingEntry,
  formState,
  isGenerateModalOpen,
  selectedPeriodId,
  generateResult,

  // Metrics
  totalTemplatesCount,
  activeEarningsCount,
  activeDeductionsCount,
  totalActiveMonthlyAmount,
  paginationData,

  // Actions
  openCreateModal,
  openEditModal,
  handleSaveEntry,
  handleDeleteEntry,
  handleToggleActive,
  openGenerateModal,
  handleGenerateEntries,
  resetFilters,
} = useRecurringEntries();

const transTypeFilterOptions = computed(() => [
  { value: '', label: 'All Transaction Items' },
  ...transactionTypes.value.map((t) => ({ value: t.id, label: `${t.description} [${t.code}]` })),
]);

const kindFilterOptions = [
  { value: '', label: 'All Kinds' },
  { value: 'earning', label: 'Earning' },
  { value: 'deduction', label: 'Deduction' },
];

const frequencyFilterOptions = [
  { value: '', label: 'All Frequencies' },
  { value: 'every', label: 'Every Cutoff' },
  { value: 'monthly', label: 'Monthly' },
  { value: 'first_half', label: '1st Cutoff Only' },
  { value: 'second_half', label: '2nd Cutoff Only' },
];

const activeFilterOptions = [
  { value: '', label: 'All Statuses' },
  { value: '1', label: 'Active Only' },
  { value: '0', label: 'Inactive Only' },
];

const hasActiveFilters = computed(() => {
  return (
    searchQuery.value !== '' ||
    selectedTransType.value !== '' ||
    selectedKind.value !== '' ||
    selectedFrequency.value !== '' ||
    selectedActive.value !== ''
  );
});
</script>