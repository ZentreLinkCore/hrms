<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-4">
    <!-- Top Row: Category Tabs & Export Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <!-- Category Switcher Tabs -->
      <nav class="flex flex-wrap gap-1 bg-slate-100 dark:bg-slate-900/60 p-1 rounded-xl border border-slate-200/50 dark:border-slate-700/50">
        <button
          type="button"
          @click="$emit('update:activeCategory', 'all')"
          :class="[
            'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all duration-150 cursor-pointer flex items-center gap-1.5',
            activeCategory === 'all'
              ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-2xs'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
          ]"
        >
          <i class="mdi mdi-apps text-base"></i>
          All Loans
        </button>

        <button
          type="button"
          @click="$emit('update:activeCategory', 'government')"
          :class="[
            'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all duration-150 cursor-pointer flex items-center gap-1.5',
            activeCategory === 'government'
              ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-2xs'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
          ]"
        >
          <i class="mdi mdi-shield-account text-base text-emerald-500"></i>
          Government Loans (SSS/HDMF)
        </button>

        <button
          type="button"
          @click="$emit('update:activeCategory', 'company')"
          :class="[
            'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all duration-150 cursor-pointer flex items-center gap-1.5',
            activeCategory === 'company'
              ? 'bg-white dark:bg-slate-800 text-sky-600 dark:text-sky-400 shadow-2xs'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
          ]"
        >
          <i class="mdi mdi-briefcase-account text-base text-sky-500"></i>
          Company Loans
        </button>

        <button
          type="button"
          @click="$emit('update:activeCategory', 'third_party')"
          :class="[
            'px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all duration-150 cursor-pointer flex items-center gap-1.5',
            activeCategory === 'third_party'
              ? 'bg-white dark:bg-slate-800 text-purple-600 dark:text-purple-400 shadow-2xs'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
          ]"
        >
          <i class="mdi mdi-account-group text-base text-purple-500"></i>
          Cooperative / 3rd Party
        </button>
      </nav>

      <!-- Audit Window Mode Toggle & Export Button -->
      <div class="flex items-center gap-2">
        <div class="inline-flex rounded-lg p-0.5 bg-slate-100 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
          <button
            type="button"
            @click="$emit('update:periodMode', 'monthly')"
            :class="[
              'px-3 py-1 text-[11px] font-bold rounded-md transition-all cursor-pointer',
              periodMode === 'monthly'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-2xs'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            Monthly
          </button>
          <button
            type="button"
            @click="$emit('update:periodMode', 'single')"
            :class="[
              'px-3 py-1 text-[11px] font-bold rounded-md transition-all cursor-pointer',
              periodMode === 'single'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-2xs'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            Single Cutoff
          </button>
        </div>

        <button
          type="button"
          @click="$emit('openExportModal')"
          class="h-9 inline-flex items-center justify-center gap-1.5 rounded-lg bg-cyan-600 px-4 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
        >
          <i class="mdi mdi-export text-base"></i>
          <span>Export Agency File</span>
        </button>
      </div>
    </div>

    <!-- Filter Controls Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
      <!-- Search Input -->
      <div class="relative sm:col-span-2">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
        <input
          :value="searchQuery"
          @input="$emit('update:searchQuery', $event.target.value)"
          type="text"
          placeholder="Search employee ID, loan ref, or name..."
          class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
        />
        <button
          v-if="searchQuery"
          @click="$emit('update:searchQuery', '')"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>

      <!-- Year Selector -->
      <div>
        <CSelect
          :modelValue="selectedYear"
          @update:modelValue="$emit('update:selectedYear', Number($event))"
          :options="yearOptions"
          placeholder="Select Year"
        />
      </div>

      <!-- Month Selector (Monthly Mode) -->
      <div v-if="periodMode === 'monthly'">
        <CSelect
          :modelValue="selectedMonth"
          @update:modelValue="$emit('update:selectedMonth', Number($event))"
          :options="monthOptions"
          placeholder="Select Month"
        />
      </div>

      <!-- Specific Loan Type Selector -->
      <div>
        <CSelect
          :modelValue="selectedLoanTypeId"
          @update:modelValue="$emit('update:selectedLoanTypeId', $event ? Number($event) : null)"
          :options="loanTypeSelectOptions"
          placeholder="All Loan Types"
          :clearable="true"
        />
      </div>

      <!-- Department Filter -->
      <div>
        <CSelect
          :modelValue="selectedDepartment"
          @update:modelValue="$emit('update:selectedDepartment', String($event || ''))"
          :options="departmentOptions"
          placeholder="All Departments"
          :clearable="true"
        />
      </div>
    </div>

    <!-- Bottom Row: Items per page & Reset -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
      <div class="flex items-center gap-2">
        <span>Show</span>
        <select
          :value="perPage"
          @change="$emit('update:perPage', Number($event.target.value))"
          class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
        >
          <option :value="10">10</option>
          <option :value="15">15</option>
          <option :value="25">25</option>
          <option :value="50">50</option>
        </select>
        <span>entries per page</span>
      </div>

      <div class="flex items-center gap-3">
        <button
          type="button"
          @click="$emit('resetFilters')"
          class="text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer flex items-center gap-1"
        >
          <i class="mdi mdi-refresh"></i>
          Reset Filters
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  activeCategory: { type: String, default: 'all' },
  selectedLoanTypeId: { type: [Number, String], default: null },
  periodMode: { type: String, default: 'monthly' },
  selectedYear: { type: Number, default: 2026 },
  selectedMonth: { type: Number, default: 7 },
  selectedDepartment: { type: String, default: '' },
  searchQuery: { type: String, default: '' },
  perPage: { type: Number, default: 15 },
  loanTypes: { type: Array, default: () => [] },
  departments: { type: Array, default: () => [] }
});

defineEmits([
  'update:activeCategory',
  'update:selectedLoanTypeId',
  'update:periodMode',
  'update:selectedYear',
  'update:selectedMonth',
  'update:selectedDepartment',
  'update:searchQuery',
  'update:perPage',
  'openExportModal',
  'resetFilters'
]);

const yearOptions = [
  { label: 'Year 2026', value: 2026 },
  { label: 'Year 2025', value: 2025 },
  { label: 'Year 2024', value: 2024 },
];

const monthOptions = [
  { label: 'January', value: 1 },
  { label: 'February', value: 2 },
  { label: 'March', value: 3 },
  { label: 'April', value: 4 },
  { label: 'May', value: 5 },
  { label: 'June', value: 6 },
  { label: 'July', value: 7 },
  { label: 'August', value: 8 },
  { label: 'September', value: 9 },
  { label: 'October', value: 10 },
  { label: 'November', value: 11 },
  { label: 'December', value: 12 },
];

const loanTypeSelectOptions = computed(() => {
  return [
    { label: 'All Loan Types', value: null },
    ...props.loanTypes.map((lt) => ({ label: `${lt.code} — ${lt.desc}`, value: lt.id })),
  ];
});

const departmentOptions = computed(() => {
  return [
    { label: 'All Departments', value: '' },
    ...props.departments.map((d) => ({ label: d, value: d })),
  ];
});
</script>
