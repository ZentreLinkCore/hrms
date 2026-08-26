<template>
  <div class="space-y-4">
    <!-- 1. Top Header Banner -->
    <HeaderBanner
      portal="manager"
      title="Resolution Center"
      description="Review team attendance disputes, missing punch logs, and resolution tickets."
      icon-class="mdi-ticket-confirmation-outline"
      :breadcrumbs="breadcrumbs"
    />

    <!-- 2. Unified Calendar / Period Navigation & Filters Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-4 md:p-5 space-y-4">
      <!-- Row 1: Period Selection (Left) & Actions / Export (Right) -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
        <!-- Left: Pay Period Selector & Sync Controls -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- Pay Period Selector -->
          <div class="w-full sm:w-64">
            <CSelect
              :model-value="selectedPeriodId"
              :options="payPeriodOptions"
              placeholder="Select Pay Period"
              :clearable="false"
              @update:model-value="$emit('update:selectedPeriodId', $event)"
            />
          </div>

          <!-- Refresh / Sync Button -->
          <button
            type="button"
            class="h-10 px-3.5 inline-flex items-center gap-1.5 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer disabled:opacity-50"
            :disabled="isLoading"
            title="Sync & Refresh Data"
            @click="$emit('refresh')"
          >
            <i class="mdi mdi-sync text-sm text-slate-500 dark:text-slate-400" :class="{ 'animate-spin': isLoading }"></i>
            <span>Refresh</span>
          </button>
        </div>

        <!-- Right: Actions (File Waiver + Print + Export Excel + Export PDF) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- File Waiver Button -->
          <button
            type="button"
            class="h-10 px-4 inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-black shadow-xs hover:shadow-md transition-all duration-200 active:scale-95 cursor-pointer"
            @click="$emit('open-waiver')"
          >
            <i class="mdi mdi-shield-plus-outline text-sm"></i>
            <span>File Attendance Waiver</span>
          </button>

          <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

          <!-- Print Button -->
          <button
            type="button"
            class="h-10 px-3.5 inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
            @click="$emit('print')"
          >
            <i class="mdi mdi-printer text-sm text-slate-500 dark:text-slate-400"></i>
            <span>Print</span>
          </button>

          <!-- Export Excel CTA -->
          <button
            type="button"
            class="h-10 px-3.5 inline-flex items-center gap-1.5 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
            @click="$emit('export-excel')"
          >
            <i class="mdi mdi-file-excel text-emerald-600 dark:text-emerald-400 text-sm"></i>
            <span>Export Excel</span>
          </button>

          <!-- Export PDF Action -->
          <button
            type="button"
            class="h-10 px-3.5 inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black shadow-xs hover:shadow-md transition-all duration-200 active:scale-95 cursor-pointer"
            @click="$emit('export-pdf')"
          >
            <i class="mdi mdi-file-pdf-box text-sm"></i>
            <span>Export PDF</span>
          </button>
        </div>
      </div>

      <!-- Divider line -->
      <div class="border-t border-slate-100 dark:border-slate-700/60"></div>

      <!-- Row 2: Search & Filter Selects -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <!-- Search Input -->
        <div class="relative flex-1 max-w-md h-10 flex items-center">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-base pointer-events-none"></i>
          <input
            type="text"
            v-model="searchInputVal"
            placeholder="Search employee by name, ticket ID, or issue..."
            class="w-full h-10 pl-10 pr-8 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none transition-colors dark:text-white placeholder-slate-400"
          />
          <button
            v-if="searchInputVal"
            type="button"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            @click="clearSearch"
          >
            <i class="mdi mdi-close-circle text-sm"></i>
          </button>
        </div>

        <!-- Filter Selects -->
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
          <!-- Department Filter -->
          <div class="w-full sm:w-52">
            <CSelect
              :model-value="selectedDepartment"
              :options="departmentOptions"
              placeholder="All Departments"
              :clearable="true"
              @update:model-value="$emit('update:selectedDepartment', $event)"
            />
          </div>

          <!-- Status Filter -->
          <div class="w-full sm:w-44">
            <CSelect
              :model-value="selectedStatus"
              :options="statusOptions"
              placeholder="All Tickets"
              :clearable="false"
              @update:model-value="$emit('update:selectedStatus', $event)"
            />
          </div>

          <!-- Show Entries Filter -->
          <div class="w-full sm:w-36">
            <CSelect
              :model-value="entriesPerPage"
              :options="limitOptions"
              placeholder="Show Entries"
              :clearable="false"
              @update:model-value="$emit('update:entriesPerPage', $event)"
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="h-10 px-3 inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 transition-colors cursor-pointer"
            @click="clearAllFilters"
            title="Reset All Filters"
          >
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <!-- Row 3: Active Filter Badges (if any active) -->
      <div v-if="hasActiveFilters" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-750">
        <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
          Active Filters:
        </span>

        <!-- Search Badge -->
        <span
          v-if="searchQuery"
          class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40"
        >
          <i class="mdi mdi-magnify text-xs"></i>
          <span>"{{ searchQuery }}"</span>
          <button type="button" @click="clearSearch" class="hover:text-rose-900 dark:hover:text-white cursor-pointer ml-0.5">
            <i class="mdi mdi-close text-xs"></i>
          </button>
        </span>

        <!-- Department Badge -->
        <span
          v-if="selectedDepartment"
          class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40"
        >
          <i class="mdi mdi-domain text-xs"></i>
          <span>{{ departmentLabel }}</span>
          <button type="button" @click="$emit('update:selectedDepartment', '')" class="hover:text-rose-900 dark:hover:text-white cursor-pointer ml-0.5">
            <i class="mdi mdi-close text-xs"></i>
          </button>
        </span>

        <!-- Status Badge -->
        <span
          v-if="selectedStatus !== 'all'"
          class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/40"
        >
          <i class="mdi mdi-filter-variant text-xs"></i>
          <span class="capitalize">{{ selectedStatus }}</span>
          <button type="button" @click="$emit('update:selectedStatus', 'all')" class="hover:text-rose-900 dark:hover:text-white cursor-pointer ml-0.5">
            <i class="mdi mdi-close text-xs"></i>
          </button>
        </span>

        <!-- Clear All Action -->
        <button
          type="button"
          class="text-xs font-black text-rose-600 dark:text-rose-400 hover:underline cursor-pointer ml-auto"
          @click="clearAllFilters"
        >
          Clear All
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import CSelect from '@/src/components/select/CSelect.vue';
import { debounce } from '@/src/utils/debounce';
import type { PayPeriod } from '../../../types/types.management_reports';

const props = defineProps<{
  searchQuery: string;
  selectedDepartment: string;
  selectedStatus: string;
  selectedPeriodId: number | string;
  entriesPerPage: number | string;
  payPeriods: PayPeriod[];
  departmentOptions?: Array<{ value: string | number; label: string }>;
  isLoading?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:searchQuery', val: string): void;
  (e: 'update:selectedDepartment', val: string): void;
  (e: 'update:selectedStatus', val: string): void;
  (e: 'update:selectedPeriodId', val: number | string): void;
  (e: 'update:entriesPerPage', val: number | string): void;
  (e: 'refresh'): void;
  (e: 'print'): void;
  (e: 'export-excel'): void;
  (e: 'export-pdf'): void;
  (e: 'open-waiver'): void;
  (e: 'reset'): void;
}>();

const breadcrumbs = [
  { label: 'Manager Portal', link: '/manager/dashboard' },
  { label: 'Management Reports', link: '/manager/management-reports/resolution-report' },
  { label: 'Resolution Center' }
];

// Two-way search binding with debounce
const searchInputVal = ref(props.searchQuery);

const debouncedSearch = debounce((val: string) => {
  emit('update:searchQuery', val);
}, 300);

watch(searchInputVal, (newVal) => {
  debouncedSearch(newVal);
});

watch(
  () => props.searchQuery,
  (val) => {
    if (val !== searchInputVal.value) {
      searchInputVal.value = val;
    }
  }
);

function clearSearch() {
  searchInputVal.value = '';
  emit('update:searchQuery', '');
}

// Pay Period Options for CSelect
const payPeriodOptions = computed(() => {
  return props.payPeriods.map((p) => ({
    value: p.id,
    label: p.label,
    icon: 'mdi mdi-calendar-range',
  }));
});

// Dynamic Department Filter Options
const departmentOptions = computed(() => {
  if (props.departmentOptions && props.departmentOptions.length > 0) {
    return props.departmentOptions;
  }
  return [
    { value: '', label: 'All Departments' },
  ];
});

const departmentLabel = computed(() => {
  const found = departmentOptions.value.find(
    (d) => String(d.value) === String(props.selectedDepartment)
  );
  return found ? found.label : props.selectedDepartment;
});

// Status Filter Options
const statusOptions = [
  { value: 'all', label: 'All Tickets' },
  { value: 'pending', label: 'Pending Review' },
  { value: 'approved', label: 'Approved' },
  { value: 'rejected', label: 'Rejected' },
];

// Show Entries Options
const limitOptions = [
  { value: 10, label: '10 per page' },
  { value: 25, label: '25 per page' },
  { value: 50, label: '50 per page' },
  { value: 'all', label: 'Show All' },
];

// Active Filters Condition
const hasActiveFilters = computed(() => {
  return (
    props.searchQuery !== '' ||
    props.selectedDepartment !== '' ||
    props.selectedStatus !== 'all'
  );
});

function clearAllFilters() {
  searchInputVal.value = '';
  emit('reset');
}
</script>
