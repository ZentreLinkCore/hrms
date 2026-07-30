<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-4">
    <!-- Top Row: Agency Selector Pills & Mode Toggle -->
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
      <!-- Agency Selection Pills -->
      <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none">
        <button
          v-for="agencyOption in agencyOptions"
          :key="agencyOption.value"
          type="button"
          @click="$emit('update:activeAgency', agencyOption.value)"
          :class="[
            'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all shrink-0 cursor-pointer border',
            activeAgency === agencyOption.value
              ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs'
              : 'bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800'
          ]"
        >
          <i :class="['mdi text-sm', agencyOption.icon]"></i>
          <span>{{ agencyOption.label }}</span>
        </button>
      </div>

      <!-- Mode Selector (Monthly vs Period Cutoff) -->
      <div class="flex items-center gap-2 shrink-0">
        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Mode:</span>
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
            Monthly Consolidation
          </button>
          <button
            type="button"
            @click="$emit('update:periodMode', 'period')"
            :class="[
              'px-3 py-1 text-[11px] font-bold rounded-md transition-all cursor-pointer',
              periodMode === 'period'
                ? 'bg-white dark:bg-slate-800 text-cyan-600 dark:text-cyan-400 shadow-2xs'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
            ]"
          >
            Single Cutoff Period
          </button>
        </div>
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
          placeholder="Search by employee ID, statutory ID, or name..."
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

      <!-- Year Selector (CSelect) -->
      <div>
        <CSelect
          :modelValue="selectedYear"
          @update:modelValue="$emit('update:selectedYear', Number($event))"
          :options="yearOptions"
          placeholder="Select Year"
        />
      </div>

      <!-- Month Selector (CSelect - Monthly Mode) -->
      <div v-if="periodMode === 'monthly'">
        <CSelect
          :modelValue="selectedMonth"
          @update:modelValue="$emit('update:selectedMonth', Number($event))"
          :options="monthOptions"
          placeholder="Select Month"
        />
      </div>

      <!-- Department Filter (CSelect) -->
      <div>
        <CSelect
          :modelValue="selectedDepartment"
          @update:modelValue="$emit('update:selectedDepartment', String($event || ''))"
          :options="departmentOptions"
          placeholder="All Departments"
          :clearable="true"
        />
      </div>

      <!-- Export Remittance Files Button -->
      <div class="flex items-center justify-end gap-2">
        <button
          type="button"
          @click="$emit('openExport')"
          class="w-full h-10 inline-flex items-center justify-center gap-1.5 rounded-lg bg-cyan-600 px-4 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
        >
          <i class="mdi mdi-export text-base"></i>
          <span>Export Remittance</span>
        </button>
      </div>
    </div>

    <!-- Bottom Row: Entries & Summary Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
      <div class="flex items-center gap-2">
        <span>Show</span>
        <select
          :value="itemsPerPage"
          @change="$emit('update:itemsPerPage', Number($event.target.value))"
          class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
        >
          <option :value="10">10</option>
          <option :value="15">15</option>
          <option :value="25">25</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
        <span>entries per page</span>
      </div>

      <div class="flex items-center gap-4">
        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
          <input
            type="checkbox"
            :checked="includeDraft"
            @change="$emit('update:includeDraft', $event.target.checked)"
            class="rounded text-cyan-600 focus:ring-cyan-500"
          />
          <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Include Draft Runs</span>
        </label>

        <button
          type="button"
          @click="$emit('resetFilters')"
          class="text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:underline cursor-pointer flex items-center gap-1"
        >
          <i class="mdi mdi-refresh"></i>
          Reset
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import CSelect from '@/src/components/select/CSelect.vue';

const props = defineProps({
  activeAgency: { type: String, default: 'all' },
  periodMode: { type: String, default: 'monthly' },
  selectedYear: { type: Number, default: 2026 },
  selectedMonth: { type: Number, default: 7 },
  selectedDepartment: { type: String, default: '' },
  searchQuery: { type: String, default: '' },
  includeDraft: { type: Boolean, default: false },
  itemsPerPage: { type: Number, default: 15 },
  departments: { type: Array, default: () => [] }
});

defineEmits([
  'update:activeAgency',
  'update:periodMode',
  'update:selectedYear',
  'update:selectedMonth',
  'update:selectedDepartment',
  'update:searchQuery',
  'update:includeDraft',
  'update:itemsPerPage',
  'openExport',
  'resetFilters'
]);

const agencyOptions = [
  { value: 'all', label: 'All Statutory Agencies', icon: 'mdi-apps' },
  { value: 'sss', label: 'SSS', icon: 'mdi-shield-account' },
  { value: 'philhealth', label: 'PhilHealth', icon: 'mdi-hospital-building' },
  { value: 'pagibig', label: 'Pag-IBIG', icon: 'mdi-home-city' },
];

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

const departmentOptions = computed(() => {
  return [
    { label: 'All Departments', value: '' },
    ...props.departments.map((d) => ({ label: d, value: d })),
  ];
});
</script>

<style scoped>
.scrollbar-none::-webkit-scrollbar {
  display: none;
}
.scrollbar-none {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
