<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  shiftSwaps: { type: Number, default: 0 },
  adjustments: { type: Number, default: 0 },
  overtime: { type: Number, default: 0 },
  loading: { type: Boolean, default: false }
});

const activeTab = ref('overview');

const tabs = [
  { id: 'overview', label: 'Overview' },
  { id: 'breakdown', label: 'Breakdown' }
];

const total = computed(() => props.shiftSwaps + props.adjustments + props.overtime);

const chartSegments = computed(() => {
  if (total.value === 0) {
    return [
      { label: 'Shift Swaps', value: 0, color: 'bg-purple-400', pct: 34 },
      { label: 'Adjustments', value: 0, color: 'bg-blue-400', pct: 33 },
      { label: 'Overtime', value: 0, color: 'bg-teal-400', pct: 33 }
    ];
  }
  return [
    { label: 'Shift Swaps', value: props.shiftSwaps, color: 'bg-purple-400', pct: Math.round((props.shiftSwaps / total.value) * 100) },
    { label: 'Adjustments', value: props.adjustments, color: 'bg-blue-400', pct: Math.round((props.adjustments / total.value) * 100) },
    { label: 'Overtime', value: props.overtime, color: 'bg-teal-400', pct: Math.round((props.overtime / total.value) * 100) }
  ];
});

const barData = computed(() => [
  { label: 'Shift Swaps', value: props.shiftSwaps, color: 'bg-purple-400 dark:bg-purple-500', hoverColor: 'hover:bg-purple-500' },
  { label: 'Adjustments', value: props.adjustments, color: 'bg-blue-400 dark:bg-blue-500', hoverColor: 'hover:bg-blue-500' },
  { label: 'Overtime', value: props.overtime, color: 'bg-teal-400 dark:bg-teal-500', hoverColor: 'hover:bg-teal-500' }
]);

const maxBarValue = computed(() => Math.max(...barData.value.map(d => d.value), 1));
</script>

<template>
  <div class="card h-full">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Operations Queue Summary</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Pending requests by type for the current cutoff</p>
        </div>
        <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-lg">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-md transition-all duration-200',
              activeTab === tab.id
                ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
            ]"
          >
            {{ tab.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="p-5 md:p-6">
      <div v-if="loading" class="animate-pulse space-y-4">
        <div class="h-10 w-48 bg-slate-200 dark:bg-slate-700 rounded"></div>
        <div class="h-48 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
      </div>

      <template v-else>
        <div class="flex flex-wrap items-center gap-6 sm:gap-8 mb-6">
          <div>
            <p class="text-3xl font-bold text-slate-900 dark:text-white">{{ total }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Pending Items</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div>
            <p class="text-lg font-semibold text-amber-600 dark:text-amber-400">{{ shiftSwaps }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Shift Swaps</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div class="hidden sm:block">
            <p class="text-lg font-semibold text-rose-600 dark:text-rose-400">{{ adjustments + overtime }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Time Corrections</p>
          </div>
        </div>

        <div v-if="activeTab === 'overview'" class="space-y-4">
          <div class="h-8 rounded-full overflow-hidden flex bg-slate-100 dark:bg-slate-800">
            <div
              v-for="seg in chartSegments"
              :key="seg.label"
              :class="[seg.color, 'transition-all duration-500 relative group']"
              :style="{ width: total > 0 ? `${seg.pct}%` : `${100 / chartSegments.length}%` }"
            >
              <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <span class="text-[10px] font-bold text-white drop-shadow">{{ seg.value }}</span>
              </div>
            </div>
          </div>
          <div class="flex flex-wrap items-center justify-center gap-6 pt-2">
            <div v-for="seg in chartSegments" :key="seg.label" class="flex items-center gap-2">
              <div :class="['w-3 h-3 rounded-sm', seg.color]"></div>
              <span class="text-xs text-slate-500 dark:text-slate-400">{{ seg.label }} ({{ seg.value }})</span>
            </div>
          </div>
        </div>

        <div v-else class="relative h-52">
          <div class="ml-10 h-full flex items-end gap-6 sm:gap-10 pb-8 justify-center">
            <div
              v-for="data in barData"
              :key="data.label"
              class="flex flex-col items-center group flex-1 max-w-[80px]"
            >
              <div
                :class="['w-full max-w-[48px] rounded-t-lg transition-all duration-300', data.color, data.hoverColor]"
                :style="{ height: `${(data.value / maxBarValue) * 140 + 8}px`, minHeight: data.value > 0 ? '8px' : '4px' }"
              />
              <span class="text-xs font-medium text-slate-600 dark:text-slate-400 text-center mt-2">{{ data.label }}</span>
            </div>
          </div>
        </div>

        <div v-if="total === 0" class="text-center py-6 text-sm text-slate-400 dark:text-slate-500">
          No pending operations. The queue is clear.
        </div>
      </template>
    </div>
  </div>
</template>
