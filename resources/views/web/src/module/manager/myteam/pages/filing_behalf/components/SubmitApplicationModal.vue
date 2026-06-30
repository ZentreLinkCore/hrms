<script setup>
import FilingFormPanel from './FilingFormPanel.vue';
import Modal from '@/src/components/Modal.vue';

defineProps({
  show: { type: Boolean, default: false },
  employees: { type: Array, default: () => [] },
  selectedEmployee: { type: Object, default: null },
  searchQuery: { type: String, default: '' },
  requestType: { type: String, required: true },
  reason: { type: String, default: '' },
  selectedDate: { type: Object, required: true },
  generatedEvents: { type: [Array, Object], default: () => [] },
  showGeneratedData: { type: Boolean, default: false },
  shiftsOption: { type: Array, default: () => [] },
  validationErrors: { type: Object, default: () => ({}) },
  isGenerating: { type: Boolean, default: false },
  isSubmitting: { type: Boolean, default: false },
  obtDestinationType: { type: String, default: 'Meeting' },
  obtDestinationLocation: { type: String, default: '' },
});

const emit = defineEmits([
  'update:show',
  'update:searchQuery',
  'update:selectedEmployee',
  'update:requestType',
  'update:reason',
  'update:selectedDate',
  'update:obtDestinationType',
  'update:obtDestinationLocation',
  'generate',
  'reset-preview',
  'submit',
  'clear',
  'cancel',
]);

const close = () => emit('update:show', false);
</script>

<template>
  <Modal
    :show="show"
    @update:show="close"
    dialogClass="w-full sm:max-w-2xl lg:max-w-3xl max-h-[92vh] sm:max-h-[88vh] flex flex-col overflow-hidden"
  >
    <!-- Modal chrome -->
    <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-linear-to-r from-teal-600 to-teal-500 shrink-0">
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <div class="min-w-0">
          <h2 id="submit-filing-title" class="text-base font-bold text-white truncate">
            Submit Application
          </h2>
          <p class="text-xs text-teal-100/90 truncate">File on behalf of a team member</p>
        </div>
      </div>
      <button
        type="button"
        class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 transition-colors shrink-0"
        aria-label="Close"
        @click="close"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <FilingFormPanel
      variant="modal"
      :employees="employees"
      :selected-employee="selectedEmployee"
      :search-query="searchQuery"
      :request-type="requestType"
      :reason="reason"
      :selected-date="selectedDate"
      :generated-events="generatedEvents"
      :show-generated-data="showGeneratedData"
      :shifts-option="shiftsOption"
      :validation-errors="validationErrors"
      :is-generating="isGenerating"
      :is-submitting="isSubmitting"
      :obt-destination-type="obtDestinationType"
      :obt-destination-location="obtDestinationLocation"
      @update:search-query="emit('update:searchQuery', $event)"
      @update:selected-employee="emit('update:selectedEmployee', $event)"
      @update:request-type="emit('update:requestType', $event)"
      @update:reason="emit('update:reason', $event)"
      @update:selected-date="emit('update:selectedDate', $event)"
      @update:obt-destination-type="emit('update:obtDestinationType', $event)"
      @update:obt-destination-location="emit('update:obtDestinationLocation', $event)"
      @generate="emit('generate')"
      @reset-preview="emit('reset-preview')"
      @submit="emit('submit')"
      @clear="emit('clear')"
      @cancel="close"
    />
  </Modal>
</template>
