<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Loading Timesheet Adjustment Reports..."
      />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Timesheet Adjustment Reports Portal"
      description="Review all approved timekeeping adjustment applications — shift changes, biometric logsheet corrections, overtime filings, OB trips, and leave records."
      icon-class="mdi-calendar-edit-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-check-decagram-outline text-sm"></i>
              Approved Adjustments
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year 2026
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Modules:</span>
            <span class="ml-1.5 font-bold text-white">{{ tkadj.length }} Adjustment Modules</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Adjustments</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">5 Modules</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-calendar-edit-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Timekeeping adjustment suite</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Shift & Punch</p>
            <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400">Logsheet</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40">
            <i class="mdi mdi-account-edit text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs font-medium text-indigo-600 dark:text-indigo-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-sm"></i> Biometric Punch Corrections
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Filings</p>
            <h3 class="mt-1 text-2xl font-black text-purple-600 dark:text-purple-400">OT & OB</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
            <i class="mdi mdi-airplane-clock text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Approved OT & Official Trips</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Leave Records</p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">Leaves</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
            <i class="mdi mdi-account-arrow-right-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Approved Leave Filings</p>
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
          placeholder="Search adjustment reports..."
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
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Adjustment Reports Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No adjustment report modules match your search "{{ searchQuery }}". Try clearing your search filter or selecting a different category tab.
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
  { label: "Timesheet Adjustment", active: true }
];

const categories = [
  { id: "all", label: "All Adjustments", icon: "mdi-view-grid-outline" },
  { id: "shifts", label: "Shift & Schedule", icon: "mdi-camera-switch-outline" },
  { id: "biometric", label: "Logsheet & Punch", icon: "mdi-account-edit" },
  { id: "filings", label: "Filings & Trips", icon: "mdi-airplane-clock" }
];

const tkadj = [
  {
    name: "Change Shift",
    category: "shifts",
    categoryLabel: "Shift & Schedule",
    icon: "mdi mdi-camera-switch-outline",
    path: "/payroll/timesheet-adjustment/change-shift",
    featured: true,
    description: "View all approved shift change requests and their impact on scheduled working hours.",
    colorClasses: "bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/50",
    tags: ["Shift Roster", "Schedule Variance", "Approved Swaps"]
  },
  {
    name: "Logsheet",
    category: "biometric",
    categoryLabel: "Logsheet & Punch",
    icon: "mdi mdi-account-edit",
    path: "/payroll/timesheet-adjustment/logsheet",
    featured: true,
    description: "Audit manually corrected biometric logs, missed punch corrections, and manual time entries.",
    colorClasses: "bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border-cyan-200/60 dark:border-cyan-800/50",
    tags: ["Missed Punch", "Biometric Adjustment", "In/Out Time"]
  },
  {
    name: "Overtime",
    category: "filings",
    categoryLabel: "Filings & Trips",
    icon: "mdi mdi-clock-time-five",
    path: "/payroll/timesheet-adjustment/overtime",
    description: "Review filed overtime applications, approval status, and total rendered OT hours per employee.",
    colorClasses: "bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border-purple-200/60 dark:border-purple-800/50",
    tags: ["OT Applications", "Approved Hours", "Shift Extension"]
  },
  {
    name: "Official Business Trip",
    category: "filings",
    categoryLabel: "Filings & Trips",
    icon: "mdi mdi-airplane-clock",
    path: "/payroll/timesheet-adjustment/official-business-trip",
    description: "Track filed OB trip requests, covered dates, and their effect on attendance and time records.",
    colorClasses: "bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border-sky-200/60 dark:border-sky-800/50",
    tags: ["OB Trip", "Field Work", "Full Day Crediting"]
  },
  {
    name: "Leaves",
    category: "filings",
    categoryLabel: "Filings & Trips",
    icon: "mdi mdi-account-arrow-right-outline",
    path: "/payroll/timesheet-adjustment/leaves",
    description: "Monitor all approved leave applications, leave types used, and remaining entitlements per cut-off.",
    colorClasses: "bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/50",
    tags: ["Approved Leaves", "VL/SL Credits", "Cut-off Deductions"]
  }
];

function getCategoryCount(catId: string) {
  if (catId === "all") return tkadj.length;
  return tkadj.filter(m => m.category === catId).length;
}

const filteredModules = computed(() => {
  return tkadj.filter(m => {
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