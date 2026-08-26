<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-lg"
    @update:show="$emit('close')"
  >
    <div v-if="ticket" class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/60 dark:bg-slate-800/40">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/50 flex items-center justify-center text-teal-600 dark:text-teal-400">
            <i class="mdi mdi-ticket-confirmation-outline text-lg"></i>
          </div>
          <div>
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider">Dispute Review</span>
            <h3 class="text-sm font-black text-slate-900 dark:text-white">
              #RES-{{ formatEmpId(ticket.id) }}
            </h3>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Body (Scrollable) -->
      <div class="p-6 space-y-4 text-xs max-h-[70vh] overflow-y-auto">
        <!-- 1. Employee Profile Card -->
        <div class="p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 flex items-center gap-3">
          <div class="relative shrink-0 select-none">
            <img
              v-if="hasCustomProfile(ticket.profile as string | null)"
              :src="getProfileImage(ticket.profile as string | null)"
              :alt="String(ticket.name || ticket.fullname || '')"
              class="w-10 h-10 rounded-xl object-cover border border-slate-200/80 dark:border-slate-700 shadow-xs"
              @error="(e: any) => (e.target.style.display = 'none')"
            />
            <div
              v-else
              :class="[
                ticket.avatar_bg || 'bg-teal-500',
                'w-10 h-10 rounded-xl flex items-center justify-center text-white font-black text-xs shadow-xs'
              ]"
            >
              {{ getInitials(String(ticket.name || ticket.fullname || '')) }}
            </div>
          </div>
          <div class="min-w-0 flex-1">
            <h4 class="font-black text-slate-900 dark:text-white text-xs truncate">
              {{ ticket.name || ticket.fullname }}
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate mt-0.5">
              {{ ticket.position || 'Employee' }} • {{ ticket.department || 'Unit' }}
            </p>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
              Emp ID: {{ formatEmpId(ticket.emp_id || ticket.empid) }}
            </p>
          </div>
          <div class="shrink-0">
            <StatusBadge :status="ticket.status || 'pending'" />
          </div>
        </div>

        <!-- 2. Dispute Details Grid -->
        <div class="grid grid-cols-2 gap-3">
          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/20 border border-slate-200/60 dark:border-slate-800">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
              Date of Incident
            </span>
            <p class="font-bold text-slate-800 dark:text-slate-200 text-xs">
              {{ formatDate(ticket.date) }}
            </p>
          </div>

          <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/20 border border-slate-200/60 dark:border-slate-800">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
              Discrepancy Type
            </span>
            <div class="flex items-center gap-1.5 mt-0.5">
              <span
                :class="[
                  getDiscrepancyMeta(ticket.discrepancy_type).badgeClass,
                  'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-xs font-bold'
                ]"
              >
                <i :class="[getDiscrepancyMeta(ticket.discrepancy_type).icon, 'text-xs']"></i>
                <span class="truncate">{{ getDiscrepancyMeta(ticket.discrepancy_type).label }}</span>
              </span>
            </div>
          </div>
        </div>

        <!-- 3. Employee Explanation -->
        <div>
          <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1.5">
            Employee Explanation / Remarks
          </span>
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200/60 dark:border-slate-700/60 text-slate-700 dark:text-slate-300 leading-relaxed font-medium">
            {{ ticket.details || 'No additional remarks provided.' }}
          </div>
        </div>

        <!-- 4. Attached Proof -->
        <div v-if="ticket.attached_file">
          <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-1.5">
            Attached Proof / Document
          </span>
          <div class="flex items-center gap-2 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800">
            <i class="mdi mdi-paperclip text-teal-600 dark:text-teal-400 text-base"></i>
            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 flex-1 truncate">
              {{ ticket.attached_file }}
            </span>
          </div>
        </div>

        <!-- 5. Manager Review Notes Input (Only if pending) -->
        <div v-if="ticket.status === 'pending'">
          <label class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block mb-1.5">
            Approver Remarks / Resolution Notes
          </label>
          <textarea
            v-model="approverComments"
            rows="3"
            placeholder="Enter resolution notes, justification, or reason for decision..."
            class="w-full p-3 text-xs rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:border-teal-500 dark:focus:border-teal-400 focus:outline-none dark:text-white placeholder-slate-400 transition-colors"
          ></textarea>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-800/40">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer"
          :disabled="isProcessing"
          @click="$emit('close')"
        >
          Close
        </button>

        <!-- Actions for Pending Tickets -->
        <div v-if="ticket.status === 'pending'" class="flex items-center gap-2">
          <!-- Reject Button -->
          <button
            type="button"
            class="px-3.5 py-2 rounded-xl text-xs font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition-all active:scale-95 cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5"
            :disabled="isProcessing"
            @click="handleDecision(2)"
          >
            <i class="mdi mdi-close-octagon text-sm" :class="{ 'animate-spin': isProcessing }"></i>
            <span>Disapprove</span>
          </button>

          <!-- Approve Button -->
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-xs font-black bg-teal-600 hover:bg-teal-700 text-white shadow-xs hover:shadow-md transition-all active:scale-95 cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5"
            :disabled="isProcessing"
            @click="handleDecision(1)"
          >
            <i class="mdi mdi-check-decagram text-sm" :class="{ 'animate-spin': isProcessing }"></i>
            <span>Approve & Resolve</span>
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { ResolutionRecord } from '../../../types/types.management_reports';

const props = defineProps<{
  isOpen: boolean;
  ticket: ResolutionRecord | null;
  isProcessing?: boolean;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'resolve', payload: { ticketId: number; status: number; comments: string }): void;
}>();

const approverComments = ref('');

watch(
  () => props.ticket,
  () => {
    approverComments.value = '';
  }
);

const { getInitials, hasCustomProfile, getProfileImage } = useInitialProfile();

function formatEmpId(rawId: string | number | undefined): string {
  if (rawId === undefined || rawId === null || rawId === '') return '-----';
  const str = String(rawId).trim();
  if (/^\d+$/.test(str)) {
    return str.padStart(5, '0');
  }
  return str;
}

function formatDate(dateStr: string): string {
  if (!dateStr) return '---';
  try {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  } catch {
    return dateStr;
  }
}

// Discrepancy Type Visual Styling & Categorization
interface DiscrepancyMeta {
  label: string;
  icon: string;
  badgeClass: string;
}

function getDiscrepancyMeta(rawType: string): DiscrepancyMeta {
  const type = (rawType || '').toLowerCase();
  if (type.includes('punch') || type.includes('bio') || type.includes('checkout') || type.includes('check in')) {
    return {
      label: rawType || 'Missing Punch Out',
      icon: 'mdi mdi-fingerprint-off',
      badgeClass: 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/40'
    };
  }
  if (type.includes('late') || type.includes('tardy') || type.includes('delay') || type.includes('traffic')) {
    return {
      label: rawType || 'Late Dispute',
      icon: 'mdi mdi-timer-alert-outline',
      badgeClass: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/70 dark:border-rose-800/40'
    };
  }
  if (type.includes('shift') || type.includes('schedule') || type.includes('roster')) {
    return {
      label: rawType || 'Shift Discrepancy',
      icon: 'mdi mdi-calendar-sync-outline',
      badgeClass: 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200/70 dark:border-purple-800/40'
    };
  }
  if (type.includes('absent') || type.includes('waiver') || type.includes('wfh') || type.includes('leave')) {
    return {
      label: rawType || 'Absence Waiver',
      icon: 'mdi mdi-file-document-edit-outline',
      badgeClass: 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800/40'
    };
  }
  return {
    label: rawType || 'Attendance Adjustment',
    icon: 'mdi mdi-clock-edit-outline',
    badgeClass: 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800/40'
  };
}

function handleDecision(status: number) {
  if (!props.ticket) return;
  emit('resolve', {
    ticketId: props.ticket.id,
    status,
    comments: approverComments.value.trim()
  });
}
</script>
