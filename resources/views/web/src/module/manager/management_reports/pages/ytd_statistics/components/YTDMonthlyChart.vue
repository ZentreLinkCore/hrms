<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 md:p-6 border border-slate-200/70 dark:border-slate-700/80 shadow-xs flex flex-col space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-800 dark:text-white flex items-center gap-2">
          <i class="mdi mdi-chart-bell-curve-cumulative text-teal-600 dark:text-teal-400 text-base"></i>
          <span>Monthly Attendance & Lates Trend</span>
        </h3>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
          Hover over data points to inspect monthly attendance, tardiness, and undertime breakdown.
        </p>
      </div>

      <!-- Legend -->
      <div class="flex items-center gap-3 text-[11px] font-bold">
        <span class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400">
          <span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span>
          Attendance Rate (%)
        </span>
        <span class="flex items-center gap-1.5 text-rose-500 dark:text-rose-400">
          <span class="w-2.5 h-1.5 rounded-xs bg-rose-400"></span>
          Late Cases
        </span>
      </div>
    </div>

    <!-- Chart Visualization Container -->
    <div class="relative h-64 w-full pt-4 select-none">
      <svg
        viewBox="0 0 500 200"
        class="w-full h-full overflow-visible"
        @mouseleave="hoveredIndex = null"
      >
        <!-- Grid Reference Lines -->
        <line x1="30" y1="30" x2="480" y2="30" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
        <line x1="30" y1="80" x2="480" y2="80" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
        <line x1="30" y1="130" x2="480" y2="130" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
        <line x1="30" y1="170" x2="480" y2="170" stroke="currentColor" stroke-width="1" class="text-slate-200 dark:text-slate-700" />

        <!-- Y-Axis Benchmark Labels -->
        <text x="24" y="34" fill="currentColor" class="text-slate-400 text-[8px] font-mono" text-anchor="end">100%</text>
        <text x="24" y="84" fill="currentColor" class="text-slate-400 text-[8px] font-mono" text-anchor="end">95%</text>
        <text x="24" y="134" fill="currentColor" class="text-slate-400 text-[8px] font-mono" text-anchor="end">90%</text>
        <text x="24" y="173" fill="currentColor" class="text-slate-400 text-[8px] font-mono" text-anchor="end">85%</text>

        <!-- Vertical Guideline for Hovered Month -->
        <line
          v-if="hoveredIndex !== null"
          :x1="getX(hoveredIndex)"
          y1="25"
          :x2="getX(hoveredIndex)"
          y2="170"
          stroke="currentColor"
          class="text-teal-500/40 dark:text-teal-400/40"
          stroke-width="1.5"
          stroke-dasharray="3,3"
        />

        <!-- Late Occurrence Bars (Rose) -->
        <g v-for="(item, i) in trends" :key="'bar-' + i">
          <rect
            :x="getX(i) - 4"
            :y="170 - Math.min(130, item.lates * 7)"
            width="8"
            :height="Math.max(2, Math.min(130, item.lates * 7))"
            rx="2"
            fill="currentColor"
            :class="[
              hoveredIndex === i ? 'text-rose-500' : 'text-rose-400/50',
              'transition-all duration-200 pointer-events-none'
            ]"
          />
          <text
            v-if="item.lates > 0"
            :x="getX(i)"
            :y="170 - Math.min(130, item.lates * 7) - 4"
            fill="currentColor"
            :class="[
              hoveredIndex === i ? 'text-rose-600 dark:text-rose-300 font-black' : 'text-rose-500 dark:text-rose-400 font-bold',
              'text-[8px] pointer-events-none transition-all'
            ]"
            text-anchor="middle"
          >
            {{ item.lates }}
          </text>
        </g>

        <!-- Attendance Curve Area / Path (Teal) -->
        <path
          :d="areaPath"
          fill="currentColor"
          class="text-teal-500/10 dark:text-teal-500/5 pointer-events-none"
        />
        <path
          :d="curvePath"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          class="text-teal-500 pointer-events-none"
          stroke-linecap="round"
          stroke-linejoin="round"
        />

        <!-- Data Point Nodes -->
        <circle
          v-for="(item, i) in trends"
          :key="'node-' + i"
          :cx="getX(i)"
          :cy="getY(item.rate)"
          :r="hoveredIndex === i ? 6 : 3.5"
          fill="white"
          stroke="currentColor"
          :stroke-width="hoveredIndex === i ? 3 : 2"
          :class="[
            hoveredIndex === i ? 'text-teal-600 dark:text-teal-400' : 'text-teal-500',
            'transition-all duration-200 pointer-events-none'
          ]"
        />

        <!-- X-Axis Labels (Months) -->
        <text
          v-for="(item, i) in trends"
          :key="'month-' + i"
          :x="getX(i)"
          y="188"
          fill="currentColor"
          :class="[
            hoveredIndex === i ? 'text-teal-600 dark:text-teal-400 font-black text-[10px]' : 'text-slate-400 dark:text-slate-500 text-[9px] font-bold',
            'transition-all pointer-events-none'
          ]"
          text-anchor="middle"
        >
          {{ item.month }}
        </text>

        <!-- Interactive Invisible Hover Columns (Covers Full Height for Easy Hovering) -->
        <rect
          v-for="(_, i) in trends"
          :key="'hover-col-' + i"
          :x="getHoverColX(i)"
          y="15"
          :width="colWidth"
          height="175"
          fill="transparent"
          class="cursor-pointer"
          @mouseenter="hoveredIndex = i"
          @touchstart.passive="hoveredIndex = i"
        />
      </svg>

      <!-- Floating Interactive Tooltip Popover -->
      <transition name="fade">
        <div
          v-if="hoveredIndex !== null && hoveredTrend"
          class="absolute z-20 pointer-events-none transform transition-all duration-150 ease-out"
          :style="tooltipPositionStyle"
        >
          <div class="bg-slate-900/95 dark:bg-slate-950/95 text-white backdrop-blur-md px-3.5 py-2.5 rounded-xl shadow-xl border border-slate-700/80 min-w-44 space-y-2">
            <!-- Tooltip Header -->
            <div class="flex items-center justify-between border-b border-slate-700/60 pb-1.5">
              <span class="text-xs font-black text-slate-100 flex items-center gap-1.5">
                <i class="mdi mdi-calendar-month text-teal-400"></i>
                <span>{{ hoveredTrend.month }} Statistics</span>
              </span>
              <span
                :class="[
                  hoveredTrend.rate >= 95 ? 'bg-teal-500/20 text-teal-300 border-teal-500/40' : 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                  'px-1.5 py-0.5 rounded text-[10px] font-black border font-mono'
                ]"
              >
                {{ hoveredTrend.rate }}%
              </span>
            </div>

            <!-- Tooltip Metric Rows -->
            <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px]">
              <!-- Attendance Rate -->
              <div>
                <span class="text-[10px] text-slate-400 block font-medium">Attendance:</span>
                <span class="font-bold text-teal-400 font-mono">{{ hoveredTrend.rate }}%</span>
              </div>

              <!-- Late Incidents -->
              <div>
                <span class="text-[10px] text-slate-400 block font-medium">Late Incidents:</span>
                <span class="font-bold text-rose-400 font-mono">{{ hoveredTrend.lates }} cases</span>
              </div>

              <!-- Undertime Lost -->
              <div>
                <span class="text-[10px] text-slate-400 block font-medium">Undertime:</span>
                <span class="font-bold text-amber-300 font-mono">{{ hoveredTrend.undertimes || 0 }} hrs</span>
              </div>

              <!-- Absences -->
              <div>
                <span class="text-[10px] text-slate-400 block font-medium">Absences:</span>
                <span class="font-bold text-indigo-300 font-mono">{{ hoveredTrend.absences || 0 }} days</span>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { YTDMonthlyTrend } from '../../../types/types.management_reports';

const props = defineProps<{
  trends?: YTDMonthlyTrend[];
}>();

const hoveredIndex = ref<number | null>(null);

const defaultMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

const trends = computed<YTDMonthlyTrend[]>(() => {
  if (props.trends && props.trends.length > 0) {
    return props.trends;
  }
  return defaultMonths.map((m) => ({
    month: m,
    rate: 100,
    lates: 0,
    undertimes: 0,
    absences: 0
  }));
});

const hoveredTrend = computed<YTDMonthlyTrend | null>(() => {
  if (hoveredIndex.value === null) return null;
  return trends.value[hoveredIndex.value] || null;
});

function getX(index: number): number {
  const count = trends.value.length;
  const startX = 45;
  const endX = 475;
  const step = (endX - startX) / Math.max(1, count - 1);
  return startX + index * step;
}

const colWidth = computed(() => {
  const count = trends.value.length;
  const startX = 45;
  const endX = 475;
  return (endX - startX) / Math.max(1, count - 1);
});

function getHoverColX(index: number): number {
  return getX(index) - colWidth.value / 2;
}

function getY(rate: number): number {
  // Map rate from 85% to 100% -> y from 170 to 30
  const clamped = Math.max(85, Math.min(100, rate || 100));
  const normalized = (clamped - 85) / 15; // 0 to 1
  return 170 - normalized * 140;
}

const curvePath = computed(() => {
  if (trends.value.length === 0) return '';
  return trends.value
    .map((item, i) => {
      const prefix = i === 0 ? 'M' : 'L';
      return `${prefix} ${getX(i)} ${getY(item.rate)}`;
    })
    .join(' ');
});

const areaPath = computed(() => {
  if (trends.value.length === 0) return '';
  const firstX = getX(0);
  const lastX = getX(trends.value.length - 1);
  const linePoints = trends.value.map((item, i) => `${getX(i)} ${getY(item.rate)}`).join(' L ');
  return `M ${firstX} 170 L ${linePoints} L ${lastX} 170 Z`;
});

// Dynamic positioning of tooltip with boundary collision avoidance
const tooltipPositionStyle = computed(() => {
  if (hoveredIndex.value === null) return {};
  const count = trends.value.length;
  const percentX = (getX(hoveredIndex.value) / 500) * 100;
  const percentY = (getY(hoveredTrend.value?.rate || 100) / 200) * 100;

  // Left boundary (first 2 items) -> anchor left
  if (hoveredIndex.value <= 1) {
    return {
      left: `${percentX}%`,
      top: `${percentY}%`,
      transform: 'translate(10px, -70%)'
    };
  }

  // Right boundary (last 2 items) -> anchor right
  if (hoveredIndex.value >= count - 2) {
    return {
      left: `${percentX}%`,
      top: `${percentY}%`,
      transform: 'translate(-105%, -70%)'
    };
  }

  // Centered above the point
  return {
    left: `${percentX}%`,
    top: `${percentY}%`,
    transform: 'translate(-50%, -115%)'
  };
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(4px);
}
</style>
