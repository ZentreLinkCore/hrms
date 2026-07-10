<template>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <!-- Earnings Breakdown -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-9 h-9 rounded-lg bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-wallet-giftcard text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Earnings Breakdown</h3>
          <p class="text-xs text-slate-400 mt-0.5">YTD cumulative distribution of income sources</p>
        </div>
      </div>

      <div class="space-y-4">
        <div v-for="(item, idx) in earnings" :key="item.label" class="space-y-2">
          <div class="flex items-center justify-between text-xs font-bold">
            <span class="text-slate-600 dark:text-slate-350">{{ item.label }}</span>
            <div class="flex items-center gap-2">
              <span class="text-slate-400 dark:text-slate-500 font-semibold">{{ item.percentage }}%</span>
              <span class="text-slate-900 dark:text-white">₱{{ fmt(item.amount) }}</span>
            </div>
          </div>
          <!-- Progress bar -->
          <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700/60 overflow-hidden">
            <div 
              class="h-full rounded-full transition-all duration-500"
              :class="getEarningsColor(idx)"
              :style="{ width: item.percentage + '%' }"
            ></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Deductions Breakdown -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-9 h-9 rounded-lg bg-rose-55 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-scissors-cutting text-xl"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Deductions & Contributions</h3>
          <p class="text-xs text-slate-400 mt-0.5">YTD cumulative taxes, health funds, and loans</p>
        </div>
      </div>

      <div class="space-y-4">
        <div v-for="(item, idx) in deductions" :key="item.label" class="space-y-2">
          <div class="flex items-center justify-between text-xs font-bold">
            <span class="text-slate-600 dark:text-slate-350">{{ item.label }}</span>
            <div class="flex items-center gap-2">
              <span class="text-slate-400 dark:text-slate-500 font-semibold">{{ item.percentage }}%</span>
              <span class="text-slate-900 dark:text-white">₱{{ fmt(item.amount) }}</span>
            </div>
          </div>
          <!-- Progress bar -->
          <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700/60 overflow-hidden">
            <div 
              class="h-full rounded-full transition-all duration-500"
              :class="getDeductionsColor(idx)"
              :style="{ width: item.percentage + '%' }"
            ></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { fmt } from '../composables/useYearToDate';

defineProps({
  earnings: {
    type: Array,
    required: true
  },
  deductions: {
    type: Array,
    required: true
  }
});

function getEarningsColor(idx) {
  const colors = [
    'bg-indigo-500',
    'bg-emerald-500',
    'bg-sky-500',
    'bg-teal-500',
    'bg-amber-500'
  ];
  return colors[idx % colors.length];
}

function getDeductionsColor(idx) {
  const colors = [
    'bg-rose-500',
    'bg-orange-500',
    'bg-red-500',
    'bg-amber-600',
    'bg-violet-500'
  ];
  return colors[idx % colors.length];
}
</script>
