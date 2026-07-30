<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 md:p-5 border border-slate-200/60 dark:border-slate-700 shadow-sm space-y-4">
    <!-- Top Row: Search Input (Left) & Export / Reset Actions (Right) -->
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
      <!-- Search Input -->
      <div class="relative flex-1">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search by Employee ID, Name, TIN, or Department..."
          class="w-full h-10 pl-10 pr-9 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition-all"
        />
        <button
          v-if="searchQuery"
          @click="searchQuery = ''"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs cursor-pointer"
        >
          <i class="mdi mdi-close-circle"></i>
        </button>
      </div>

      <!-- Action Buttons: Export Tax Report & Reset -->
      <div class="flex items-center gap-2 shrink-0">
        <!-- Export ITW Report Modal Trigger Button -->
        <button
          type="button"
          @click="$emit('openExport')"
          class="h-10 inline-flex items-center gap-2 px-4 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer"
        >
          <i class="mdi mdi-file-export-outline text-base"></i>
          <span>Export ITW Report</span>
        </button>

        <!-- Reset Filters -->
        <button
          type="button"
          @click="$emit('resetFilters')"
          class="h-10 inline-flex items-center gap-1.5 px-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold transition-all cursor-pointer"
          title="Reset Filters"
        >
          <i class="mdi mdi-refresh text-base"></i>
          <span class="hidden sm:inline">Reset</span>
        </button>
      </div>
    </div>

    <!-- Filter Grid Controls (Year, Month, Company, Pay Group, Department) using CSelect -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-3 border-t border-slate-100 dark:border-slate-700/60">
      <!-- Year Selector -->
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
          Calendar Year
        </label>
        <CSelect
          :modelValue="selectedYear"
          @update:modelValue="selectedYear = Number($event)"
          :options="yearOptions"
          placeholder="Select Year"
        />
      </div>

      <!-- Month Selector -->
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
          Reporting Month
        </label>
        <CSelect
          :modelValue="selectedMonth"
          @update:modelValue="selectedMonth = Number($event)"
          :options="monthOptions"
          placeholder="Select Month"
        />
      </div>

      <!-- Company Selector -->
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
          Company
        </label>
        <CSelect
          :modelValue="selectedCompany"
          @update:modelValue="selectedCompany = $event ? Number($event) : null"
          :options="companyOptions"
          placeholder="All Companies"
          :clearable="true"
        />
      </div>

      <!-- Pay Group Selector -->
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
          Pay Group
        </label>
        <CSelect
          :modelValue="selectedPayGroup"
          @update:modelValue="selectedPayGroup = $event ? Number($event) : null"
          :options="paygroupOptions"
          placeholder="All Pay Groups"
          :clearable="true"
        />
      </div>

      <!-- Department Selector -->
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">
          Department
        </label>
        <CSelect
          :modelValue="selectedDepartment"
          @update:modelValue="selectedDepartment = $event ? Number($event) : null"
          :options="departmentOptions"
          placeholder="All Departments"
          :clearable="true"
        />
      </div>
    </div>

    <!-- Toggle Options & Pagination Per-Page Selector -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
      <!-- Include Draft Checkbox -->
      <label class="inline-flex items-center gap-2 cursor-pointer select-none text-slate-700 dark:text-slate-300 font-medium">
        <input
          v-model="includeDraft"
          type="checkbox"
          class="w-4 h-4 rounded text-cyan-600 focus:ring-cyan-500 border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900"
        />
        <span>Include Unfinalized / Draft Payroll Runs</span>
        <StatusBadge
          v-if="includeDraft"
          status="draft"
          customLabel="Draft Mode Active"
        />
      </label>

      <!-- Per Page Selector -->
      <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 font-medium">
        <span>Show per page:</span>
        <select
          v-model.number="itemsPerPage"
          class="h-9 px-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs focus:outline-none"
        >
          <option :value="10">10</option>
          <option :value="15">15</option>
          <option :value="25">25</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
  selectedYear: number;
  selectedMonth: number;
  selectedCompany: number | null;
  selectedPayGroup: number | null;
  selectedDepartment: number | null;
  searchQuery: string;
  includeDraft: boolean;
  itemsPerPage: number;
  companies?: { id: number; name: string }[];
  paygroups?: { id: number; name: string }[];
  departments?: { id: number; name: string }[];
}>();

const emit = defineEmits<{
  (e: 'update:selectedYear', val: number): void;
  (e: 'update:selectedMonth', val: number): void;
  (e: 'update:selectedCompany', val: number | null): void;
  (e: 'update:selectedPayGroup', val: number | null): void;
  (e: 'update:selectedDepartment', val: number | null): void;
  (e: 'update:searchQuery', val: string): void;
  (e: 'update:includeDraft', val: boolean): void;
  (e: 'update:itemsPerPage', val: number): void;
  (e: 'openExport'): void;
  (e: 'resetFilters'): void;
}>();

const selectedYear = computed({
  get: () => props.selectedYear,
  set: (val) => emit('update:selectedYear', val),
});

const selectedMonth = computed({
  get: () => props.selectedMonth,
  set: (val) => emit('update:selectedMonth', val),
});

const selectedCompany = computed({
  get: () => props.selectedCompany,
  set: (val) => emit('update:selectedCompany', val),
});

const selectedPayGroup = computed({
  get: () => props.selectedPayGroup,
  set: (val) => emit('update:selectedPayGroup', val),
});

const selectedDepartment = computed({
  get: () => props.selectedDepartment,
  set: (val) => emit('update:selectedDepartment', val),
});

const searchQuery = computed({
  get: () => props.searchQuery,
  set: (val) => emit('update:searchQuery', val),
});

const includeDraft = computed({
  get: () => props.includeDraft,
  set: (val) => emit('update:includeDraft', val),
});

const itemsPerPage = computed({
  get: () => props.itemsPerPage,
  set: (val) => emit('update:itemsPerPage', val),
});

// CSelect Options
const availableYears = [2024, 2025, 2026, 2027];
const yearOptions = computed(() =>
  availableYears.map(y => ({ value: y, label: String(y) }))
);

const months = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];
const monthOptions = computed(() =>
  months.map((m, idx) => ({ value: idx + 1, label: m }))
);

const companyOptions = computed(() => [
  { value: null, label: 'All Companies' },
  ...(props.companies || []).map(c => ({ value: c.id, label: c.name })),
]);

const paygroupOptions = computed(() => [
  { value: null, label: 'All Pay Groups' },
  ...(props.paygroups || []).map(pg => ({ value: pg.id, label: pg.name })),
]);

const departmentOptions = computed(() => [
  { value: null, label: 'All Departments' },
  ...(props.departments || []).map(d => ({ value: d.id, label: d.name })),
]);
</script>
