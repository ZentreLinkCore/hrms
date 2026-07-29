<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState
        :isVisible="isLoading"
        message="Processing SSS Contribution Schedule..."
      />
    </Teleport>

    <!-- Floating Feedback Toast -->
    <Transition name="fade">
      <div
        v-if="toastMessage"
        :class="[
          'fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold shadow-xl border backdrop-blur-md transition-all',
          toastMessage.type === 'success'
            ? 'bg-emerald-900/90 text-emerald-100 border-emerald-500/40'
            : toastMessage.type === 'error'
            ? 'bg-rose-900/90 text-rose-100 border-rose-500/40'
            : 'bg-cyan-900/90 text-cyan-100 border-cyan-500/40'
        ]"
      >
        <i
          :class="[
            'mdi text-lg',
            toastMessage.type === 'success'
              ? 'mdi-check-circle-outline text-emerald-400'
              : toastMessage.type === 'error'
              ? 'mdi-alert-circle-outline text-rose-400'
              : 'mdi-information-outline text-cyan-400'
          ]"
        ></i>
        <span>{{ toastMessage.text }}</span>
      </div>
    </Transition>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="SSS Contribution Table & Schedule Reference"
      description="Official Social Security System (SSS) salary brackets, Monthly Salary Credit (MSC), EE/ER Regular shares, Employee Compensation (EC), and Mandatory WISP Provident Fund under RA 11199."
      icon-class="mdi-table-account"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              RA 11199 Compliant
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year {{ effectiveYear }}
            </span>
          </div>

          <router-link
            to="/payroll/sss"
            class="inline-flex items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition-all cursor-pointer"
          >
            <i class="mdi mdi-arrow-left"></i>
            Back to SSS Portal
          </router-link>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Statutory Schedule</p>
            <h3 class="mt-1 text-xl font-black text-slate-900 dark:text-white">RA 11199</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-gavel text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <i class="mdi mdi-clock-outline text-cyan-500"></i> Active {{ stats.effective_year }} Circular
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">MSC Ceiling Range</p>
            <h3 class="mt-1 text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono">
              ₱{{ stats.min_msc.toLocaleString() }} – ₱{{ stats.max_msc.toLocaleString() }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
            <i class="mdi mdi-chart-timeline-variant text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          {{ stats.active_brackets_count }} Active Salary Brackets
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Regular SSS Rate</p>
            <h3 class="mt-1 text-lg font-black text-blue-600 dark:text-blue-400">14.0% Total</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
            <i class="mdi mdi-percent-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          9.5% Employer / 4.5% Employee
        </p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">WISP Provident Cap</p>
            <h3 class="mt-1 text-lg font-black text-purple-600 dark:text-purple-400 font-mono">> ₱20,000 MSC</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
            <i class="mdi mdi-piggy-bank-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          Mandatory WISP Split Active
        </p>
      </div>
    </div>

    <!-- Filters & Toolbar Card (Transaction Types Standard Layout) -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search & Filter Controls Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 flex-1">
          <!-- Search Bar -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by code, MSC, or salary bracket..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all"
            />
            <button
              v-if="searchQuery"
              @click="searchQuery = ''"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
            >
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Year Filter (CSelect) -->
          <div>
            <CSelect
              v-model="effectiveYear"
              :options="yearOptions"
              placeholder="Select Year"
              :clearable="true"
            />
          </div>

          <!-- Effective Date Filter (VDatePicker Component) -->
          <div>
            <VDatePicker
              v-model:value="effectiveDateFilter"
              valueType="format"
              format="YYYY-MM-DD"
              placeholder="Effective Date"
              class="w-full"
              input-class="w-full h-10 px-3.5 text-xs font-semibold rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer"
            />
          </div>

          <!-- Status Filter (CSelect) -->
          <div>
            <CSelect
              v-model="statusFilter"
              :options="statusOptions"
              placeholder="All Statuses"
              :clearable="true"
            />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- Quick Lookup Calculator Button -->
          <button
            @click="openLookupModal"
            class="inline-flex items-center gap-1.5 rounded-xl border border-purple-200 dark:border-purple-800 bg-purple-50 dark:bg-purple-950/60 px-3.5 py-2 text-xs font-bold text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/80 transition-colors shadow-2xs cursor-pointer"
          >
            <i class="mdi mdi-calculator-variant text-sm"></i>
            <span>Quick Calculator</span>
          </button>

          <!-- Import CSV Schedule Button -->
          <button
            @click="isImportModalOpen = true"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/60 px-3.5 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-file-excel-outline text-sm text-emerald-600"></i>
            <span>Import Excel</span>
          </button>

          <!-- Export CSV Button -->
          <button
            @click="exportCsv"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700/60 px-3.5 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
          >
            <i class="mdi mdi-export text-sm text-cyan-600"></i>
            <span>Export CSV</span>
          </button>

          <!-- Add New Bracket Button -->
          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Bracket</span>
          </button>
        </div>
      </div>

      <!-- Entries per page & summary row -->
      <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
        <div class="flex items-center gap-2">
          <span>Show</span>
          <select
            v-model="itemsPerPage"
            class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span>entries per page</span>
        </div>

        <div>
          <span>Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} records</span>
        </div>
      </div>
    </div>

    <!-- Data Table Container -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <!-- Loading Skeleton -->
      <TableSkeleton v-if="isLoading" :rows="8" :cols="12" />

      <!-- Data Table Content -->
      <div v-else-if="bracketsList.length > 0" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
              <th class="py-3.5 px-4">Salary Range Bracket (₱)</th>
              <th class="py-3.5 px-4 text-center">Monthly Salary Credit (MSC)</th>
              <th class="py-3.5 px-4 text-right">Regular EE (4.5%)</th>
              <th class="py-3.5 px-4 text-right">Regular ER (9.5%)</th>
              <th class="py-3.5 px-4 text-right">EC Share</th>
              <th class="py-3.5 px-4 text-right">WISP EE</th>
              <th class="py-3.5 px-4 text-right">WISP ER</th>
              <th class="py-3.5 px-4 text-right">Total EE</th>
              <th class="py-3.5 px-4 text-right">Total ER (+EC)</th>
              <th class="py-3.5 px-4 text-right">Grand Total</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-center">Actions</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
            <tr
              v-for="bracket in bracketsList"
              :key="bracket.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
            >
              <!-- Salary Range Bracket -->
              <td class="py-3 px-4 text-slate-900 dark:text-white font-bold font-mono">
                <span class="text-cyan-700 dark:text-cyan-400">{{ formatCurrency(bracket.salary_min) }}</span>
                <span class="text-slate-400 mx-1">to</span>
                <span v-if="bracket.salary_max !== null">{{ formatCurrency(bracket.salary_max) }}</span>
                <span v-else class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-sans font-bold">
                  and above
                </span>
              </td>

              <!-- MSC -->
              <td class="py-3 px-4 text-center">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200/60 dark:border-cyan-800/40 text-cyan-800 dark:text-cyan-200 font-bold font-mono">
                  {{ formatCurrency(bracket.msc) }}
                </span>
              </td>

              <!-- Regular EE -->
              <td class="py-3 px-4 text-right text-slate-700 dark:text-slate-300 font-mono">
                {{ formatCurrency(bracket.ee_regular) }}
              </td>

              <!-- Regular ER -->
              <td class="py-3 px-4 text-right text-slate-700 dark:text-slate-300 font-mono">
                {{ formatCurrency(bracket.er_regular) }}
              </td>

              <!-- EC Share -->
              <td class="py-3 px-4 text-right font-mono text-emerald-700 dark:text-emerald-400 font-bold">
                {{ formatCurrency(bracket.ec_share) }}
              </td>

              <!-- WISP EE -->
              <td class="py-3 px-4 text-right font-mono">
                <span v-if="bracket.wisp_ee > 0" class="text-purple-600 dark:text-purple-400 font-bold">
                  {{ formatCurrency(bracket.wisp_ee) }}
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600">-</span>
              </td>

              <!-- WISP ER -->
              <td class="py-3 px-4 text-right font-mono">
                <span v-if="bracket.wisp_er > 0" class="text-purple-600 dark:text-purple-400 font-bold">
                  {{ formatCurrency(bracket.wisp_er) }}
                </span>
                <span v-else class="text-slate-300 dark:text-slate-600">-</span>
              </td>

              <!-- Total EE -->
              <td class="py-3 px-4 text-right font-bold font-mono text-cyan-600 dark:text-cyan-400">
                {{ formatCurrency(bracket.total_ee) }}
              </td>

              <!-- Total ER -->
              <td class="py-3 px-4 text-right font-bold font-mono text-teal-600 dark:text-teal-400">
                {{ formatCurrency(bracket.total_er) }}
              </td>

              <!-- Grand Total -->
              <td class="py-3 px-4 text-right font-black font-mono text-emerald-600 dark:text-emerald-400 text-sm">
                {{ formatCurrency(bracket.total_contribution) }}
              </td>

              <!-- Status -->
              <td class="py-3 px-4 text-center">
                <StatusBadge
                  :status="bracket.is_active ? 'active' : 'inactive'"
                />
              </td>

              <!-- Actions -->
              <td class="py-3 px-4 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button
                    @click="openEditModal(bracket)"
                    title="Edit Bracket"
                    class="rounded-lg p-1.5 text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-pencil-outline text-base"></i>
                  </button>

                  <button
                    @click="openDeleteConfirm(bracket.id)"
                    title="Delete Bracket"
                    class="rounded-lg p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Zero Data / Empty State -->
      <div v-else class="p-8">
        <EmptyState
          title="No Contribution Brackets Found"
          description="No SSS salary brackets match your current search query or active filter."
          icon="mdi-table-cancel"
        >
          <template #actions>
            <button
              @click="resetFilters"
              class="mt-3 inline-flex items-center gap-2 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors cursor-pointer"
            >
              <i class="mdi mdi-refresh"></i>
              Reset Filters
            </button>
          </template>
        </EmptyState>
      </div>

      <!-- Pagination Footer -->
      <div
        v-if="bracketsList.length > 0"
        class="border-t border-slate-200 dark:border-slate-700 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/40 flex justify-end"
      >
        <Pagination
          :data="paginationData"
          :currentPage="currentPage"
          :totalPages="totalPages"
          :isLoading="isLoading"
          @page-changed="fetchBrackets"
        />
      </div>
    </div>

    <!-- Add / Edit Bracket Modal -->
    <SssBracketFormModal
      :isOpen="isFormModalOpen"
      :bracketData="selectedBracket"
      @close="isFormModalOpen = false"
      @save="handleSaveBracket"
    />

    <!-- Import CSV Modal -->
    <SssImportModal
      :isOpen="isImportModalOpen"
      @close="isImportModalOpen = false"
      @importSuccess="fetchBrackets(1)"
    />

    <!-- Salary Calculator Lookup Modal -->
    <SssLookupCalculatorModal
      :isOpen="isLookupModalOpen"
      :initialSalary="25000"
      @close="isLookupModalOpen = false"
    />

    <!-- Confirm Delete Alert Modal -->
    <ConfirmAlert
      :show="isConfirmDeleteOpen"
      @update:show="isConfirmDeleteOpen = $event"
      title="Delete SSS Contribution Bracket"
      message="Are you sure you want to delete this SSS contribution bracket? This action cannot be undone."
      type="danger"
      confirmText="Yes, Delete Bracket"
      @confirm="confirmDelete"
    />
  </div>
</template>

<script setup>
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';

import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';

import SssBracketFormModal from './components/SssBracketFormModal.vue';
import SssImportModal from './components/SssImportModal.vue';
import SssLookupCalculatorModal from './components/SssLookupCalculatorModal.vue';

import { useSssContributionTable } from './composables/useSssContributionTable';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '#' },
  { label: 'SSS', link: '/payroll/sss' },
  { label: 'Contribution Table', active: true }
];

const yearOptions = [
  { value: '2026', label: 'Year 2026 Schedule' },
  { value: '2025', label: 'Year 2025 Schedule' },
  { value: 'all', label: 'All Schedule Years' },
];

const statusOptions = [
  { value: 'all', label: 'All Statuses' },
  { value: 'active', label: 'Active Only' },
  { value: 'inactive', label: 'Disabled Only' },
];

const {
  isLoading,
  bracketsList,
  totalItems,
  currentPage,
  itemsPerPage,
  stats,
  searchQuery,
  effectiveYear,
  effectiveDateFilter,
  statusFilter,
  isFormModalOpen,
  isImportModalOpen,
  isLookupModalOpen,
  isConfirmDeleteOpen,
  selectedBracket,
  toastMessage,
  fetchBrackets,
  openCreateModal,
  openEditModal,
  openDeleteConfirm,
  confirmDelete,
  handleSaveBracket,
  openLookupModal,
  exportCsv,
  resetFilters,
  formatCurrency,
} = useSssContributionTable();

const totalPages = computed(() => Math.ceil(totalItems.value / itemsPerPage.value) || 1);

const paginationData = computed(() => {
  const from = totalItems.value === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
  const to = Math.min(currentPage.value * itemsPerPage.value, totalItems.value);
  return {
    from,
    to,
    total: totalItems.value
  };
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

:deep(.mx-datepicker) {
  width: 100%;
}
:deep(.mx-input) {
  box-shadow: none;
}
:deep(.mx-icon-calendar),
:deep(.mx-icon-clear) {
  color: #64748b;
  fill: #64748b;
}
.dark :deep(.mx-icon-calendar),
.dark :deep(.mx-icon-clear) {
  color: #94a3b8 !important;
  fill: #94a3b8 !important;
}
.dark :deep(.mx-icon-calendar path),
.dark :deep(.mx-icon-clear path) {
  fill: #94a3b8 !important;
  stroke: #94a3b8 !important;
}
</style>