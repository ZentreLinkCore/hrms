<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Timesheet Reports..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner portal="timekeeping" :breadcrumbs="breadcrumbs" title="Timesheet Reports Portal"
      description="Access detailed analytics and summary sheets — verify regular hours, overtime distributions, night premiums, absences, undertime, and tardiness metrics."
      icon-class="mdi-chart-box-multiple-outline">
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-teal-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-teal-300 backdrop-blur-sm border border-teal-500/30">
              <i class="mdi mdi-chart-line text-sm"></i>
              Timekeeping Reports Active
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-sky-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-sky-200 backdrop-blur-sm border border-sky-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year 2026
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Modules:</span>
            <span class="ml-1.5 font-bold text-white">{{ tsreport.length }} Report Modules</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Reports</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">7 Modules</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
            <i class="mdi mdi-chart-line text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Audit & analytics tools</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Attendance & Logs</p>
            <h3 class="mt-1 text-2xl font-black text-teal-600 dark:text-teal-400">Tracking</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40">
            <i class="mdi mdi-file-document-check-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs font-medium text-teal-600 dark:text-teal-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-sm"></i> Details & summary sheets
        </p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Punctuality Audit</p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">Compliance</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
            <i class="mdi mdi-account-alert-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Absences, tardiness & undertime</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Overtime & Premiums</p>
            <h3 class="mt-1 text-2xl font-black text-purple-600 dark:text-purple-400">Calculations</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
            <i class="mdi mdi-sun-clock-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">OT & Night premium logs</p>
      </div>
    </div>

    <!-- Filter Bar & Search Container -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">

      <!-- Category Tabs -->
      <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
        <button v-for="cat in categories" :key="cat.id" @click="activeCategory = cat.id" :class="[
          'inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition-all duration-200 cursor-pointer',
          activeCategory === cat.id
            ? 'bg-blue-600 text-white shadow-sm dark:bg-blue-600'
            : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
        ]">
          <i :class="['mdi', cat.icon, 'text-sm']"></i>
          <span>{{ cat.label }}</span>
          <span :class="[
            'rounded-full px-2 py-0.5 text-[10px] font-black',
            activeCategory === cat.id
              ? 'bg-white/20 text-white'
              : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'
          ]">
            {{ getCategoryCount(cat.id) }}
          </span>
        </button>
      </div>

      <!-- Search Input -->
      <div class="relative min-w-60 max-w-xs">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input v-model="searchQuery" type="text" placeholder="Search timesheet reports..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all duration-200" />
        <button v-if="searchQuery" @click="searchQuery = ''"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>
    </div>

    <!-- Modules Grid -->
    <div v-if="filteredModules.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-5">
      <div v-for="(module, index) in filteredModules" :key="index"
        class="group relative flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-lg hover:border-blue-500/50 dark:hover:border-blue-500/50 hover:-translate-y-1 transition-all duration-300">
        <!-- Featured Badge -->
        <div v-if="module.featured"
          class="absolute -top-2.5 right-4 inline-flex items-center gap-1 rounded-full bg-linear-to-r from-amber-500 to-orange-500 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-white shadow-md">
          <i class="mdi mdi-star text-xs"></i>
          Featured
        </div>

        <div>
          <!-- Card Header & Icon -->
          <div class="flex items-start justify-between gap-4">
            <div :class="[
              'flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border shadow-sm group-hover:scale-105 transition-transform duration-300',
              module.colorClasses
            ]">
              <i :class="[module.icon, 'text-2xl']"></i>
            </div>

            <span
              class="rounded-full bg-slate-100 dark:bg-slate-700/60 px-2.5 py-1 text-[10px] font-bold text-slate-600 dark:text-slate-300">
              {{ module.categoryLabel }}
            </span>
          </div>

          <!-- Module Title & Description -->
          <div class="mt-4">
            <h4
              class="text-base font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
              {{ module.name }}
            </h4>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
              {{ module.description }}
            </p>
          </div>

          <!-- Feature Tags -->
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span v-for="(tag, tIdx) in module.tags" :key="tIdx"
              class="inline-flex items-center rounded-md bg-slate-100 dark:bg-slate-700/50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60">
              {{ tag }}
            </span>
          </div>
        </div>

        <!-- Launch Button -->
        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60">
          <router-link :to="module.path"
            class="inline-flex w-full items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-900/60 group-hover:bg-blue-600 group-hover:text-white px-4 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all duration-200">
            <span>View Report</span>
            <i class="mdi mdi-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Empty Search State -->
    <div v-else
      class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-12 text-center">
      <div
        class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700 text-slate-400">
        <i class="mdi mdi-file-search-outline text-3xl"></i>
      </div>
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Reports Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No timesheet report modules match your search "{{ searchQuery }}". Try clearing your search filter or
        selecting a different category tab.
      </p>
      <button @click="searchQuery = ''; activeCategory = 'all'"
        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-500 transition-colors cursor-pointer">
        <i class="mdi mdi-refresh"></i>
        Reset Filters
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";

const isLoading = ref(false);
const activeCategory = ref("all");
const searchQuery = ref("");

const breadcrumbs = [
  { label: "TIMEKEEPER'S ACCESS", link: "/timekeeping/dashboard" },
  { label: "Reports", link: "#" },
  { label: "Timesheet Reports", active: true }
];

const categories = [
  { id: "all", label: "All Reports", icon: "mdi-view-grid-outline" },
  { id: "hours_summary", label: "Hours & Summaries", icon: "mdi-file-document-outline" },
  { id: "attendance_violations", label: "Attendance & Violations", icon: "mdi-account-alert-outline" },
  { id: "premiums_ot", label: "Premiums & OT", icon: "mdi-clock-edit-outline" }
];

const tsreport = [
  {
    name: "Timesheet Details",
    category: "hours_summary",
    categoryLabel: "Hours & Summaries",
    icon: "mdi mdi-file-document-check-outline",
    path: "/timekeeping/timesheet-reports/timesheet-details",
    featured: true,
    description: "Detailed daily logs listing punch-in/out times, roster schedules, adjustments, and shift deviations.",
    colorClasses: "bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/50",
    tags: ["Daily Punch Logs", "Shift Deviations", "Attendance Audit", "Roster Schedules"]
  },
  {
    name: "Timesheet Summary",
    category: "hours_summary",
    categoryLabel: "Hours & Summaries",
    icon: "mdi mdi-file-sign",
    path: "/timekeeping/timesheet-reports/timesheet-summary",
    featured: true,
    description: "High-level summary of total regular hours, tardiness, undertime, absences, and total overtime parameters.",
    colorClasses: "bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/50",
    tags: ["Pay Period Summary", "Total Regular Hours", "Undertime Audit", "OT Summary"]
  },
  {
    name: "Absences",
    category: "attendance_violations",
    categoryLabel: "Attendance & Violations",
    icon: "mdi mdi-account-minus-outline",
    path: "/timekeeping/timesheet-reports/absences",
    featured: false,
    description: "Tracks active absences, missing shift logs, unexcused leaves, and unpaid day totals.",
    colorClasses: "bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/50",
    tags: ["Unexcused Absence", "Missing Logs", "Unpaid Days", "Attendance Penalties"]
  },
  {
    name: "Tardiness",
    category: "attendance_violations",
    categoryLabel: "Attendance & Violations",
    icon: "mdi mdi-account-alert-outline",
    path: "/timekeeping/timesheet-reports/tardiness",
    featured: false,
    description: "Logs late clock-ins, total late minutes, and frequency of late arrivals across pay periods.",
    colorClasses: "bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/50",
    tags: ["Late Clock-In", "Late Minutes", "Grace Period Audit", "Punctuality Rate"]
  },
  {
    name: "Undertime",
    category: "attendance_violations",
    categoryLabel: "Attendance & Violations",
    icon: "mdi mdi-account-clock-outline",
    path: "/timekeeping/timesheet-reports/undertime",
    featured: false,
    description: "Tracks check-out records occurring before shifts end and early leave logs.",
    colorClasses: "bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 border-orange-200/60 dark:border-orange-800/50",
    tags: ["Early Exit", "Shift Cutoff", "Deduction Audit", "Undertime Logs"]
  },
  {
    name: "Overtime",
    category: "premiums_ot",
    categoryLabel: "Premiums & OT",
    icon: "mdi mdi-file-clock-outline",
    path: "/timekeeping/timesheet-reports/overtime",
    featured: true,
    description: "Audit breakdown of pre-approved overtime hours, night overtime, and holiday hours.",
    colorClasses: "bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border-purple-200/60 dark:border-purple-800/50",
    tags: ["Approved OT", "Holiday Overtime", "Pre/Post Shift OT", "Pay Multipliers"]
  },
  {
    name: "Night Premium",
    category: "premiums_ot",
    categoryLabel: "Premiums & OT",
    icon: "mdi mdi-sun-clock-outline",
    path: "/timekeeping/timesheet-reports/night-premium",
    featured: false,
    description: "Monitors shifts falling within late night premium schedules and night differential pay credits.",
    colorClasses: "bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border-sky-200/60 dark:border-sky-800/50",
    tags: ["10PM-6AM Hours", "Night Differential", "Graveyard Shifts", "Premium Rates"]
  }
];

function getCategoryCount(catId: string) {
  if (catId === "all") return tsreport.length;
  return tsreport.filter(m => m.category === catId).length;
}

const filteredModules = computed(() => {
  return tsreport.filter(m => {
    const matchesCategory = activeCategory.value === "all" || m.category === activeCategory.value;
    const q = searchQuery.value.trim().toLowerCase();
    const matchesSearch = !q ||
      m.name.toLowerCase().includes(q) ||
      m.description.toLowerCase().includes(q) ||
      m.categoryLabel.toLowerCase().includes(q) ||
      m.tags.some(t => t.toLowerCase().includes(q));

    return matchesCategory && matchesSearch;
  });
});
</script>

<style scoped></style>