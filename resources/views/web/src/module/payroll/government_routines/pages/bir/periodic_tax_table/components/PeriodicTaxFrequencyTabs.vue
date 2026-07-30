<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-2 shadow-sm">
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
      <button
        v-for="tab in frequencyTabs"
        :key="tab.value"
        @click="$emit('update:selectedFrequency', tab.value)"
        :class="[
          'flex-1 min-w-[120px] sm:min-w-[140px] px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer',
          selectedFrequency === tab.value
            ? 'bg-cyan-600 text-white shadow-md shadow-cyan-600/20 scale-[1.02]'
            : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-slate-900 dark:hover:text-white'
        ]"
      >
        <i :class="['mdi text-base', tab.icon]"></i>
        <span>{{ tab.label }}</span>
        <span
          v-if="selectedFrequency === tab.value"
          class="h-2 w-2 rounded-full bg-white animate-pulse shrink-0"
        ></span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PayrollFrequency } from '../types/bir_periodic_tax_table.types';

defineProps<{
  selectedFrequency: PayrollFrequency;
}>();

defineEmits<{
  (e: 'update:selectedFrequency', value: PayrollFrequency): void;
}>();

const frequencyTabs: { value: PayrollFrequency; label: string; icon: string }[] = [
  { value: 'SEMI_MONTHLY', label: 'Semi-Monthly', icon: 'mdi-calendar-range' },
  { value: 'MONTHLY', label: 'Monthly', icon: 'mdi-calendar-month' },
  { value: 'BI_WEEKLY', label: 'Bi-Weekly', icon: 'mdi-calendar-multiselect' },
  { value: 'WEEKLY', label: 'Weekly', icon: 'mdi-calendar-week' },
  { value: 'DAILY', label: 'Daily', icon: 'mdi-calendar-today' },
  { value: 'ANNUAL', label: 'Annual (Year-End / 2316)', icon: 'mdi-file-certificate-outline' },
];
</script>
