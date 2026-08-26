<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Toast Notification -->
    <transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="toastMessage"
        class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-slate-800 shadow-2xl rounded-2xl border border-slate-100 dark:border-slate-700 p-4 flex items-center gap-3"
      >
        <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/40 flex items-center justify-center text-teal-600 dark:text-teal-400 shrink-0">
          <i class="mdi mdi-checkbox-marked-circle text-xl"></i>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-xs font-black text-slate-800 dark:text-white">Action Completed</p>
          <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ toastMessage }}</p>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-white cursor-pointer"
          @click="toastMessage = ''"
        >
          <i class="mdi mdi-close text-base"></i>
        </button>
      </div>
    </transition>

    <!-- 1. Unified Header & Toolbar -->
    <ResolutionHeader
      :searchQuery="searchQuery"
      :selectedDepartment="departmentFilter"
      :selectedStatus="statusFilter"
      :selectedPeriodId="selectedPeriodId"
      :entriesPerPage="entriesPerPage"
      :payPeriods="payPeriods"
      :departmentOptions="departmentOptions"
      :isLoading="isLoading"
      @update:searchQuery="searchQuery = $event"
      @update:selectedDepartment="departmentFilter = String($event)"
      @update:selectedStatus="statusFilter = $event"
      @update:selectedPeriodId="selectedPeriodId = $event"
      @update:entriesPerPage="entriesPerPage = $event"
      @refresh="refresh"
      @print="print"
      @export-excel="exportToExcel('resolutionTable', 'Resolution_Report.xlsx')"
      @export-pdf="exportToPDF('resolutionTable', 'Resolution Report', 'Resolution_Report.pdf')"
      @open-waiver="isWaiverModalOpen = true"
      @reset="resetFilters"
    />

    <!-- 2. Statistics & KPI Grid Cards -->
    <ResolutionStats :statistics="(statistics as unknown as ResolutionStatistics)" />

    <!-- 3. Main Data Table Container (Drag-to-scroll, Skeleton, EmptyState, Pagination, Actions) -->
    <ResolutionTable
      :dataList="(dataList as unknown as ResolutionRecord[])"
      :isLoading="isLoading"
      :hasActiveFilters="hasActiveFilters"
      :paginationData="paginationData"
      :currentPage="currentPage"
      :totalPages="totalPages"
      @reset="resetFilters"
      @page-changed="handlePageChange"
      @review="openReviewModal"
      @view="openReviewModal"
    />

    <!-- 4. Review / Details Dispute Modal -->
    <ResolutionReviewModal
      :isOpen="isReviewModalOpen"
      :ticket="activeTicket"
      :isProcessing="isProcessingDecision"
      @close="isReviewModalOpen = false"
      @resolve="onResolveTicket"
    />

    <!-- 5. Manager Attendance Waiver Filing Modal -->
    <ResolutionWaiverModal
      :isOpen="isWaiverModalOpen"
      :teamEmployees="teamEmployees"
      :isSubmitting="isSubmittingWaiver"
      @close="isWaiverModalOpen = false"
      @submit="onSubmitWaiver"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { useManagementReports } from '../../composables/useManagementReports';
import type { ResolutionRecord, ResolutionStatistics, WaiverPayload } from '../../types/types.management_reports';
import ResolutionHeader from './components/ResolutionHeader.vue';
import ResolutionStats from './components/ResolutionStats.vue';
import ResolutionTable from './components/ResolutionTable.vue';
import ResolutionReviewModal from './components/ResolutionReviewModal.vue';
import ResolutionWaiverModal from './components/ResolutionWaiverModal.vue';

const {
  isLoading,
  dataList,
  statistics,
  payPeriods,
  selectedPeriodId,
  departmentOptions,
  teamEmployees,
  searchQuery,
  departmentFilter,
  statusFilter,
  entriesPerPage,
  currentPage,
  totalPages,
  paginationData,
  fetchPayPeriods,
  fetchDepartments,
  fetchTeamEmployees,
  fetchResolutions,
  resolveTicket,
  fileWaiver,
  exportToExcel,
  exportToPDF,
  print,
  resetFilters
} = useManagementReports();

// Active filters condition
const hasActiveFilters = computed(() => {
  return (
    searchQuery.value !== '' ||
    departmentFilter.value !== '' ||
    statusFilter.value !== 'all'
  );
});

// Review / Details Modal State
const isReviewModalOpen = ref(false);
const activeTicket = ref<ResolutionRecord | null>(null);
const isProcessingDecision = ref(false);

function openReviewModal(item: ResolutionRecord) {
  activeTicket.value = item;
  isReviewModalOpen.value = true;
}

// Waiver Modal State
const isWaiverModalOpen = ref(false);
const isSubmittingWaiver = ref(false);

// Toast Feedback State
const toastMessage = ref('');

function showToast(msg: string) {
  toastMessage.value = msg;
  setTimeout(() => {
    if (toastMessage.value === msg) {
      toastMessage.value = '';
    }
  }, 4000);
}

// Handle Ticket Resolution (Approve / Disapprove)
async function onResolveTicket(payload: { ticketId: number; status: number; comments: string }) {
  isProcessingDecision.value = true;
  try {
    const res = await resolveTicket(payload.ticketId, payload.status, payload.comments);
    isReviewModalOpen.value = false;
    showToast(res.message || (payload.status === 1 ? 'Dispute approved successfully.' : 'Dispute rejected.'));
    await fetchResolutions();
  } catch (err: any) {
    showToast(err?.response?.data?.message || 'Failed to resolve ticket.');
  } finally {
    isProcessingDecision.value = false;
  }
}

// Handle Direct Waiver Filing
async function onSubmitWaiver(payload: WaiverPayload) {
  isSubmittingWaiver.value = true;
  try {
    const res = await fileWaiver(payload);
    isWaiverModalOpen.value = false;
    showToast(res.message || 'Waiver successfully filed and approved.');
    await fetchResolutions();
  } catch (err: any) {
    showToast(err?.response?.data?.message || 'Failed to submit waiver.');
  } finally {
    isSubmittingWaiver.value = false;
  }
}

function handlePageChange(newPage: number) {
  currentPage.value = newPage;
}

function refresh() {
  fetchResolutions();
}

// Lifecycle Hooks & Watchers
let isInitialMount = true;

onMounted(async () => {
  fetchDepartments();
  fetchTeamEmployees();
  await fetchPayPeriods();
  await fetchResolutions();
  isInitialMount = false;
});

watch([searchQuery, departmentFilter, statusFilter, currentPage, selectedPeriodId, entriesPerPage], () => {
  if (!isInitialMount) {
    fetchResolutions();
  }
});
</script>