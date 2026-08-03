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
          <p class="mt-0.5 text-[11px] font-mono text-slate-400 dark:text-slate-400">{{ record.docnumber }}</p>
        </div>
        <button @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-5 space-y-5 max-h-[70vh] overflow-y-auto scrollbar-thin">
        <!-- Current Filing Status -->
        <div :class="['rounded-xl border p-4', statusPresentation.container]">
          <div class="flex items-start gap-3">
            <i :class="['mdi', statusPresentation.icon, 'text-2xl', statusPresentation.iconTone]"></i>
            <div class="flex-1">
              <div class="flex items-center gap-2 flex-wrap">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Current Status</span>
                <StatusBadge :status="getStatusKey(record.status)" :customLabel="record.status_label" />
              </div>
              <p class="mt-1 text-xs font-semibold text-slate-700 dark:text-slate-200">{{ statusMessage }}</p>
              <p v-if="record.cancel_reason" class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                <span class="font-bold">Reason:</span> {{ record.cancel_reason }}
              </p>
            </div>
          </div>
        </div>

        <!-- Filing Timeline -->
        <div>
          <h4 class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Filing Timeline</h4>
          <ol class="space-y-3 border-l border-slate-200 dark:border-slate-700 pl-4">
            <li v-for="step in timeline" :key="step.label" class="relative">
              <span :class="['absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ring-2 ring-white dark:ring-slate-900', step.done ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-600']"></span>
              <div class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ step.label }}</div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ step.value }}</div>
            </li>
          </ol>
        </div>

        <!-- Employee & Schedule Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Employee</div>
            <div class="mt-1 text-xs font-bold text-slate-900 dark:text-white">{{ record.employee_name }}</div>
            <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ record.emp_num }}</div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ record.department_name }}</div>
          </div>

          <div class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Shift Date</div>
            <div class="mt-1 text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
              <i class="mdi mdi-calendar text-slate-400 text-sm"></i>
              {{ record.date }}
            </div>
            <div class="text-[11px] text-slate-500 dark:text-slate-400">Pay Period: {{ record.payperiod_code }}</div>
          </div>

          <div class="rounded-xl border border-amber-200/60 dark:border-amber-800/40 bg-amber-50/60 dark:bg-amber-950/20 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Previous Shift</div>
            <div class="mt-1 text-xs font-bold text-slate-900 dark:text-white">{{ record.old_shift_name }}</div>
            <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ record.old_shift_code }} • {{ record.old_shift_time }}</div>
          </div>

          <div class="rounded-xl border border-emerald-200/60 dark:border-emerald-800/40 bg-emerald-50/60 dark:bg-emerald-950/20 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">New Shift</div>
            <div class="mt-1 text-xs font-bold text-slate-900 dark:text-white">{{ record.new_shift_name }}</div>
            <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ record.new_shift_code }} • {{ record.new_shift_time }}</div>
          </div>
        </div>

        <!-- Remarks -->
        <div>
          <h4 class="mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Remarks</h4>
          <p class="rounded-xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800/40 p-3.5 text-xs text-slate-600 dark:text-slate-300">
            {{ record.remarks || '—' }}
          </p>
        </div>

        <!-- Attachment -->
        <div v-if="record.file" class="flex items-center gap-2 text-xs">
          <i class="mdi mdi-paperclip text-slate-400 text-base"></i>
          <a :href="record.file" target="_blank" rel="noopener"
            class="font-bold text-blue-600 dark:text-blue-400 hover:underline">View attachment</a>
        </div>
      </div>

      <!-- Modal Footer (read-only report — no approval actions) -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
        <button type="button" @click="$emit('close')"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer">
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { ChangeShiftRecord } from '../types/types.change_shift';
import { getStatusKey, getStatusPresentation } from '../utils/change_shift.utils';

const props = defineProps<{
  isOpen: boolean;
  record: ChangeShiftRecord | null;
}>();

const emit = defineEmits(['close']);

const statusPresentation = computed(() => getStatusPresentation(props.record?.status ?? 0));

const statusMessage = computed(() => {
  if (!props.record) return '';
  switch (props.record.status) {
    case 1:
      return `Approved on ${props.record.date_approve || '—'}.`;
    case 2:
      return `Disapproved on ${props.record.date_approve || '—'}.`;
    default:
      return 'Awaiting approval — still pending review.';
  }
});

const timeline = computed(() => {
  if (!props.record) return [];
  const record = props.record;
  const isResolved = record.status !== 0;
  const resolvedLabel = record.status === 1 ? 'Approved' : 'Disapproved';

  return [
    { label: 'Filed', value: record.created_at, done: true },
    {
      label: isResolved ? resolvedLabel : 'Pending Approval',
      value: isResolved ? record.date_approve || '—' : 'No action yet',
      done: isResolved,
    },
  ];
});

function onModalShowUpdate(val: boolean) {
  if (!val) {
    emit('close');
  }
}
</script>

<style scoped></style>
