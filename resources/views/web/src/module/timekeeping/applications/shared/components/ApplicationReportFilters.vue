<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm space-y-4">
    <!-- Top Row: Search Input & Status Filter Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <!-- Search Input -->
      <div class="relative flex-1 max-w-md">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          :value="searchQuery"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text"
          placeholder="Search by doc #, remarks, or dates..."
          class="w-full pl-10 pr-9 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/60 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 transition-all"
        />
        <button
          v-if="searchQuery"
          type="button"
          @click="$emit('update:searchQuery', '')"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>

      <!-- Status Filter Tabs -->
      <div class="flex items-center gap-1 p-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/80 overflow-x-auto">
        <button
          v-for="tab in statusTabs"
          :key="tab.value"
          type="button"
          @click="$emit('update:selectedStatus', String(tab.value))"
          :class="[
            'px-3 py-1.5 text-xs font-bold rounded-lg transition-colors duration-150 whitespace-nowrap cursor-pointer select-none',
            selectedStatus === String(tab.value)
              ? module === 'timekeeping' 
                ? 'bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 shadow-xs border border-slate-200/80 dark:border-slate-700'
                : 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 shadow-xs border border-slate-200/80 dark:border-slate-700'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-transparent'
          ]"
        >
          {{ tab.label }}
        </button>
      </div>
    </div>

    <!-- Bottom Row: Clean Aligned Entries Selector + Pay Period CSelect + Print & Export -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
      <!-- Left: Entries Selector (Properly aligned) -->
      <div class="flex items-center gap-2">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Show</span>
        <select
          :value="entriesPerPage"
          @change="$emit('update:entriesPerPage', ($event.target as HTMLSelectElement).value)"
          class="px-2.5 py-1.5 text-xs font-bold border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-amber-500 focus:outline-none transition-all cursor-pointer"
        >
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="30">30</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">entries</span>
      </div>

      <!-- Right Controls: Pay Period CSelect + Print & Export -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Pay Period CSelect Filter -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Pay Period:</span>
          <div class="w-60 min-w-[220px]">
            <CSelect
              :model-value="selectedPeriod || 'all'"
              @update:model-value="onPeriodChange"
              @change="onPeriodChange"
              :options="periodOptions"
              placeholder="All Pay Periods"
            />
          </div>
        </div>

        <!-- Actions: Print & Export Buttons -->
        <div class="flex items-center gap-2">
          <button
            @click="$emit('print')"
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-xs cursor-pointer"
          >
            <i class="mdi mdi-printer-outline text-base"></i>
            <span class="hidden sm:inline">Print</span>
          </button>
          <button
            @click="$emit('export')"
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-xs transition-all cursor-pointer"
          >
            <i class="mdi mdi-microsoft-excel text-base"></i>
            <span class="hidden sm:inline">Export</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import CSelect from '@/src/components/select/CSelect.vue';
import type { FilterOption } from '../types/types.applications';

const props = defineProps<{
  searchQuery: string;
  selectedStatus: string;
  selectedPeriod?: string;
  entriesPerPage: string;
  payPeriods?: FilterOption[];
  module: string;
}>();

const emit = defineEmits([
  'update:searchQuery',
  'update:selectedStatus',
  'update:selectedPeriod',
  'update:entriesPerPage',
  'print',
  'export',
]);

const statusTabs = [
  { value: 'all', label: 'All Status' },
  { value: '0', label: 'Pending' },
  { value: '1', label: 'Approved' },
  { value: '2', label: 'Disapproved' },
];

const periodOptions = computed(() => {
  const options: { label: string; value: string }[] = [{ label: 'All Pay Periods', value: 'all' }];
  if (props.payPeriods && props.payPeriods.length > 0) {
    props.payPeriods.forEach((p) => {
      if (String(p.value) !== 'all') {
        options.push({ label: String(p.label), value: String(p.value) });
      }
    });
  }
  return options;
});

function onPeriodChange(val: any) {
  const valString = typeof val === 'object' && val !== null ? String(val.value) : String(val);
  emit('update:selectedPeriod', valString);
}
</script>
