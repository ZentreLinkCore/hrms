<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Loading Timekeeping Reports..."
      />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Timekeeping Reports Portal"
      description="Payroll-side timekeeping analytics — leave usage distributions, overtime audits, night differential premiums, absences, tardiness, and undertime."
      icon-class="mdi-clock-check-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-clock-outline text-sm"></i>
              Attendance Synced
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year 2026
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Modules:</span>
            <span class="ml-1.5 font-bold text-white">{{ tkreports.length }} Analytics Modules</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Analytics</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">6 Modules</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-chart-box-multiple-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Attendance & log analytics</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Leaves & Absence</p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">Tracking</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
            <i class="mdi mdi-account-arrow-right text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs font-medium text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-sm"></i> Approved Entitlements
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Overtime & Diff</p>
            <h3 class="mt-1 text-2xl font-black text-purple-600 dark:text-purple-400">Premiums</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
            <i class="mdi mdi-sort-clock-descending text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Regular OT & Night Shift</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Deduction Audits</p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">Late & UT</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
            <i class="mdi mdi-account-alert-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Tardiness & Early Exits</p>
      </div>
    </div>

    <!-- Filter Bar & Search Container -->
    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
      
      <!-- Category Tabs -->
      <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
        <button
          v-for="cat in categories"
          :key="cat.id"
          @click="activeCategory = cat.id"
          :class="[
            'inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition-all duration-200 cursor-pointer',
            activeCategory === cat.id
              ? 'bg-cyan-600 text-white shadow-sm dark:bg-cyan-600'
              : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
          ]"
        >
          <i :class="['mdi', cat.icon, 'text-sm']"></i>
          <span>{{ cat.label }}</span>
          <span
            :class="[
              'rounded-full px-2 py-0.5 text-[10px] font-black',
              activeCategory === cat.id
                ? 'bg-white/20 text-white'
                : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'
            ]"
          >
            {{ getCategoryCount(cat.id) }}
          </span>
        </button>
      </div>

      <!-- Search Input -->
      <div class="relative min-w-60 max-w-xs">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search timekeeping reports..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/20 transition-all duration-200"
        />
        <button
          v-if="searchQuery"
          @click="searchQuery = ''"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>
    </div>

    <!-- Modules Grid -->
    <div v-if="filteredModules.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-5">
      <div
        v-for="(module, index) in filteredModules"
        :key="index"
        class="group relative flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-lg hover:border-cyan-500/50 dark:hover:border-cyan-500/50 hover:-translate-y-1 transition-all duration-300"
      >
        <!-- Featured Badge -->
        <div
          v-if="module.featured"
          class="absolute -top-2.5 right-4 inline-flex items-center gap-1 rounded-full bg-linear-to-r from-amber-500 to-orange-500 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-white shadow-md"
        >
          <i class="mdi mdi-star text-xs"></i>
          Featured
        </div>

        <div>
          <!-- Card Header & Icon -->
          <div class="flex items-start justify-between gap-4">
            <div
              :class="[
                'flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border shadow-sm group-hover:scale-105 transition-transform duration-300',
                module.colorClasses
              ]"
            >
              <i :class="[module.icon, 'text-2xl']"></i>
            </div>
            
            <span class="rounded-full bg-slate-100 dark:bg-slate-700/60 px-2.5 py-1 text-[10px] font-bold text-slate-600 dark:text-slate-300">
              {{ module.categoryLabel }}
            </span>
          </div>

          <!-- Module Title & Description -->
          <div class="mt-4">
            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors">
              {{ module.name }}
            </h4>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
              {{ module.description }}
            </p>
          </div>

          <!-- Feature Tags -->
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span
              v-for="(tag, tIdx) in module.tags"
              :key="tIdx"
              class="inline-flex items-center rounded-md bg-slate-100 dark:bg-slate-700/50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60"
            >
              {{ tag }}
            </span>
          </div>
        </div>

        <!-- Launch Button -->
        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60">
          <router-link
            :to="module.path"
            class="inline-flex w-full items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-900/60 group-hover:bg-cyan-600 group-hover:text-white px-4 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all duration-200"
          >
            <span>Launch Module</span>
            <i class="mdi mdi-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Empty Search State -->
    <div
      v-else
      class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-12 text-center"
    >
      <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700 text-slate-400">
        <i class="mdi mdi-file-search-outline text-3xl"></i>
      </div>
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Reports Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No timekeeping report modules match your search "{{ searchQuery }}". Try clearing your search filter or selecting a different category tab.
      </p>
      <button
        @click="searchQuery = ''; activeCategory = 'all'"
        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
      >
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
  { label: "PAYROLL ACCESS", link: "/payroll/dashboard" },
  { label: "Reports", link: "#" },
  { label: "Timekeeping Reports", active: true }
];

const categories = [
  { id: "all", label: "All Reports", icon: "mdi-view-grid-outline" },
  { id: "attendance", label: "Leaves & Usage", icon: "mdi-account-arrow-right" },
  { id: "overtime", label: "Overtime & Differential", icon: "mdi-sort-clock-descending" },
  { id: "tardiness", label: "Absences & Tardiness", icon: "mdi-account-alert-outline" }
];

const tkreports = [
  {
    name: "Leave Usage",
    category: "attendance",
    categoryLabel: "Leaves & Usage",
    icon: "mdi mdi-account-arrow-right",
    path: "/payroll/timekeeping-reports/leave-usage",
    featured: true,
    description: "Track approved leave applications, leave type distributions, and remaining leave balances per employee.",
    colorClasses: "bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/50",
    tags: ["Leave Balances", "Leave Types", "Approved Leaves"]
  },
  {
    name: "Overtime",
    category: "overtime",
    categoryLabel: "Overtime & Differential",
    icon: "mdi mdi-sort-clock-descending",
    path: "/payroll/timekeeping-reports/overtime",
    featured: true,
    description: "Audit pre-approved overtime hours, regular OT, holiday OT, and rest day OT computations per pay period.",
    colorClasses: "bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border-purple-200/60 dark:border-purple-800/50",
    tags: ["Regular OT", "Holiday OT", "Rest Day OT", "Rendered Hours"]
  },
  {
    name: "Night Differential",
    category: "overtime",
    categoryLabel: "Overtime & Differential",
    icon: "mdi mdi-timer-settings-outline",
    path: "/payroll/timekeeping-reports/night-differential",
    description: "Monitor shifts within night differential schedules and their associated pay premium credits.",
    colorClasses: "bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border-sky-200/60 dark:border-sky-800/50",
    tags: ["Night Shift", "10pm - 6am", "Differential Premium"]
  },
  {
    name: "Absences",
    category: "tardiness",
    categoryLabel: "Absences & Tardiness",
    icon: "mdi mdi-account-minus",
    path: "/payroll/timekeeping-reports/absences",
    description: "View unexcused absences, missing shift logs, and unpaid day totals for the selected pay period.",
    colorClasses: "bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/50",
    tags: ["Unexcused Absences", "Missing Logs", "Unpaid Days"]
  },
  {
    name: "Tardiness",
    category: "tardiness",
    categoryLabel: "Absences & Tardiness",
    icon: "mdi mdi-account-alert-outline",
    path: "/payroll/timekeeping-reports/tardiness",
    description: "Review late clock-in instances, cumulative late minutes, and tardiness frequency across cutoff periods.",
    colorClasses: "bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/50",
    tags: ["Late Minutes", "Grace Period", "Tardiness Deductions"]
  },
  {
    name: "Undertime",
    category: "tardiness",
    categoryLabel: "Absences & Tardiness",
    icon: "mdi mdi-account-convert",
    path: "/payroll/timekeeping-reports/undertime",
    description: "Track early check-out records and shifts that ended before the scheduled end time.",
    colorClasses: "bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 border-orange-200/60 dark:border-orange-800/50",
    tags: ["Early Exit", "Undertime Minutes", "Shift End Variance"]
  }
];

function getCategoryCount(catId: string) {
  if (catId === "all") return tkreports.length;
  return tkreports.filter(m => m.category === catId).length;
}

const filteredModules = computed(() => {
  return tkreports.filter(m => {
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

<style scoped>
</style>