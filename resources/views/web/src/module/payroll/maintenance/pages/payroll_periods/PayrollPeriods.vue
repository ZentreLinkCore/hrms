<template>
  <div class="p-6 space-y-6">
    <!-- Header Banner Component -->
    <HeaderBanner
      portal="payroll"
      title="Payroll Periods & Annual Maintenance"
      description="Manage payroll cutoff schedules, payout dates, annual coverage periods, and process control gates"
      iconClass="mdi-calendar-clock"
      :breadcrumbs="[
        { label: 'Payroll Access' },
        { label: 'Maintenance' },
        { label: 'Payroll Periods' }
      ]"
    >
      <template #actions>
        <template v-if="activeTab === 'cutoff'">
          <button
            @click="openUploadModal"
            class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 active:bg-white/30 text-white font-semibold text-xs transition-all border border-white/20 flex items-center gap-2 shadow-sm backdrop-blur-md cursor-pointer"
          >
            <i class="mdi mdi-upload text-base"></i>
            <span>Import Excel</span>
          </button>

          <button
            @click="openCreateModal"
            class="px-4 py-2.5 rounded-xl bg-white text-cyan-900 hover:bg-cyan-50 active:bg-cyan-100 font-semibold text-xs transition-all flex items-center gap-2 shadow-md cursor-pointer"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Payroll Period</span>
          </button>
        </template>

        <template v-else-if="activeTab === 'annual'">
          <button
            @click="annual.openCreateModal"
            class="px-4 py-2.5 rounded-xl bg-white text-cyan-900 hover:bg-cyan-50 active:bg-cyan-100 font-semibold text-xs transition-all flex items-center gap-2 shadow-md cursor-pointer"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Annual Period</span>
          </button>
        </template>
      </template>
    </HeaderBanner>

    <!-- Tab Switcher Bar -->
    <div class="flex items-center gap-2 p-1.5 rounded-2xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/80 w-fit">
      <button
        @click="activeTab = 'cutoff'"
        :class="[
          'flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer',
          activeTab === 'cutoff'
            ? 'bg-white dark:bg-slate-900 text-cyan-600 dark:text-cyan-400 shadow-sm border border-slate-200/60 dark:border-slate-800'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        <i class="mdi mdi-calendar-clock text-base"></i>
        <span>Payroll Cutoff Periods</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] bg-cyan-100 dark:bg-cyan-950 text-cyan-700 dark:text-cyan-300 font-extrabold ml-1">
          {{ cutoffPagination.total }}
        </span>
      </button>

      <button
        @click="activeTab = 'annual'"
        :class="[
          'flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer',
          activeTab === 'annual'
            ? 'bg-white dark:bg-slate-900 text-cyan-600 dark:text-cyan-400 shadow-sm border border-slate-200/60 dark:border-slate-800'
            : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        <i class="mdi mdi-calendar-star text-base"></i>
        <span>Annual Pay Periods (13th Month / Year-End)</span>
        <span class="px-2 py-0.5 rounded-full text-[10px] bg-purple-100 dark:bg-purple-950 text-purple-700 dark:text-purple-300 font-extrabold ml-1">
          {{ annual.pagination.total }}
        </span>
      </button>
    </div>

    <!-- Notification Banners (Cutoff Tab) -->
    <template v-if="activeTab === 'cutoff'">
      <div
        v-if="successMessage"
        class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-xs text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm"
      >
        <div class="flex items-center gap-2.5">
          <i class="mdi mdi-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
          <span>{{ successMessage }}</span>
        </div>
        <button @click="clearMessages" class="text-emerald-600 dark:text-emerald-400 hover:opacity-80">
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
        <button @click="clearMessages" class="text-rose-600 dark:text-rose-400 hover:opacity-80">
          <i class="mdi mdi-close text-base"></i>
        </button>
      </div>

      <div
        v-if="warningMessage"
        class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 text-xs text-amber-800 dark:text-amber-200 flex items-center justify-between shadow-sm"
      >
        <div class="flex items-center gap-2.5">
          <i class="mdi mdi-alert text-lg text-amber-600 dark:text-amber-400"></i>
          <span>{{ warningMessage }}</span>
        </div>
        <button @click="clearMessages" class="text-amber-600 dark:text-amber-400 hover:opacity-80">
          <i class="mdi mdi-close text-base"></i>
        </button>
      </div>
    </template>

    <!-- Notification Banners (Annual Tab) -->
    <template v-else-if="activeTab === 'annual'">
      <div
        v-if="annual.successMessage.value"
        class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-xs text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm"
      >
        <div class="flex items-center gap-2.5">
          <i class="mdi mdi-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
          <span>{{ annual.successMessage.value }}</span>
        </div>
        <button @click="annual.successMessage.value = ''" class="text-emerald-600 dark:text-emerald-400 hover:opacity-80">
          <i class="mdi mdi-close text-base"></i>
        </button>
      </div>

      <div
        v-if="annual.errorMessage.value"
        class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-xs text-rose-800 dark:text-rose-200 flex items-center justify-between shadow-sm"
      >
        <div class="flex items-center gap-2.5">
          <i class="mdi mdi-alert-circle text-lg text-rose-600 dark:text-rose-400"></i>
          <span>{{ annual.errorMessage.value }}</span>
        </div>
        <button @click="annual.errorMessage.value = ''" class="text-rose-600 dark:text-rose-400 hover:opacity-80">
          <i class="mdi mdi-close text-base"></i>
        </button>
      </div>
    </template>

    <!-- TAB 1: CUTOFF PERIODS CONTENT -->
    <div v-show="activeTab === 'cutoff'" class="space-y-6">
      <!-- Filters Card -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
          <!-- Main Search Input -->
          <div class="relative md:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Search by period name, type, or date..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="filters.search"
              @click="filters.search = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Year Dropdown Filter -->
          <div>
            <CSelect
              v-model="filters.year"
              :options="yearOptions"
              placeholder="All Years"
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

        <!-- Entries per page -->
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
            <span>Showing {{ cutoffPagination.from }} to {{ cutoffPagination.to }} of {{ cutoffPagination.total }} records</span>
          </div>
        </div>
      </div>

      <!-- Data Table -->
      <PayrollPeriodsTable
        :rows="rows"
        :isLoading="isLoading"
        @edit="openEditModal"
        @delete="openDeleteModal"
      />

      <!-- Pagination -->
      <div class="flex items-center justify-end">
        <Pagination
          :data="cutoffPagination"
          :currentPage="cutoffPagination.currentPage"
          :totalPages="cutoffPagination.lastPage"
          :isLoading="isLoading"
          @page-changed="fetchList"
        />
      </div>
    </div>

    <!-- TAB 2: ANNUAL PERIODS CONTENT -->
    <div v-show="activeTab === 'annual'" class="space-y-6">
      <!-- Filters Card -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
          <!-- Main Search Input -->
          <div class="relative md:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="annual.filters.search"
              type="text"
              placeholder="Search by year or coverage dates..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="annual.filters.search"
              @click="annual.filters.search = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Year Dropdown Filter -->
          <div>
            <CSelect
              v-model="annual.filters.year"
              :options="annual.yearOptions"
              placeholder="All Years"
              :searchable="false"
              :clearable="true"
            />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect
              v-model="annual.filters.status"
              :options="annual.statusOptions"
              placeholder="All Statuses"
              :searchable="false"
              :clearable="true"
            />
          </div>
        </div>

        <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
          <div class="flex items-center gap-2">
            <span>Show</span>
            <select
              v-model="annual.filters.entries"
              class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
            >
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>
            <span>entries per page</span>
          </div>

          <span>Showing {{ annual.pagination.from }} to {{ annual.pagination.to }} of {{ annual.pagination.total }} annual records</span>
        </div>
      </div>

      <!-- Annual Data Table -->
      <AnnualPeriodsTable
        :rows="annual.rows.value"
        :isLoading="annual.isLoading.value"
        @edit="annual.openEditModal"
        @delete="annual.openDeleteModal"
      />

      <!-- Pagination -->
      <div class="flex items-center justify-end">
        <Pagination
          :data="annual.pagination"
          :currentPage="annual.pagination.currentPage"
          :totalPages="annual.pagination.lastPage"
          :isLoading="annual.isLoading.value"
          @page-changed="annual.fetchList"
        />
      </div>
    </div>

    <!-- Cutoff Modals -->
    <PayrollPeriodFormModal
      v-model:show="isFormModalOpen"
      :initialData="selectedRowForEdit"
      :isSaving="isSaving"
      :errorMessage="errorMessage"
      @submit="saveRow"
    />

    <PayrollPeriodUploadModal
      v-model:show="isUploadModalOpen"
      :isUploading="isUploading"
      @upload="uploadFile"
    />

    <Modal :show="isDeleteModalOpen" dialogClass="max-w-md" @update:show="isDeleteModalOpen = $event">
      <div class="p-6 space-y-4">
        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
          <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
            <i class="mdi mdi-alert-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Payroll Period</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Permanent action. Record will be removed.</p>
          </div>
        </div>

        <p class="text-xs text-slate-600 dark:text-slate-300">
          Are you sure you want to permanently delete
          <strong class="text-slate-900 dark:text-white font-semibold">'Period {{ selectedRowForDelete?.period }}'</strong>?
        </p>

        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="closeDeleteModal"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="isDeleting"
            @click="deleteRow"
            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2 cursor-pointer"
          >
            <i v-if="isDeleting" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ isDeleting ? 'Deleting...' : 'Delete' }}</span>
          </button>
        </div>
      </div>
    </Modal>

    <!-- Annual Modals -->
    <AnnualPeriodFormModal
      v-model:show="annual.isFormModalOpen.value"
      :initialData="annual.selectedRowForEdit.value"
      :isSaving="annual.isSaving.value"
      :errorMessage="annual.errorMessage.value"
      @submit="annual.saveRow"
    />

    <Modal :show="annual.isDeleteModalOpen.value" dialogClass="max-w-md" @update:show="annual.isDeleteModalOpen.value = $event">
      <div class="p-6 space-y-4">
        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400">
          <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center border border-rose-200 dark:border-rose-800/60">
            <i class="mdi mdi-alert-outline text-xl"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Delete Annual Period</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Permanent action. Annual record will be removed.</p>
          </div>
        </div>

        <p class="text-xs text-slate-600 dark:text-slate-300">
          Are you sure you want to permanently delete annual period for year
          <strong class="text-slate-900 dark:text-white font-semibold">'{{ annual.selectedRowForDelete.value?.year }}'</strong>?
        </p>

        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700/80">
          <button
            type="button"
            @click="annual.closeDeleteModal"
            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="annual.isDeleting.value"
            @click="annual.deleteRow"
            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 disabled:opacity-50 rounded-xl shadow-sm transition-colors flex items-center gap-2 cursor-pointer"
          >
            <i v-if="annual.isDeleting.value" class="mdi mdi-spin mdi-loading text-base"></i>
            <span>{{ annual.isDeleting.value ? 'Deleting...' : 'Delete' }}</span>
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import Modal from '@/src/components/Modal.vue';
import { usePayrollPeriods } from './composables/usePayrollPeriods';
import { useAnnualPeriods } from './composables/useAnnualPeriods';
import PayrollPeriodsTable from './components/PayrollPeriodsTable.vue';
import PayrollPeriodFormModal from './components/PayrollPeriodFormModal.vue';
import PayrollPeriodUploadModal from './components/PayrollPeriodUploadModal.vue';
import AnnualPeriodsTable from './components/AnnualPeriodsTable.vue';
import AnnualPeriodFormModal from './components/AnnualPeriodFormModal.vue';

const activeTab = ref<'cutoff' | 'annual'>('cutoff');

const {
  rows,
  isLoading,
  isSaving,
  isDeleting,
  isUploading,
  filters,
  pagination: cutoffPagination,
  isFormModalOpen,
  isUploadModalOpen,
  isDeleteModalOpen,
  selectedRowForEdit,
  selectedRowForDelete,
  errorMessage,
  successMessage,
  warningMessage,
  yearOptions,
  statusOptions,
  fetchList,
  clearMessages,
  openCreateModal,
  openEditModal,
  saveRow,
  openDeleteModal,
  closeDeleteModal,
  deleteRow,
  openUploadModal,
  uploadFile,
} = usePayrollPeriods();

const annual = useAnnualPeriods();

watch(activeTab, (newTab) => {
  if (newTab === 'annual' && annual.rows.value.length === 0) {
    annual.fetchList();
  }
});

onMounted(() => {
  fetchList();
});
</script>