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
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeping</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Applications</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Duty Roster</span>
        </li>
      </ol>
    </nav>

    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-teal-700 via-teal-800 to-slate-800 p-6 md:p-8 shadow-sm">
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
            <i class="mdi mdi-calendar-clock text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Duty Roster</h1>
            <p class="mt-1 text-sm text-teal-50/90 max-w-2xl">
              Manage workforce shift schedules, approvals, and locations.
            </p>
          </div>
        </div>

        <!-- Date Navigation + Actions -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- View Toggle -->
          <div class="flex items-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg p-0.5">
            <button
              type="button"
              class="px-3 py-1 rounded-md text-xs font-bold transition-all duration-200"
              :class="viewMode === 'week' ? 'bg-white text-teal-800 shadow-sm' : 'text-teal-50/80 hover:text-white'"
              @click="$emit('update:viewMode', 'week')"
            >
              Week
            </button>
            <button
              type="button"
              class="px-3 py-1 rounded-md text-xs font-bold transition-all duration-200"
              :class="viewMode === 'month' ? 'bg-white text-teal-800 shadow-sm' : 'text-teal-50/80 hover:text-white'"
              @click="$emit('update:viewMode', 'month')"
            >
              Month
            </button>
          </div>

          <!-- Date navigation -->
          <div class="flex items-center bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg p-0.5">
            <button
              type="button"
              class="p-1 rounded-md text-teal-50/80 hover:text-white hover:bg-white/10 transition-colors"
              title="Previous"
              @click="$emit('prev')"
            >
              <i class="mdi mdi-chevron-left text-lg"></i>
            </button>
            <span class="text-xs font-semibold text-white px-3 select-none">
              {{ activePeriodLabel }}
            </span>
            <button
              type="button"
              class="p-1 rounded-md text-teal-50/80 hover:text-white hover:bg-white/10 transition-colors"
              title="Next"
              @click="$emit('next')"
            >
              <i class="mdi mdi-chevron-right text-lg"></i>
            </button>
          </div>

          <button
            type="button"
            class="px-3 py-1.5 border border-white/30 rounded-lg text-xs font-bold text-white bg-white/10 hover:bg-white/20 transition-colors"
            @click="$emit('today')"
          >
            Today
          </button>

          <button
            type="button"
            class="flex items-center gap-1.5 px-3 py-1.5 border border-white/30 rounded-lg text-xs font-bold text-white bg-white/10 hover:bg-white/20 transition-colors"
            @click="$emit('export')"
          >
            <i class="mdi mdi-export-variant text-base"></i> Export
          </button>

          <button
            type="button"
            class="flex items-center gap-1.5 px-4 py-1.5 bg-white hover:bg-teal-50 text-teal-800 rounded-lg text-xs font-bold transition-colors shadow-sm"
            @click="$emit('add-schedule')"
          >
            <i class="mdi mdi-plus text-base"></i> Add Schedule
          </button>
        </div>
      </div>
    </div>

    <!-- Toolbar / Filters Card -->
    <div class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm overflow-hidden">
      <div class="p-3 md:p-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
          <!-- Search Employee -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              :value="searchQuery"
              type="search"
              placeholder="Search employee, ID, or position..."
              class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all"
              @input="$emit('update:searchQuery', $event.target.value)"
            />
          </div>

          <!-- Department Filter -->
          <div>
            <select
              :value="selectedDepartment"
              class="w-full px-3 py-2.5 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all cursor-pointer"
              @change="$emit('update:selectedDepartment', $event.target.value)"
            >
              <option value="">All Departments</option>
              <option value="Engineering">Engineering</option>
              <option value="Customer Support">Customer Support</option>
              <option value="Operations">Operations</option>
              <option value="Human Resources">Human Resources</option>
            </select>
          </div>

          <!-- Shift Type Filter -->
          <div>
            <select
              :value="selectedShiftType"
              class="w-full px-3 py-2.5 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all cursor-pointer"
              @change="triggerToast"
            >
              <option value="">All Shift Types</option>
              <option value="MORN">Morning Shift</option>
              <option value="NGHT">Night Shift</option>
              <option value="REST">Rest Day</option>
              <option value="LEAV">On Leave</option>
              <option value="WFH">Work From Home</option>
            </select>
          </div>

          <!-- Status Filter -->
          <div>
            <select
              :value="selectedStatus"
              class="w-full px-3 py-2.5 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all cursor-pointer"
              @change="triggerToast"
            >
              <option value="">All Roster Status</option>
              <option value="Scheduled">Scheduled</option>
              <option value="Approved">Approved</option>
              <option value="Pending">Pending</option>
              <option value="Leave">Leave</option>
              <option value="Rest Day">Rest Day</option>
            </select>
          </div>

          <!-- Reset Filters Button -->
          <div>
            <button
              type="button"
              class="w-full px-3 py-2.5 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
              @click="resetFilters"
            >
              Clear Filters
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  viewMode: {
    type: String,
    required: true
  },
  activeDate: {
    type: String,
    required: true
  },
  activePeriodDays: {
    type: Array,
    required: true
  },
  searchQuery: {
    type: String,
    default: ""
  },
  selectedDepartment: {
    type: String,
    default: ""
  },
  selectedShiftType: {
    type: String,
    default: ""
  },
  selectedStatus: {
    type: String,
    default: ""
  }
});

const emit = defineEmits([
  "update:viewMode",
  "update:searchQuery",
  "update:selectedDepartment",
  "update:selectedShiftType",
  "update:selectedStatus",
  "prev",
  "next",
  "today",
  "add-schedule",
  "export",
  "toast"
]);

const activePeriodLabel = computed(() => {
  if (props.viewMode === "month") {
    return "June 2026";
  }

  if (props.activePeriodDays.length === 0) return "";

  const options = { month: "short", day: "numeric", year: "numeric" };
  const first = new Date(props.activePeriodDays[0]);
  const last = new Date(props.activePeriodDays[props.activePeriodDays.length - 1]);

  if (first.getMonth() === last.getMonth()) {
    const month = first.toLocaleDateString("en-US", { month: "short" });
    const year = first.getFullYear();
    return `${month} ${first.getDate()} - ${last.getDate()}, ${year}`;
  }

  return `${first.toLocaleDateString("en-US", options)} - ${last.toLocaleDateString("en-US", options)}`;
});

function triggerToast() {
  emit("toast", "Demo: Sub-filters (Shift/Status) are linked in the mock data views.", "info");
}

function resetFilters() {
  emit("update:searchQuery", "");
  emit("update:selectedDepartment", "");
  emit("update:selectedShiftType", "");
  emit("update:selectedStatus", "");
  emit("toast", "Filters reset.", "success");
}
</script>
