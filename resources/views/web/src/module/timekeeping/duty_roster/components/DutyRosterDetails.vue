<template>
  <Modal
    :show="isOpen"
    dialogClass="max-w-xl"
    @close="$emit('close')"
  >
    <!-- Modal Header -->
    <div class="px-6 py-4 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between bg-slate-50/60 dark:bg-slate-900/40">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/40 flex items-center justify-center text-blue-600 dark:text-blue-400">
          <i class="mdi mdi-clipboard-text-clock-outline text-lg"></i>
        </div>
        <div>
          <h4 class="text-xs font-black text-slate-850 dark:text-white uppercase tracking-wider">
            Shift Schedule Inspector
          </h4>
          <p class="text-[11px] font-mono font-bold text-slate-400 dark:text-slate-400">
            {{ formatDateLabel(date) }}
          </p>
        </div>
      </div>
      <button
        type="button"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-200/60 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        @click="$emit('close')"
      >
        <i class="mdi mdi-close text-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div v-if="employee && details" class="p-6 space-y-4 max-h-[70vh] overflow-y-auto scrollbar-thin">
      <!-- 1. Lock Warning Banner if Unit is Locked -->
      <div
        v-if="details.is_locked"
        class="p-4 rounded-2xl bg-blue-50/80 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/60 flex items-start gap-3"
      >
        <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm mt-0.5">
          <i class="mdi mdi-lock text-base"></i>
        </div>
        <div>
          <h5 class="text-xs font-bold text-blue-900 dark:text-blue-200">
            Duty Roster Frozen & Locked
          </h5>
          <p class="text-[11px] text-blue-700/80 dark:text-blue-300/80 mt-0.5 leading-relaxed font-medium">
            This unit's schedule is locked for the selected pay period. Shift modifications, deletions, and swapping are disabled.
          </p>
        </div>
      </div>

      <!-- 2. Employee Profile Card -->
      <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-black text-sm shadow-md shrink-0">
          {{ getInitials(employee.fullname) }}
        </div>
        <div class="min-w-0">
          <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate">
            {{ employee.fullname }}
          </h4>
          <p class="text-xs font-mono font-bold text-slate-400 dark:text-slate-400 truncate mt-0.5">
            {{ employee.empid }} • {{ employee.department }}
          </p>
          <p class="text-xs text-slate-600 dark:text-slate-300 truncate mt-0.5 font-medium">
            {{ employee.position }}
          </p>
        </div>
      </div>

      <!-- 3. Shift Details Specification Grid -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 space-y-3 shadow-xs">
        <h5 class="text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider">
          Assignment Details
        </h5>

        <div class="grid grid-cols-2 gap-3.5">
          <!-- Assigned Shift -->
          <div>
            <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Assigned Shift
            </span>
            <div class="mt-1 font-bold text-xs text-slate-900 dark:text-white flex items-center gap-1.5">
              <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="getShiftDotClass(details.shiftCode)"></span>
              <span>{{ details.shiftName }}</span>
            </div>
          </div>

          <!-- Schedule Hours -->
          <div>
            <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Working Hours
            </span>
            <div class="mt-1 text-xs font-mono font-bold text-slate-700 dark:text-slate-200">
              {{ details.timeRange }}
            </div>
          </div>

          <!-- Location -->
          <div>
            <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Site / Office
            </span>
            <div class="mt-1 text-xs font-semibold text-slate-700 dark:text-slate-200 flex items-center gap-1">
              <i class="mdi mdi-map-marker text-slate-400 text-sm"></i>
              <span>{{ formatLocation(details.location) }}</span>
            </div>
          </div>

          <!-- Supervisor -->
          <div>
            <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Supervisor
            </span>
            <div class="mt-1 text-xs font-semibold text-slate-700 dark:text-slate-200">
              {{ details.supervisor || 'Department Head' }}
            </div>
          </div>
        </div>

        <!-- Approval Status -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Approval Status
          </span>
          <div class="mt-1.5">
            <StatusBadge :status="details.status.toLowerCase()" :custom-label="details.status" />
          </div>
        </div>

        <!-- Schedule Notes -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
            Handover & Shift Notes
          </span>
          <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 p-3 rounded-xl border border-slate-200/60 dark:border-slate-700/60 leading-relaxed font-medium">
            {{ details.notes || 'No special handover instructions or shift notes provided.' }}
          </p>
        </div>
      </div>

      <!-- 4. Update Logs & History Timeline -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 shadow-xs space-y-3">
        <h5 class="text-[11px] font-black uppercase text-slate-400 dark:text-slate-400 tracking-wider">
          Audit Trail & History
        </h5>

        <div v-if="details.history && details.history.length > 0" class="space-y-3 mt-2">
          <div
            v-for="(log, idx) in details.history"
            :key="idx"
            class="flex gap-3 text-xs"
          >
            <div class="flex flex-col items-center">
              <div class="w-2 h-2 rounded-full bg-blue-500 mt-1"></div>
              <div v-if="idx < details.history.length - 1" class="w-0.5 grow bg-slate-200 dark:bg-slate-700 my-1"></div>
            </div>
            <div class="min-w-0 pb-1">
              <p class="font-bold text-slate-800 dark:text-white">
                {{ log.action }}
              </p>
              <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                By <span class="text-slate-700 dark:text-slate-300">{{ log.user }}</span> • {{ log.timestamp }}
              </p>
              <p v-if="log.comments" class="text-[11px] text-slate-600 dark:text-slate-400 italic mt-0.5">
                "{{ log.comments }}"
              </p>
            </div>
          </div>
        </div>
        <p v-else class="text-xs text-slate-400 dark:text-slate-500 italic">
          No modification history recorded for this entry.
        </p>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="px-6 py-3.5 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-end bg-slate-50 dark:bg-slate-900/40">
      <button
        type="button"
        class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        @click="$emit('close')"
      >
        Close Inspector
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import type { RosterEmployee, RosterCell } from '../types/types.duty_roster';

const props = defineProps<{
  isOpen: boolean;
  employee: RosterEmployee | null;
  date: string;
  details: RosterCell | null;
}>();

defineEmits<{
  (e: 'close'): void;
}>();

function formatDateLabel(dateStr: string): string {
  if (!dateStr) return '';
  const d = new Date(dateStr + 'T00:00:00');
  return d.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
}

function getInitials(name?: string): string {
  if (!name) return 'EMP';
  const parts = name.split(' ');
  return parts.length > 1
    ? `${parts[0].charAt(0)}${parts[1].charAt(0)}`
    : parts[0].substring(0, 2).toUpperCase();
}

function getShiftDotClass(code?: string): string {
  switch (code) {
    case 'MORN': return 'bg-blue-500';
    case 'NGHT': return 'bg-indigo-500';
    case 'MID': return 'bg-cyan-500';
    case 'WFH': return 'bg-purple-500';
    case 'LEAV': return 'bg-rose-500';
    case 'REST': return 'bg-slate-400';
    default: return 'bg-blue-500';
  }
}

function formatLocation(loc?: string | number): string {
  if (!loc || loc === '1' || loc === 1 || loc === '0' || loc === 0) {
    return 'Main Office';
  }
  return String(loc);
}
</script>
