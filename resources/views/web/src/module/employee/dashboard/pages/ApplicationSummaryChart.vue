<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  pending: { type: Number, default: 0 },
  approved: { type: Number, default: 0 },
  declined: { type: Number, default: 0 },
  loading: { type: Boolean, default: false }
});

const activeTab = ref('overview');

const tabs = [
  { id: 'overview', label: 'Overview' },
  { id: 'breakdown', label: 'Breakdown' }
];

const total = computed(() => props.pending + props.approved + props.declined);

const chartSegments = computed(() => {
  if (total.value === 0) {
    return [
      { label: 'Pending', value: 0, color: 'bg-amber-400', pct: 33 },
      { label: 'Approved', value: 0, color: 'bg-emerald-400', pct: 33 },
      { label: 'Declined', value: 0, color: 'bg-rose-400', pct: 34 }
    ];
  }
  return [
    {
      label: 'Pending',
      value: props.pending,
      color: 'bg-amber-400',
      pct: Math.round((props.pending / total.value) * 100)
    },
    {
      label: 'Approved',
      value: props.approved,
      color: 'bg-emerald-400',
      pct: Math.round((props.approved / total.value) * 100)
    },
    {
      label: 'Declined',
      value: props.declined,
      color: 'bg-rose-400',
      pct: Math.round((props.declined / total.value) * 100)
    }
  ];
});

const approvalRate = computed(() => {
  if (total.value === 0) return 0;
  return Math.round((props.approved / total.value) * 100);
});

const barData = computed(() => [
  { label: 'Pending', value: props.pending, color: 'bg-amber-400 dark:bg-amber-500', hoverColor: 'hover:bg-amber-500' },
  { label: 'Approved', value: props.approved, color: 'bg-emerald-400 dark:bg-emerald-500', hoverColor: 'hover:bg-emerald-500' },
  { label: 'Declined', value: props.declined, color: 'bg-rose-400 dark:bg-rose-500', hoverColor: 'hover:bg-rose-500' }
]);

const maxBarValue = computed(() => Math.max(...barData.value.map(d => d.value), 1));
</script>

<template>
  <div class="card h-full border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Application Summary</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Your request status for the current cutoff period</p>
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
        <div class="flex gap-8">
          <div class="h-10 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
          <div class="h-10 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
        </div>
        <div class="h-48 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
      </div>

      <template v-else>
        <!-- Summary stats -->
        <div class="flex flex-wrap items-center gap-6 sm:gap-8 mb-6">
          <div>
            <p class="text-3xl font-bold text-slate-900 dark:text-white">{{ total }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Requests</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div>
            <div class="flex items-center gap-1">
              <span class="text-lg font-semibold text-emerald-600 dark:text-emerald-400">{{ approvalRate }}%</span>
              <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Approval Rate</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div class="hidden sm:block">
            <p class="text-lg font-semibold text-amber-600 dark:text-amber-400">{{ pending }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Awaiting Review</p>
          </div>
        </div>

        <!-- Overview: stacked bar -->
        <div v-if="activeTab === 'overview'" class="space-y-4">
          <div class="h-8 rounded-full overflow-hidden flex bg-slate-100 dark:bg-slate-800">
            <div
              v-for="(seg, idx) in chartSegments"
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
              <span class="text-xs text-slate-500 dark:text-slate-400">
                {{ seg.label }} ({{ seg.value }})
              </span>
            </div>
          </div>
        </div>

        <!-- Breakdown: bar chart -->
        <div v-else class="relative h-52">
          <div class="absolute left-0 top-0 bottom-8 w-8 flex flex-col justify-between text-xs text-slate-400 dark:text-slate-500">
            <span>{{ maxBarValue }}</span>
            <span>{{ Math.round(maxBarValue / 2) }}</span>
            <span>0</span>
          </div>
          <div class="ml-10 h-full flex items-end gap-6 sm:gap-10 pb-8 justify-center">
            <div
              v-for="data in barData"
              :key="data.label"
              class="flex flex-col items-center group flex-1 max-w-[80px]"
            >
              <div class="relative w-full flex justify-center mb-2">
                <div class="absolute bottom-full mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                  <div class="bg-slate-800 dark:bg-slate-700 text-white text-xs font-medium px-2 py-1 rounded shadow-lg whitespace-nowrap">
                    {{ data.value }} requests
                  </div>
                </div>
                <div
                  :class="[
                    'w-full max-w-[48px] rounded-t-lg transition-all duration-300 cursor-pointer',
                    data.color,
                    data.hoverColor
                  ]"
                  :style="{ height: `${(data.value / maxBarValue) * 140 + 8}px`, minHeight: data.value > 0 ? '8px' : '4px' }"
                />
              </div>
              <span class="text-xs font-medium text-slate-600 dark:text-slate-400 text-center">{{ data.label }}</span>
            </div>
          </div>
          <div class="absolute left-10 right-0 top-0 bottom-8 pointer-events-none">
            <div class="h-full flex flex-col justify-between">
              <div class="border-t border-dashed border-slate-200 dark:border-slate-700"></div>
              <div class="border-t border-dashed border-slate-200 dark:border-slate-700"></div>
              <div class="border-t border-dashed border-slate-200 dark:border-slate-700"></div>
            </div>
          </div>
        </div>

        <div v-if="total === 0" class="text-center py-6 text-sm text-slate-400 dark:text-slate-500">
          No applications submitted yet this period. Use Quick Actions to file a request.
        </div>
      </template>
    </div>
  </div>
</template>
