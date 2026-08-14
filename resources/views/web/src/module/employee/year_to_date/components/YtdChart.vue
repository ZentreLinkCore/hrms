<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
      <div>
        <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Earnings & Take-Home Trend</h3>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Month-over-month progression of Gross Earnings vs. Net Cash Released</p>
      </div>
      <!-- Legends -->
      <div class="flex items-center gap-4 text-xs font-bold">
        <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
          <span class="w-2.5 h-2.5 rounded-full bg-[#CB793A]"></span>
          <span>Gross Earnings</span>
        </div>
        <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
          <span>Net Take-Home</span>
        </div>
      </div>
    </div>

    <!-- Chart container -->
    <div class="relative h-64 w-full" ref="chartContainer">
      <div v-if="!monthlyData || monthlyData.length === 0"
        class="h-full flex flex-col items-center justify-center text-slate-400 dark:text-slate-500 font-medium italic text-xs gap-2">
        <i class="mdi mdi-chart-line text-3xl opacity-40"></i>
        <span>No monthly trend data recorded for this calendar year.</span>
      </div>

      <svg v-else class="w-full h-full overflow-visible" viewBox="0 0 600 200" preserveAspectRatio="none">
        <!-- Gradients -->
        <defs>
          <linearGradient id="ytdGrossGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#CB793A" stop-opacity="0.25" />
            <stop offset="100%" stop-color="#CB793A" stop-opacity="0.0" />
          </linearGradient>
          <linearGradient id="ytdNetGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#10b981" stop-opacity="0.25" />
            <stop offset="100%" stop-color="#10b981" stop-opacity="0.0" />
          </linearGradient>
        </defs>

        <!-- Grid Lines -->
        <line v-for="grid in grids" :key="grid" x1="0" :y1="grid" x2="600" :y2="grid"
          class="stroke-slate-100 dark:stroke-slate-700/60" stroke-width="1" stroke-dasharray="4 4" />

        <!-- Area Paths -->
        <path :d="grossAreaPath" fill="url(#ytdGrossGrad)" />
        <path :d="netAreaPath" fill="url(#ytdNetGrad)" />

        <!-- Line Paths -->
        <path :d="grossLinePath" fill="none" stroke="#CB793A" stroke-width="2.5" stroke-linecap="round" />
        <path :d="netLinePath" fill="none" stroke="#10b981" stroke-width="2.5" stroke-linecap="round" />

        <!-- Interactive hover regions (columns) -->
        <rect v-for="(point, idx) in points" :key="'rect-' + idx" :x="point.x - 20" y="0" width="40" height="200"
          fill="transparent" class="cursor-pointer" @mouseenter="hoverIdx = idx" @mouseleave="hoverIdx = null" />

        <!-- Circles for Data Points -->
        <g v-for="(point, idx) in points" :key="'points-' + idx" class="pointer-events-none">
          <!-- Gross Points -->
          <circle :cx="point.x" :cy="point.grossY" r="4" fill="#ffffff" stroke="#CB793A" stroke-width="2.5" />
          <!-- Net Points -->
          <circle :cx="point.x" :cy="point.netY" r="4" fill="#ffffff" stroke="#10b981" stroke-width="2.5" />

          <!-- Active point indicator -->
          <g v-if="hoverIdx === idx">
            <line :x1="point.x" y1="0" :x2="point.x" y2="200" stroke="#94a3b8" stroke-width="1"
              stroke-dasharray="2 2" />
            <circle :cx="point.x" :cy="point.grossY" r="7" fill="#CB793A" fill-opacity="0.3" />
            <circle :cx="point.x" :cy="point.netY" r="7" fill="#10b981" fill-opacity="0.3" />
          </g>
        </g>
      </svg>

      <!-- Tooltip Overlays -->
      <div v-if="hoverIdx !== null && points[hoverIdx]"
        class="absolute z-10 p-3 bg-slate-900/95 dark:bg-slate-950 text-white rounded-xl shadow-xl text-[10px] pointer-events-none border border-slate-700/50 flex flex-col gap-1 min-w-[140px] transition-all duration-150 backdrop-blur-xs"
        :style="{ left: getTooltipX(points[hoverIdx].x), top: '10px' }">
        <p class="font-black text-[#E2A35A] border-b border-slate-800 pb-1 mb-1 text-xs">
          {{ monthlyData[hoverIdx].month }}
        </p>
        <div class="flex items-center justify-between gap-4">
          <span class="font-bold text-slate-400">Gross:</span>
          <span class="font-black text-[#E2A35A]">₱{{ fmt(monthlyData[hoverIdx].gross) }}</span>
        </div>
        <div class="flex items-center justify-between gap-4">
          <span class="font-bold text-slate-400">Net Take-Home:</span>
          <span class="font-black text-emerald-400">₱{{ fmt(monthlyData[hoverIdx].net) }}</span>
        </div>
        <div class="flex items-center justify-between gap-4">
          <span class="font-bold text-slate-400">Deductions:</span>
          <span class="font-semibold text-rose-400">₱{{ fmt(monthlyData[hoverIdx].deductions) }}</span>
        </div>
      </div>
    </div>

    <!-- Chart X-axis Labels -->
    <div v-if="monthlyData && monthlyData.length > 0"
      class="flex justify-between items-center px-2 mt-2 border-t border-slate-100 dark:border-slate-700/60 pt-3">
      <span v-for="item in monthlyData" :key="item.month"
        class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider w-12 text-center truncate">
        {{ item.month.substring(0, 3) }}
      </span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { YtdMonthlyRecord } from '../types/types.year_to_date';
import { fmt } from '../utils/year_to_date.utils';

const props = defineProps<{
  monthlyData: YtdMonthlyRecord[];
}>();

const hoverIdx = ref<number | null>(null);
const chartContainer = ref<HTMLElement | null>(null);

const grids = [40, 80, 120, 160];

// Compute max value for charting bounds
const maxBound = computed(() => {
  if (!props.monthlyData || props.monthlyData.length === 0) return 100000;
  const highest = Math.max(...props.monthlyData.map(d => Math.max(d.gross, d.net)));
  return Math.max(10000, Math.ceil((highest * 1.15) / 10000) * 10000);
});

// Map points to SVG coordinates (width 600, height 200, margin-top/bottom 15)
const points = computed(() => {
  if (!props.monthlyData || props.monthlyData.length === 0) return [];
  const n = props.monthlyData.length;
  const width = 600;
  const height = 200;
  const paddingY = 15;
  const usableHeight = height - (paddingY * 2);

  return props.monthlyData.map((d, idx) => {
    const x = n > 1 ? (idx / (n - 1)) * width : width / 2;
    const grossY = height - paddingY - ((d.gross / maxBound.value) * usableHeight);
    const netY = height - paddingY - ((d.net / maxBound.value) * usableHeight);
    return { x, grossY, netY };
  });
});

// Build SVG paths
const grossLinePath = computed(() => {
  const pts = points.value;
  if (pts.length === 0) return '';
  return pts.map((p, idx) => `${idx === 0 ? 'M' : 'L'} ${p.x} ${p.grossY}`).join(' ');
});

const netLinePath = computed(() => {
  const pts = points.value;
  if (pts.length === 0) return '';
  return pts.map((p, idx) => `${idx === 0 ? 'M' : 'L'} ${p.x} ${p.netY}`).join(' ');
});

const grossAreaPath = computed(() => {
  const pts = points.value;
  if (pts.length === 0) return '';
  const line = grossLinePath.value;
  return `${line} L ${pts[pts.length - 1].x} 200 L ${pts[0].x} 200 Z`;
});

const netAreaPath = computed(() => {
  const pts = points.value;
  if (pts.length === 0) return '';
  const line = netLinePath.value;
  return `${line} L ${pts[pts.length - 1].x} 200 L ${pts[0].x} 200 Z`;
});

// Placement helper for absolute-positioned tooltip
function getTooltipX(svgX: number) {
  if (!chartContainer.value) return '0px';
  const containerWidth = chartContainer.value.clientWidth;
  const relativeX = (svgX / 600) * containerWidth;

  if (relativeX > containerWidth - 150) {
    return `${relativeX - 155}px`;
  }
  return `${relativeX + 15}px`;
}
</script>
