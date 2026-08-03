<template>
  <Modal :show="isOpen" @update:show="onModalShowUpdate" dialogClass="max-w-2xl">
    <div v-if="record">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-file-document-outline text-blue-600 text-lg"></i>
            Application Details
          </h3>
          <p class="mt-0.5 text-[11px] font-mono text-slate-400 dark:text-slate-400">
            {{ formatDocNumber(record.docnumber, record.application_type || type, record.id) }}
          </p>
        </div>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-5 space-y-5 max-h-[75vh] overflow-y-auto scrollbar-thin">
        <!-- Current Filing Status Banner -->
        <div :class="['rounded-xl border p-4', statusPresentation.container]">
          <div class="flex items-start gap-3">
            <i :class="['mdi', statusPresentation.icon, 'text-2xl', statusPresentation.iconTone]"></i>
            <div class="flex-1">
              <div class="flex items-center gap-2 flex-wrap">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  Current Status
                </span>
                <StatusBadge
                  :status="getStatusKey(record.status, record.cancel_at)"
                  :customLabel="getStatusLabel(record)"
                />
              </div>
              <p class="mt-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
                {{ statusMessage }}
              </p>
              <p v-if="record.cancel_reason" class="mt-1.5 text-[11px] text-slate-600 dark:text-slate-300">
                <span class="font-bold">Cancellation Reason:</span> {{ record.cancel_reason }}
              </p>
            </div>
          </div>
        </div>

        <!-- Employee Info Card -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-4">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
            Filer Details
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <div class="text-xs font-bold text-slate-900 dark:text-white">{{ record.fullname }}</div>
              <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">Emp ID: {{ record.empid }}</div>
            </div>
            <div>
              <div class="text-xs text-slate-700 dark:text-slate-300 font-semibold">{{ record.unit || '—' }}</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ record.position || '—' }}</div>
            </div>
          </div>
        </div>

        <!-- Type-Specific Particulars Card -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-4 space-y-3">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Application Particulars
          </div>

          <!-- Leave Particulars -->
          <div v-if="type === 'leaves' || record.application_type === 'leaves'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Leave Type</span>
              <span
                class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold border"
                :style="{
                  backgroundColor: (record.leave_color || '#3B82F6') + '15',
                  borderColor: (record.leave_color || '#3B82F6') + '40',
                  color: record.leave_color || '#3B82F6'
                }"
              >
                <span>{{ record.leave_alias || 'LV' }}</span>
                <span>• {{ record.leave_type || record.leave_name || 'Leave' }}</span>
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Day Type</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 dark:bg-slate-700/80 px-2 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                <i class="mdi mdi-clock-check-outline text-xs text-slate-400"></i>
                {{ formatDayType(record.idtimeleavetype) }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Time Window</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ formatTimeRange(record.stime, record.etime) }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Work Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Duration</span>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ record.hrs || 0 }} hrs ({{ record.days || 0 }} day/s)</span>
            </div>
          </div>

          <!-- Logsheet Particulars -->
          <div v-else-if="type === 'logsheet' || record.application_type === 'logsheet'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Log Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Corrected Log</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ formatTimeRange(record.stime, record.etime) }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Logged Hours</span>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ record.hrs || 8 }} hrs</span>
            </div>
            <div class="sm:col-span-2">
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Assigned Shift</span>
              <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ record.shift_name || 'Regular Day Shift' }}</span>
            </div>
          </div>

          <!-- OBT Particulars -->
          <div v-else-if="type === 'obt' || record.application_type === 'obt'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">OBT Type</span>
              <span class="text-xs font-bold text-teal-600 dark:text-teal-400">{{ record.obt_type || 'Official Business' }}</span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Trip Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Time Window</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ formatTimeRange(record.stime, record.etime) }}
              </span>
            </div>
          </div>

          <!-- Overtime Particulars -->
          <div v-else-if="type === 'overtime' || record.application_type === 'overtime'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">OT Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Time Window</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ formatTimeRange(record.stime, record.etime) }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Planned / Actual</span>
              <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{ record.planhrs || 0 }} hrs / {{ record.hrs || 0 }} hrs</span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">ETO Type</span>
              <span
                :class="[
                  'inline-flex items-center gap-1 rounded-md px-2 py-1 text-[11px] font-semibold border',
                  record.eto_stat === 1
                    ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40'
                    : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border-slate-200/60 dark:border-slate-600'
                ]"
              >
                <i class="mdi mdi-star-outline text-xs"></i>
                {{ record.eto_stat === 1 ? 'ETO Active' : 'Paid OT' }}
              </span>
            </div>
          </div>

          <!-- Change Shift Particulars -->
          <div v-else-if="type === 'change-shift' || record.application_type === 'change-shift'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Shift Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div class="sm:col-span-2 space-y-2">
              <div>
                <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Previous Shift</span>
                <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 dark:bg-amber-950/40 px-2 py-1 text-[11px] font-semibold text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40">
                  <i class="mdi mdi-clock-outline text-xs"></i>
                  {{ record.old_shift_name || 'Regular Shift' }} ({{ record.old_shift_time || '08:00 AM - 05:00 PM' }})
                </span>
              </div>
              <div>
                <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">New Shift</span>
                <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 dark:bg-emerald-950/40 px-2 py-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40">
                  <i class="mdi mdi-clock-check-outline text-xs"></i>
                  {{ record.new_shift_name || 'New Shift' }} ({{ record.new_shift_time || '12:00 PM - 09:00 PM' }})
                </span>
              </div>
            </div>
          </div>

          <!-- Default Particulars -->
          <div v-else class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Affected Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Pay Period</span>
              <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ record.payperiod_name || record.pay_period || '—' }}</span>
            </div>
          </div>
        </div>

        <!-- Approval Chain Timeline -->
        <div>
          <h4 class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Approval Chain & Audit Trail
          </h4>
          <ol class="space-y-3 border-l border-slate-200 dark:border-slate-700 pl-4">
            <li class="relative">
              <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-slate-900 bg-blue-600"></span>
              <div class="text-xs font-bold text-slate-800 dark:text-slate-200">Application Filed</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">Filed by {{ record.fullname }} on {{ record.created_at }}</div>
            </li>

            <!-- Approvers loop -->
            <template v-if="parsedApprovers && parsedApprovers.length > 0">
              <li v-for="step in parsedApprovers" :key="step.id" class="relative">
                <span
                  :class="[
                    'absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-slate-900',
                    step.status === 1 ? 'bg-emerald-500' : step.status === 2 ? 'bg-rose-500' : 'bg-slate-300 dark:bg-slate-600'
                  ]"
                ></span>
                <div class="text-xs font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                  <span>Level {{ step.order }}: {{ step.approver_name || `Approver #${step.approver}` }}</span>
                  <span
                    :class="[
                      'text-[10px] px-1.5 py-0.2 rounded font-bold uppercase',
                      step.status === 1 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' :
                      step.status === 2 ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300' :
                      'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300'
                    ]"
                  >
                    {{ step.status === 1 ? 'Approved' : step.status === 2 ? 'Disapproved' : 'Pending' }}
                  </span>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">
                  {{ step.date_approve ? `Action taken on ${step.date_approve}` : 'Awaiting review' }}
                </div>
                <div v-if="step.remarks" class="mt-1 text-[11px] text-rose-600 dark:text-rose-400 italic">
                  "{{ step.remarks }}"
                </div>
              </li>
            </template>

            <!-- Cancellation entry if cancelled -->
            <li v-if="record.cancel_at" class="relative">
              <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-slate-900 bg-slate-500"></span>
              <div class="text-xs font-bold text-slate-800 dark:text-slate-200">Application Cancelled</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">
                Cancelled by {{ record.canceller_name || 'System / Filer' }} on {{ record.cancel_at }}
              </div>
            </li>
          </ol>
        </div>

        <!-- Remarks -->
        <div>
          <h4 class="mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Filer Remarks</h4>
          <p class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-3.5 text-xs text-slate-600 dark:text-slate-300">
            {{ record.remarks || 'No remarks provided.' }}
          </p>
        </div>

        <!-- Attachment Link -->
        <div v-if="record.file" class="flex items-center gap-2 text-xs pt-1">
          <i class="mdi mdi-paperclip text-slate-400 text-base"></i>
          <a
            :href="record.file"
            target="_blank"
            rel="noopener"
            class="font-bold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1"
          >
            <span>View Supporting Attachment</span>
            <i class="mdi mdi-open-in-new text-xs"></i>
          </a>
        </div>
      </div>

      <!-- Modal Footer (read-only) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { ApplicationRecord, ApproverChainStep } from '../types/types.applications';
import {
  formatDocNumber,
  formatTimeRange,
  formatDayType,
  getStatusKey,
  getStatusLabel,
  getStatusPresentation,
} from '../utils/applications.utils';

const props = defineProps<{
  isOpen: boolean;
  record: ApplicationRecord | null;
  type?: string;
}>();

const emit = defineEmits(['close']);

const statusPresentation = computed(() => {
  if (!props.record) {
    return {
      container: 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800',
      iconTone: 'text-slate-400',
      icon: 'mdi-information-outline',
    };
  }
  return getStatusPresentation(props.record.status, props.record.cancel_at);
});

const statusMessage = computed(() => {
  if (!props.record) return '';
  if (props.record.cancel_at) {
    return `Cancelled on ${props.record.cancel_at} by ${props.record.canceller_name || 'Filer'}.`;
  }
  switch (props.record.status) {
    case 1:
      return `Approved on ${props.record.date_approve || '—'}.`;
    case 2:
      return `Disapproved on ${props.record.date_approve || '—'}.`;
    case 0:
    default:
      return 'Awaiting manager / supervisor review.';
  }
});

const parsedApprovers = computed<ApproverChainStep[]>(() => {
  if (!props.record || !props.record.approvers) return [];
  if (typeof props.record.approvers === 'string') {
    try {
      return JSON.parse(props.record.approvers);
    } catch (e) {
      return [];
    }
  }
  return props.record.approvers;
});

function onModalShowUpdate(val: boolean) {
  if (!val) {
    emit('close');
  }
}
</script>
