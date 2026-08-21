<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Card Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Pending Leave Applications</h3>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Review and take immediate action on employee time-off requests</p>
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
          description="There are no pending leave requests awaiting HR approval at this moment."
          icon="mdi mdi-calendar-check-outline"
        />
      </div>

      <!-- Desktop / Tablet Table View -->
      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/70 dark:bg-slate-900/40 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/80">
            <th class="px-6 py-3.5">Employee</th>
            <th class="px-6 py-3.5">Leave Type</th>
            <th class="px-6 py-3.5">Schedule / Duration</th>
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
              <p class="text-xs font-bold text-slate-900 dark:text-white">{{ item.employeeName }}</p>
              <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ item.department }}</p>
            </td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-tight bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/60">
                {{ item.leaveType }}
              </span>
            </td>
            <td class="px-6 py-4">
              <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ item.date }}</p>
              <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ item.duration }}</p>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <!-- Decline Button -->
                <button
                  type="button"
                  :disabled="isRowInFlight(item.id)"
                  @click="$emit('decline', item)"
                  class="px-3 py-1.5 rounded-lg text-xs font-bold text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800/60 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                  title="Decline leave application"
                >
                  <span v-if="isRowInFlight(item.id)" class="flex items-center gap-1">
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
                  :disabled="isRowInFlight(item.id)"
                  @click="$emit('approve', item)"
                  class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-500 dark:hover:bg-emerald-600 shadow-xs hover:shadow-sm transition-all disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                  title="Approve leave application"
                >
                  <span v-if="isRowInFlight(item.id)" class="flex items-center gap-1">
                    <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Processing
                  </span>
                  <span v-else>Approve</span>
                </button>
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
              <p class="text-xs font-bold text-slate-900 dark:text-white">{{ item.employeeName }}</p>
              <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ item.department }}</p>
            </div>
            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400">
              {{ item.leaveType }}
            </span>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300">
            <span class="font-semibold">{{ item.date }}</span> &middot; {{ item.duration }}
          </p>

          <div class="flex items-center gap-2 pt-1">
            <button
              type="button"
              :disabled="isRowInFlight(item.id)"
              @click="$emit('approve', item)"
              class="flex-1 py-1.5 text-xs font-bold text-white bg-emerald-600 rounded-lg text-center disabled:opacity-50"
            >
              {{ isRowInFlight(item.id) ? 'Approving…' : 'Approve' }}
            </button>
            <button
              type="button"
              :disabled="isRowInFlight(item.id)"
              @click="$emit('decline', item)"
              class="flex-1 py-1.5 text-xs font-bold text-rose-600 border border-rose-200 dark:border-rose-800 rounded-lg text-center disabled:opacity-50"
            >
              {{ isRowInFlight(item.id) ? 'Declining…' : 'Decline' }}
            </button>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';
import type { PendingLeave } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    leaves?: PendingLeave[];
    inFlightIds?: number[];
  }>(),
  {
    leaves: () => [],
    inFlightIds: () => []
  }
);

defineEmits<{
  (e: 'approve', item: PendingLeave): void;
  (e: 'decline', item: PendingLeave): void;
}>();

const safeLeaves = computed(() => (Array.isArray(props.leaves) ? props.leaves : []));
const displayed = computed(() => safeLeaves.value.filter((l) => l.status === 0));

function isRowInFlight(id: number): boolean {
  return Array.isArray(props.inFlightIds) && props.inFlightIds.includes(id);
}
</script>
