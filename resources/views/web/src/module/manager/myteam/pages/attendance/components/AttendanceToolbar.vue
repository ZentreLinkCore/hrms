<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-4 space-y-3.5">
    <!-- Top Row: Search Input + Department Dropdown + Status Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
      <!-- Left: Search & Department Filter -->
      <div class="flex flex-col sm:flex-row sm:items-center gap-3 flex-1 min-w-0">
        <!-- Search Input with Clear Button -->
        <div class="relative flex-1 min-w-0 max-w-md">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
          <input
            :value="searchQuery"
            type="search"
            placeholder="Search by name, ID, position, or shift…"
            class="w-full pl-10 pr-10 py-2.5 bg-slate-50 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all"
            @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          />
          <button
            v-if="searchQuery"
            type="button"
            aria-label="Clear search"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors cursor-pointer"
            @click="$emit('update:searchQuery', '')"
          >
            <i class="mdi mdi-close-circle text-base"></i>
          </button>
        </div>

        <!-- Department Filter Dropdown (only shown if manager has sub-units) -->
        <div v-if="departmentsList.length > 0" class="relative shrink-0 sm:w-56">
          <i class="mdi mdi-office-building-outline absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
          <select
            :value="unitFilter"
            class="w-full pl-8 pr-8 py-2.5 bg-slate-50 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all cursor-pointer appearance-none truncate"
            @change="$emit('update:unitFilter', ($event.target as HTMLSelectElement).value === 'all' ? 'all' : Number(($event.target as HTMLSelectElement).value))"
          >
            <option value="all">All Departments</option>
            <option
              v-for="dept in departmentsList"
              :key="dept.id"
              :value="dept.id"
            >{{ dept.name }}</option>
          </select>
          <i class="mdi mdi-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
        </div>
      </div>

      <!-- Right: Status Filter Tabs -->
      <div class="flex items-center gap-1 p-1 bg-slate-100/80 dark:bg-slate-900/90 rounded-xl border border-slate-200/60 dark:border-slate-700/60 overflow-x-auto scrollbar-none self-start lg:self-auto shrink-0 max-w-full">
        <button
          v-for="tab in statusTabs"
          :key="tab.value"
          type="button"
          :class="[
            'px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition-all duration-150 cursor-pointer select-none inline-flex items-center gap-1.5',
            statusFilter === tab.value
              ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700'
              : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-white/50 dark:hover:bg-slate-800/50'
          ]"
          @click="$emit('update:statusFilter', tab.value)"
        >
          <span
            v-if="tab.dotClass"
            :class="['w-1.5 h-1.5 rounded-full shrink-0', tab.dotClass]"
          ></span>
          <span>{{ tab.label }}</span>
        </button>
      </div>
    </div>

    <!-- Bottom Row: Entries Selector, Active Filter Summary, & Reset Action -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60 text-xs">
      <div class="flex items-center gap-2">
        <span class="text-slate-400 dark:text-slate-500 font-medium">Show:</span>
        <select
          :value="entriesPerPage"
          class="px-2.5 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/10 cursor-pointer transition-all"
          @change="$emit('update:entriesPerPage', ($event.target as HTMLSelectElement).value)"
        >
          <option value="10">10 / page</option>
          <option value="20">20 / page</option>
          <option value="30">30 / page</option>
          <option value="50">50 / page</option>
          <option value="all">All records</option>
        </select>

        <span class="text-slate-400 dark:text-slate-500 hidden sm:inline ml-2">
          Total matched: <strong class="text-slate-700 dark:text-slate-200">{{ totalItems }}</strong>
        </span>
      </div>

      <!-- Reset Filters Button -->
      <div class="flex items-center gap-2">
        <button
          v-if="hasActiveFilters"
          type="button"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 dark:border-red-900/40 bg-red-50 dark:bg-red-950/20 text-red-600 dark:text-red-400 font-bold hover:bg-red-100/80 dark:hover:bg-red-950/40 transition-colors cursor-pointer"
          @click="$emit('reset')"
        >
          <i class="mdi mdi-restore text-sm"></i>
          <span>Reset Filters</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface StatusTab {
  value: string;
  label: string;
  dotClass?: string;
}

defineProps<{
  searchQuery: string;
  statusFilter: string;
  unitFilter: number | 'all';
  departmentsList: { id: number; name: string }[];
  entriesPerPage: number | string;
  hasActiveFilters: boolean;
  totalItems: number;
  isLoading?: boolean;
}>();

defineEmits<{
  (e: 'update:searchQuery', value: string): void;
  (e: 'update:statusFilter', value: string): void;
  (e: 'update:unitFilter', value: number | 'all'): void;
  (e: 'update:entriesPerPage', value: string | number): void;
  (e: 'reset'): void;
}>();

const statusTabs: StatusTab[] = [
  { value: 'all', label: 'All Statuses' },
  { value: 'present', label: 'Present', dotClass: 'bg-emerald-500' },
  { value: 'late', label: 'Late Arrival', dotClass: 'bg-amber-500' },
  { value: 'absent', label: 'Absent', dotClass: 'bg-rose-500' },
  { value: 'leave', label: 'On Leave', dotClass: 'bg-indigo-500' },
];
</script>
