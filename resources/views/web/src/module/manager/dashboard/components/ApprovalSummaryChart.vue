<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2.5">
            <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Cutoff Approval Summary</h3>
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-red-50 dark:bg-red-950/60 text-red-700 dark:text-red-400 border border-red-200/60 dark:border-red-800/60">
              Active Cutoff
            </span>
          </div>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Application decisions and processing throughput for the active payroll window</p>
        </div>

        <!-- View Mode Tab Switcher -->
        <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-900/60 rounded-xl self-start sm:self-auto border border-slate-200/60 dark:border-slate-800">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            type="button"
            @click="activeTab = tab.id"
            :class="[
              'flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 cursor-pointer',
              activeTab === tab.id
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-2xs font-bold'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'
            ]"
          >
            <i :class="[tab.icon, 'text-xs']"></i>
            <span>{{ tab.label }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Body Area -->
    <div class="p-5 md:p-6 flex-1 flex flex-col justify-between">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="animate-pulse space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div v-for="i in 3" :key="i" class="h-20 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
        </div>
        <div class="h-44 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
      </div>

      <!-- Empty State (No Cutoff Filings) -->
      <div v-else-if="total === 0" class="py-8">
        <EmptyState
          title="No Cutoff Filings"
          description="There are no application filings (leaves, overtime, shift changes, etc.) recorded for this cutoff period."
          icon="mdi mdi-chart-box-outline"
        />
      </div>

      <template v-else>
        <!-- 3 Interactive Metric Mini Cards (Shown in both views for consistent context) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
          <!-- Pending Action Card -->
          <div class="p-4 rounded-xl border border-amber-200/80 dark:border-amber-900/50 bg-amber-50/40 dark:bg-amber-950/20 transition-all hover:shadow-xs group">
            <div class="flex items-center justify-between">
              <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Pending Action</span>
              <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            </div>
            <p class="text-2xl font-extrabold text-amber-900 dark:text-amber-200 font-mono mt-1">{{ pending }}</p>
            <div class="flex items-center justify-between text-[11px] text-amber-700/80 dark:text-amber-400/80 mt-1">
              <span>Share of Filings</span>
              <span class="font-bold font-mono">{{ pendingShare }}%</span>
            </div>
          </div>

          <!-- Approved Filings Card -->
          <div class="p-4 rounded-xl border border-emerald-200/80 dark:border-emerald-900/50 bg-emerald-50/40 dark:bg-emerald-950/20 transition-all hover:shadow-xs group">
            <div class="flex items-center justify-between">
              <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Approved</span>
              <i class="mdi mdi-check-circle text-emerald-600 dark:text-emerald-400 text-sm"></i>
            </div>
            <p class="text-2xl font-extrabold text-emerald-900 dark:text-emerald-200 font-mono mt-1">{{ approved }}</p>
            <div class="flex items-center justify-between text-[11px] text-emerald-700/80 dark:text-emerald-400/80 mt-1">
              <span>Approval Rate</span>
              <span class="font-bold font-mono">{{ approvalRate }}%</span>
            </div>
          </div>

          <!-- Declined Filings Card -->
          <div class="p-4 rounded-xl border border-rose-200/80 dark:border-rose-900/50 bg-rose-50/40 dark:bg-rose-950/20 transition-all hover:shadow-xs group">
            <div class="flex items-center justify-between">
              <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 dark:text-rose-400">Declined</span>
              <i class="mdi mdi-close-circle text-rose-600 dark:text-rose-400 text-sm"></i>
            </div>
            <p class="text-2xl font-extrabold text-rose-900 dark:text-rose-200 font-mono mt-1">{{ declined }}</p>
            <div class="flex items-center justify-between text-[11px] text-rose-700/80 dark:text-rose-400/80 mt-1">
              <span>Decline Rate</span>
              <span class="font-bold font-mono">{{ declineRate }}%</span>
            </div>
          </div>
        </div>

        <!-- ─── TAB 1: OVERVIEW DISTRIBUTION STREAM ───────────────────────── -->
        <div v-if="activeTab === 'overview'" class="space-y-4">
          <!-- Stacked Segment Bar with Gradient & Hover Glow -->
          <div>
            <div class="flex items-center justify-between text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">
              <span class="flex items-center gap-1.5">
                <i class="mdi mdi-chart-timeline-variant text-slate-400"></i>
                <span>Cutoff Workload Distribution</span>
              </span>
              <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ total }} Total Applications</span>
            </div>

            <div class="h-5 rounded-xl overflow-hidden flex bg-slate-100 dark:bg-slate-700/60 shadow-inner p-0.5 gap-0.5">
              <div
                v-for="seg in chartSegments"
                :key="seg.label"
                :class="[seg.color, 'h-full rounded-lg transition-all duration-500 relative group cursor-pointer']"
                :style="{ width: `${seg.pct}%` }"
              >
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                  <span class="text-[9px] font-extrabold text-white drop-shadow-xs">{{ seg.pct }}%</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Legend Chips -->
          <div class="grid grid-cols-3 gap-3 pt-1">
            <div
              v-for="seg in chartSegments"
              :key="seg.label"
              class="p-2.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/60 dark:bg-slate-900/30 flex items-center justify-between"
            >
              <div class="flex items-center gap-2">
                <span :class="['w-2.5 h-2.5 rounded-full', seg.color]"></span>
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ seg.label }}</span>
              </div>
              <span class="text-xs font-bold font-mono text-slate-900 dark:text-white">{{ seg.value }} <span class="text-[10px] text-slate-400 font-normal">({{ seg.pct }}%)</span></span>
            </div>
          </div>
        </div>

        <!-- ─── TAB 2: DETAILED BREAKDOWN BAR CHART & SUMMARY ─────────────── -->
        <div v-else class="space-y-4">
          <div class="relative h-44 pt-2">
            <!-- Y-Axis Gridlines & Labels -->
            <div class="absolute left-0 top-0 bottom-6 w-10 flex flex-col justify-between text-[10px] font-mono text-slate-400 dark:text-slate-500 pointer-events-none">
              <span>{{ maxBarValue }} req</span>
              <span>{{ Math.round(maxBarValue / 2) }} req</span>
              <span>0</span>
            </div>

            <!-- Bar Columns -->
            <div class="ml-12 h-full flex items-end gap-6 sm:gap-12 pb-6 justify-around border-b border-slate-100 dark:border-slate-700/80">
              <div
                v-for="data in barData"
                :key="data.label"
                class="flex flex-col items-center group flex-1 max-w-24"
              >
                <!-- Bar & Floating Tooltip -->
                <div class="relative w-full flex justify-center mb-2">
                  <div class="absolute bottom-full mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10 pointer-events-none">
                    <div class="bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-xl whitespace-nowrap">
                      {{ data.value }} requests ({{ total > 0 ? Math.round((data.value / total) * 100) : 0 }}%)
                    </div>
                  </div>

                  <div
                    v-if="data.value > 0"
                    :class="[
                      'w-full max-w-14 rounded-t-xl transition-all duration-300 cursor-pointer shadow-xs',
                      data.color,
                      data.hoverColor
                    ]"
                    :style="{
                      height: `${Math.max(16, (data.value / maxBarValue) * 110)}px`,
                    }"
                  />
                  <!-- Zero height flat baseline pill -->
                  <div
                    v-else
                    class="w-full max-w-14 h-1.5 rounded-full bg-slate-200 dark:bg-slate-700"
                  />
                </div>

                <!-- Label -->
                <span class="text-xs font-bold text-slate-700 dark:text-slate-300 text-center">{{ data.label }}</span>
                <span class="text-[10px] font-mono text-slate-400">{{ data.value }} req</span>
              </div>
            </div>
          </div>

          <!-- Status Table Row Metrics -->
          <div class="grid grid-cols-3 gap-2 text-center text-xs">
            <div class="p-2 rounded-lg bg-amber-50/50 dark:bg-amber-950/20 border border-amber-100 dark:border-amber-900/40">
              <span class="text-[10px] text-amber-700 dark:text-amber-400 font-bold block">Awaiting Review</span>
              <span class="font-mono font-extrabold text-amber-800 dark:text-amber-300">{{ pending }} items</span>
            </div>
            <div class="p-2 rounded-lg bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/40">
              <span class="text-[10px] text-emerald-700 dark:text-emerald-400 font-bold block">Approved Share</span>
              <span class="font-mono font-extrabold text-emerald-800 dark:text-emerald-300">{{ approvalRate }}%</span>
            </div>
            <div class="p-2 rounded-lg bg-rose-50/50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/40">
              <span class="text-[10px] text-rose-700 dark:text-rose-400 font-bold block">Declined Share</span>
              <span class="font-mono font-extrabold text-rose-800 dark:text-rose-300">{{ declineRate }}%</span>
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';

const props = withDefaults(
  defineProps<{
    pending?: number;
    approved?: number;
    declined?: number;
    loading?: boolean;
  }>(),
  {
    pending: 0,
    approved: 0,
    declined: 0,
    loading: false,
  }
);

const activeTab = ref<'overview' | 'breakdown'>('overview');

const tabs = [
  { id: 'overview' as const, label: 'Overview', icon: 'mdi mdi-chart-donut' },
  { id: 'breakdown' as const, label: 'Breakdown', icon: 'mdi mdi-chart-bar' }
];

const total = computed(() => (props.pending || 0) + (props.approved || 0) + (props.declined || 0));

const approvalRate = computed(() => {
  if (total.value === 0) return 0;
  return Math.round(((props.approved || 0) / total.value) * 100);
});

const declineRate = computed(() => {
  if (total.value === 0) return 0;
  return Math.round(((props.declined || 0) / total.value) * 100);
});

const pendingShare = computed(() => {
  if (total.value === 0) return 0;
  return Math.round(((props.pending || 0) / total.value) * 100);
});

const chartSegments = computed(() => {
  if (total.value === 0) {
    return [];
  }
  return [
    {
      label: 'Approved',
      value: props.approved || 0,
      color: 'bg-emerald-500',
      pct: Math.round(((props.approved || 0) / total.value) * 100)
    },
    {
      label: 'Pending',
      value: props.pending || 0,
      color: 'bg-amber-500',
      pct: Math.round(((props.pending || 0) / total.value) * 100)
    },
    {
      label: 'Declined',
      value: props.declined || 0,
      color: 'bg-rose-500',
      pct: Math.round(((props.declined || 0) / total.value) * 100)
    }
  ].filter((s) => s.value > 0 || total.value === 0);
});

const barData = computed(() => [
  { label: 'Pending', value: props.pending || 0, color: 'bg-linear-to-t from-amber-500 to-amber-400', hoverColor: 'hover:brightness-110' },
  { label: 'Approved', value: props.approved || 0, color: 'bg-linear-to-t from-emerald-500 to-teal-400', hoverColor: 'hover:brightness-110' },
  { label: 'Declined', value: props.declined || 0, color: 'bg-linear-to-t from-rose-500 to-rose-400', hoverColor: 'hover:brightness-110' }
]);

const maxBarValue = computed(() => Math.max(...barData.value.map((d) => d.value), 1));
</script>
