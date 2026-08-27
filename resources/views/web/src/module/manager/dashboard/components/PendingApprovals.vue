<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Card Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Pending Approvals</h3>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Review and take immediate action on employee applications</p>
        </div>
        <span
          v-if="displayed.length > 0"
          class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 self-start sm:self-auto"
        >
          {{ displayed.length }} Pending
        </span>
      </div>
    </div>

    <!-- Body Area -->
    <div class="flex-1 overflow-x-auto min-h-[240px]">
      <!-- Empty State -->
      <div v-if="displayed.length === 0" class="py-6">
        <EmptyState
          title="All Caught Up!"
          description="There are no pending applications awaiting your approval at this moment."
          icon="mdi mdi-calendar-check-outline"
        />
      </div>

      <!-- Desktop / Tablet Table View -->
      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/70 dark:bg-slate-900/40 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/80">
            <th class="px-6 py-3.5">Employee</th>
            <th class="px-6 py-3.5">Application Type</th>
            <th class="px-6 py-3.5">Schedule / Details</th>
            <th class="px-6 py-3.5 text-right">Quick Decision</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
          <tr
            v-for="item in displayed"
            :key="item.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-750 transition-colors group"
          >
            <td class="px-6 py-4">
              <p class="text-xs font-bold text-slate-900 dark:text-white">{{ item.name }}</p>
              <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ item.docnumber || 'Application' }}</p>
            </td>
            <td class="px-6 py-4">
              <span :class="['inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-tight', getBadgeStyle(item.alias)]">
                {{ item.type }}
              </span>
            </td>
            <td class="px-6 py-4">
              <div class="text-xs font-semibold text-slate-700 dark:text-slate-300" v-html="item.content" />
              <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ item.date }}</p>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <!-- Actionable Buttons (AC-6, AC-7) -->
                <template v-if="item.pending === 1">
                  <!-- Decline Button -->
                  <button
                    type="button"
                    :disabled="isSubmitting"
                    @click="openDeclineDialog(item)"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                    title="Decline application"
                  >
                    <span v-if="isSubmitting" class="flex items-center gap-1">
                      <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                      </svg>
                      Processing
                    </span>
                    <span v-else>Decline</span>
                  </button>

                  <!-- Approve Button -->
                  <button
                    type="button"
                    :disabled="isSubmitting"
                    @click="$emit('approve', item)"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-500 dark:hover:bg-emerald-600 shadow-xs hover:shadow-sm transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                    title="Approve application"
                  >
                    <span v-if="isSubmitting" class="flex items-center gap-1">
                      <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                      </svg>
                      Processing
                    </span>
                    <span v-else>Approve</span>
                  </button>
                </template>

                <!-- Non-turn Waiting State (AC-5) -->
                <template v-else>
                  <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-medium bg-slate-100 dark:bg-slate-750 text-slate-500 dark:text-slate-400 border border-slate-200/60 dark:border-slate-700">
                    {{ item.message || 'Pending Approver 1' }}
                  </span>
                </template>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Mobile Card List (AC-9) -->
      <div v-if="displayed.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-700/60">
        <article
          v-for="item in displayed"
          :key="`m-${item.id}`"
          class="p-4 space-y-2.5"
        >
          <div class="flex items-start justify-between gap-2">
            <div>
              <p class="text-xs font-bold text-slate-900 dark:text-white">{{ item.name }}</p>
              <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ item.docnumber || 'Application' }}</p>
            </div>
            <span :class="['inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase', getBadgeStyle(item.alias)]">
              {{ item.type }}
            </span>
          </div>

          <div class="text-xs text-slate-600 dark:text-slate-300">
            <div v-html="item.content" />
            <p class="text-[11px] text-slate-400 mt-1">{{ item.date }}</p>
          </div>

          <div v-if="item.pending === 1" class="flex items-center gap-2 pt-1">
            <button
              type="button"
              :disabled="isSubmitting"
              @click="$emit('approve', item)"
              class="flex-1 py-1.5 text-xs font-bold text-white bg-emerald-600 rounded-lg text-center disabled:opacity-50"
            >
              {{ isSubmitting ? 'Approving…' : 'Approve' }}
            </button>
            <button
              type="button"
              :disabled="isSubmitting"
              @click="openDeclineDialog(item)"
              class="flex-1 py-1.5 text-xs font-bold text-rose-600 border border-rose-200 dark:border-rose-800 rounded-lg text-center disabled:opacity-50"
            >
              {{ isSubmitting ? 'Declining…' : 'Decline' }}
            </button>
          </div>
          <div v-else class="text-[11px] text-slate-400 italic">
            {{ item.message || 'Waiting on prior approver' }}
          </div>
        </article>
      </div>
    </div>

    <!-- Decline Remarks Global Modal (AC-7) -->
    <Modal :show="showDeclineModal" @update:show="showDeclineModal = $event" dialogClass="max-w-md">
      <div class="p-6 space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400">
            <i class="mdi mdi-alert-circle text-xl"></i>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Decline Application</h3>
          </div>
          <button @click="showDeclineModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
            <i class="mdi mdi-close text-lg"></i>
          </button>
        </div>

        <p class="text-xs text-slate-500 dark:text-slate-400">
          Provide formal remarks for declining this request from <strong>{{ itemToDecline?.name }}</strong>.
        </p>

        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
            Reason / Remarks <span class="text-rose-500">*</span>
          </label>
          <textarea
            v-model="declineRemarks"
            rows="3"
            class="w-full p-3 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:outline-hidden"
            placeholder="State the reason for declining this filing..."
          ></textarea>
          <p v-if="declineError" class="text-[11px] text-rose-500 font-medium mt-1">
            {{ declineError }}
          </p>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
          <button
            @click="showDeclineModal = false"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            :disabled="!declineRemarks.trim() || isSubmitting"
            @click="confirmDecline"
            class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 disabled:opacity-40 rounded-xl shadow-xs transition-colors"
          >
            Confirm Decline
          </button>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import Modal from '@/src/components/Modal.vue';
import type { PendingApproval, ApprovalAlias } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    approvals?: PendingApproval[];
    loading?: boolean;
    isSubmitting?: boolean;
  }>(),
  {
    approvals: () => [],
    loading: false,
    isSubmitting: false,
  }
);

const emit = defineEmits<{
  (e: 'approve', item: PendingApproval): void;
  (e: 'decline', item: PendingApproval, reason: string): void;
}>();

const safeApprovals = computed(() => (Array.isArray(props.approvals) ? props.approvals : []));
const displayed = computed(() => safeApprovals.value.slice(0, 6));

// Decline Modal State
const showDeclineModal = ref(false);
const itemToDecline = ref<PendingApproval | null>(null);
const declineRemarks = ref('');
const declineError = ref('');

const openDeclineDialog = (item: PendingApproval) => {
  itemToDecline.value = item;
  declineRemarks.value = '';
  declineError.value = '';
  showDeclineModal.value = true;
};

const confirmDecline = () => {
  if (!declineRemarks.value.trim()) {
    declineError.value = 'A reason is required to decline a request.';
    return;
  }
  if (itemToDecline.value) {
    emit('decline', itemToDecline.value, declineRemarks.value.trim());
    showDeclineModal.value = false;
    itemToDecline.value = null;
  }
};

const getBadgeStyle = (alias: ApprovalAlias | string) => {
  const styles: Record<string, string> = {
    leave: 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/60',
    ot: 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 border border-indigo-200/60 dark:border-indigo-800/60',
    cs: 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/60',
    obt: 'bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/60',
    aa: 'bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-400 border border-sky-200/60 dark:border-sky-800/60',
  };
  return styles[alias] || 'bg-slate-50 dark:bg-slate-750 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700';
};
</script>
