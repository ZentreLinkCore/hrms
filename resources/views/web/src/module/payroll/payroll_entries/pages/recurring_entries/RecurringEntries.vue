<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">
    <!-- Header Banner (Global Component) -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Payroll Entries', link: '/payroll/payroll-entries' },
        { label: 'Recurring Entries' }
      ]"
      title="Recurring Entries"
      description="Manage fixed, repeating payroll line items that apply every pay cycle."
      icon-class="mdi-repeat"
    />

    <!-- Quick Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Templates -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-text-box-multiple-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ totalTemplatesCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Total Templates</p>
        </div>
      </div>

      <!-- Active Earnings -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-arrow-up-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-emerald-600 dark:text-emerald-400 leading-tight font-mono">
            {{ activeEarningsCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Active Earnings</p>
        </div>
      </div>

      <!-- Active Deductions -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-arrow-down-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-rose-600 dark:text-rose-400 leading-tight font-mono">
            {{ activeDeductionsCount }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Active Deductions</p>
        </div>
      </div>

      <!-- Active Monthly Value -->
      <div class="flex items-center gap-3.5 p-4 bg-white/95 dark:bg-slate-800/95 rounded-2xl border border-slate-200/70 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ formatCurrency(totalActiveMonthlyAmount) }}
          </p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider truncate mt-0.5">Active Monthly Value</p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar Card -->
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 flex-1">
          <!-- Search Input -->
          <div class="relative w-full">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              type="text"
              v-model="searchQuery"
              placeholder="Search employee, ID, or item..."
              class="w-full pl-9 pr-8 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm search-input"
            />
            <button
              v-if="searchQuery"
              @click="searchQuery = ''"
              class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Target Pay Period Filter -->
          <div class="w-full">
            <CSelect
              v-model="selectedPeriodId"
              :options="periodFilterOptions"
              placeholder="Select Pay Period"
            />
          </div>

          <!-- Transaction Type Filter -->
          <div class="w-full">
            <CSelect
              v-model="selectedTransType"
              :options="transTypeFilterOptions"
              placeholder="All Transaction Items"
              clearable
            />
          </div>

          <!-- Kind Filter -->
          <div class="w-full">
            <CSelect
              v-model="selectedKind"
              :options="kindFilterOptions"
              placeholder="All Kinds"
              clearable
            />
          </div>

          <!-- Frequency Filter -->
          <div class="w-full">
            <CSelect
              v-model="selectedFrequency"
              :options="frequencyFilterOptions"
              placeholder="All Frequencies"
              clearable
            />
          </div>
        </div>

        <!-- Reset Button -->
        <button
          @click="resetFilters"
          class="px-3.5 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 transition-colors cursor-pointer shrink-0"
        >
          <i class="mdi mdi-restore text-sm"></i>
          <span>Reset</span>
        </button>
      </div>
    </div>

    <!-- Main Data Table Container Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[400px]">
      <!-- Table Sub-Header Banner -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Recurring Entry Templates
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ totalTemplatesCount }} templates
          </span>
        </div>

        <div class="flex items-center gap-2.5">
          <button
            type="button"
            @click="openGenerateModal"
            class="px-4 py-2 text-xs font-bold text-cyan-700 dark:text-cyan-300 bg-cyan-50 dark:bg-cyan-950/50 hover:bg-cyan-100 dark:hover:bg-cyan-900/60 border border-cyan-200 dark:border-cyan-800 rounded-xl transition-all flex items-center gap-2 cursor-pointer shadow-sm shrink-0"
          >
            <i class="mdi mdi-flash text-base text-cyan-600 dark:text-cyan-400"></i>
            <span>Generate for Period</span>
          </button>

          <button
            type="button"
            @click="openCreateModal"
            class="px-4 py-2 text-xs font-bold bg-cyan-600 hover:bg-cyan-700 text-white rounded-xl transition-all flex items-center gap-2 shadow-sm cursor-pointer shrink-0"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>New Recurring Entry</span>
          </button>
        </div>
      </div>

      <!-- Table / Skeleton / Empty State -->
      <TableSkeleton v-if="isLoading" :rows="5" :columns="8" class="p-4" />

      <EmptyState
        v-else-if="entries.length === 0"
        title="No Recurring Entries Found"
        description="No repeating payroll line items match your current filter criteria. Try adjusting filters or create a new recurring entry template."
        class="py-12"
      />

      <RecurringEntriesTable
        v-else
        :entries="entries"
        class="flex-1"
        @edit="openEditModal"
        @delete="promptDeleteEntry"
        @toggleActive="handleToggleActive"
      />

      <!-- Integrated Pagination Footer -->
      <div v-if="entries.length > 0" class="mt-auto px-5 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex justify-end">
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
      :formErrors="formErrors"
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

    <!-- Delete Confirmation Modal -->
    <Modal v-model:show="isDeleteModalOpen" dialogClass="max-w-md">
      <div class="p-6 space-y-4 text-center">
        <div class="w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto text-2xl">
          <i class="mdi mdi-delete-alert-outline"></i>
        </div>

        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Recurring Entry</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Are you sure you want to delete the recurring entry template for <strong class="text-slate-900 dark:text-slate-100">{{ entryToDelete?.employee_name }}</strong> ({{ entryToDelete?.transtype_name }})?
          </p>
          <p class="text-[11px] text-amber-600 dark:text-amber-400 font-medium mt-2 bg-amber-50 dark:bg-amber-950/40 p-2.5 rounded-lg border border-amber-200 dark:border-amber-800 text-left">
            <i class="mdi mdi-alert-outline mr-1"></i>
            This will also automatically remove any generated items belonging to this template from un-processed open pay periods.
          </p>
        </div>

        <div class="flex items-center justify-center gap-3 pt-2">
          <button
            type="button"
            @click="closeDeleteModal"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 rounded-lg transition-colors cursor-pointer"
          >
            Cancel
          </button>

          <button
            type="button"
            :disabled="isDeleting"
            @click="executeDeleteEntry"
            class="px-5 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-rose-600/20 cursor-pointer"
          >
            <i v-if="isDeleting" class="mdi mdi-loading mdi-spin"></i>
            <i v-else class="mdi mdi-delete"></i>
            <span>Yes, Delete Template</span>
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Modal from '@/src/components/Modal.vue';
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
  formErrors,
  isGenerateModalOpen,
  selectedPeriodId,
  generateResult,

  // Delete Modal
  isDeleteModalOpen,
  entryToDelete,
  isDeleting,
  promptDeleteEntry,
  closeDeleteModal,
  executeDeleteEntry,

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
  handleToggleActive,
  openGenerateModal,
  handleGenerateEntries,
  resetFilters,
} = useRecurringEntries();

const periodFilterOptions = computed(() => [
  ...periods.value.map((p) => ({
    value: p.id,
    label: `${p.period_name}${p.pay_process_status === 1 ? ' (Closed)' : ''}`,
  })),
]);

const transTypeFilterOptions = computed(() => [
  ...transactionTypes.value.map((t) => ({ value: t.id, label: `${t.name || t.description || t.code} [${t.code}]` })),
]);

const kindFilterOptions = [
  { value: 'earning', label: 'Earning' },
  { value: 'deduction', label: 'Deduction' },
];

const frequencyFilterOptions = [
  { value: 'every', label: 'Every Cutoff' },
  { value: 'monthly', label: 'Monthly' },
  { value: 'first_half', label: '1st Cutoff Only' },
  { value: 'second_half', label: '2nd Cutoff Only' },
];
</script>