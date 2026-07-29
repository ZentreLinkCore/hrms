<template>
  <div class="p-6 space-y-6">
    <!-- Header Banner Component -->
    <HeaderBanner
      portal="payroll"
      title="Chart of Accounts & SAP Codes"
      description="Manage master accounting codes and SAP GL mapping classifications for payroll accounting entries"
      iconClass="mdi-book-open-page-variant"
      :breadcrumbs="[
        { label: 'Payroll Access' },
        { label: 'Account Classification' },
        { label: 'Chart of Account' }
      ]"
    >
      <template #actions>
        <button
          @click="handleImportClick"
          class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 text-white font-semibold text-xs transition-all border border-white/20 flex items-center gap-2 shadow-sm backdrop-blur-md"
        >
          <i class="mdi mdi-upload text-base"></i>
          <span>Import Excel</span>
        </button>

        <button
          @click="handleAddClick"
          class="px-4 py-2.5 rounded-xl bg-white text-cyan-900 hover:bg-cyan-50 active:bg-cyan-100 font-semibold text-xs transition-all flex items-center gap-2 shadow-md"
        >
          <i class="mdi mdi-plus text-base"></i>
          <span>{{ activeTab === 'coa' ? 'Add Chart of Account' : 'Add SAP Code' }}</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- Polished Navigation Pill Tabs Bar -->
    <div class="bg-slate-100/80 dark:bg-slate-900/60 p-1.5 rounded-2xl border border-slate-200/60 dark:border-slate-800 flex items-center gap-1.5 w-fit">
      <button
        @click="activeTab = 'coa'"
        :class="[
          'px-5 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2.5 cursor-pointer',
          activeTab === 'coa'
            ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm border border-slate-200/80 dark:border-slate-700/80'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800/50'
        ]"
      >
        <div
          class="w-6 h-6 rounded-lg flex items-center justify-center text-xs transition-colors"
          :class="activeTab === 'coa' ? 'bg-cyan-100 dark:bg-cyan-950/80 text-cyan-600 dark:text-cyan-400' : 'bg-slate-200/60 dark:bg-slate-800 text-slate-500'"
        >
          <i class="mdi mdi-book-open-outline"></i>
        </div>
        <span>Chart of Accounts</span>
        <span
          class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold"
          :class="activeTab === 'coa' ? 'bg-cyan-50 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300' : 'bg-slate-200 dark:bg-slate-800 text-slate-500'"
        >
          {{ coaPagination.total }}
        </span>
      </button>

      <button
        @click="activeTab = 'sap'"
        :class="[
          'px-5 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2.5 cursor-pointer',
          activeTab === 'sap'
            ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-sm border border-slate-200/80 dark:border-slate-700/80'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/50 dark:hover:bg-slate-800/50'
        ]"
      >
        <div
          class="w-6 h-6 rounded-lg flex items-center justify-center text-xs transition-colors"
          :class="activeTab === 'sap' ? 'bg-cyan-100 dark:bg-cyan-950/80 text-cyan-600 dark:text-cyan-400' : 'bg-slate-200/60 dark:bg-slate-800 text-slate-500'"
        >
          <i class="mdi mdi-barcode-scan"></i>
        </div>
        <span>SAP Codes</span>
        <span
          class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold"
          :class="activeTab === 'sap' ? 'bg-cyan-50 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300' : 'bg-slate-200 dark:bg-slate-800 text-slate-500'"
        >
          {{ sapPagination.total }}
        </span>
      </button>
    </div>

    <!-- Alert / Notifications -->
    <div
      v-if="currentSuccessMessage"
      class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-xs text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm"
    >
      <div class="flex items-center gap-2.5">
        <i class="mdi mdi-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
        <span>{{ currentSuccessMessage }}</span>
      </div>
      <button @click="clearMessages" class="text-emerald-600 dark:text-emerald-400 hover:opacity-80">
        <i class="mdi mdi-close text-base"></i>
      </button>
    </div>

    <div
      v-if="currentErrorMessage"
      class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center justify-between shadow-sm"
    >
      <div class="flex items-center gap-2.5">
        <i class="mdi mdi-alert-circle text-lg text-rose-600 dark:text-rose-400"></i>
        <span>{{ currentErrorMessage }}</span>
      </div>
      <button @click="clearMessages" class="text-rose-600 dark:text-rose-400 hover:opacity-80">
        <i class="mdi mdi-close text-base"></i>
      </button>
    </div>

    <!-- TAB 1: CHART OF ACCOUNTS -->
    <div v-if="activeTab === 'coa'" class="space-y-6">
      <!-- Filters Card -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
          <!-- Main Search Input (like Transaction Types) -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="coaFilters.search"
              type="text"
              placeholder="Search by code, description, or type..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="coaFilters.search"
              @click="coaFilters.search = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- COA Description Dropdown Filter -->
          <div>
            <CSelect
              v-model="coaFilters.desc"
              :options="formattedCoaFilterOptions"
              placeholder="All Account Descriptions"
              :searchable="true"
              :clearable="true"
            />
          </div>

          <!-- Account Type Dropdown Filter -->
          <div>
            <CSelect
              v-model="coaFilters.type"
              :options="accountTypeFilterOptions"
              placeholder="All Account Types"
              :searchable="false"
              :clearable="true"
            />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect
              v-model="coaFilters.status"
              :options="statusOptions"
              placeholder="All Statuses"
              :searchable="false"
              :clearable="true"
            />
          </div>
        </div>

        <!-- Entries per page -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
          <div class="flex items-center gap-2">
            <span>Show</span>
            <select
              v-model="coaFilters.entries"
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
            <span>Showing {{ coaPagination.from }} to {{ coaPagination.to }} of {{ coaPagination.total }} records</span>
          </div>
        </div>
      </div>

      <!-- COA Table -->
      <ChartOfAccountTable
        :rows="coaRows"
        :isLoading="isCoaLoading"
        @edit="openCoaEditModal"
        @delete="openCoaDeleteModal"
      />

      <!-- Pagination -->
      <div class="flex items-center justify-end">
        <Pagination
          :data="coaPagination"
          :currentPage="coaPagination.currentPage"
          :totalPages="coaPagination.lastPage"
          :isLoading="isCoaLoading"
          @page-changed="fetchCoaList"
        />
      </div>

      <!-- Form Modal -->
      <ChartOfAccountFormModal
        v-model:show="isCoaFormModalOpen"
        :initialData="selectedCoaRowForEdit"
        :isSaving="isCoaSaving"
        @submit="saveCoaRow"
      />

      <!-- Upload Modal -->
      <ChartOfAccountUploadModal
        v-model:show="isCoaUploadModalOpen"
        :isUploading="isCoaUploading"
        :duplicates="coaUploadDuplicates"
        @upload="uploadCoaFile"
      />

      <!-- Delete Confirmation Modal -->
      <Modal :show="isCoaDeleteModalOpen" dialogClass="max-w-md" @update:show="isCoaDeleteModalOpen = $event">
        <div class="p-6 space-y-4">
          <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
            <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
              <i class="mdi mdi-alert-outline text-xl"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Chart of Account</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400">Permanent action. Record will be removed.</p>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300">
            Are you sure you want to permanently delete
            <strong class="text-slate-900 dark:text-white font-semibold">'{{ selectedCoaRowForDelete?.desc || selectedCoaRowForDelete?.code }}'</strong>?
            Associated SAP codes or transaction mappings linked to this account ID may be affected.
          </p>

          <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
            <button
              type="button"
              @click="closeCoaDeleteModal"
              class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
            >
              Cancel
            </button>
            <button
              type="button"
              :disabled="isCoaDeleting"
              @click="deleteCoaRow"
              class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
            >
              <i v-if="isCoaDeleting" class="mdi mdi-spin mdi-loading text-base"></i>
              <span>{{ isCoaDeleting ? 'Deleting...' : 'Delete' }}</span>
            </button>
          </div>
        </div>
      </Modal>
    </div>

    <!-- TAB 2: SAP CODES -->
    <div v-else-if="activeTab === 'sap'" class="space-y-6">
      <!-- Filters Card -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
          <!-- Main Search Input (like Transaction Types) -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="sapFilters.search"
              type="text"
              placeholder="Search by SAP code, description, or parent..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="sapFilters.search"
              @click="sapFilters.search = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Parent COA Filter Dropdown -->
          <div>
            <CSelect
              v-model="sapFilters.desc"
              :options="formattedParentCoaOptions"
              placeholder="All Parent Accounts"
              :searchable="true"
              :clearable="true"
            />
          </div>

          <!-- SAP Code Description Filter Dropdown -->
          <div>
            <CSelect
              v-model="sapFilters.sap_code"
              :options="formattedSapCodeOptions"
              placeholder="All SAP Descriptions"
              :searchable="true"
              :clearable="true"
            />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect
              v-model="sapFilters.status"
              :options="statusOptions"
              placeholder="All Statuses"
              :searchable="false"
              :clearable="true"
            />
          </div>
        </div>

        <!-- Entries per page -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
          <div class="flex items-center gap-2">
            <span>Show</span>
            <select
              v-model="sapFilters.entries"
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
            <span>Showing {{ sapPagination.from }} to {{ sapPagination.to }} of {{ sapPagination.total }} records</span>
          </div>
        </div>
      </div>

      <!-- SAP Table -->
      <SapCodeTable
        :rows="sapRows"
        :isLoading="isSapLoading"
        @edit="openSapEditModal"
        @delete="openSapDeleteModal"
      />

      <!-- Pagination -->
      <div class="flex items-center justify-end">
        <Pagination
          :data="sapPagination"
          :currentPage="sapPagination.currentPage"
          :totalPages="sapPagination.lastPage"
          :isLoading="isSapLoading"
          @page-changed="fetchSapList"
        />
      </div>

      <!-- Form Modal -->
      <SapCodeFormModal
        v-model:show="isSapFormModalOpen"
        :initialData="selectedSapRowForEdit"
        :coaOptions="sapCoaOptions"
        :isSaving="isSapSaving"
        @submit="saveSapRow"
      />

      <!-- Upload Modal -->
      <SapCodeUploadModal
        v-model:show="isSapUploadModalOpen"
        :isUploading="isSapUploading"
        :duplicates="sapUploadDuplicates"
        @upload="uploadSapFile"
      />

      <!-- Delete Confirmation Modal -->
      <Modal :show="isSapDeleteModalOpen" dialogClass="max-w-md" @update:show="isSapDeleteModalOpen = $event">
        <div class="p-6 space-y-4">
          <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
            <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
              <i class="mdi mdi-alert-outline text-xl"></i>
            </div>
            <div>
              <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete SAP Code</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400">Permanent action. Record will be removed.</p>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300">
            Are you sure you want to permanently delete SAP code
            <strong class="text-slate-900 dark:text-white font-semibold">'{{ selectedSapRowForDelete?.sapcodes || selectedSapRowForDelete?.desc }}'</strong>?
          </p>

          <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
            <button
              type="button"
              @click="closeSapDeleteModal"
              class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors"
            >
              Cancel
            </button>
            <button
              type="button"
              :disabled="isSapDeleting"
              @click="deleteSapRow"
              class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2"
            >
              <i v-if="isSapDeleting" class="mdi mdi-spin mdi-loading text-base"></i>
              <span>{{ isSapDeleting ? 'Deleting...' : 'Delete' }}</span>
            </button>
          </div>
        </div>
      </Modal>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Modal from '@/src/components/Modal.vue';
import { useChartOfAccount } from './composables/useChartOfAccount';
import { useSapCode } from './composables/useSapCode';
import ChartOfAccountTable from './components/ChartOfAccountTable.vue';
import ChartOfAccountFormModal from './components/ChartOfAccountFormModal.vue';
import ChartOfAccountUploadModal from './components/ChartOfAccountUploadModal.vue';
import SapCodeTable from './components/SapCodeTable.vue';
import SapCodeFormModal from './components/SapCodeFormModal.vue';
import SapCodeUploadModal from './components/SapCodeUploadModal.vue';

const activeTab = ref<'coa' | 'sap'>('coa');

const statusOptions = [
  { value: '', label: 'All Statuses' },
  { value: '1', label: 'Active' },
  { value: '0', label: 'Disabled' },
];

const accountTypeFilterOptions = [
  { value: '', label: 'All Account Types' },
  { value: 'Expense', label: 'Expense' },
  { value: 'Liability', label: 'Liability' },
  { value: 'Asset', label: 'Asset' },
  { value: 'Equity', label: 'Equity' },
  { value: 'Revenue', label: 'Revenue' },
];

const {
  rows: coaRows,
  isLoading: isCoaLoading,
  isSaving: isCoaSaving,
  isDeleting: isCoaDeleting,
  isUploading: isCoaUploading,
  coaFilterOptions,
  pagination: coaPagination,
  filters: coaFilters,
  isFormModalOpen: isCoaFormModalOpen,
  isUploadModalOpen: isCoaUploadModalOpen,
  isDeleteModalOpen: isCoaDeleteModalOpen,
  selectedRowForEdit: selectedCoaRowForEdit,
  selectedRowForDelete: selectedCoaRowForDelete,
  uploadDuplicates: coaUploadDuplicates,
  errorMessage: coaErrorMessage,
  successMessage: coaSuccessMessage,
  fetchList: fetchCoaList,
  openCreateModal: openCoaCreateModal,
  openEditModal: openCoaEditModal,
  saveRow: saveCoaRow,
  openDeleteModal: openCoaDeleteModal,
  closeDeleteModal: closeCoaDeleteModal,
  deleteRow: deleteCoaRow,
  openUploadModal: openCoaUploadModal,
  uploadFile: uploadCoaFile,
} = useChartOfAccount();

const {
  rows: sapRows,
  isLoading: isSapLoading,
  isSaving: isSapSaving,
  isDeleting: isSapDeleting,
  isUploading: isSapUploading,
  coaOptions: sapCoaOptions,
  sapCodeOptions,
  pagination: sapPagination,
  filters: sapFilters,
  isFormModalOpen: isSapFormModalOpen,
  isUploadModalOpen: isSapUploadModalOpen,
  isDeleteModalOpen: isSapDeleteModalOpen,
  selectedRowForEdit: selectedSapRowForEdit,
  selectedRowForDelete: selectedSapRowForDelete,
  uploadDuplicates: sapUploadDuplicates,
  errorMessage: sapErrorMessage,
  successMessage: sapSuccessMessage,
  fetchList: fetchSapList,
  openCreateModal: openSapCreateModal,
  openEditModal: openSapEditModal,
  saveRow: saveSapRow,
  openDeleteModal: openSapDeleteModal,
  closeDeleteModal: closeSapDeleteModal,
  deleteRow: deleteSapRow,
  openUploadModal: openSapUploadModal,
  uploadFile: uploadSapFile,
} = useSapCode();

const currentSuccessMessage = computed(() => {
  return activeTab.value === 'coa' ? coaSuccessMessage.value : sapSuccessMessage.value;
});

const currentErrorMessage = computed(() => {
  return activeTab.value === 'coa' ? coaErrorMessage.value : sapErrorMessage.value;
});

function clearMessages() {
  coaSuccessMessage.value = '';
  coaErrorMessage.value = '';
  sapSuccessMessage.value = '';
  sapErrorMessage.value = '';
}

const formattedCoaFilterOptions = computed(() =>
  coaFilterOptions.value.map((opt) => ({
    value: opt.id,
    label: opt.text,
  }))
);

const formattedParentCoaOptions = computed(() =>
  sapCoaOptions.value.map((opt) => ({
    value: opt.id,
    label: opt.text,
  }))
);

const formattedSapCodeOptions = computed(() =>
  sapCodeOptions.value.map((opt) => ({
    value: opt.id,
    label: opt.text,
  }))
);

function handleAddClick() {
  if (activeTab.value === 'coa') {
    openCoaCreateModal();
  } else {
    openSapCreateModal();
  }
}

function handleImportClick() {
  if (activeTab.value === 'coa') {
    openCoaUploadModal();
  } else {
    openSapUploadModal();
  }
}
</script>