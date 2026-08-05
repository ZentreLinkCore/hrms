<template>
  <Modal :show="isOpen" @update:show="onModalShowUpdate" dialogClass="max-w-2xl">
    <div v-if="record">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-file-document-outline text-blue-600 text-lg"></i>
            Timesheet Adjustment Particulars
          </h3>
          <p class="mt-0.5 text-[11px] font-mono text-slate-400 dark:text-slate-400">
            {{ record.docnumber }}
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
        <!-- Status Banner -->
        <div :class="['rounded-xl border p-4', statusPresentation.container]">
          <div class="flex items-start gap-3">
            <i :class="['mdi', statusPresentation.icon, 'text-2xl', statusPresentation.iconTone]"></i>
            <div class="flex-1">
              <div class="flex items-center gap-2 flex-wrap">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  Current Status
                </span>
                <StatusBadge
                  :status="getStatusKey(record.status)"
                  :customLabel="getStatusLabel(record.status)"
                />
              </div>
              <p class="mt-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
                {{ statusMessage }}
              </p>
            </div>
          </div>
        </div>

        <!-- Filer Details Card -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-4">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
            Filer Info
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

        <!-- Category Particulars Card -->
        <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-4 space-y-3">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Adjustment Particulars
          </div>

          <!-- Logsheet -->
          <div v-if="record.category === 'logsheet'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Log Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Corrected Time</span>
              <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 dark:bg-blue-950/40 px-2 py-1 text-[11px] font-semibold text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/40 font-mono">
                <i class="mdi mdi-clock-outline text-xs"></i>
                {{ record.stime }} - {{ record.etime }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Total Hours</span>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ record.hrs || 8 }} hrs</span>
            </div>
          </div>

          <!-- Change Shift -->
          <div v-else-if="record.category === 'change-shift'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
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
                <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">New Shift Schedule</span>
                <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 dark:bg-emerald-950/40 px-2 py-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40">
                  <i class="mdi mdi-clock-check-outline text-xs"></i>
                  {{ record.new_shift_name || 'New Shift' }} ({{ record.new_shift_time || '01:00 PM - 10:00 PM' }})
                </span>
              </div>
            </div>
          </div>

          <!-- Overtime -->
          <div v-else-if="record.category === 'overtime'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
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
                {{ record.stime }} - {{ record.etime }}
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Rendered Hours</span>
              <span class="text-xs font-bold text-amber-600 dark:text-amber-400">{{ record.hrs || 0 }} hrs</span>
            </div>
          </div>

          <!-- OBT -->
          <div v-else-if="record.category === 'obt'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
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
                {{ record.stime }} - {{ record.etime }}
              </span>
            </div>
          </div>

          <!-- Leaves -->
          <div v-else-if="record.category === 'leaves'" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Leave Type</span>
              <span class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                <span>{{ record.leave_alias || 'SL' }}</span>
                <span>• {{ record.leave_type || 'Sick Leave' }}</span>
              </span>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Leave Date</span>
              <div class="flex items-center gap-1.5 font-bold text-xs text-slate-800 dark:text-slate-200">
                <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
                <span>{{ record.date }}</span>
              </div>
            </div>
            <div>
              <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Duration</span>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ record.hrs || 8 }} hrs ({{ record.days || 1 }} day/s)</span>
            </div>
          </div>
        </div>

        <!-- Approval Audit Trail -->
        <div>
          <h4 class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Approval Chain & Audit Trail
          </h4>
          <ol class="space-y-3 border-l border-slate-200 dark:border-slate-700 pl-4">
            <li class="relative">
              <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-slate-900 bg-blue-600"></span>
              <div class="text-xs font-bold text-slate-800 dark:text-slate-200">Adjustment Filed</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">Filed by {{ record.fullname }} on {{ record.created_at }}</div>
            </li>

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
          </ol>
        </div>

        <!-- Remarks -->
        <div>
          <h4 class="mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Filer Remarks</h4>
          <p class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-3.5 text-xs text-slate-600 dark:text-slate-300">
            {{ record.remarks || 'No remarks provided.' }}
          </p>
        </div>
      </div>

      <!-- Modal Footer -->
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
import type { TimesheetAdjustmentRecord, ApproverStep } from '../types/types.timesheet_adjustment';

const props = defineProps<{
  isOpen: boolean;
  record: TimesheetAdjustmentRecord | null;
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
  switch (props.record.status) {
    case 1:
      return {
        container: 'border-emerald-200 dark:border-emerald-800/40 bg-emerald-50/60 dark:bg-emerald-950/20',
        iconTone: 'text-emerald-600 dark:text-emerald-400',
        icon: 'mdi-check-circle-outline',
      };
    case 2:
      return {
        container: 'border-rose-200 dark:border-rose-800/40 bg-rose-50/60 dark:bg-rose-950/20',
        iconTone: 'text-rose-600 dark:text-rose-400',
        icon: 'mdi-close-circle-outline',
      };
    case 0:
    default:
      return {
        container: 'border-amber-200 dark:border-amber-800/40 bg-amber-50/60 dark:bg-amber-950/20',
        iconTone: 'text-amber-600 dark:text-amber-400',
        icon: 'mdi-clock-outline',
      };
  }
});

const statusMessage = computed(() => {
  if (!props.record) return '';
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

const parsedApprovers = computed<ApproverStep[]>(() => {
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

function getStatusKey(status: number): 'pending' | 'approved' | 'rejected' {
  if (status === 1) return 'approved';
  if (status === 2) return 'rejected';
  return 'pending';
}

function getStatusLabel(status: number): string {
  if (status === 1) return 'Approved';
  if (status === 2) return 'Disapproved';
  return 'Pending';
}
</script>
