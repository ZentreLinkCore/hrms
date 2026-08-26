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

    <!-- 2. Unified Calendar Navigation & Filters Toolbar -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-4 md:p-5 space-y-4">
      <!-- Row 1: Calendar Navigation (Left) & Shift Actions + Export (Right) -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
        <!-- Left: Calendar Controls (View Switcher + Date Navigation + Today) -->
        <div class="flex flex-wrap items-center gap-2.5">
          <!-- View Mode Toggle (Week / Month) -->
          <div class="h-10 inline-flex items-center bg-slate-100 dark:bg-slate-900/60 p-1 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-inner">
            <button
              type="button"
              class="h-full px-3.5 rounded-lg text-xs font-bold transition-all duration-200 cursor-pointer inline-flex items-center justify-center"
              :class="viewMode === 'week' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-xs font-black' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white'"
              @click="$emit('update:viewMode', 'week')"
            >
              Week
            </button>
            <button
              type="button"
              class="h-full px-3.5 rounded-lg text-xs font-bold transition-all duration-200 cursor-pointer inline-flex items-center justify-center"
              :class="viewMode === 'month' ? 'bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-xs font-black' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white'"
              @click="$emit('update:viewMode', 'month')"
            >
              Month
            </button>
          </div>

          <!-- Date Navigation Control -->
          <div class="h-10 inline-flex items-center bg-slate-100 dark:bg-slate-900/60 p-1 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-inner">
            <button
              type="button"
              class="w-8 h-full rounded-lg text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 flex items-center justify-center transition-colors cursor-pointer"
              title="Previous Period"
              @click="$emit('prev')"
            >
              <i class="mdi mdi-chevron-left text-lg"></i>
            </button>
            <span class="text-xs font-black text-slate-800 dark:text-slate-100 px-3 tracking-wide select-none whitespace-nowrap min-w-36 text-center">
              {{ activePeriodLabel }}
            </span>
            <button
              type="button"
              class="w-8 h-full rounded-lg text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 flex items-center justify-center transition-colors cursor-pointer"
              title="Next Period"
              @click="$emit('next')"
            >
              <i class="mdi mdi-chevron-right text-lg"></i>
            </button>
          </div>

          <!-- Today Button -->
          <button
            type="button"
            class="h-10 px-3.5 inline-flex items-center gap-1.5 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-900/40 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer"
            @click="$emit('today')"
          >
            <i class="mdi mdi-calendar-today text-sm text-slate-500 dark:text-slate-400"></i>
            <span>Today</span>
          </button>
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

<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import CSelect from "@/src/components/select/CSelect.vue";

const props = defineProps({
  viewMode: { type: String, default: "week" },
  searchQuery: { type: String, default: "" },
  selectedDepartment: { type: String, default: "all" },
  selectedShiftType: { type: String, default: "" },
  activeDate: { type: String, required: true },
  activePeriodDays: { type: Array, required: true },
  activePeriodLabel: { type: String, required: true },
  shiftsList: { type: Array, default: () => [] },
  departmentsList: { type: Array, default: () => [] },
  employees: { type: Array, default: () => [] }
});

const emit = defineEmits([
  "update:viewMode",
  "update:searchQuery",
  "update:selectedDepartment",
  "update:selectedShiftType",
  "prev",
  "next",
  "today",
  "export",
  "publish"
]);

const router = useRouter();

const breadcrumbs = [
  { label: "Manager Portal", link: "/manager/dashboard" },
  { label: "Staff Scheduler", link: "/manager/staff-scheduler/duty-roster" },
  { label: "Duty Roster" }
];

const departmentOptions = computed(() => {
  const options = [{ value: 'all', label: 'All Departments' }];

  // Use departments from backend (scoped to manager's units); value = id for recursive filtering
  (props.departmentsList || []).forEach((d) => {
    const id   = typeof d === 'object' ? d.id   : d;
    const name = typeof d === 'object' ? d.name : d;
    if (id !== undefined && name) {
      options.push({ value: id, label: name });
    }
  });

  return options;
});



const shiftTypeOptions = computed(() => {
  const opts = [{ value: "", label: "All Shifts" }];
  (props.shiftsList || []).forEach((s) => {
    opts.push({
      value: s.name,
      label: s.time ? `${s.name} (${s.time})` : s.name
    });
  });
  return opts;
});

const handleSearchInput = (e) => {
  emit("update:searchQuery", e.target.value);
};

const clearAllFilters = () => {
  emit("update:searchQuery", "");
  emit("update:selectedDepartment", "all");
  emit("update:selectedShiftType", "");
};
</script>
