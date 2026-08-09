<template>
  <Modal :show="isOpen" @update:show="$emit('close')" dialogClass="max-w-xl">
    <div v-if="record">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-950/60 flex items-center justify-center text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
            <i class="mdi mdi-file-document-outline text-lg"></i>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Application Details</h3>
            <p class="text-xs text-slate-400 font-mono">{{ record?.docnumber || 'DOC-DETAILS' }}</p>
          </div>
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
      <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto scrollbar-thin">
        <!-- Status Banner -->
        <div
          class="flex items-center gap-3 px-4 py-3 rounded-xl border"
          :class="statusBannerClass(record.status)"
        >
          <i :class="['mdi text-xl leading-none', statusIconClass(record.status)]"></i>
          <div>
            <p class="text-xs font-black uppercase tracking-wider">{{ statusLabel(record.status) }}</p>
            <p class="text-[11px] mt-0.5 opacity-80">{{ statusDescription(record.status) }}</p>
          </div>
        </div>

        <!-- Details Fields Grid -->
        <div class="grid grid-cols-2 gap-4 pt-1">
          <div>
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Date Applied</p>
            <p class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ record.date_formatted || record.date || '—' }}</p>
          </div>

          <div v-if="record.created_at">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Filing Timestamp</p>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ record.created_at }}</p>
          </div>

          <div v-if="record.actuallogs">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Actual Logs</p>
            <p class="text-xs font-mono font-semibold text-amber-600 dark:text-amber-400">{{ record.actuallogs }}</p>
          </div>

          <div v-if="record.old_shift_name">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Old Shift</p>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ record.old_shift_name }}</p>
          </div>

          <div v-if="record.new_shift_name">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">New Shift</p>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ record.new_shift_name }}</p>
          </div>

          <div v-if="record.ot_logs">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">OT Rendered Logs</p>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ record.ot_logs }}</p>
          </div>

          <div v-if="record.hrs">
            <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Rendered Hours</p>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ record.hrs }} hrs</p>
          </div>
        </div>

        <!-- Remarks / Reason -->
        <div v-if="record.remarks || record.reason" class="p-3.5 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200/60 dark:border-slate-700">
          <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1">Reason / Remarks</p>
          <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">{{ record.remarks || record.reason }}</p>
        </div>

        <!-- Approver Trail -->
        <div v-if="record.approvers && record.approvers.length > 0" class="pt-2">
          <p class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-2.5">Approver Review Trail</p>
          <div class="space-y-2">
            <div
              v-for="(app, idx) in record.approvers"
              :key="idx"
              class="flex items-center justify-between p-2.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 text-xs"
            >
              <span class="font-medium text-slate-700 dark:text-slate-200">
                {{ app.order }}. {{ app.approver_name }}
              </span>
              <span class="font-bold uppercase text-[10px]" :class="approverTextClass(app.status)">
                {{ app.status }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/50">
        <button
          type="button"
          @click="$emit('close')"
          class="px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors border border-slate-200 dark:border-slate-700 cursor-pointer"
        >
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { ApplicationStatusRecord } from '../types/types.application_status';

defineProps<{
  isOpen: boolean;
  record?: ApplicationStatusRecord | null;
}>();

defineEmits(['close']);

function statusLabel(status: number) {
  if (status == 1) return 'Approved';
  if (status == 2) return 'Disapproved';
  if (status == 3) return 'Cancelled';
  return 'Pending';
}

function statusBannerClass(status: number) {
  if (status == 1) return 'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-950/40 dark:border-emerald-800/50 dark:text-emerald-400';
  if (status == 2) return 'bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-950/40 dark:border-rose-800/50 dark:text-rose-400';
  if (status == 3) return 'bg-slate-100 border-slate-200 text-slate-700 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300';
  return 'bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-950/40 dark:border-amber-800/50 dark:text-amber-400';
}

function statusIconClass(status: number) {
  if (status == 1) return 'mdi-check-circle text-emerald-600 dark:text-emerald-400';
  if (status == 2) return 'mdi-close-circle text-rose-600 dark:text-rose-400';
  if (status == 3) return 'mdi-cancel text-slate-500';
  return 'mdi-clock-outline text-amber-600 dark:text-amber-400';
}

function statusDescription(status: number) {
  if (status == 1) return 'This application has been approved.';
  if (status == 2) return 'This application was not approved.';
  if (status == 3) return 'This application was cancelled.';
  return 'Awaiting supervisor review stage.';
}

function approverTextClass(status: string) {
  if (status === 'Approved') return 'text-emerald-600 dark:text-emerald-400';
  if (status === 'Disapproved') return 'text-rose-600 dark:text-rose-400';
  if (status === 'Canceled' || status === 'Cancelled') return 'text-slate-500';
  return 'text-amber-600 dark:text-amber-400';
}
</script>
