<template>
  <div class="space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="timekeeping"
      :breadcrumbs="[
        { label: 'Timekeeping', link: '/timekeeping/dashboard' },
        { label: 'Duty Roster', active: true }
      ]"
      title="Duty Roster"
      description="Manage, lock, and audit unit duty roster schedules per pay period to reconcile timesheet cutoffs."
      icon-class="mdi-calendar-clock"
    >
      <template #actions>
        <!-- Pay Period Selector -->
        <div class="flex items-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-3 py-1.5 shadow-sm">
          <i class="mdi mdi-calendar-clock text-white text-base mr-2"></i>
          <span class="text-xs font-bold text-blue-100/90 mr-2 hidden sm:inline">Pay Period:</span>
          <select
            :value="selectedPeriod?.id"
            @change="handlePeriodChange(($event.target as HTMLSelectElement).value)"
            class="bg-transparent text-xs font-bold text-white border-0 focus:ring-0 cursor-pointer outline-none font-mono py-1 pr-6"
          >
            <option
              v-for="p in periodsList"
              :key="p.id"
              :value="p.id"
              class="text-slate-900 bg-white dark:bg-slate-800 dark:text-white"
            >
              {{ formatPeriodLabel(p) }} {{ p.tk_process_status === 1 ? '(Closed)' : '' }}
            </option>
          </select>
        </div>
      </template>
    </HeaderBanner>

    <!-- Toolbar / Filters Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden p-4">
      <div class="flex flex-col md:flex-row items-center justify-between gap-3">
        <!-- Search Employee -->
        <div class="relative w-full md:max-w-md">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
          <input
            :value="searchQuery"
            type="search"
            placeholder="Search employee, ID, or position..."
            class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
            @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
          />
        </div>

        <!-- Right Side: Unit Filter & Clear -->
        <div class="flex items-center gap-2.5 w-full md:w-auto">
          <!-- Unit Filter -->
          <div class="w-full md:w-64">
            <select
              :value="selectedDepartment"
              class="w-full h-10 px-3.5 text-xs font-semibold border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all cursor-pointer"
              @change="$emit('update:selectedDepartment', ($event.target as HTMLSelectElement).value)"
            >
              <option value="">All Units & Departments</option>
              <option
                v-for="u in departmentOptions"
                :key="u.id"
                :value="u.id"
              >
                {{ u.name }} ({{ u.headcount ?? 0 }})
              </option>
            </select>
          </div>

          <!-- Clear Filters -->
          <button
            v-if="searchQuery || selectedDepartment"
            type="button"
            class="h-10 px-3.5 inline-flex items-center justify-center rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors shrink-0 cursor-pointer"
            @click="clearFilters"
            title="Clear all filters"
          >
            <i class="mdi mdi-filter-remove-outline mr-1"></i> Clear
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import type { PayPeriodOption, UnitOption } from '../types/types.duty_roster';

const props = defineProps<{
  searchQuery: string;
  selectedDepartment: string | number;
  selectedPeriod: PayPeriodOption | null;
  periodsList: PayPeriodOption[];
  unitsList: UnitOption[];
}>();

const emit = defineEmits<{
  (e: 'update:searchQuery', value: string): void;
  (e: 'update:selectedDepartment', value: string | number): void;
  (e: 'select-period', period: PayPeriodOption): void;
}>();

// Filter Startup Builder and sort units cleanly
const departmentOptions = computed(() => {
  return (props.unitsList || [])
    .filter(u => u.id !== 1 && u.name?.trim().toLowerCase() !== 'startup builder')
    .slice()
    .sort((a, b) => a.name.localeCompare(b.name));
});

function formatPeriodLabel(p: PayPeriodOption) {
  if (p.label) return p.label;
  if (!p.period_start || !p.period_end) return `Period #${p.id}`;

  const dStart = new Date(p.period_start + 'T00:00:00');
  const dEnd = new Date(p.period_end + 'T00:00:00');

  const mStart = dStart.toLocaleDateString('en-US', { month: 'short' });
  const mEnd = dEnd.toLocaleDateString('en-US', { month: 'short' });
  const dayStart = dStart.getDate();
  const dayEnd = dEnd.getDate();
  const year = dEnd.getFullYear();

  if (mStart === mEnd) {
    return `${mStart} ${dayStart} – ${dayEnd}, ${year}`;
  }
  return `${mStart} ${dayStart} – ${mEnd} ${dayEnd}, ${year}`;
}

function handlePeriodChange(periodIdStr: string) {
  const periodId = Number(periodIdStr);
  const found = props.periodsList.find(p => p.id === periodId);
  if (found) {
    emit('select-period', found);
  }
}

function clearFilters() {
  emit('update:searchQuery', '');
  emit('update:selectedDepartment', '');
}
</script>
