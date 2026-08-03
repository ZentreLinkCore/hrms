<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm space-y-4">
    <!-- Top Row: Search & Status Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <!-- Search Input -->
      <div class="relative flex-1 max-w-md">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
        <input
          :value="searchQuery"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text"
          placeholder="Search by employee, Emp ID, Doc # or remarks..."
          class="w-full pl-10 pr-9 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/60 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-all"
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
            'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-colors duration-150 whitespace-nowrap cursor-pointer select-none',
            selectedStatus === String(tab.value)
              ? 'bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 shadow-xs border border-slate-200/80 dark:border-slate-700'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border border-transparent'
          ]"
        >
          {{ tab.label }}
        </button>
      </div>
    </div>

    <!-- Bottom Row: Dropdown Filters -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
      <!-- Department Filter -->
      <div>
        <label class="block mb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Department
        </label>
        <CSelect
          :modelValue="selectedDepartment"
          @update:modelValue="$emit('update:selectedDepartment', String($event))"
          :options="departments"
          placeholder="All Departments"
          :searchable="false"
        />
      </div>

      <!-- Pay Period Filter -->
      <div>
        <label class="block mb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Pay Period
        </label>
        <CSelect
          :modelValue="selectedPayPeriod"
          @update:modelValue="$emit('update:selectedPayPeriod', String($event))"
          :options="payPeriods"
          placeholder="All Pay Periods"
          :searchable="false"
        />
      </div>

      <!-- Optional Extra Filter Dropdown (Leave Type, OBT Type, ETO, Application Category) -->
      <div v-if="extraFilterLabel && extraFilterOptions && extraFilterOptions.length > 0">
        <label class="block mb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          {{ extraFilterLabel }}
        </label>
        <CSelect
          :modelValue="extraFilterValue"
          @update:modelValue="$emit('update:extraFilterValue', String($event))"
          :options="extraFilterOptions"
          :placeholder="`All ${extraFilterLabel}`"
          :searchable="false"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { FilterOption } from '../types/types.applications';

const props = defineProps<{
  searchQuery: string;
  selectedStatus: string;
  selectedDepartment: string;
  selectedPayPeriod: string;
  extraFilterValue?: string;
  departments: FilterOption[];
  payPeriods: FilterOption[];
  extraFilterLabel?: string;
  extraFilterOptions?: FilterOption[];
  type?: string;
}>();

defineEmits([
  'update:searchQuery',
  'update:selectedStatus',
  'update:selectedDepartment',
  'update:selectedPayPeriod',
  'update:extraFilterValue',
]);

const statusTabs = computed(() => {
  if (props.type === 'cancelled') {
    return [
      { value: 'all', label: 'All Cancelled' },
    ];
  }
  return [
    { value: 'all', label: 'All Status' },
    { value: '0', label: 'Pending' },
    { value: '1', label: 'Approved' },
    { value: '2', label: 'Disapproved' },
  ];
});
</script>
