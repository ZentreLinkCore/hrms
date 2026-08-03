<template>
  <div
    class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    
    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
      <button v-for="tab in statusTabs" :key="tab.value" @click="$emit('update:selectedStatus', tab.value)" :class="[
        'inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition-all duration-200 cursor-pointer',
        selectedStatus === tab.value
          ? 'bg-blue-600 text-white shadow-sm dark:bg-blue-600'
          : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
      ]">
        <i :class="['mdi', tab.icon, 'text-sm']"></i>
        <span>{{ tab.label }}</span>
      </button>
    </div>

    <!-- Right Side Controls: Search & Dropdown Filters -->
    <div class="flex flex-wrap items-center gap-3">
      <!-- Search Input -->
      <div class="relative min-w-56 flex-1 sm:flex-initial">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input :value="searchQuery" @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text" placeholder="Search employee, doc #..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-200" />
        <button v-if="searchQuery" @click="$emit('update:searchQuery', '')"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>

      <!-- Department Filter Dropdown -->
      <div class="min-w-44">
        <CSelect :modelValue="selectedDepartment" :options="departmentOptions" placeholder="All Departments"
          @update:modelValue="$emit('update:selectedDepartment', $event)" />
      </div>

      <!-- Pay Period Filter Dropdown -->
      <div class="min-w-40">
        <CSelect :modelValue="selectedPayPeriod" :options="payPeriodOptions" placeholder="All Pay Periods"
          :searchable="false" @update:modelValue="$emit('update:selectedPayPeriod', $event)" />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { DepartmentOption, PayPeriodOption } from '../types/types.change_shift';

const props = defineProps<{
  searchQuery: string;
  selectedStatus: string;
  selectedDepartment: string;
  selectedPayPeriod: string;
  departments: DepartmentOption[];
  payPeriods: PayPeriodOption[];
}>();

defineEmits([
  'update:searchQuery',
  'update:selectedStatus',
  'update:selectedDepartment',
  'update:selectedPayPeriod',
]);

// CSelect normalizes on { value, label }; ids are stringified so the composable's
// `=== 'all'` reset check and the emitted filter values stay the same type.
const departmentOptions = computed(() => [
  { value: 'all', label: 'All Departments' },
  ...props.departments.map(dept => ({ value: String(dept.id), label: dept.dept_name })),
]);

const payPeriodOptions = computed(() => [
  { value: 'all', label: 'All Pay Periods' },
  ...props.payPeriods.map(period => ({ value: String(period.id), label: period.period_code })),
]);

const statusTabs = [
  { value: 'all', label: 'All Status', icon: 'mdi-view-grid-outline' },
  { value: '0', label: 'Pending', icon: 'mdi-clock-alert-outline' },
  { value: '1', label: 'Approved', icon: 'mdi-check-circle-outline' },
  { value: '2', label: 'Disapproved', icon: 'mdi-close-circle-outline' },
];
</script>

<style scoped></style>
