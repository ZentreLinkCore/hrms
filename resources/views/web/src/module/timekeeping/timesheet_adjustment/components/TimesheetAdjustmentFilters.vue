<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm space-y-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <!-- Search Input -->
      <div class="relative flex-1 max-w-md">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          :value="searchQuery"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text"
          placeholder="Search by employee name, ID, doc #, or remarks..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-200"
        />
        <button
          v-if="searchQuery"
          @click="$emit('update:searchQuery', '')"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>

      <!-- Filter Dropdowns Grid -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Category Dropdown -->
        <div class="w-44">
          <CSelect
            :model-value="selectedCategory"
            @update:model-value="$emit('update:selectedCategory', $event)"
            :options="categoryOptions"
            placeholder="All Categories"
            size="sm"
          />
        </div>

        <!-- Status Dropdown -->
        <div class="w-36">
          <CSelect
            :model-value="selectedStatus"
            @update:model-value="$emit('update:selectedStatus', $event)"
            :options="statusOptions"
            placeholder="All Statuses"
            size="sm"
          />
        </div>

        <!-- Department Dropdown -->
        <div class="w-48">
          <CSelect
            :model-value="selectedDepartment"
            @update:model-value="$emit('update:selectedDepartment', $event)"
            :options="departments"
            placeholder="All Departments"
            size="sm"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { FilterOption } from '../types/types.timesheet_adjustment';

defineProps<{
  searchQuery: string;
  selectedStatus: string;
  selectedDepartment: string;
  selectedCategory: string;
  departments: FilterOption[];
  payPeriods: FilterOption[];
}>();

defineEmits([
  'update:searchQuery',
  'update:selectedStatus',
  'update:selectedDepartment',
  'update:selectedCategory',
]);

const statusOptions: FilterOption[] = [
  { value: 'all', label: 'All Statuses' },
  { value: '0', label: 'Pending' },
  { value: '1', label: 'Approved' },
  { value: '2', label: 'Disapproved' },
];

const categoryOptions: FilterOption[] = [
  { value: 'all', label: 'All Categories' },
  { value: 'logsheet', label: 'Logsheet Adjustments' },
  { value: 'change-shift', label: 'Change Shift' },
  { value: 'overtime', label: 'Overtime' },
  { value: 'obt', label: 'Official Business' },
  { value: 'leaves', label: 'Leaves' },
];
</script>
