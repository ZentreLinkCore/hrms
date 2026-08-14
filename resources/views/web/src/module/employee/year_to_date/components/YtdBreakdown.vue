<template>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    
    <!-- Earnings Breakdown -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-giftcard text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Earnings Distribution</h3>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">YTD cumulative distribution of income sources</p>
        </div>
      </div>

      <div v-if="!earnings || earnings.length === 0" class="py-8 text-center text-slate-400 text-xs italic">
        No earnings recorded for this period.
      </div>

      <div v-else class="space-y-4">
        <div v-for="(item, idx) in earnings" :key="item.label" class="space-y-2">
          <div class="flex items-center justify-between text-xs font-bold">
            <div class="flex items-center gap-2">
              <i v-if="item.icon" :class="['mdi text-base opacity-70', item.icon]"></i>
              <span class="text-slate-700 dark:text-slate-200">{{ item.label }}</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-slate-400 dark:text-slate-500 font-semibold text-[11px]">{{ item.percentage }}%</span>
              <span class="text-slate-900 dark:text-white tabular-nums">₱{{ fmt(item.amount) }}</span>
            </div>
          </div>
          <!-- Progress bar -->
          <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700/60 overflow-hidden">
            <div 
              class="h-full rounded-full transition-all duration-500"
              :class="getEarningsColor(idx)"
              :style="{ width: `${Math.min(100, Math.max(0, item.percentage))}%` }"
            ></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Deductions Breakdown -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-scissors-cutting text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Deductions & Statutory Taxes</h3>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">YTD cumulative taxes, government contributions, and loans</p>
        </div>
      </div>

      <div v-if="!deductions || deductions.length === 0" class="py-8 text-center text-slate-400 text-xs italic">
        No deductions recorded for this period.
      </div>

      <div v-else class="space-y-4">
        <div v-for="(item, idx) in deductions" :key="item.label" class="space-y-2">
          <div class="flex items-center justify-between text-xs font-bold">
            <div class="flex items-center gap-2">
              <i v-if="item.icon" :class="['mdi text-base opacity-70', item.icon]"></i>
              <span class="text-slate-700 dark:text-slate-200">{{ item.label }}</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-slate-400 dark:text-slate-500 font-semibold text-[11px]">{{ item.percentage }}%</span>
              <span class="text-slate-900 dark:text-white tabular-nums">₱{{ fmt(item.amount) }}</span>
            </div>
          </div>
          <!-- Progress bar -->
          <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700/60 overflow-hidden">
            <div 
              class="h-full rounded-full transition-all duration-500"
              :class="getDeductionsColor(idx)"
              :style="{ width: `${Math.min(100, Math.max(0, item.percentage))}%` }"
            ></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import type { YtdBreakdownItem } from '../types/types.year_to_date';
import { fmt } from '../utils/year_to_date.utils';

defineProps<{
  earnings: YtdBreakdownItem[];
  deductions: YtdBreakdownItem[];
}>();

function getEarningsColor(idx: number): string {
  const colors = [
    'bg-[#CB793A]',
    'bg-emerald-500',
    'bg-teal-500',
    'bg-amber-500',
    'bg-sky-500',
  ];
  return colors[idx % colors.length];
}

function getDeductionsColor(idx: number): string {
  const colors = [
    'bg-rose-500',
    'bg-blue-500',
    'bg-indigo-500',
    'bg-amber-600',
    'bg-violet-500',
  ];
  return colors[idx % colors.length];
}
</script>
