<template>
  <Modal :show="show" dialog-class="max-w-4xl" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-history text-amber-500"></i>
        Change Request History
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="p-6 overflow-x-auto max-h-[65vh] overflow-y-auto">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
            <th class="p-3 w-10 text-center">#</th>
            <th class="p-3">Doc #</th>
            <th class="p-3">Created On</th>
            <th class="p-3">Requested Changes</th>
            <th class="p-3">Remarks</th>
            <th class="p-3 text-center">Status</th>
            <th class="p-3">Approved By</th>
            <th class="p-3">Approve Date</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
          <tr v-for="(row, idx) in requests" :key="row.docnumber || idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
            <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
            <td class="p-3 font-mono font-bold text-amber-600 dark:text-amber-400 whitespace-nowrap">{{ row.docnumber }}</td>
            <td class="p-3 font-mono text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ row.created_at_formatted }}</td>
            <td class="p-3 text-slate-700 dark:text-slate-300">
              <div v-for="(c, cIdx) in row.new_data" :key="cIdx" class="mb-1">
                <strong class="text-slate-900 dark:text-white">{{ c.field }}:</strong> {{ c.change_request }}
              </div>
            </td>
            <td class="p-3 text-slate-500 dark:text-slate-400 italic">{{ row.remarks || 'N/A' }}</td>
            <td class="p-3 text-center">
              <span
                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold"
                :class="getStatusClass(row.status)"
              >
                {{ getStatusText(row.status) }}
              </span>
            </td>
            <td class="p-3 text-slate-600 dark:text-slate-300">{{ row.approver_name || '—' }}</td>
            <td class="p-3 font-mono text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ row.date_app_formatted || '—' }}</td>
          </tr>

          <tr v-if="!requests || requests.length === 0">
            <td colspan="8" class="p-6 text-center text-slate-400">No change request history records found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
      >
        Close
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { ChangeRequestItem } from '../../types/employee_details.types';

defineProps<{
  show: boolean;
  requests: ChangeRequestItem[];
}>();

defineEmits<{
  (e: 'update:show', value: boolean): void;
}>();

function getStatusClass(status: number): string {
  switch (status) {
    case 0:
      return 'bg-amber-500/10 text-amber-600 border border-amber-500/20'; // Pending
    case 1:
      return 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20'; // Approved
    case 2:
      return 'bg-rose-500/10 text-rose-600 border border-rose-500/20'; // Rejected
    default:
      return 'bg-slate-500/10 text-slate-600 border border-slate-500/20'; // Canceled
  }
}

function getStatusText(status: number): string {
  switch (status) {
    case 0:
      return 'Pending';
    case 1:
      return 'Approved';
    case 2:
      return 'Rejected';
    default:
      return 'Canceled';
  }
}
</script>
