<template>
  <div class="space-y-4">
    <!-- 1. Top Header Banner -->
    <HeaderBanner
      portal="manager"
      title="Staff Scheduler"
      description="Monitor, schedule, and approve duty rosters for team members. Swap shift assignments in real-time."
      icon-class="mdi-calendar-multiselect"
      :breadcrumbs="breadcrumbs"
    >
      <template #actions>
        <!-- Pay Period Selector in Header Banner -->
        <div class="flex items-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-3 py-1.5 shadow-sm">
          <i class="mdi mdi-calendar-clock text-white text-base mr-2"></i>
          <span class="text-xs font-bold text-rose-100/90 mr-2 hidden sm:inline">Pay Period:</span>
          <select
            :value="selectedPeriod?.id"
            class="bg-transparent text-xs font-bold text-white border-0 focus:ring-0 cursor-pointer outline-none font-mono py-1 pr-6"
            @change="handlePeriodChange(($event.target as HTMLSelectElement).value)"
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

        <!-- Submit for Approval CTA -->
        <button
          type="button"
          class="h-10 px-4 inline-flex items-center gap-2 bg-white text-rose-700 hover:bg-rose-50 rounded-xl text-xs font-black shadow-md hover:shadow-lg transition-all duration-200 active:scale-95 cursor-pointer"
          @click="$emit('publish')"
        >
          <i class="mdi mdi-send-check-outline text-sm"></i>
          <span>Submit for Approval</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- 2. Unified Period Range & Filters Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-4 md:p-5 space-y-4">
      <!-- Row 1: Active Period Badge (Left) & Shift Actions + Export (Right) -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
        <!-- Left: Active Pay Period Range Display -->
        <div class="flex items-center gap-2.5 px-3.5 py-2 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/60 dark:border-slate-700/80">
          <i class="mdi mdi-calendar-range text-rose-500 text-base"></i>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Current Period:</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-100 select-none font-mono">
            {{ activePeriodLabel }}
          </span>
        </div>

        <!-- Right: Actions (Assign Shifts + Upload Excel + Export) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- Assign Shifts CTA -->
          <button
            type="button"
            class="h-10 px-4 inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black shadow-xs hover:shadow-md transition-all duration-200 active:scale-95 cursor-pointer"
            @click="router.push('/manager/staff-scheduler/duty-roster-schedule')"
          >
            <i class="mdi mdi-calendar-plus text-sm"></i>
            <span>Assign Shifts</span>
          </button>

          <!-- Upload Excel CTA -->
          <button
            type="button"
            class="h-10 px-4 inline-flex items-center gap-2 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
            @click="router.push('/manager/staff-scheduler/scheduler-uploader')"
          >
            <i class="mdi mdi-file-excel text-emerald-600 dark:text-emerald-400 text-sm"></i>
            <span>Upload Excel</span>
          </button>

          <!-- Export Action -->
          <button
            type="button"
            class="h-10 px-4 inline-flex items-center gap-1.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 transition-all duration-200 active:scale-95 cursor-pointer shadow-2xs"
            @click="$emit('export')"
          >
            <i class="mdi mdi-download-outline text-sm"></i>
            <span>Export</span>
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
            :value="searchQuery"
            @input="handleSearchInput"
            placeholder="Search employee by name, ID, or position..."
            class="w-full h-10 pl-10 pr-8 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none transition-colors dark:text-white placeholder-slate-400"
          />
          <button
            v-if="searchQuery"
            type="button"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            @click="emit('update:searchQuery', '')"
          >
            <i class="mdi mdi-close-circle text-sm"></i>
          </button>
        </div>

        <!-- Filter Selects -->
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
          <!-- Department Filter -->
          <div class="w-full sm:w-56">
            <CSelect
              :model-value="selectedDepartment"
              :options="departmentOptions"
              placeholder="Department"
              :clearable="false"
              @update:model-value="emit('update:selectedDepartment', $event)"
            />
          </div>

          <!-- Shift Type Filter -->
          <div class="w-full sm:w-52">
            <CSelect
              :model-value="selectedShiftType"
              :options="shiftTypeOptions"
              placeholder="Shift Type"
              :clearable="false"
              @update:model-value="emit('update:selectedShiftType', $event)"
            />
          </div>

          <!-- Reset Filter Button -->
          <button
            v-if="searchQuery || selectedDepartment !== 'all' || selectedShiftType"
            type="button"
            class="h-10 px-3 inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 transition-colors cursor-pointer"
            @click="clearAllFilters"
          >
            <i class="mdi mdi-filter-remove-outline text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useRouter } from "vue-router";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import CSelect from "@/src/components/select/CSelect.vue";
import type { PayPeriodOption, ShiftOption, DepartmentOption, RosterEmployee } from "../types/types.staff_scheduler";

const props = defineProps<{
  periodsList?: PayPeriodOption[];
  selectedPeriod?: PayPeriodOption | null;
  activePeriodDays?: string[];
  activePeriodLabel?: string;
  searchQuery?: string;
  selectedDepartment?: string | number;
  selectedShiftType?: string;
  shiftsList?: ShiftOption[];
  departmentsList?: DepartmentOption[];
  employees?: RosterEmployee[];
}>();

const emit = defineEmits<{
  (e: "select-period", period: PayPeriodOption): void;
  (e: "update:searchQuery", val: string): void;
  (e: "update:selectedDepartment", val: string | number): void;
  (e: "update:selectedShiftType", val: string): void;
  (e: "export"): void;
  (e: "publish"): void;
}>();

const router = useRouter();

const breadcrumbs = [
  { label: "Manager Portal", link: "/manager/dashboard" },
  { label: "Staff Scheduler", link: "/manager/staff-scheduler/duty-roster" },
  { label: "Duty Roster" }
];

function formatPeriodLabel(p: PayPeriodOption) {
  if (p.label) return String(p.label);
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
  const found = props.periodsList?.find(p => p.id === periodId);
  if (found) {
    emit('select-period', found);
  }
}

const departmentOptions = computed(() => {
  const options: { value: string | number; label: string }[] = [{ value: 'all', label: 'All Departments' }];

  (props.departmentsList || []).forEach((d) => {
    const id = typeof d === 'object' ? d.id : d;
    const name = typeof d === 'object' ? d.name : d;
    if (id !== undefined && name) {
      options.push({ value: id, label: String(name) });
    }
  });

  return options;
});

const shiftTypeOptions = computed(() => {
  const opts: { value: string; label: string }[] = [{ value: "", label: "All Shifts" }];
  (props.shiftsList || []).forEach((s) => {
    opts.push({
      value: s.name,
      label: s.time ? `${s.name} (${s.time})` : s.name
    });
  });
  return opts;
});

const handleSearchInput = (e: Event) => {
  emit("update:searchQuery", (e.target as HTMLInputElement).value);
};

const clearAllFilters = () => {
  emit("update:searchQuery", "");
  emit("update:selectedDepartment", "all");
  emit("update:selectedShiftType", "");
};
</script>
