<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
    <div class="flex flex-col lg:flex-row lg:items-center gap-3">
      <!-- Search -->
      <div class="relative w-full lg:w-64 shrink-0">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input :value="searchQuery" @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          type="text" placeholder="Search employee name, ID..."
          class="w-full h-10 pl-9 pr-8 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:ring-4 focus:ring-blue-500/10 transition-all" />
        <button v-if="searchQuery" type="button" @click="$emit('update:searchQuery', '')"
          class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>

      <!-- Dropdown filters -->
      <div class="flex flex-wrap items-center gap-2.5 flex-1 min-w-0">
        <div class="w-full sm:w-44">
          <CSelect :modelValue="selectedDepartment" @update:modelValue="$emit('update:selectedDepartment', $event)"
            :options="departments" placeholder="All Departments" clearable />
        </div>
        <div class="w-full sm:w-40">
          <CSelect :modelValue="selectedEmployeeType" @update:modelValue="$emit('update:selectedEmployeeType', $event)"
            :options="employeeTypes" placeholder="All Employment Types" clearable />
        </div>

        <span class="hidden lg:block w-px h-6 bg-slate-200 dark:bg-slate-700 mx-1"></span>

        <!-- Report-specific toggle switch -->
        <button type="button" role="switch" :aria-checked="toggleFilterValue"
          @click="$emit('update:toggleFilterValue', !toggleFilterValue)"
          class="flex items-center gap-2 h-10 pl-1 pr-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer shrink-0">
          <span class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors shrink-0"
            :class="toggleFilterValue ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-600'">
            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow transition-transform"
              :class="toggleFilterValue ? 'translate-x-4' : 'translate-x-1'"></span>
          </span>
          <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">{{ toggleLabel }}</span>
        </button>

        <!-- Reset -->
        <Transition name="fade">
          <button v-if="hasActiveFilters" type="button"
            class="flex items-center gap-1.5 h-10 px-3 rounded-xl text-xs font-bold text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors cursor-pointer shrink-0"
            @click="$emit('reset')" title="Clear all filters">
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Reset</span>
          </button>
        </Transition>
      </div>

      <!-- Export -->
      <button type="button"
        class="w-full lg:w-auto h-10 shrink-0 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-1.5 shadow-sm shadow-blue-600/20 disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none cursor-pointer"
        @click="$emit('export')" title="Export filtered records to Excel" :disabled="resultCount === 0">
        <i class="mdi mdi-tray-arrow-down text-base"></i>
        <span>Export {{ exportLabel }}</span>
        <span class="rounded-full bg-white/20 px-1.5 py-0.5 text-[10px] font-black">{{ resultCount }}</span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { FilterOption } from '../types/types.timesheet_reports';

defineProps<{
  searchQuery: string;
  selectedDepartment: string;
  selectedEmployeeType: string;
  toggleFilterValue: boolean;
  toggleLabel: string;
  departments: FilterOption[];
  employeeTypes: FilterOption[];
  hasActiveFilters: boolean;
  resultCount: number;
  exportLabel: string;
}>();

defineEmits([
  'update:searchQuery',
  'update:selectedDepartment',
  'update:selectedEmployeeType',
  'update:toggleFilterValue',
  'reset',
  'export',
]);
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
