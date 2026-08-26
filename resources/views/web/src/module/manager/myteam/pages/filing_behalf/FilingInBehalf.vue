<template>
  <div class="page-content p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState :is-visible="isSubmitting" message="Submitting on-behalf application…" />

    <!-- Header Area (Breadcrumbs + Manager Red Hero Banner) -->
    <HeaderBanner
      portal="manager"
      :breadcrumbs="breadcrumbs"
      title="Filing in Behalf"
      description="Submit shift changes, missed logs, overtime, official business trips, and leave applications on behalf of your team members."
      icon-class="mdi-account-edit-outline"
    >
      <template #actions>
        <!-- Refresh Button -->
        <button
          type="button"
          :disabled="isLoading"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md disabled:opacity-50"
          title="Refresh filings"
          @click="fetchRecentFilings()"
        >
          <i :class="['mdi mdi-refresh text-base', { 'animate-spin': isLoading }]"></i>
          <span>Refresh</span>
        </button>

        <div class="h-5 w-px bg-white/20 hidden sm:block"></div>

        <!-- Submit Application Button -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-white text-red-600 hover:bg-red-50 shadow-md transition-all active:scale-95 cursor-pointer"
          title="Submit new filing application"
          @click="openSubmitModal"
        >
          <i class="mdi mdi-plus-circle text-base"></i>
          <span>Submit Application</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- KPI Metrics Cards -->
    <FilingMetrics :stats="filingStats" />

    <!-- Full-Width Filing History Table Panel -->
    <section aria-labelledby="history-heading">
      <h2 id="history-heading" class="sr-only">Filing History</h2>
      <FilingHistoryPanel
        :filings="recentFilings"
        :departments-list="departmentsList"
        :is-loading="isLoading"
        @refresh="fetchRecentFilings"
        @cancel="handleCancelRequest"
      />
    </section>

    <!-- Reusable 2-Step Application Modal with Manager Theme -->
    <SubmitApplicationModal
      v-model:show="showSubmitModal"
      :employees="employees"
      :selected-employee="selectedEmployee"
      :selected-date="selectedDate"
      @update:selected-employee="selectedEmployee = $event"
      @proceed="handleManagerProceed"
    />

    <!-- Cancel Application Confirmation Modal (standard HRMS UI) -->
    <Modal :show="showCancelConfirmModal" @update:show="showCancelConfirmModal = $event" dialog-class="max-w-sm">
      <div class="p-5 text-center space-y-4">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200/60 dark:border-rose-800/40 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto text-2xl shadow-2xs">
          <i class="mdi mdi-alert-circle-outline"></i>
        </div>
        <div class="space-y-1">
          <h3 class="text-base font-black text-slate-800 dark:text-slate-100">Cancel Application?</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Are you sure you want to cancel this pending filing application?
          </p>
          <p v-if="itemToCancel" class="text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1">
            {{ itemToCancel.employee_name || itemToCancel.name || 'Team Member' }} · {{ itemToCancel.details || itemToCancel.date || '' }}
          </p>
        </div>
        <div class="flex items-center gap-3 pt-2">
          <button
            type="button"
            @click="showCancelConfirmModal = false"
            class="flex-1 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition-all cursor-pointer"
          >
            Keep Request
          </button>
          <button
            type="button"
            :disabled="isCancelling"
            @click="confirmCancelFiling"
            class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 active:scale-95 transition-all flex items-center justify-center gap-1.5 cursor-pointer"
          >
            <i v-if="isCancelling" class="mdi mdi-loading mdi-spin text-sm"></i>
            <span>{{ isCancelling ? 'Cancelling...' : 'Yes, Cancel' }}</span>
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useToast } from 'vue-toastification';

import HeaderBanner from '@/src/components/HeaderBanner.vue';
import FilingMetrics from './components/FilingMetrics.vue';
import FilingHistoryPanel from './components/FilingHistoryPanel.vue';
import SubmitApplicationModal from './components/SubmitApplicationModal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import Modal from '@/src/components/Modal.vue';

import { useFilingBehalf } from '../../composables/useFilingBehalf';
import { useMyTeamApi } from '../../api/myteam.api';
import type { FilingRecord } from '../../types/types.myteam';

const breadcrumbs = [
  { label: 'Manager Access', to: '/manager/dashboard' },
  { label: 'My Team' },
  { label: 'Filing in Behalf' },
];

const toast = useToast();
const api = useMyTeamApi();
const showSubmitModal = ref(false);

const showCancelConfirmModal = ref(false);
const itemToCancel = ref<FilingRecord | null>(null);
const isCancelling = ref(false);

const {
  isLoading,
  isSubmitting,
  departmentsList,
  employees,
  selectedEmployee,
  recentFilings,
  filingStats,
  selectedDate,
  cancelFiling,
  fetchRecentFilings,
} = useFilingBehalf();

const openSubmitModal = () => {
  showSubmitModal.value = true;
};

const handleManagerProceed = async (payload: any) => {
  if (!payload.submission) {
    toast.warning('Submission payload could not be generated.');
    return;
  }

  const emp = payload.employee || selectedEmployee.value;
  if (!emp) {
    toast.warning('Please select a team member.');
    return;
  }

  isSubmitting.value = true;
  try {
    const submitData: any = {
      emp_id: emp.empid || emp.id,
      idacct: emp.id,
      request_type: payload.type,
      data: payload.submission.data,
      items: payload.submission.data,
      additional: payload.submission.additional,
      startDate: payload.startDate,
      endDate: payload.endDate,
      remarks: payload.reason,
      file: payload.attachment || null,
    };

    const res = await api.submitFilingOnBehalf(submitData);
    if (res.success) {
      toast.success(res.message || 'Application submitted successfully on behalf of team member.');
      showSubmitModal.value = false;
      await fetchRecentFilings();
    } else {
      toast.error(res.message || 'Failed to submit application.');
    }
  } catch (err: any) {
    console.error('Error submitting application:', err);
    toast.error(err?.response?.data?.message || err?.message || 'Error submitting application.');
  } finally {
    isSubmitting.value = false;
  }
};

const handleCancelRequest = (target: number | FilingRecord) => {
  if (typeof target === 'object' && target !== null) {
    itemToCancel.value = target;
  } else {
    itemToCancel.value = recentFilings.value.find((f) => f.id === target) || null;
  }
  showCancelConfirmModal.value = true;
};

const confirmCancelFiling = async () => {
  if (!itemToCancel.value?.id) return;
  isCancelling.value = true;
  try {
    const res = await cancelFiling(itemToCancel.value.id, itemToCancel.value.request_type);
    if (res.success) {
      toast.info('Filing application has been cancelled.');
      showCancelConfirmModal.value = false;
      itemToCancel.value = null;
    } else {
      toast.error(res.message || 'Failed to cancel application.');
    }
  } catch (err: any) {
    toast.error(err?.message || 'Failed to cancel application.');
  } finally {
    isCancelling.value = false;
  }
};
</script>

<style scoped>
.page-content {
  width: 100%;
}
</style>
