<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
        { label: 'Government Routines', active: true }
      ]"
      title="Government Compliance & Statutory Routines Portal"
      description="Unified statutory management hub for SSS, PhilHealth, Pag-IBIG (HDMF), and BIR tax compliance returns, contribution master tables, and loan remittances."
      icon-class="mdi-bank-outline"
    >
      <template #actions>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3.5 py-1.5 text-xs font-black uppercase tracking-[0.15em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
          <i class="mdi mdi-shield-check-outline text-sm"></i>
          RA 11199, RA 11223, HDMF & BIR Compliant
        </span>
      </template>
    </HeaderBanner>

    <!-- Stat Metrics Bar -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <!-- Metric 1: Statutory Agencies Covered -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200 dark:border-cyan-800/60 flex items-center justify-center text-cyan-600 dark:text-cyan-400 shrink-0">
          <i class="mdi mdi-domain text-2xl"></i>
        </div>
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Statutory Agencies</p>
          <p class="text-xl font-black text-slate-900 dark:text-white flex items-baseline gap-1">
            4 <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Agencies (SSS, PHIC, HDMF, BIR)</span>
          </p>
        </div>
      </div>

      <!-- Metric 2: Available Statutory Services -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-800/60 flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0">
          <i class="mdi mdi-view-grid-plus-outline text-2xl"></i>
        </div>
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Compliance Modules</p>
          <p class="text-xl font-black text-slate-900 dark:text-white">
            {{ stats.totalServices }} <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Active Routines</span>
          </p>
        </div>
      </div>

      <!-- Metric 3: Government Remittances -->
      <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 shadow-sm flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800/60 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
          <i class="mdi mdi-file-document-check-outline text-2xl"></i>
        </div>
        <div>
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Statutory Remittances</p>
          <p class="text-xl font-black text-slate-900 dark:text-white flex items-baseline gap-1">
            R-3, RF-1, MCRF, 1601-C
          </p>
        </div>
      </div>
    </div>

    <!-- Filter Toolbar Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 shadow-sm space-y-4">
      <!-- Search & Quick Agency Filter Row -->
      <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <!-- Search Input -->
        <div class="relative flex-1 max-w-md">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search statutory routine, report, or tax table..."
            class="w-full h-11 pl-10 pr-9 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
          />
          <button
            v-if="searchQuery"
            type="button"
            @click="searchQuery = ''"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-base"
          >
            <i class="mdi mdi-close-circle"></i>
          </button>
        </div>

        <!-- Agency Filter Selector Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0 scrollbar-none">
          <button
            v-for="ag in agencyOptions"
            :key="ag.value"
            type="button"
            @click="selectedAgency = ag.value"
            :class="[
              'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shrink-0 cursor-pointer border',
              selectedAgency === ag.value
                ? 'bg-cyan-600 text-white border-cyan-600 shadow-sm shadow-cyan-500/20'
                : 'bg-slate-50 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800'
            ]"
          >
            <i :class="['mdi text-sm', ag.icon]"></i>
            <span>{{ ag.label }}</span>
          </button>
        </div>
      </div>

      <!-- Category Filter Tabs -->
      <div class="flex items-center gap-2 border-t border-slate-100 dark:border-slate-700/60 pt-4 overflow-x-auto scrollbar-none">
        <button
          v-for="cat in categoryTabs"
          :key="cat.value"
          type="button"
          @click="activeCategory = cat.value"
          :class="[
            'inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-extrabold transition-all shrink-0 cursor-pointer border',
            activeCategory === cat.value
              ? 'bg-cyan-600 text-white border-cyan-600 shadow-sm shadow-cyan-500/20'
              : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/50'
          ]"
        >
          <i :class="['mdi text-base', cat.icon]"></i>
          <span>{{ cat.label }}</span>
          <span
            :class="[
              'inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-black rounded-full',
              activeCategory === cat.value
                ? 'bg-cyan-700/60 text-white'
                : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
            ]"
          >
            {{ cat.count }}
          </span>
        </button>
      </div>
    </div>

    <!-- Routine Service Cards Grid -->
    <div v-if="filteredServices.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="service in filteredServices"
        :key="service.id"
        class="group bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5 relative overflow-hidden"
      >
        <!-- Top Agency Color Accent Strip -->
        <div :class="['absolute top-0 left-0 right-0 h-1.5', accentBgClass(service.accentColor)]"></div>

        <div>
          <!-- Header Row: Agency Badge & Compliance Tag -->
          <div class="flex items-center justify-between gap-2 mb-3">
            <span :class="['inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-black uppercase rounded-lg border', service.agencyBadgeClass]">
              <i :class="['mdi text-sm', service.icon]"></i>
              {{ service.agencyName }}
            </span>
            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-700/60 px-2 py-0.5 rounded-full border border-slate-200/60 dark:border-slate-700">
              <i class="mdi mdi-shield-outline text-xs"></i>
              {{ service.complianceTag }}
            </span>
          </div>

          <!-- Card Title & Description -->
          <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors flex items-center gap-2">
            {{ service.title }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 leading-relaxed line-clamp-3">
            {{ service.description }}
          </p>

          <!-- Key Highlights Bullet Points -->
          <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/50 space-y-1.5">
            <div
              v-for="(h, idx) in service.highlights"
              :key="idx"
              class="flex items-start gap-2 text-[11px] font-medium text-slate-600 dark:text-slate-300"
            >
              <i class="mdi mdi-check-circle-outline text-cyan-500 text-xs shrink-0 mt-0.5"></i>
              <span class="line-clamp-1">{{ h }}</span>
            </div>
          </div>
        </div>

        <!-- Card Footer Action Button -->
        <div class="pt-2">
          <router-link
            :to="service.route"
            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900/80 hover:bg-cyan-600 dark:hover:bg-cyan-600 text-slate-700 dark:text-slate-200 hover:text-white dark:hover:text-white text-xs font-bold border border-slate-200/80 dark:border-slate-700 hover:border-cyan-600 transition-all group/btn shadow-xs"
          >
            <span>Launch Module</span>
            <i class="mdi mdi-arrow-right text-sm group-hover/btn:translate-x-1 transition-transform"></i>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Zero Results Fallback -->
    <div
      v-else
      class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-12 text-center shadow-sm space-y-4"
    >
      <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center text-slate-400 mx-auto">
        <i class="mdi mdi-text-search-off text-3xl"></i>
      </div>
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white">No Government Routines Found</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
          No compliance routines or statutory tables matched your current search parameters or category filter.
        </p>
      </div>
      <button
        type="button"
        @click="resetFilters"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-bold transition-colors shadow-sm cursor-pointer"
      >
        <i class="mdi mdi-refresh"></i>
        <span>Reset Filters</span>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import { useGovernmentRoutines } from '../composables/useGovernmentRoutines';
import type { AgencyType, RoutineCategory } from '../types/types.government_routines';

const {
  searchQuery,
  activeCategory,
  selectedAgency,
  services,
  filteredServices,
  stats,
} = useGovernmentRoutines();

const agencyOptions: { value: AgencyType; label: string; icon: string }[] = [
  { value: 'all', label: 'All Agencies', icon: 'mdi-apps' },
  { value: 'sss', label: 'SSS', icon: 'mdi-shield-account' },
  { value: 'philhealth', label: 'PhilHealth', icon: 'mdi-hospital-building' },
  { value: 'pagibig', label: 'Pag-IBIG', icon: 'mdi-home-city' },
  { value: 'bir', label: 'BIR', icon: 'mdi-receipt' },
];

const categoryTabs = computed<{ value: RoutineCategory; label: string; icon: string; count: number }[]>(() => [
  { value: 'all', label: 'All Services', icon: 'mdi-view-grid-outline', count: services.length },
  {
    value: 'remittance',
    label: 'Remittance Reports',
    icon: 'mdi-file-document-multiple-outline',
    count: services.filter((s) => s.category === 'remittance').length,
  },
  {
    value: 'tables',
    label: 'Contribution Tables',
    icon: 'mdi-table-large',
    count: services.filter((s) => s.category === 'tables').length,
  },
  {
    value: 'loans',
    label: 'Loan Remittances',
    icon: 'mdi-credit-card-refund-outline',
    count: services.filter((s) => s.category === 'loans').length,
  },
  {
    value: 'tax',
    label: 'Tax & BIR Compliance',
    icon: 'mdi-file-percent-outline',
    count: services.filter((s) => s.category === 'tax').length,
  },
]);

function accentBgClass(color: string): string {
  const map: Record<string, string> = {
    cyan: 'bg-cyan-500',
    blue: 'bg-blue-500',
    emerald: 'bg-emerald-500',
    amber: 'bg-amber-500',
    purple: 'bg-purple-500',
    rose: 'bg-rose-500',
    slate: 'bg-slate-500',
  };
  return map[color] || 'bg-cyan-500';
}

function resetFilters(): void {
  searchQuery.value = '';
  activeCategory.value = 'all';
  selectedAgency.value = 'all';
}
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
