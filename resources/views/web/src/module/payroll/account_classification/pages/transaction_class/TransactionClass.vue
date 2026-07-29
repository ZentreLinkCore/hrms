<template>
  <div class="p-6 space-y-6">
    <!-- Header Banner Component -->
    <HeaderBanner
      portal="payroll"
      title="Transaction Class"
      description="Group payroll transaction types into taxable/non-taxable earning/deduction classes"
      iconClass="mdi-format-list-bulleted-type"
      :breadcrumbs="[
        { label: 'Payroll Access' },
        { label: 'Account Classification' },
        { label: 'Transaction Class' }
      ]"
    >
      <template #actions>
        <button
          @click="openUploadModal"
          class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 text-white font-semibold text-xs transition-all border border-white/20 flex items-center gap-2 shadow-sm backdrop-blur-md"
        >
          <i class="mdi mdi-upload text-base"></i>
          <span>Import Excel</span>
        </button>

        <button
          @click="openCreateModal"
          class="px-4 py-2.5 rounded-xl bg-white text-cyan-900 hover:bg-cyan-50 active:bg-cyan-100 font-semibold text-xs transition-all flex items-center gap-2 shadow-md"
        >
          <i class="mdi mdi-plus text-base"></i>
          <span>Add Transaction Class</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- Alert / Notifications -->
    <div
      v-if="successMessage"
      class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-xs text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm"
    >
      <div class="flex items-center gap-2.5">
        <i class="mdi mdi-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
        <span>{{ successMessage }}</span>
      </div>
      <button @click="successMessage = ''" class="text-emerald-600 dark:text-emerald-400 hover:opacity-80">
        <i class="mdi mdi-close text-base"></i>
      </button>
    </div>

    <div
      v-if="errorMessage"
      class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center justify-between shadow-sm"
    >
      <div class="flex items-center gap-2.5">
        <i class="mdi mdi-alert-circle text-lg text-rose-600 dark:text-rose-400"></i>
        <span>{{ errorMessage }}</span>
      </div>
      <button @click="errorMessage = ''" class="text-rose-600 dark:text-rose-400 hover:opacity-80">
        <i class="mdi mdi-close text-base"></i>
      </button>
    </div>

    <!-- Filters & Toolbar Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
        <!-- Search -->
        <div class="relative lg:col-span-2">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
          <input
            v-model="filters.desc"
            type="text"
            placeholder="Search by code or description..."
            class="w-full h-10 pl-10 pr-4 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Tax Type Filter -->
        <div>
          <CSelect
            v-model="filters.istax"
            :options="taxTypeOptions"
            placeholder="All Tax Types"
            :searchable="false"
            :clearable="true"
          />
        </div>

        <!-- Transaction Type Filter -->
        <div>
          <CSelect
            v-model="filters.transtype"
            :options="transTypeOptions"
            placeholder="All Transaction Types"
            :searchable="false"
            :clearable="true"
          />
        </div>

        <!-- Status Filter -->
        <div>
          <CSelect
            v-model="filters.status"
            :options="statusOptions"
            placeholder="All Statuses"
            :searchable="false"
            :clearable="true"
          />
        </div>
      </div>

      <!-- Entries per page row -->
      <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
        <div class="flex items-center gap-2">
          <span>Show</span>
          <select
            v-model="filters.entries"
            class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span>entries per page</span>
        </div>

        <div>
          <span>Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} records</span>
        </div>
      </div>
    </div>

    <!-- Table Component -->
    <TransactionClassTable
      :rows="rows"
      :isLoading="isLoading"
      @edit="openEditModal"
      @delete="openDeleteModal"
    />

    <!-- Pagination -->
    <div class="flex items-center justify-end">
      <Pagination
        :data="pagination"
        :currentPage="pagination.currentPage"
        :totalPages="pagination.lastPage"
        :isLoading="isLoading"
        @page-changed="fetchList"
      />
    </div>

    <!-- Form Modal -->
    <TransactionClassFormModal
      v-model:show="isFormModalOpen"
      :initialData="selectedRowForEdit"
      :isSaving="isSaving"
      @submit="saveRow"
    />

    <!-- Upload Modal -->
    <TransactionClassUploadModal
      v-model:show="isUploadModalOpen"
      :isUploading="isUploading"
      :duplicates="uploadDuplicates"
      @upload="uploadFile"
    />

    <!-- Delete Confirmation Modal -->
    <Modal :show="isDeleteModalOpen" dialogClass="max-w-md" @update:show="isDeleteModalOpen = $event">
      <div class="p-6 space-y-4">
        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
          <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
            <i class="mdi mdi-alert-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Transaction Class</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">This action cannot be undone.</p>
          </div>
        </div>

        <p class="text-xs text-slate-600 dark:text-slate-300">
          Are you sure you want to delete
          <strong class="text-slate-900 dark:text-white font-semibold">'{{ selectedRowForDelete?.desc || selectedRowForDelete?.code }}'</strong>?
          Historical transaction mappings tied to this class may be affected.
        </p>

        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="closeDeleteModal"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="isDeleting"
            @click="deleteRow"
            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
          >
            <i v-if="isDeleting" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isDeleting ? 'Deleting...' : 'Delete' }}</span>
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { useTransactionClass } from './composables/useTransactionClass';
import TransactionClassTable from './components/TransactionClassTable.vue';
import TransactionClassFormModal from './components/TransactionClassFormModal.vue';
import TransactionClassUploadModal from './components/TransactionClassUploadModal.vue';
import Modal from '@/src/components/Modal.vue';

const taxTypeOptions = [
  { value: '', label: 'All Tax Types' },
  { value: '1', label: 'Taxable' },
  { value: '0', label: 'Non-Taxable' },
];

const transTypeOptions = [
  { value: '', label: 'All Transaction Types' },
  { value: '1', label: 'Earnings' },
  { value: '0', label: 'Deductions' },
];

const statusOptions = [
  { value: '', label: 'All Statuses' },
  { value: '1', label: 'Active' },
  { value: '0', label: 'Disabled' },
];

const {
  isLoading,
  isSaving,
  isDeleting,
  isUploading,
  rows,
  pagination,
  filters,
  isFormModalOpen,
  isUploadModalOpen,
  isDeleteModalOpen,
  selectedRowForEdit,
  selectedRowForDelete,
  uploadDuplicates,
  errorMessage,
  successMessage,
  fetchList,
  openCreateModal,
  openEditModal,
  saveRow,
  openDeleteModal,
  closeDeleteModal,
  deleteRow,
  openUploadModal,
  uploadFile,
} = useTransactionClass();
</script>