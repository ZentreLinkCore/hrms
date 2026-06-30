<script setup>
import { computed } from 'vue';
import EmployeeSearch from './EmployeeSearch.vue';
import ApplicationTypeTabs from './ApplicationTypeTabs.vue';
import SchedulePreview from './SchedulePreview.vue';

const props = defineProps({
  variant: { type: String, default: 'card' }, // 'card' | 'modal'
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

const navItems = [
  { tab: 'cs', label: 'Shift', icon: 'mdi-swap-horizontal', colorClass: 'bg-amber-100 dark:bg-amber-900/40', iconColor: 'text-amber-600 dark:text-amber-400' },
  { tab: 'aa', label: 'Missed Logs', icon: 'mdi-clock-alert-outline', colorClass: 'bg-teal-100 dark:bg-teal-900/40', iconColor: 'text-teal-600 dark:text-teal-400' },
  { tab: 'ot', label: 'Overtime', icon: 'mdi-clock-fast', colorClass: 'bg-purple-100 dark:bg-purple-900/40', iconColor: 'text-purple-600 dark:text-purple-400' },
  { tab: 'obt', label: 'OBT Trip', icon: 'mdi-briefcase-outline', colorClass: 'bg-indigo-100 dark:bg-indigo-900/40', iconColor: 'text-indigo-600 dark:text-indigo-400' },
];

const currentStep = computed(() => {
  if (!props.selectedEmployee) return 1;
  if (!props.showGeneratedData) return 2;
  return 3;
});

const previewTitle = computed(() => {
  const titles = { cs: 'Shift Schedule', aa: 'Time Adjustments', ot: 'Overtime Hours', obt: 'Trip Schedule' };
  return titles[props.requestType] || 'Schedule Preview';
});

const updateStartDate = (val) => {
  emit('update:selectedDate', { ...props.selectedDate, startDate: val });
};

const updateEndDate = (val) => {
  emit('update:selectedDate', { ...props.selectedDate, endDate: val });
};

const disableDate = (date) => {
  if (!props.selectedDate.startDate) return true;
  const start = new Date(props.selectedDate.startDate);
  start.setHours(0, 0, 0, 0);
  const cur = new Date(date);
  cur.setHours(0, 0, 0, 0);
  const diff = (cur - start) / (1000 * 3600 * 24);
  return diff < 0 || diff > 1;
};
</script>

<template>
  <div
    :class="[
      'flex flex-col overflow-hidden',
      variant === 'card' ? 'card h-full' : 'flex-1 min-h-0'
    ]"
  >
    <!-- Card-only header -->
    <div
      v-if="variant === 'card'"
      class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700 bg-linear-to-r from-slate-50/80 to-teal-50/30 dark:from-slate-900/20 dark:to-teal-950/10"
    >
      <div class="flex items-center justify-between gap-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Submit Application</h2>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">File timekeeping requests for a team member</p>
        </div>
        <div class="hidden sm:flex items-center gap-1">
          <div
            v-for="step in 3"
            :key="step"
            :class="[
              'w-8 h-1 rounded-full transition-colors',
              currentStep >= step ? 'bg-teal-500' : 'bg-slate-200 dark:bg-slate-700'
            ]"
          />
        </div>
      </div>
    </div>

    <!-- Modal step indicator -->
    <div
      v-else
      class="px-5 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/40 shrink-0"
    >
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
          <span :class="currentStep >= 1 ? 'text-teal-600 dark:text-teal-400' : ''">1. Employee</span>
          <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
          <span :class="currentStep >= 2 ? 'text-teal-600 dark:text-teal-400' : ''">2. Type & Dates</span>
          <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
          <span :class="currentStep >= 3 ? 'text-teal-600 dark:text-teal-400' : ''">3. Review</span>
        </div>
        <div class="flex items-center gap-1">
          <div
            v-for="step in 3"
            :key="step"
            :class="[
              'w-6 h-1 rounded-full transition-colors',
              currentStep >= step ? 'bg-teal-500' : 'bg-slate-200 dark:bg-slate-700'
            ]"
          />
        </div>
      </div>
    </div>

    <div class="p-5 md:p-6 space-y-6 flex-1 overflow-y-auto min-h-0">
      <!-- Step 1: Employee -->
      <section>
        <label class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
          <span class="w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400 flex items-center justify-center text-[10px] font-bold">1</span>
          Select Team Member
        </label>
        <EmployeeSearch
          :employees="employees"
          :selected-employee="selectedEmployee"
          :model-value="searchQuery"
          @update:model-value="emit('update:searchQuery', $event)"
          @select-employee="emit('update:selectedEmployee', $event)"
        />
        <p v-if="validationErrors.employee" class="text-xs font-medium text-rose-500 mt-1.5">{{ validationErrors.employee }}</p>
      </section>

      <!-- Step 2: Type -->
      <section>
        <label class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
          <span class="w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400 flex items-center justify-center text-[10px] font-bold">2</span>
          Application Type
        </label>
        <ApplicationTypeTabs
          :model-value="requestType"
          :items="navItems"
          @update:model-value="emit('update:requestType', $event)"
        />
      </section>

      <div class="h-px bg-slate-100 dark:bg-slate-800" />

      <!-- Step 3: Dates & preview -->
      <section class="space-y-4">
        <label class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <span class="w-5 h-5 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400 flex items-center justify-center text-[10px] font-bold">3</span>
          Date Range & Preview
        </label>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-500 mb-1.5">From</label>
            <v-date-picker
              :value="selectedDate.startDate"
              @update:value="updateStartDate"
              format="YYYY-MM-DD"
              valueType="format"
              placeholder="Select date"
              inputClass="tk-date-input"
            />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-500 mb-1.5">
              To {{ requestType === 'ot' ? '(max +1 day)' : '' }}
            </label>
            <v-date-picker
              :value="selectedDate.endDate"
              @update:value="updateEndDate"
              format="YYYY-MM-DD"
              valueType="format"
              placeholder="Select date"
              :disabled-date="requestType === 'ot' ? disableDate : null"
              inputClass="tk-date-input"
            />
          </div>
        </div>
        <p v-if="validationErrors.dateRange" class="text-xs font-medium text-rose-500">{{ validationErrors.dateRange }}</p>

        <SchedulePreview
          :request-type="requestType"
          :generated-events="generatedEvents"
          :show-generated-data="showGeneratedData"
          :shifts-option="shiftsOption"
          :is-generating="isGenerating"
          :preview-error="validationErrors.preview"
          :section-title="previewTitle"
          @generate="emit('generate')"
          @reset="emit('reset-preview')"
        />

        <!-- OBT fields -->
        <div v-if="requestType === 'obt'" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-medium text-slate-500 mb-1.5">Trip Type</label>
            <select
              :value="obtDestinationType"
              class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30"
              @change="emit('update:obtDestinationType', $event.target.value)"
            >
              <option value="Meeting">Meeting</option>
              <option value="Convention">Convention</option>
              <option value="Exhibitions">Exhibitions</option>
              <option value="Out of Town">Out of Town</option>
              <option value="Out of Country">Out of Country</option>
              <option value="Seminar">Seminar</option>
              <option value="Training">Training</option>
              <option value="Others">Others</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-500 mb-1.5">Destination</label>
            <input
              type="text"
              :value="obtDestinationLocation"
              placeholder="e.g. Client HQ, Manila"
              class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30"
              @input="emit('update:obtDestinationLocation', $event.target.value)"
            />
          </div>
        </div>

        <!-- Remarks -->
        <div>
          <label class="block text-xs font-medium text-slate-500 mb-1.5">Remarks / Reason</label>
          <textarea
            :value="reason"
            rows="3"
            placeholder="Provide details for this request…"
            class="w-full px-3 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 resize-none focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500"
            @input="emit('update:reason', $event.target.value)"
          />
          <p v-if="validationErrors.remarks" class="text-xs font-medium text-rose-500 mt-1.5">{{ validationErrors.remarks }}</p>
        </div>
      </section>
    </div>

    <!-- Footer actions -->
    <div class="p-4 md:p-5 border-t border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 flex items-center gap-2 sm:gap-3 shrink-0">
      <button
        v-if="variant === 'modal'"
        type="button"
        @click="emit('cancel')"
        class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
      >
        Cancel
      </button>
      <button
        type="button"
        @click="emit('clear')"
        :class="variant === 'modal' ? '' : 'flex-1'"
        class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
      >
        Clear
      </button>
      <button
        type="button"
        :disabled="isSubmitting"
        @click="emit('submit')"
        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-sm disabled:opacity-60 transition-colors"
      >
        <span v-if="isSubmitting" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ isSubmitting ? 'Submitting…' : 'Submit Application' }}
      </button>
    </div>
  </div>
</template>
