<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Loading Prooflist Reports..."
      />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="Prooflist Audit Reports"
      description="Comprehensive audit trails for payroll registers, itemized deductions, loan schedules, transaction logs, overtime computations, and control total schedules."
      icon-class="mdi-clipboard-list-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Audit Ready
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year 2026
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Modules:</span>
            <span class="ml-1.5 font-bold text-white">{{ prooflist.length }} Audit Schedules</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Prooflists</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">7 Modules</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-clipboard-text-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Audit trail & register suite</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Master List</p>
            <h3 class="mt-1 text-2xl font-black text-emerald-600 dark:text-emerald-400">Register</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
            <i class="mdi mdi-cash-sync text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs font-medium text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-sm"></i> Full Gross to Net Audit
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Reconciliation</p>
            <h3 class="mt-1 text-2xl font-black text-teal-600 dark:text-teal-400">Controls</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40">
            <i class="mdi mdi-store-clock-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Department Control Totals</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Line Items</p>
            <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400">5 Breakdowns</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40">
            <i class="mdi mdi-format-list-checks text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Loans, Deductions, OT & 13th</p>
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
          placeholder="Search prooflist reports..."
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
    <div v-if="filteredModules.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 gap-5">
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
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Prooflist Reports Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No prooflist modules match your search "{{ searchQuery }}". Try clearing your search filter or selecting a different category tab.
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
  { label: "Prooflist", active: true }
];

const categories = [
  { id: "all", label: "All Prooflists", icon: "mdi-view-grid-outline" },
  { id: "registers", label: "Payroll Registers", icon: "mdi-cash-sync" },
  { id: "details", label: "Itemized Details", icon: "mdi-format-list-bulleted" },
  { id: "controls", label: "Audit & Schedules", icon: "mdi-store-clock-outline" }
];

const prooflist = [
  {
    name: "Payroll Register",
    category: "registers",
    categoryLabel: "Payroll Registers",
    icon: "mdi mdi-cash-sync",
    path: "/payroll/prooflist/payroll-register",
    featured: true,
    description: "Master list of all employee pay computations — gross, deductions, and net pay for the selected period.",
    colorClasses: "bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border-cyan-200/60 dark:border-cyan-800/50",
    tags: ["Master Register", "Gross to Net", "Period Cutoff", "Reconciliation"]
  },
  {
    name: "Deduction Detail",
    category: "details",
    categoryLabel: "Itemized Details",
    icon: "mdi mdi-cash-remove",
    path: "/payroll/prooflist/deduction-detail",
    description: "Itemized breakdown of all statutory and voluntary deductions applied per employee per period.",
    colorClasses: "bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/50",
    tags: ["Statutory Deductions", "Voluntary Deductions", "Attendance Deductions"]
  },
  {
    name: "Loan Detail",
    category: "details",
    categoryLabel: "Itemized Details",
    icon: "mdi mdi-cash-minus",
    path: "/payroll/prooflist/loan-detail",
    description: "Employee loan amortization schedule, amounts deducted, and outstanding balances per cutoff.",
    colorClasses: "bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/50",
    tags: ["SSS Loans", "Pag-IBIG Loans", "Company Loans", "Amortization"]
  },
  {
    name: "Transaction Detail",
    category: "details",
    categoryLabel: "Itemized Details",
    icon: "mdi mdi-briefcase-minus-outline",
    path: "/payroll/prooflist/transaction-detail",
    description: "Full log of all payroll transaction entries including adjustments, corrections, and special pays.",
    colorClasses: "bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/50",
    tags: ["Earning Types", "Deduction Types", "Special Adjustments"]
  },
  {
    name: "Overtime Detail",
    category: "details",
    categoryLabel: "Itemized Details",
    icon: "mdi mdi-account-cash",
    path: "/payroll/prooflist/overtime-detail",
    description: "Detailed overtime computation per employee — regular OT, holiday OT, and rest day rates applied.",
    colorClasses: "bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border-purple-200/60 dark:border-purple-800/50",
    tags: ["Regular OT", "Holiday Premium", "Rest Day OT", "Hourly Rate"]
  },
  {
    name: "Control Total Schedule",
    category: "controls",
    categoryLabel: "Audit & Schedules",
    icon: "mdi mdi-store-clock-outline",
    path: "/payroll/prooflist/control-total-schedule",
    featured: true,
    description: "Aggregated payroll control totals for reconciliation — gross pay, deductions, and net pay per department.",
    colorClasses: "bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/50",
    tags: ["Control Totals", "Department Summary", "GL Verification"]
  },
  {
    name: "13th Month Details",
    category: "controls",
    categoryLabel: "Audit & Schedules",
    icon: "mdi mdi-table-large",
    path: "/payroll/prooflist/13th-month-details",
    description: "Full computation breakdown per employee: annual rate, retro adjustments, attendance deductions, and BIR tax-exempt allocations.",
    colorClasses: "bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border-blue-200/60 dark:border-blue-800/50",
    tags: ["13th Month Breakdown", "Service Crediting", "BIR Exemption"]
  }
];

function getCategoryCount(catId: string) {
  if (catId === "all") return prooflist.length;
  return prooflist.filter(m => m.category === catId).length;
}

const filteredModules = computed(() => {
  return prooflist.filter(m => {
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