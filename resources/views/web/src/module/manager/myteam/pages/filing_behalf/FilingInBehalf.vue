<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 gap-6 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <LoadingState :is-visible="isSubmitting" message="Submitting application…" />

    <FilingBehalfHeader :stats="filingStats">
      <template #actions>
        <button type="button"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-md shadow-teal-500/25 transition-all hover:shadow-lg hover:shadow-teal-500/30 shrink-0"
          @click="openSubmitModal">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Submit Application
        </button>
      </template>
    </FilingBehalfHeader>

    <!-- Full-width history -->
    <section aria-labelledby="history-heading">
      <h2 id="history-heading" class="sr-only">Filing History</h2>
      <FilingHistoryPanel :filings="recentFilings" :is-loading="isLoading" @refresh="fetchRecentFilings"
        @cancel="handleCancel" />
    </section>

    <!-- Submit modal -->
    <SubmitApplicationModal v-model:show="showSubmitModal" :employees="filteredEmployees"
      :selected-employee="selectedEmployee" :search-query="searchQuery" :request-type="requestType" :reason="reason"
      :selected-date="selectedDate" :generated-events="generatedEvents" :show-generated-data="showGeneratedData"
      :shifts-option="shiftsOption" :validation-errors="validationErrors" :is-generating="isSmallSpinner"
      :is-submitting="isSubmitting" :obt-destination-type="obtDestinationType"
      :obt-destination-location="obtDestinationLocation" @update:search-query="searchQuery = $event"
      @update:selected-employee="selectedEmployee = $event" @update:request-type="onRequestTypeChange"
      @update:reason="reason = $event" @update:selected-date="Object.assign(selectedDate, $event)"
      @update:obt-destination-type="obtDestinationType = $event"
      @update:obt-destination-location="obtDestinationLocation = $event" @generate="generateSchedule"
      @reset-preview="resetPreview" @submit="handleSubmit" @clear="resetFilingForm" />
  </main>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useToast } from 'vue-toastification';

import FilingBehalfHeader from './components/FilingBehalfHeader.vue';
import FilingHistoryPanel from './components/FilingHistoryPanel.vue';
import SubmitApplicationModal from './components/SubmitApplicationModal.vue';
import LoadingState from '@/src/components/LoadingState.vue';

import { useFilingBehalf } from '@/src/module/manager/myteam/script/useFilingBehalf';

const toast = useToast();
const showSubmitModal = ref(false);

const {
  isLoading,
  isSubmitting,
  isSmallSpinner,
  filteredEmployees,
  selectedEmployee,
  searchQuery,
  recentFilings,
  filingStats,
  requestType,
  reason,
  selectedDate,
  generatedEvents,
  showGeneratedData,
  shiftsOption,
  validationErrors,
  resetFilingForm,
  generateSchedule,
  submitForm,
  cancelFiling,
  fetchRecentFilings,
} = useFilingBehalf();

const obtDestinationType = ref('Meeting');
const obtDestinationLocation = ref('');

const openSubmitModal = () => {
  showSubmitModal.value = true;
};

const closeSubmitModal = () => {
  showSubmitModal.value = false;
};

watch(showSubmitModal, (open) => {
  if (!open) {
    obtDestinationLocation.value = '';
  }
});

const calculateOtHours = () => {
  if (!generatedEvents.value?.stime || !generatedEvents.value?.etime) return '0.00';
  const [sh, sm] = generatedEvents.value.stime.split(':').map(Number);
  const [eh, em] = generatedEvents.value.etime.split(':').map(Number);
  let diff = eh * 60 + em - (sh * 60 + sm);
  if (diff < 0) diff += 24 * 60;
  return (diff / 60).toFixed(2);
};

const onRequestTypeChange = (type) => {
  requestType.value = type;
  resetPreview();
};

const resetPreview = () => {
  showGeneratedData.value = false;
  generatedEvents.value = [];
};

const handleSubmit = async () => {
  if (requestType.value === 'ot') {
    generatedEvents.value.planhrs = calculateOtHours() + 'h';
  } else if (requestType.value === 'obt') {
    generatedEvents.value.type = obtDestinationType.value;
    generatedEvents.value.location = obtDestinationLocation.value;
    if (obtDestinationLocation.value) {
      reason.value = `Destination: ${obtDestinationLocation.value} (${obtDestinationType.value}). ${reason.value}`;
    }
  }

  const result = await submitForm();
  if (result.success) {
    toast.success('Request submitted successfully on behalf of team member.');
    obtDestinationLocation.value = '';
    closeSubmitModal();
  } else if (!result.validation) {
    toast.error(result.error || 'Failed to submit request.');
  }
};

const handleCancel = async (id) => {
  if (!confirm('Cancel this pending filing request?')) return;
  const res = await cancelFiling(id);
  if (res.success) {
    toast.info('Filing request has been cancelled.');
  }
};

onMounted(() => {
  fetchRecentFilings();
});
</script>
