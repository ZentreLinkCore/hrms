<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-cash-multiple text-amber-500 text-lg"></i>
        Compensation & Benefits
      </h3>
    </div>

    <div class="p-6">
      <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
        <i class="mdi mdi-calendar-star-outline"></i>
        Leave Entitlements
      </h4>

      <div v-if="!leaveData.data || leaveData.data.length === 0" class="text-center py-6 text-slate-400 text-sm">
        No leave entitlements assigned.
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="(item, idx) in leaveData.data"
          :key="item.leavetype"
          class="border border-slate-200/60 dark:border-slate-700/80 rounded-xl overflow-hidden bg-slate-50/30 dark:bg-slate-800/30"
        >
          <!-- Accordion Header Button -->
          <button
            type="button"
            @click="toggleAccordion(idx)"
            class="w-full px-4 py-3 flex items-center justify-between text-left font-semibold text-slate-800 dark:text-slate-200 hover:bg-slate-100/60 dark:hover:bg-slate-700/40 transition-colors"
          >
            <div class="flex items-center gap-2 text-sm">
              <i class="mdi mdi-circle-small text-amber-500"></i>
              <span>{{ item.leavetype }}</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                Bal: {{ item.balance }}
              </span>
              <i
                class="mdi mdi-chevron-down text-lg text-slate-400 transition-transform duration-200"
                :class="{ 'rotate-180': openIndexes.includes(idx) }"
              ></i>
            </div>
          </button>

          <!-- Accordion Body -->
          <div v-show="openIndexes.includes(idx)" class="px-4 py-3 border-t border-slate-200/60 dark:border-slate-700/60 bg-white dark:bg-slate-800/90 text-xs space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-slate-400">Total Entitled</span>
              <span class="font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700 px-2 py-0.5 rounded-md">{{ item.entitle }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-slate-400">Used</span>
              <span class="font-bold text-amber-600 bg-amber-50 dark:bg-amber-900/30 px-2 py-0.5 rounded-md">{{ item.used }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-500 dark:text-slate-400">Pending Approval</span>
              <span class="font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded-md">{{ item.pending }}</span>
            </div>
            <div class="flex items-center justify-between pt-1 border-t border-slate-100 dark:border-slate-700/50 font-semibold">
              <span class="text-slate-700 dark:text-slate-300">Remaining Balance</span>
              <span
                class="font-bold px-2 py-0.5 rounded-md"
                :class="item.balance > 0 ? 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 border border-rose-500/20'"
              >
                {{ item.balance }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Button to View Full Compensation & Benefits Modal -->
      <div class="mt-5 text-right">
        <button
          type="button"
          @click="$emit('open-compensation-modal')"
          class="w-full sm:w-auto px-4 py-2 text-xs font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-900/30 hover:bg-amber-100 dark:hover:bg-amber-900/50 border border-amber-200 dark:border-amber-700/50 rounded-xl transition-all flex items-center justify-center gap-2 shadow-xs"
        >
          <i class="mdi mdi-eye-outline text-sm"></i>
          <span>View Compensation & Allowances</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import type { LeaveData } from '../types/employee_details.types';

defineProps<{
  leaveData: LeaveData;
}>();

defineEmits<{
  (e: 'open-compensation-modal'): void;
}>();

const openIndexes = ref<number[]>([0]); // First leave expanded by default

function toggleAccordion(idx: number) {
  if (openIndexes.value.includes(idx)) {
    openIndexes.value = openIndexes.value.filter((i) => i !== idx);
  } else {
    openIndexes.value.push(idx);
  }
}
</script>
