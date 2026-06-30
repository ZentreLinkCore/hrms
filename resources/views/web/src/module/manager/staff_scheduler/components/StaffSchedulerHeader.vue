<script setup>
import { computed } from "vue";
import { useRouter } from "vue-router";

const props = defineProps({
  viewMode: { type: String, default: "week" },
  searchQuery: { type: String, default: "" },
  selectedDepartment: { type: String, default: "all" },
  selectedShiftType: { type: String, default: "" },
  activeDate: { type: String, required: true },
  activePeriodDays: { type: Array, required: true },
  activePeriodLabel: { type: String, required: true },
  shiftsList: { type: Array, default: () => [] }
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

const departmentOptions = [
  { value: "all", label: "All Departments" },
  { value: "Engineering", label: "Engineering" },
  { value: "Design", label: "Design" },
  { value: "QA", label: "QA" },
  { value: "Product", label: "Product" }
];

const shiftTypeOptions = computed(() => {
  const opts = [{ value: "", label: "All Shifts" }];
  props.shiftsList.forEach((s) => {
    opts.push({ value: s.code, label: s.name });
  });
  return opts;
});

const handleSearchInput = (e) => {
  emit("update:searchQuery", e.target.value);
};

const handleDeptChange = (e) => {
  emit("update:selectedDepartment", e.target.value);
};

const handleShiftTypeChange = (e) => {
  emit("update:selectedShiftType", e.target.value);
};
</script>

<template>
  <header class="space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Manager Portal</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Staff Scheduler</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Duty Roster</span>
        </li>
      </ol>
    </nav>

    <!-- Hero Banner with Glassmorphism -->
    <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-gradient-to-r from-teal-700 via-teal-850 to-slate-900 p-6 md:p-8 shadow-md">
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.06%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
      <div class="relative flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
            <i class="mdi mdi-calendar-multiselect text-3xl text-teal-300"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Staff Scheduler</h1>
            <p class="mt-1 text-sm text-teal-100/80 max-w-2xl">
              Monitor, schedule, and approve duty rosters for team members. Swap shift assignments in real-time.
            </p>
          </div>
        </div>

        <!-- Date Navigation + Action CTAs -->
        <div class="flex flex-wrap items-center gap-3">
          <!-- View Toggle -->
          <div class="flex items-center bg-white/10 backdrop-blur-md border border-white/10 rounded-xl p-1 shadow-sm">
            <button
              type="button"
              class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all duration-300"
              :class="viewMode === 'week' ? 'bg-white text-teal-900 shadow-md font-extrabold' : 'text-teal-100 hover:text-white hover:bg-white/5'"
              @click="$emit('update:viewMode', 'week')"
            >
              Week
            </button>
            <button
              type="button"
              class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all duration-300"
              :class="viewMode === 'month' ? 'bg-white text-teal-900 shadow-md font-extrabold' : 'text-teal-100 hover:text-white hover:bg-white/5'"
              @click="$emit('update:viewMode', 'month')"
            >
              Month
            </button>
          </div>

          <!-- Date Navigation -->
          <div class="flex items-center bg-white/10 backdrop-blur-md border border-white/10 rounded-xl p-1 shadow-sm">
            <button
              type="button"
              class="w-8 h-8 rounded-lg text-teal-100 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors"
              title="Previous"
              @click="$emit('prev')"
            >
              <i class="mdi mdi-chevron-left text-xl"></i>
            </button>
            <span class="text-xs font-black text-white px-3 select-none tracking-wide">
              {{ activePeriodLabel }}
            </span>
            <button
              type="button"
              class="w-8 h-8 rounded-lg text-teal-100 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors"
              title="Next"
              @click="$emit('next')"
            >
              <i class="mdi mdi-chevron-right text-xl"></i>
            </button>
          </div>

          <!-- Today Button -->
          <button
            type="button"
            class="px-4 py-2 border border-white/20 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-white/20 transition-all active:scale-95 shadow-sm"
            @click="$emit('today')"
          >
            Today
          </button>

          <!-- Divider -->
          <div class="hidden sm:block w-px h-6 bg-white/20"></div>

          <!-- Roster Upload & Assign Controls -->
          <div class="flex items-center gap-2 w-full sm:w-auto">
            <button
              type="button"
              class="flex-1 sm:flex-initial flex items-center justify-center gap-1.5 px-4 py-2.5 bg-gradient-to-b from-teal-500 to-teal-600 hover:from-teal-400 hover:to-teal-500 text-white rounded-xl text-xs font-bold shadow-md shadow-teal-900/30 transition-all hover:shadow-lg hover:shadow-teal-900/40 active:scale-95 border border-teal-400/20"
              @click="router.push('/manager/staff-scheduler/duty-roster-schedule')"
            >
              <i class="mdi mdi-calendar-edit text-sm"></i> Assign Shifts
            </button>
            <button
              type="button"
              class="flex-1 sm:flex-initial flex items-center justify-center gap-1.5 px-4 py-2.5 bg-slate-800/85 hover:bg-slate-800 text-white rounded-xl text-xs font-bold border border-slate-700 transition-all active:scale-95"
              @click="router.push('/manager/staff-scheduler/scheduler-uploader')"
            >
              <i class="mdi mdi-upload text-sm"></i> Upload Excel
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs">
      <!-- Search Input -->
      <div class="relative w-full md:w-80">
        <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
        <input
          type="text"
          :value="searchQuery"
          @input="handleSearchInput"
          placeholder="Search team member or position..."
          class="w-full pl-10 pr-4 py-2 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-teal-500 dark:focus:border-teal-600 focus:outline-none transition-colors dark:text-white"
        />
      </div>

      <!-- Select Dropdowns -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Department Filter -->
        <div class="flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 px-2.5 py-1.5 rounded-xl">
          <i class="mdi mdi-domain text-slate-400 dark:text-slate-500"></i>
          <select
            :value="selectedDepartment"
            @change="handleDeptChange"
            class="bg-transparent text-xs font-bold text-slate-600 dark:text-slate-300 border-none outline-none pr-6 cursor-pointer"
          >
            <option
              v-for="opt in departmentOptions"
              :key="opt.value"
              :value="opt.value"
              class="dark:bg-slate-800 text-xs font-semibold"
            >
              {{ opt.label }}
            </option>
          </select>
        </div>

        <!-- Shift Type Filter -->
        <div class="flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 px-2.5 py-1.5 rounded-xl">
          <i class="mdi mdi-clock-outline text-slate-400 dark:text-slate-500"></i>
          <select
            :value="selectedShiftType"
            @change="handleShiftTypeChange"
            class="bg-transparent text-xs font-bold text-slate-600 dark:text-slate-300 border-none outline-none pr-6 cursor-pointer"
          >
            <option
              v-for="opt in shiftTypeOptions"
              :key="opt.value"
              :value="opt.value"
              class="dark:bg-slate-800 text-xs font-semibold"
            >
              {{ opt.label }}
            </option>
          </select>
        </div>

        <!-- Publish / Save Action -->
        <button
          type="button"
          class="flex items-center gap-1 px-4 py-2 rounded-xl text-xs font-bold bg-teal-50 hover:bg-teal-100 dark:bg-teal-950/30 dark:hover:bg-teal-900/40 text-teal-700 dark:text-teal-400 border border-teal-200/40 transition-colors"
          @click="$emit('publish')"
        >
          <i class="mdi mdi-publish text-sm"></i> Publish Roster
        </button>

        <button
          type="button"
          class="flex items-center gap-1 px-4 py-2 rounded-xl text-xs font-bold bg-slate-50 hover:bg-slate-100 dark:bg-slate-700/30 dark:hover:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700 transition-colors"
          @click="$emit('export')"
        >
          <i class="mdi mdi-export text-sm"></i> Export Roster
        </button>
      </div>
    </div>
  </header>
</template>
