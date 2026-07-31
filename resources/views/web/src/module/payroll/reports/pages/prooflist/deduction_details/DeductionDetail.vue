<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Loading overlay while fetching data -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Deduction Prooflist..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="[
        { label: 'Payroll' },
        { label: 'Prooflist', link: '/payroll/prooflist' },
        { label: 'Deduction Details' }
      ]"
      title="Deduction Details Prooflist"
      description="Comprehensive itemized audit register of statutory government contributions, income tax, timekeeping tardiness, loan amortizations, and voluntary deductions per employee."
      icon-class="mdi-calculator-variant-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2">
          <div class="flex items-center gap-2">
            <StatusBadge
              v-if="periodInfo.id"
              :status="periodInfo.pay_process_status === 1 ? 'Closed' : 'Draft'"
              :custom-label="periodInfo.pay_process_status === 1 ? 'Finalized Period' : 'Draft Period'"
            />
            <span class="inline-flex items-center gap-1 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-cyan-200 backdrop-blur-md border border-cyan-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              Audit Ready
            </span>
          </div>
          <div class="text-xs text-slate-200 font-medium bg-white/10 px-3 py-1 rounded-lg backdrop-blur-sm border border-white/10">
            Period: <span class="font-bold text-white">{{ periodInfo.description || 'All Pay Periods' }}</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Metrics Summary Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Card 1: Total Deductions -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Total Deductions
            </p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white font-mono">
              {{ formatCurrency(summary.total_deductions) }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-calculator text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <i class="mdi mdi-account-group-outline text-sm text-cyan-500"></i>
          <span class="font-semibold text-slate-700 dark:text-slate-300">{{ summary.total_employees }}</span> employees with deductions
        </p>
      </div>

      <!-- Card 2: Statutory Deductions -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Statutory Contributions
            </p>
            <h3 class="mt-1 text-2xl font-black text-cyan-600 dark:text-cyan-400 font-mono">
              {{ formatCurrency(summary.total_statutory) }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-bank-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">SSS, PhilHealth, Pag-IBIG & WHT</p>
      </div>

      <!-- Card 3: Loan Amortizations -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Loan Amortizations
            </p>
            <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">
              {{ formatCurrency(summary.total_loans) }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40">
            <i class="mdi mdi-cash-refund text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">SSS, PagIBIG & Company loans</p>
      </div>

      <!-- Card 4: Timekeeping & Other -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              TK & Other Deductions
            </p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400 font-mono">
              {{ formatCurrency(summary.total_timekeeping + summary.total_other_deductions) }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
            <i class="mdi mdi-clock-alert-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Tardiness, undertime & voluntary</p>
      </div>
    </div>

    <!-- Filters Bar & Search -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search & Dropdown Filters -->
        <div class="flex flex-wrap items-center gap-3 grow">
          <!-- Search input -->
          <div class="relative w-full sm:w-72 h-10">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input
              v-model="searchQuery"
              type="search"
              placeholder="Search name, ID, position..."
              class="w-full h-full pl-10 pr-9 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-xs text-slate-700 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all shadow-sm"
            />
            <button
              v-if="searchQuery"
              type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
              @click="searchQuery = ''"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Pay Period dropdown -->
          <div class="w-full sm:w-64">
            <c-select
              v-model="selectedPeriodId"
              :options="periodsList"
              placeholder="-- Select Pay Period --"
              :searchable="false"
            />
          </div>

          <!-- Department dropdown -->
          <div class="w-full sm:w-52">
            <c-select
              v-model="selectedDepartment"
              :options="departmentsOptions"
              placeholder="All Departments"
              clearable
            />
          </div>

          <!-- Employment Type dropdown -->
          <div class="w-full sm:w-48">
            <c-select
              v-model="selectedEmploymentType"
              :options="employmentTypeOptions"
              placeholder="All Employment Types"
              clearable
            />
          </div>

          <!-- Reset button -->
          <button
            v-if="hasActiveFilters"
            type="button"
            class="h-10 px-3.5 border border-slate-200 dark:border-slate-700 rounded-lg text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 inline-flex items-center gap-1.5 transition-colors cursor-pointer"
            @click="resetFilters"
          >
            <i class="mdi mdi-restore text-sm"></i>
            <span>Reset</span>
          </button>
        </div>

        <!-- Export Deduction Details action button -->
        <div class="shrink-0">
          <button
            type="button"
            class="h-10 px-4 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-sm disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
            :disabled="employees.length === 0 || isExporting"
            @click="openExportModal"
          >
            <i class="mdi text-base" :class="isExporting ? 'mdi-loading mdi-spin' : 'mdi-file-export-outline'"></i>
            <span>Export Deduction Details File</span>
          </button>
        </div>
      </div>

      <!-- Category Filter Tabs -->
      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex flex-wrap items-center gap-2 overflow-x-auto pb-1">
        <button
          v-for="cat in categoryTabs"
          :key="cat.id"
          type="button"
          :class="[
            'inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition-all duration-200 cursor-pointer',
            selectedCategory === cat.id
              ? 'bg-cyan-600 text-white shadow-sm dark:bg-cyan-600'
              : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
          ]"
          @click="selectedCategory = cat.id"
        >
          <i :class="['mdi', cat.icon, 'text-sm']"></i>
          <span>{{ cat.label }}</span>
        </button>
      </div>
    </div>

    <!-- Table Card Container -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[480px]">
      <!-- Table Top Header Bar -->
      <div class="p-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
            Deductions Prooflist Audit Register
          </h5>
          <span class="bg-slate-200/70 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2 py-0.5 rounded-md text-[10px] font-black font-mono">
            {{ employees.length }} Records
          </span>
        </div>
        <div class="text-[11px] text-slate-400 italic">
          Tip: Click and drag table horizontally to scroll wide columns
        </div>
      </div>

      <!-- Data Table or Empty State -->
      <div class="grow flex flex-col">
        <DeductionDetailsTable
          v-if="paginatedEmployees.length > 0"
          :employees="paginatedEmployees"
          :summary="summary"
          :active-category="selectedCategory"
          @view-detail="openDetailModal"
        />

        <!-- Empty State Component (Globally Registered) -->
        <div v-else-if="!isLoading" class="flex-1 flex flex-col items-center justify-center py-16 px-6 text-center">
          <EmptyState
            icon="mdi-calculator-off"
            title="No deduction records found"
            description="There are no deduction prooflist entries matching your current filters or selected period."
          />
        </div>
      </div>

      <!-- Pagination Footer Bar -->
      <div
        v-if="employees.length > 0"
        class="p-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-4"
      >
        <div class="flex items-center gap-2 shrink-0 sm:order-1 order-2">
          <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Rows per page:</span>
          <select
            v-model="perPage"
            class="px-2.5 py-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-cyan-500 shadow-sm cursor-pointer"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <div class="flex-1 w-full sm:order-2 order-1">
          <CenterPagination
            :data="paginationData"
            :current-page="currentPage"
            :total-pages="totalPages"
            :limit="3"
            :is-loading="isLoading"
            @page-changed="goToPage"
          />
        </div>
      </div>
    </div>

    <!-- Itemized Detail Audit Modal -->
    <DeductionItemModal
      :is-open="isModalOpen"
      :employee="activeEmployee"
      @close="closeDetailModal"
    />

    <!-- Deduction Details Export Modal -->
    <DeductionExportModal
      :is-open="isExportModalOpen"
      :period-code="periodInfo.code"
      :employee-count="employees.length"
      :is-exporting="isExporting"
      @close="closeExportModal"
      @export="exportDeductionDetails"
    />
  </div>
</template>

<script setup lang="ts">
import { useDeductionDetails } from './composables/useDeductionDetails';
import { formatCurrency } from '@/src/utils/currency';

// Imported local / non-global components
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import CenterPagination from '@/src/components/custom/CenterPaginationComponent.vue';
import DeductionDetailsTable from './components/DeductionDetailsTable.vue';
import DeductionItemModal from './components/DeductionItemModal.vue';
import DeductionExportModal from './components/DeductionExportModal.vue';

// Note: CSelect, StatusBadge, EmptyState are globally registered in main.js

const {
  isLoading,
  isExporting,
  employees,
  paginatedEmployees,
  summary,
  periodInfo,
  periodsList,
  selectedPeriodId,
  searchQuery,
  selectedDepartment,
  selectedCategory,
  selectedEmploymentType,
  hasActiveFilters,
  currentPage,
  perPage,
  totalPages,
  paginationData,
  departmentsOptions,
  categoryTabs,
  employmentTypeOptions,
  isModalOpen,
  isExportModalOpen,
  activeEmployee,
  openDetailModal,
  closeDetailModal,
  openExportModal,
  closeExportModal,
  resetFilters,
  goToPage,
  exportDeductionDetails,
} = useDeductionDetails();
</script>