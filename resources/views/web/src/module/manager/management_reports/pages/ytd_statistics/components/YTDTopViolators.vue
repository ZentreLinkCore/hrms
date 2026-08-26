<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 md:p-6 border border-slate-200/70 dark:border-slate-700/80 shadow-xs space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-800 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-alert-circle-outline text-amber-500 text-base"></i>
          <span>Top Tardiness Occurrences</span>
        </h3>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
          Subordinates with highest accumulated late instances and delay minutes.
        </p>
      </div>

      <span class="px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200/70 dark:border-amber-800/40 text-[11px] font-bold">
        Top {{ violators?.length || 0 }} Records
      </span>
    </div>

    <!-- Data Table Container (Mouse Drag to Scroll) -->
    <div
      ref="tableContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none rounded-xl border border-slate-200/60 dark:border-slate-700/60"
      @mousedown="onMouseDown"
      @mouseleave="onMouseLeave"
      @mouseup="onMouseUp"
      @mousemove="onMouseMove"
    >
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="border-b border-slate-200/80 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[10px] font-bold">
            <th class="py-3 px-4">Employee</th>
            <th class="py-3 px-4">Designation</th>
            <th class="py-3 px-4 text-center">Total Lost Time</th>
            <th class="py-3 px-4 text-left">Policy Threshold Status</th>
          </tr>
        </thead>
        <tbody v-if="violators && violators.length > 0" class="divide-y divide-slate-100 dark:divide-slate-800/80">
          <tr
            v-for="emp in violators"
            :key="emp.name"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors"
          >
            <!-- 1. Employee Info -->
            <td class="py-3.5 px-4 align-middle">
              <div class="flex items-center gap-2.5">
                <div
                  :class="[
                    emp.avatar_bg || 'bg-teal-500',
                    'w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs shrink-0 shadow-2xs'
                  ]"
                >
                  {{ getInitials(emp.name) }}
                </div>
                <div>
                  <h4 class="font-bold text-slate-900 dark:text-white leading-tight">
                    {{ emp.name }}
                  </h4>
                  <span class="text-[10px] text-slate-400 font-mono block mt-0.5">
                    Emp ID: {{ formatEmpId(emp.emp_id) }}
                  </span>
                </div>
              </div>
            </td>

            <!-- 2. Designation -->
            <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400 font-medium align-middle">
              {{ emp.rank || 'Staff' }}
            </td>

            <!-- 3. Total Lost Time (Hours & Minutes formatted) -->
            <td class="py-3.5 px-4 text-center align-middle">
              <div class="inline-flex flex-col items-center">
                <span class="inline-flex items-center gap-1.5 font-mono font-bold text-xs text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 px-2.5 py-1 rounded-lg border border-rose-200/60 dark:border-rose-800/40 shadow-2xs">
                  <i class="mdi mdi-clock-fast text-xs"></i>
                  <span>{{ formatLostTime(emp.mins) }}</span>
                </span>
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
                  {{ emp.mins }} total mins
                </span>
              </div>
            </td>

            <!-- 4. Structured Policy Threshold Column -->
            <td class="py-3.5 px-4 align-middle">
              <div class="space-y-1.5 min-w-44">
                <!-- Badge with Icon & Animated Dot -->
                <div class="flex items-center gap-1.5">
                  <span
                    :class="[
                      getThresholdMeta(emp.lates, emp.mins).badgeClass,
                      'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider border shadow-2xs'
                    ]"
                  >
                    <span :class="[getThresholdMeta(emp.lates, emp.mins).dotClass, 'w-1.5 h-1.5 rounded-full shrink-0']"></span>
                    <i :class="[getThresholdMeta(emp.lates, emp.mins).icon, 'text-xs shrink-0']"></i>
                    <span>{{ getThresholdMeta(emp.lates, emp.mins).level }}</span>
                  </span>
                </div>

                <!-- Mini Progress Gauge & Action Hint -->
                <div class="flex items-center gap-2">
                  <div class="flex-1 bg-slate-100 dark:bg-slate-700/80 rounded-full h-1.5 overflow-hidden">
                    <div
                      :class="[getThresholdMeta(emp.lates, emp.mins).progressBarClass, 'h-1.5 rounded-full transition-all duration-500']"
                      :style="{ width: `${getThresholdMeta(emp.lates, emp.mins).progressPercent}%` }"
                    ></div>
                  </div>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold whitespace-nowrap">
                    {{ getThresholdMeta(emp.lates, emp.mins).subLabel }}
                  </span>
                </div>
              </div>
            </td>
          </tr>
        </tbody>
        <tbody v-else>
          <tr>
            <td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500 text-xs">
              <i class="mdi mdi-check-circle-outline text-2xl text-teal-500 mb-1 block"></i>
              No critical tardiness offenders recorded for this calendar year.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { YTDTopViolator } from '../../../types/types.management_reports';

defineProps<{
  violators?: YTDTopViolator[];
}>();

const { getInitials } = useInitialProfile();

function formatEmpId(rawId: string | number | undefined): string {
  if (!rawId) return '-----';
  const str = String(rawId).trim();
  return /^\d+$/.test(str) ? str.padStart(5, '0') : str;
}

function formatLostTime(mins: number): string {
  if (!mins || mins <= 0) return '0m';
  const hours = Math.floor(mins / 60);
  const remainingMins = mins % 60;
  if (hours > 0) {
    return remainingMins > 0 ? `${hours}h ${remainingMins}m` : `${hours} hrs`;
  }
  return `${mins} mins`;
}

// Policy Threshold Classification Helper
interface ThresholdMeta {
  level: string;
  subLabel: string;
  badgeClass: string;
  icon: string;
  dotClass: string;
  progressPercent: number;
  progressBarClass: string;
}

function getThresholdMeta(lates: number, mins: number): ThresholdMeta {
  if (lates >= 10 || mins >= 240) {
    return {
      level: 'Action Limit',
      subLabel: `${lates}/10 cases (Breached)`,
      badgeClass: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-800/60',
      icon: 'mdi mdi-alert-octagon',
      dotClass: 'bg-rose-500 animate-pulse',
      progressPercent: 100,
      progressBarClass: 'bg-rose-500'
    };
  }
  if (lates >= 6 || mins >= 120) {
    return {
      level: 'Warning State',
      subLabel: `${lates}/10 cases (High)`,
      badgeClass: 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60',
      icon: 'mdi mdi-alert-circle',
      dotClass: 'bg-amber-500',
      progressPercent: Math.min(90, Math.round((lates / 10) * 100)),
      progressBarClass: 'bg-amber-500'
    };
  }
  if (lates >= 3 || mins >= 60) {
    return {
      level: 'Caution State',
      subLabel: `${lates}/10 cases (Moderate)`,
      badgeClass: 'bg-yellow-50 dark:bg-yellow-950/40 text-yellow-800 dark:text-yellow-300 border-yellow-200 dark:border-yellow-800/60',
      icon: 'mdi mdi-information-outline',
      dotClass: 'bg-yellow-500',
      progressPercent: Math.min(50, Math.round((lates / 10) * 100)),
      progressBarClass: 'bg-yellow-500'
    };
  }
  return {
    level: 'Monitored',
    subLabel: `${lates}/10 cases (Normal)`,
    badgeClass: 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-300 border-teal-200 dark:border-teal-800/60',
    icon: 'mdi mdi-shield-check-outline',
    dotClass: 'bg-teal-500',
    progressPercent: Math.max(10, Math.round((lates / 10) * 100)),
    progressBarClass: 'bg-teal-500'
  };
}

// Mouse drag-to-scroll logic
const tableContainer = ref<HTMLElement | null>(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function onMouseDown(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function onMouseLeave() {
  isDown = false;
}

function onMouseUp() {
  isDown = false;
}

function onMouseMove(e: MouseEvent) {
  if (!isDown || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

onBeforeUnmount(() => {
  isDown = false;
});
</script>
