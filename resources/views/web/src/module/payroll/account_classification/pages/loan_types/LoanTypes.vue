<template>
  <div class="min-h-screen bg-slate-50/50 dark:bg-slate-900/50 p-4 sm:p-6 lg:p-8 space-y-6">
    <!-- Global UI Standard Loading Overlay -->
    <LoadingState
      :isVisible="isSaving || isUploading"
      :message="isUploading ? 'Uploading & processing loan types...' : 'Saving loan type record...'"
    />

    <!-- Breadcrumb Header -->
    <nav class="flex items-center gap-2 text-xs font-semibold tracking-wider text-slate-500 dark:text-slate-400 uppercase">
      <span>PAYROLL ACCESS</span>
      <i class="mdi mdi-chevron-right text-base text-slate-400"></i>
      <span>Account Classification</span>
      <i class="mdi mdi-chevron-right text-base text-slate-400"></i>
      <span class="text-cyan-600 dark:text-cyan-400">Loan Types</span>
    </nav>

    <!-- Top Hero Banner / Header -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-cyan-700 via-cyan-600 to-sky-600 text-white p-6 sm:p-8 shadow-lg shadow-cyan-900/10">
      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-medium text-cyan-100">
            <i class="mdi mdi-bank-outline text-sm"></i>
            Payroll Master Data
          </div>
          <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Loan Types</h1>
          <p class="text-sm text-cyan-100 max-w-2xl leading-relaxed">
            Manage government, company, and third-party loan deduction master types mapped to transaction codes for automated payroll amortization.
          </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <button
            @click="openUploadModal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 backdrop-blur-md border border-white/20 text-sm font-semibold text-white transition-all shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-upload text-lg"></i>
            <span>Import Excel</span>
          </button>

          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-cyan-800 hover:bg-cyan-50 active:bg-cyan-100 text-sm font-bold shadow-md transition-all cursor-pointer"
          >
            <i class="mdi mdi-plus-circle text-lg"></i>
            <span>Add Loan Type</span>
          </button>
        </div>
      </div>

      <!-- Decorative background blur shapes -->
      <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
      <div class="absolute right-48 -top-12 w-48 h-48 bg-cyan-400/20 rounded-full blur-xl pointer-events-none"></div>
    </div>

    <!-- Filter & Toolbar Bar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm border border-slate-200/60 dark:border-slate-700 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
      <!-- Search & Filters -->
      <div class="flex flex-wrap items-center gap-3 flex-1">
        <!-- Search Input -->
        <div class="relative flex-1 min-w-[220px]">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400"></i>
          <input
            v-model="filters.desc"
            type="text"
            placeholder="Search code or description..."
            class="w-full pl-10 pr-4 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all"
          />
        </div>

        <!-- Type Filter using CSelect -->
        <div class="w-full sm:w-48">
          <CSelect
            v-model="filters.type"
            :options="filterTypeOptions"
            placeholder="All Loan Types"
          />
        </div>

        <!-- Status Filter using CSelect -->
        <div class="w-full sm:w-40">
          <CSelect
            v-model="filters.status"
            :options="filterStatusOptions"
            placeholder="All Status"
          />
        </div>
      </div>

      <!-- Per Page / Entries Dropdown using CSelect -->
      <div class="flex items-center gap-2 self-end lg:self-center text-xs text-slate-500 dark:text-slate-400">
        <span>Show</span>
        <div class="w-24">
          <CSelect
            v-model="filters.entries"
            :options="entriesOptions"
          />
        </div>
        <span>entries</span>
      </div>
    </div>

    <!-- Data Table Component with Global TableSkeleton, EmptyState & StatusBadge -->
    <LoanTypesTable
      :items="items"
      :isLoading="isLoading"
      @edit="openEditModal"
      @delete="confirmDelete"
    />

    <!-- Global Pagination Component -->
    <div class="pt-2">
      <Pagination
        :data="paginator"
        :currentPage="paginator.current_page"
        :totalPages="paginator.last_page"
        :isLoading="isLoading"
        @page-changed="changePage"
      />
    </div>

    <!-- Form Modal (Create / Edit) -->
    <LoanTypesFormModal
      :show="isFormModalOpen"
      :item="selectedItem"
      :transactionTypes="transactionTypes"
      :isSaving="isSaving"
      :serverMessage="serverMessage"
      @close="closeFormModal"
      @save="handleSave"
    />

    <!-- Upload Modal -->
    <LoanTypesUploadModal
      :show="isUploadModalOpen"
      :isUploading="isUploading"
      :serverMessage="serverMessage"
      :duplicates="uploadDuplicates"
      @close="closeUploadModal"
      @upload="handleUpload"
    />

    <!-- Delete Confirmation Modal -->
    <Modal :show="isDeleteModalOpen" dialogClass="max-w-sm" @close="closeDeleteModal">
      <div class="p-6 text-center space-y-4">
        <div class="mx-auto w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center text-2xl">
          <i class="mdi mdi-alert-circle-outline"></i>
        </div>
        <div class="space-y-1">
          <h3 class="text-lg font-bold text-slate-900 dark:text-white">Delete Loan Type?</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Are you sure you want to delete <span class="font-bold text-slate-700 dark:text-slate-200">{{ selectedItem?.code }}</span>? This action cannot be undone.
          </p>
        </div>
        <div class="flex items-center justify-center gap-3 pt-2">
          <button
            @click="closeDeleteModal"
            class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            @click="handleDelete"
            class="px-5 py-2 text-sm font-semibold text-white bg-rose-600 hover:bg-rose-500 rounded-xl shadow-sm transition-colors cursor-pointer"
          >
            Delete
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import { useLoanTypes } from './composables/useLoanTypes';
import LoanTypesTable from './components/LoanTypesTable.vue';
import LoanTypesFormModal from './components/LoanTypesFormModal.vue';
import LoanTypesUploadModal from './components/LoanTypesUploadModal.vue';

const {
  isLoading,
  isSaving,
  isUploading,
  items,
  paginator,
  filters,
  transactionTypes,
  isFormModalOpen,
  isUploadModalOpen,
  isDeleteModalOpen,
  selectedItem,
  serverMessage,
  uploadDuplicates,
  changePage,
  openCreateModal,
  openEditModal,
  closeFormModal,
  handleSave,
  confirmDelete,
  closeDeleteModal,
  handleDelete,
  openUploadModal,
  closeUploadModal,
  handleUpload,
} = useLoanTypes();

const filterTypeOptions = [
  { value: '', label: 'All Loan Types' },
  { value: 1, label: 'Government' },
  { value: 2, label: 'Company' },
  { value: 3, label: 'Third Party' },
];

const filterStatusOptions = [
  { value: '', label: 'All Status' },
  { value: 1, label: 'Active' },
  { value: 0, label: 'Disabled' },
];

const entriesOptions = [
  { value: 10, label: '10' },
  { value: 20, label: '20' },
  { value: 30, label: '30' },
  { value: 50, label: '50' },
  { value: 100, label: '100' },
];
</script>