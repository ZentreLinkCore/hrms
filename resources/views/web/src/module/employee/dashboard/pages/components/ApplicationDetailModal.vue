<template>
  <Modal :show="show" dialog-class="max-w-lg" @update:show="$emit('close', $event)">
    <div v-if="application">
      <!-- Modal Header -->
      <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
        <div class="flex items-center gap-2.5">
          <span class="w-2.5 h-2.5 rounded-full" :class="getStatusDotClass(application.status)"></span>
          <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">
            {{ application.str_type || 'Application' }} Details
          </h3>
        </div>
        <button
          type="button"
          class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
          @click="$emit('close')"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 space-y-4 text-xs">
        <!-- 2x2 Basic Info Grid -->
        <div class="grid grid-cols-2 gap-3.5 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-800">
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Document #</span>
            <p class="font-mono font-bold text-slate-900 dark:text-white mt-0.5">{{ application.docnumber || '---' }}</p>
          </div>
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Current Status</span>
            <p class="mt-0.5">
              <span :class="['inline-flex items-center px-2 py-0.5 rounded-md font-extrabold text-[10px] uppercase tracking-wide', getStatusClass(application.status)]">
                {{ getStatusText(application.status) }}
              </span>
            </p>
          </div>
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Target Date</span>
            <p class="font-bold text-slate-800 dark:text-slate-200 mt-0.5">{{ application.date }}</p>
          </div>
          <div>
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Filing Date</span>
            <p class="font-medium text-slate-700 dark:text-slate-300 mt-0.5">{{ application.date_applied }}</p>
          </div>
        </div>

        <!-- Category Detail -->
        <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-200/60 dark:border-slate-800">
          <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-2">Request Specification</span>
          <div class="grid grid-cols-2 gap-3">
            <template v-if="application.type === 'leave'">
              <div>
                <span class="text-slate-400">Leave Category:</span>
                <p class="font-bold text-teal-600 dark:text-teal-400">{{ application.leave_type || 'Leave' }}</p>
              </div>
              <div>
                <span class="text-slate-400">Claimed Duration:</span>
                <p class="font-bold text-slate-800 dark:text-slate-200">{{ application.hrs }} Hours</p>
              </div>
            </template>

            <template v-else-if="application.type === 'ot'">
              <div>
                <span class="text-slate-400">Overtime Timing:</span>
                <p class="font-bold text-slate-800 dark:text-slate-200">{{ application.stime }} - {{ application.etime }}</p>
              </div>
              <div>
                <span class="text-slate-400">Requested Hours:</span>
                <p class="font-bold text-emerald-600 dark:text-emerald-400">{{ application.planhrs }} Hours</p>
              </div>
            </template>

            <template v-else-if="application.type === 'cs'">
              <div>
                <span class="text-slate-400">Original Shift:</span>
                <p class="font-medium text-slate-700 dark:text-slate-300">{{ application.old_shift }}</p>
              </div>
              <div>
                <span class="text-slate-400">Target Shift:</span>
                <p class="font-bold text-[#CB793A] dark:text-[#E2A35A]">{{ application.new_shift }}</p>
              </div>
            </template>

            <template v-else-if="application.type === 'aa'">
              <div>
                <span class="text-slate-400">Actual Time In:</span>
                <p class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ application.timein || '---' }}</p>
              </div>
              <div>
                <span class="text-slate-400">Actual Time Out:</span>
                <p class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ application.timeout || '---' }}</p>
              </div>
            </template>

            <template v-else-if="application.type === 'obt'">
              <div>
                <span class="text-slate-400">Trip Purpose:</span>
                <p class="font-bold text-purple-600 dark:text-purple-400">{{ application.obt_type || 'Business Trip' }}</p>
              </div>
              <div>
                <span class="text-slate-400">Duration:</span>
                <p class="font-bold text-slate-800 dark:text-slate-200">{{ application.hrs || '8.0' }} Hours</p>
              </div>
            </template>
          </div>
        </div>

        <!-- Remarks & Reason -->
        <div class="space-y-1">
          <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Filing Reason & Notes</span>
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/40 border border-slate-200/60 dark:border-slate-800 text-slate-700 dark:text-slate-300 italic">
            "{{ application.remarks || 'No notes provided.' }}"
          </div>
        </div>

        <!-- Workflow / Approver Info -->
        <div class="p-3 rounded-xl bg-slate-50/50 dark:bg-slate-900/20 border border-slate-200/50 dark:border-slate-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center font-bold text-slate-600 dark:text-slate-300">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div>
              <span class="text-[10px] font-bold uppercase text-slate-400 block">{{ approverTitle(application.status) }}</span>
              <p class="font-semibold text-slate-800 dark:text-slate-200">{{ application.approver || 'Pending Assignment' }}</p>
            </div>
          </div>

          <div v-if="application.date_approve" class="text-right">
            <span class="text-[10px] font-bold uppercase text-slate-400 block">Action Timestamp</span>
            <p class="text-slate-600 dark:text-slate-400 font-mono text-[11px]">{{ application.date_approve }}</p>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-between px-6 py-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30">
        <!-- 1-Click Cancellation for Pending Applications -->
        <div>
          <button
            v-if="application.status === 0"
            type="button"
            class="px-3.5 py-2 text-xs font-bold rounded-xl border border-rose-200 dark:border-rose-900/60 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition-colors flex items-center gap-1.5 active:scale-95 disabled:opacity-50"
            :disabled="isCancelling"
            @click="$emit('cancel-application', application)"
          >
            <svg
              v-if="isCancelling"
              class="w-3.5 h-3.5 animate-spin"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>{{ isCancelling ? 'Cancelling...' : 'Cancel Application' }}</span>
          </button>
        </div>

        <button
          type="button"
          class="px-4 py-2 text-xs font-bold rounded-xl bg-slate-800 text-white dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 transition-colors shadow-xs"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import { RecentApplicationItem } from '../../types/dashboard.types';

defineProps<{
  show: boolean;
  application: RecentApplicationItem | null;
  isCancelling?: boolean;
}>();

defineEmits<{
  (e: 'close', val?: boolean): void;
  (e: 'cancel-application', app: RecentApplicationItem): void;
}>();

const getStatusText = (status: number) => {
  const map: Record<number, string> = { 0: 'Pending', 1: 'Approved', 2: 'Declined', 3: 'Cancelled' };
  return map[status] || 'Unknown';
};

const getStatusClass = (status: number) => {
  switch (status) {
    case 0:
      return 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60';
    case 1:
      return 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60';
    case 2:
      return 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800/60';
    case 3:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700';
    default:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300';
  }
};

const getStatusDotClass = (status?: number) => {
  switch (status) {
    case 0:
      return 'bg-amber-500 animate-pulse';
    case 1:
      return 'bg-emerald-500';
    case 2:
      return 'bg-rose-500';
    case 3:
      return 'bg-slate-400';
    default:
      return 'bg-slate-400';
  }
};

const approverTitle = (status?: number) => {
  if (status === 1) return 'Approved By';
  if (status === 2) return 'Disapproved By';
  if (status === 3) return 'Cancelled';
  return 'Assigned Approver';
};
</script>
