<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="BIR Form 2316"
      description="Certificate of Compensation Payment / Tax Withheld — issue and download the annual BIR 2316 for each finalized employee."
      icon-class="mdi-file-certificate-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-50">
              <i class="mdi mdi-calendar-text text-sm"></i>
              Cycle: Annual (Year-End)
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-cyan-100/90">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Read-Only Presentation
            </span>
          </div>
          <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-cyan-50/95 backdrop-blur-sm">
            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
              <i class="mdi mdi-information-outline"></i>
              Requirement
            </div>
            <p class="mt-1 text-sm font-semibold">Year End Processing must be finalized before certificates can be issued.</p>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Stat Cards: Headcount Certified / Total Refunds / Total Collectibles -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <!-- Headcount Certified -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-account-check-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight font-mono">
            {{ stats.certified }}
            <span class="text-xs font-normal text-slate-400">of {{ stats.headcount }}</span>
          </p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Headcount Certified</p>
        </div>
      </div>

      <!-- Total Refunds -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-refund text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-emerald-650 dark:text-emerald-400 leading-tight font-mono">{{ formatCurrency(stats.totalRefunds) }}</p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Refunds</p>
        </div>
      </div>

      <!-- Total Collectibles -->
      <div class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-shadow">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-cash-minus text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-rose-650 dark:text-rose-400 leading-tight font-mono">{{ formatCurrency(stats.totalCollectibles) }}</p>
          <p class="text-[10px] font-bold text-slate-455 uppercase tracking-wider truncate mt-0.5">Total Collectibles</p>
        </div>
      </div>
    </div>

    <!-- Filters & Action Bar -->
    <div class="bg-white/90 dark:bg-slate-800/90 rounded-3xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm p-4 space-y-4 backdrop-blur-sm">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search and filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Text search -->
          <div class="relative w-full sm:w-72">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search name, EMP ID or TIN..."
              class="w-full pl-9 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-250 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 transition-all shadow-sm"
            />
          </div>

          <!-- Department filter -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedDepartment"
              :options="uniqueDepartments"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Adjustment Type filter -->
          <div class="w-full sm:w-44">
            <c-select
              v-model="selectedAdjustmentType"
              :options="['Refund', 'Collectible', 'Exempt']"
              placeholder="All Adjustments"
              clearable
            />
          </div>

          <!-- Reset Filters -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[520px]">

      <!-- Loading Overlay -->
      <div
        v-if="isLoading"
        class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300"
      >
        <div class="flex flex-col items-center gap-3">
          <div class="w-10 h-10 rounded-full border-4 border-cyan-500/20 border-t-cyan-500 border-r-cyan-500 animate-spin"></div>
          <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading Roster...</span>
        </div>
      </div>

      <!-- Table Sub-Header -->
      <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            BIR 2316 Roster
          </h5>
          <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
            {{ filteredEmployees.length }} active rows
          </span>
        </div>

        <!-- Year selector -->
        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Calendar Year:</span>
          <div class="w-44">
            <c-select
              v-model="selectedYear"
              :options="yearsOptions"
              placeholder="-- Select Year --"
              :searchable="false"
            />
          </div>
        </div>
      </div>

      <!-- Roster Table -->
      <div class="grow flex flex-col">
        <template v-if="filteredEmployees.length > 0">
          <bir-form-2316-roster-table
            :employees="paginatedEmployees"
            @view-certificate="openCertificate"
            class="grow"
          />
        </template>

        <!-- Empty State -->
        <div v-else class="flex min-h-[320px] items-center justify-center p-8">
          <div class="max-w-sm rounded-3xl border border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-8 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
              <i class="mdi mdi-file-certificate-outline text-2xl"></i>
            </div>
            <h3 class="text-sm font-black uppercase tracking-[0.24em] text-slate-700 dark:text-slate-250">No records found</h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
              Select a calendar year above, or adjust your filters. Only employees whose Year End processing has been finalized will appear here.
            </p>
          </div>
        </div>
      </div>

      <!-- Pagination Footer -->
      <div v-if="filteredEmployees.length > 0" class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Rows per page -->
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="perPage"
            class="px-2.5 py-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-750 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
          >
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <span class="text-xs text-slate-455 font-bold tracking-wide uppercase ml-2">
            Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} entries
          </span>
        </div>

        <!-- Pagination -->
        <div class="sm:order-2 order-1">
          <Pagination
            :data="paginationData"
            :current-page="currentPage"
            :total-pages="totalPages"
            :is-loading="isLoading"
            :limit="3"
            @page-changed="(page: number) => currentPage = page"
          />
        </div>
      </div>
    </div>

    <!-- Certificate Slide-Over Panel -->
    <bir-form-2316-certificate-viewer
      :show="isCertificateOpen"
      :empid="activeEmployee?.empid"
      :year="selectedYear ?? undefined"
      @close="closeCertificate"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import BirForm2316RosterTable from './components/BirForm2316RosterTable.vue';
import BirForm2316CertificateViewer from './components/BirForm2316CertificateViewer.vue';
import { useBirForm2316 } from './composables/useBirForm2316';
import { formatCurrency } from '@/src/utils/currency';

const breadcrumbs = [
  { label: 'Payroll' },
  { label: 'Government Routines' },
  { label: 'BIR' },
  { label: 'Form 2316' },
];

const {
  isLoading,
  selectedYear,
  yearsList,
  searchQuery,
  selectedDepartment,
  selectedAdjustmentType,
  filteredEmployees,
  paginatedEmployees,
  currentPage,
  perPage,
  totalPages,
  paginationData,
  stats,
  hasActiveFilters,
  uniqueDepartments,
  resetFilters,
  isCertificateOpen,
  activeEmployee,
  openCertificate,
  closeCertificate,
} = useBirForm2316();

// Map years list to CSelect option objects
const yearsOptions = computed(() =>
  yearsList.value.map((year) => ({
    label: `${year} Calendar Year`,
    value: year,
  }))
);
</script>