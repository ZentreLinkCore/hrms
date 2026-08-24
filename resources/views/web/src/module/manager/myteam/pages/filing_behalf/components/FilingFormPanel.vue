<template>
  <div
    :class="[
      'flex flex-col overflow-hidden',
      variant === 'card' ? 'bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs h-full' : 'flex-1 min-h-0'
    ]"
  >
    <!-- Card-only header -->
    <div
      v-if="variant === 'card'"
      class="p-5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20"
    >
      <div class="flex items-center justify-between gap-4">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Submit Application</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">File timekeeping requests on behalf of team members</p>
        </div>
        <div class="hidden sm:flex items-center gap-1.5">
          <div
            v-for="step in 3"
            :key="step"
            :class="[
              'w-7 h-1.5 rounded-full transition-colors',
              currentStep >= step ? 'bg-red-500' : 'bg-slate-200 dark:bg-slate-700'
            ]"
          />
        </div>
      </div>
    </div>

    <!-- Modal Step Indicator -->
    <div
      v-else
      class="px-5 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/40 shrink-0"
    >
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-400 dark:text-slate-500">
          <span :class="currentStep >= 1 ? 'text-red-600 dark:text-red-400' : ''">1. Member</span>
          <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600"></i>
          <span :class="currentStep >= 2 ? 'text-red-600 dark:text-red-400' : ''">2. Type & Dates</span>
          <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600"></i>
          <span :class="currentStep >= 3 ? 'text-red-600 dark:text-red-400' : ''">3. Review</span>
        </div>
        <div class="flex items-center gap-1">
          <div
            v-for="step in 3"
            :key="step"
            :class="[
              'w-6 h-1.5 rounded-full transition-colors',
              currentStep >= step ? 'bg-red-500' : 'bg-slate-200 dark:bg-slate-700'
            ]"
          />
        </div>
      </div>
    </div>

    <div class="p-5 md:p-6 space-y-5 flex-1 overflow-y-auto min-h-0 scrollbar-thin">
      <!-- Step 1: Employee Selection -->
      <section class="space-y-2">
        <label class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <span class="w-5 h-5 rounded-full bg-red-100 dark:bg-red-950/50 text-red-700 dark:text-red-400 flex items-center justify-center text-[10px] font-bold">1</span>
          Select Team Member
        </label>
        <EmployeeSearch
          :employees="employees"
          :selected-employee="selectedEmployee"
          :model-value="searchQuery"
          @update:model-value="$emit('update:searchQuery', $event)"
          @select-employee="onSelectEmployee"
        />
        <p v-if="validationErrors.employee" class="text-xs font-bold text-rose-500 flex items-center gap-1">
          <i class="mdi mdi-alert-circle text-sm"></i>
          {{ validationErrors.employee }}
        </p>
      </section>

      <!-- Step 2: Application Type -->
      <section class="space-y-2">
        <label class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <span class="w-5 h-5 rounded-full bg-red-100 dark:bg-red-950/50 text-red-700 dark:text-red-400 flex items-center justify-center text-[10px] font-bold">2</span>
          Application Type
        </label>
        <ApplicationTypeTabs
          :model-value="requestType"
          :items="navItems"
          @update:model-value="$emit('update:requestType', $event)"
        />
      </section>

      <!-- Leave Credit Selector (Only for Leaves) -->
      <section v-if="requestType === 'leave'" class="space-y-2.5">
        <div class="flex items-center justify-between">
          <label class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
            <i class="mdi mdi-calendar-multiselect text-teal-600 dark:text-teal-400 text-sm"></i>
            Leave Type & Credits
          </label>
          <span v-if="selectedEmployee" class="text-[11px] font-semibold text-slate-400">
            Available balances for {{ selectedEmployee.fullname }}
          </span>
        </div>

        <div v-if="isLoadingLeaveCredits" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <div v-for="n in 2" :key="n" class="h-16 rounded-xl bg-slate-100 dark:bg-slate-800 animate-pulse"></div>
        </div>

        <div v-else-if="leaveCredits.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <button
            v-for="credit in leaveCredits"
            :key="credit.idleave"
            type="button"
            @click="$emit('update:selectedLeaveCredit', credit)"
            :class="[
              'flex items-center justify-between p-3 rounded-xl border text-left transition-all cursor-pointer',
              selectedLeaveCredit?.idleave === credit.idleave
                ? 'bg-teal-50/80 dark:bg-teal-950/30 border-teal-500 ring-2 ring-teal-500/20'
                : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 hover:border-teal-300'
            ]"
          >
            <div class="min-w-0 flex-1">
              <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ credit.leavetype }}</p>
              <p class="text-[10px] text-slate-400 mt-0.5">Used: {{ credit.used }} · Pending: {{ credit.pending }}</p>
            </div>
            <div class="text-right shrink-0 ml-3">
              <span :class="['text-sm font-black', credit.balance > 0 ? 'text-teal-600 dark:text-teal-400' : 'text-slate-400']">
                {{ credit.balance }}
              </span>
              <p class="text-[9px] font-bold uppercase text-slate-400">days</p>
            </div>
          </button>

          <!-- LWOP Option -->
          <button
            type="button"
            @click="$emit('update:selectedLeaveCredit', { idleave: 3, leavetype: 'Leave Without Pay', balance: 999 })"
            :class="[
              'flex items-center justify-between p-3 rounded-xl border text-left transition-all cursor-pointer',
              selectedLeaveCredit?.idleave === 3
                ? 'bg-amber-50/80 dark:bg-amber-950/30 border-amber-500 ring-2 ring-amber-500/20'
                : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 hover:border-amber-300'
            ]"
          >
            <div class="min-w-0">
              <p class="text-xs font-bold text-amber-700 dark:text-amber-400">Leave Without Pay (LWOP)</p>
              <p class="text-[10px] text-slate-400 mt-0.5">Unpaid leave request</p>
            </div>
            <i class="mdi mdi-hand-pointing-right text-amber-600 dark:text-amber-400 text-lg"></i>
          </button>
        </div>

        <div v-else class="p-4 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 text-center">
          <p class="text-xs font-semibold text-slate-500">Select a team member first to view available leave credits</p>
        </div>

        <p v-if="validationErrors.leaveType" class="text-xs font-bold text-rose-500 flex items-center gap-1">
          <i class="mdi mdi-alert-circle text-sm"></i>
          {{ validationErrors.leaveType }}
        </p>
      </section>

      <div class="h-px bg-slate-100 dark:border-slate-700/60" />

      <!-- Step 3: Dates & Preview -->
      <section class="space-y-4">
        <label class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
          <span class="w-5 h-5 rounded-full bg-red-100 dark:bg-red-950/50 text-red-700 dark:text-red-400 flex items-center justify-center text-[10px] font-bold">3</span>
          Date Range & Schedule
        </label>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">From Date</label>
            <v-date-picker
              :value="selectedDate.startDate"
              @update:value="updateStartDate"
              @change="updateStartDate"
              format="YYYY-MM-DD"
              valueType="format"
              placeholder="Select start date"
              class="w-full"
              inputClass="tk-date-input"
            />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">
              To Date {{ requestType === 'ot' ? '(max +1 day)' : '' }}
            </label>
            <v-date-picker
              :value="selectedDate.endDate"
              @update:value="updateEndDate"
              @change="updateEndDate"
              format="YYYY-MM-DD"
              valueType="format"
              placeholder="Select end date"
              :disabled-date="requestType === 'ot' ? disableDate : undefined"
              class="w-full"
              inputClass="tk-date-input"
            />
          </div>
        </div>
        <p v-if="validationErrors.dateRange" class="text-xs font-bold text-rose-500 flex items-center gap-1">
          <i class="mdi mdi-alert-circle text-sm"></i>
          {{ validationErrors.dateRange }}
        </p>

        <!-- Dynamic Schedule Preview -->
        <SchedulePreview
          :request-type="requestType"
          :generated-events="generatedEvents"
          :show-generated-data="showGeneratedData"
          :shifts-option="shiftsOption"
          :is-generating="isGenerating"
          :preview-error="validationErrors.preview"
          :section-title="previewTitle"
          @generate="$emit('generate')"
          @reset="$emit('reset-preview')"
        />

        <!-- OBT Extra Fields -->
        <div v-if="requestType === 'obt'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
          <div>
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Trip Type</label>
            <select
              :value="obtDestinationType"
              class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 cursor-pointer"
              @change="$emit('update:obtDestinationType', ($event.target as HTMLSelectElement).value)"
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
            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Destination</label>
            <input
              type="text"
              :value="obtDestinationLocation"
              placeholder="e.g. Client Office, Manila"
              class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
              @input="$emit('update:obtDestinationLocation', ($event.target as HTMLInputElement).value)"
            />
          </div>
        </div>

        <!-- Supporting Document Upload (Optional) -->
        <div v-if="['leave', 'aa'].includes(requestType)" class="space-y-1.5">
          <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider">
            Supporting Document <span class="normal-case font-normal text-slate-400">(optional)</span>
          </label>
          <label class="flex items-center gap-3 px-4 py-3 bg-slate-50 dark:bg-slate-900 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl cursor-pointer hover:border-red-400 transition-colors">
            <i class="mdi mdi-cloud-upload text-xl text-slate-400"></i>
            <div class="flex-1 min-w-0">
              <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 truncate">
                {{ selectedFile ? selectedFile.name : 'Click to attach proof or document' }}
              </p>
              <p class="text-[10px] text-slate-400">PDF, PNG, JPG up to 10MB</p>
            </div>
            <input
              type="file"
              accept="image/*,application/pdf"
              class="hidden"
              @change="onFileChange"
            />
          </label>
        </div>

        <!-- Remarks / Reason -->
        <div>
          <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Remarks / Reason</label>
          <textarea
            :value="reason"
            rows="3"
            placeholder="Provide justification or details for this request…"
            class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 placeholder:text-slate-400 resize-none focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
            @input="$emit('update:reason', ($event.target as HTMLTextAreaElement).value)"
          />
          <p v-if="validationErrors.remarks" class="text-xs font-bold text-rose-500 flex items-center gap-1 mt-1">
            <i class="mdi mdi-alert-circle text-sm"></i>
            {{ validationErrors.remarks }}
          </p>
        </div>
      </section>
    </div>

    <!-- Footer Actions -->
    <div class="p-4 md:p-5 border-t border-slate-100 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/40 flex items-center gap-2.5 sm:gap-3 shrink-0">
      <button
        v-if="variant === 'modal'"
        type="button"
        @click="$emit('cancel')"
        class="px-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      >
        Cancel
      </button>
      <button
        type="button"
        @click="$emit('clear')"
        :class="variant === 'modal' ? '' : 'flex-1'"
        class="px-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      >
        Clear Form
      </button>
      <button
        type="button"
        :disabled="isSubmitting"
        @click="$emit('submit')"
        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl bg-red-600 hover:bg-red-700 text-white shadow-xs disabled:opacity-60 transition-all cursor-pointer"
      >
        <i v-if="isSubmitting" class="mdi mdi-loading animate-spin text-base"></i>
        <i v-else class="mdi mdi-send-outline text-base"></i>
        <span>{{ isSubmitting ? 'Submitting…' : 'Submit Application' }}</span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmployeeSearch from './EmployeeSearch.vue';
import ApplicationTypeTabs from './ApplicationTypeTabs.vue';
import SchedulePreview from './SchedulePreview.vue';
import type { EmployeeListItem, DateRange, ShiftOption, LeaveCreditItem } from '../../../types/types.myteam';

const props = withDefaults(
  defineProps<{
    variant?: 'card' | 'modal';
    employees?: EmployeeListItem[];
    selectedEmployee?: EmployeeListItem | null;
    searchQuery?: string;
    requestType: string;
    reason?: string;
    selectedDate: DateRange;
    generatedEvents?: any;
    showGeneratedData?: boolean;
    shiftsOption?: ShiftOption[];
    leaveCredits?: LeaveCreditItem[];
    selectedLeaveCredit?: LeaveCreditItem | null;
    selectedFile?: File | null;
    isLoadingLeaveCredits?: boolean;
    validationErrors?: Record<string, string>;
    isGenerating?: boolean;
    isSubmitting?: boolean;
    obtDestinationType?: string;
    obtDestinationLocation?: string;
  }>(),
  {
    variant: 'card',
    employees: () => [],
    selectedEmployee: null,
    searchQuery: '',
    reason: '',
    generatedEvents: () => [],
    showGeneratedData: false,
    shiftsOption: () => [],
    leaveCredits: () => [],
    selectedLeaveCredit: null,
    selectedFile: null,
    isLoadingLeaveCredits: false,
    validationErrors: () => ({}),
    isGenerating: false,
    isSubmitting: false,
    obtDestinationType: 'Meeting',
    obtDestinationLocation: '',
  }
);

const emit = defineEmits<{
  (e: 'update:searchQuery', val: string): void;
  (e: 'update:selectedEmployee', val: EmployeeListItem | null): void;
  (e: 'update:requestType', val: string): void;
  (e: 'update:reason', val: string): void;
  (e: 'update:selectedDate', val: DateRange): void;
  (e: 'update:selectedLeaveCredit', val: LeaveCreditItem | null): void;
  (e: 'update:selectedFile', val: File | null): void;
  (e: 'update:obtDestinationType', val: string): void;
  (e: 'update:obtDestinationLocation', val: string): void;
  (e: 'generate'): void;
  (e: 'reset-preview'): void;
  (e: 'submit'): void;
  (e: 'clear'): void;
  (e: 'cancel'): void;
}>();

const navItems = [
  { tab: 'cs', label: 'Shift Change', icon: 'mdi-swap-horizontal', colorClass: 'bg-amber-50 dark:bg-amber-950/30', iconColor: 'text-amber-600 dark:text-amber-400' },
  { tab: 'aa', label: 'Missed Logs', icon: 'mdi-clock-alert-outline', colorClass: 'bg-emerald-50 dark:bg-emerald-950/30', iconColor: 'text-emerald-600 dark:text-emerald-400' },
  { tab: 'ot', label: 'Overtime', icon: 'mdi-clock-fast', colorClass: 'bg-purple-50 dark:bg-purple-950/30', iconColor: 'text-purple-600 dark:text-purple-400' },
  { tab: 'obt', label: 'Official Business', icon: 'mdi-briefcase-outline', colorClass: 'bg-indigo-50 dark:bg-indigo-950/30', iconColor: 'text-indigo-600 dark:text-indigo-400' },
  { tab: 'leave', label: 'Leaves', icon: 'mdi-calendar-minus', colorClass: 'bg-teal-50 dark:bg-teal-950/30', iconColor: 'text-teal-600 dark:text-teal-400' },
];

const currentStep = computed(() => {
  if (!props.selectedEmployee) return 1;
  if (!props.showGeneratedData) return 2;
  return 3;
});

const previewTitle = computed(() => {
  const titles: Record<string, string> = {
    cs: 'Shift Schedule Preview',
    aa: 'Missed Logs Time Adjustments',
    ot: 'Overtime Hours Calculation',
    obt: 'Trip Schedule Details',
    leave: 'Leave Days Breakdown',
  };
  return titles[props.requestType] || 'Schedule Preview';
});

function onSelectEmployee(emp: EmployeeListItem | null) {
  emit('update:selectedEmployee', emp);
}

function updateStartDate(val: string | null) {
  emit('update:selectedDate', { ...props.selectedDate, startDate: val });
}

function updateEndDate(val: string | null) {
  emit('update:selectedDate', { ...props.selectedDate, endDate: val });
}

function onFileChange(event: Event) {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0] || null;
  emit('update:selectedFile', file);
}

function disableDate(date: Date | string): boolean {
  if (props.requestType !== 'ot') return false;
  if (!props.selectedDate?.startDate) return false;
  const start = new Date(props.selectedDate.startDate);
  start.setHours(0, 0, 0, 0);
  const cur = new Date(date);
  cur.setHours(0, 0, 0, 0);
  const diff = (cur.getTime() - start.getTime()) / (1000 * 3600 * 24);
  return diff < 0 || diff > 1;
}
</script>
