<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Processing PhilHealth Statutory Schedules..." />
    </Teleport>

    <!-- Floating Feedback Toast -->
    <Transition name="fade">
      <div v-if="toastMessage" :class="[
        'fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-4 py-3 text-xs font-bold shadow-xl border backdrop-blur-md transition-all',
        toastMessage.type === 'success'
          ? 'bg-emerald-900/90 text-emerald-100 border-emerald-500/40'
          : toastMessage.type === 'error'
            ? 'bg-rose-900/90 text-rose-100 border-rose-500/40'
            : 'bg-cyan-900/90 text-cyan-100 border-cyan-500/40'
      ]">
        <i :class="[
          'mdi text-lg',
          toastMessage.type === 'success'
            ? 'mdi-check-circle-outline text-emerald-400'
            : toastMessage.type === 'error'
              ? 'mdi-alert-circle-outline text-rose-400'
              : 'mdi-information-outline text-cyan-400'
        ]"></i>
        <span>{{ toastMessage.text }}</span>
      </div>
    </Transition>

    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="PhilHealth Contribution Table & Schedule Reference"
      description="Official Philippine Health Insurance Corporation (PhilHealth) statutory contribution rate parameters, monthly salary floor/ceiling thresholds, and EE/ER share split ratios under Republic Act No. 11223 (Universal Health Care Act)."
      icon-class="mdi-table-account"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              RA 11223 UHC Compliant
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Active Schedule {{ stats.effective_year }}
            </span>
          </div>

          <router-link
            to="/payroll/government-routines?agency=philhealth"
            class="inline-flex items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition-all cursor-pointer"
          >
            <i class="mdi mdi-arrow-left"></i>
            Back to PhilHealth Hub
          </router-link>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Statutory Schedule -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Statutory Framework</p>
            <h3 class="mt-1 text-lg font-black text-slate-900 dark:text-white">RA 11223 UHC</h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-gavel text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <i class="mdi mdi-clock-outline text-cyan-500"></i> Active {{ stats.effective_year }} Circular
        </p>
      </div>

      <!-- Salary Basis Range (Floor & Ceiling) -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Salary Basis Bounds</p>
            <h3 class="mt-1 text-base font-black text-emerald-600 dark:text-emerald-400 font-mono">
              ₱{{ stats.salary_floor.toLocaleString() }} – ₱{{ stats.salary_ceiling.toLocaleString() }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
            <i class="mdi mdi-chart-timeline-variant text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          Floor & Ceiling Basis Thresholds
        </p>
      </div>

      <!-- Premium Contribution Rate -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Premium Rate</p>
            <h3 class="mt-1 text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono">
              {{ stats.contribution_rate.toFixed(2) }}% Total
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
            <i class="mdi mdi-percent-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          50% EE Share / 50% ER Share Split
        </p>
      </div>

      <!-- Max Monthly Premium Cap -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Max Monthly Premium</p>
            <h3 class="mt-1 text-lg font-black text-teal-600 dark:text-teal-400 font-mono">
              {{ formatCurrency(stats.max_total_contribution) }}
            </h3>
          </div>
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40">
            <i class="mdi mdi-shield-account-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          EE Share Cap: {{ formatCurrency(stats.max_ee_share) }}
        </p>
      </div>
    </div>

    <!-- Filters & Toolbar Card -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search & Filter Controls Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 flex-1">
          <!-- Search Bar -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by description, year, or notes..."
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

          <!-- Year Filter -->
          <div>
            <CSelect v-model="effectiveYear" :options="yearOptions" placeholder="Select Year" :clearable="true" />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect v-model="statusFilter" :options="statusOptions" placeholder="All Statuses" :clearable="true" />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- Interactive Calculator Button -->
          <button
            @click="openCalculatorModal"
            class="inline-flex items-center gap-1.5 rounded-xl border border-purple-200 dark:border-purple-800 bg-purple-50 dark:bg-purple-950/60 px-4 py-2 text-xs font-bold text-purple-700 dark:text-purple-300 hover:bg-purple-100 dark:hover:bg-purple-900/80 transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-calculator-variant text-base"></i>
            <span>Test Calculator</span>
          </button>

          <!-- Add Schedule Button -->
          <button
            @click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer"
          >
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Schedule</span>
          </button>
        </div>
      </div>

      <!-- Summary Row -->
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
      <TableSkeleton v-if="isLoading" :rows="5" :cols="10" />

      <!-- Data Table Content with Mouse Drag-to-Scroll -->
      <div
        v-else-if="schedulesList.length > 0"
        ref="tableContainer"
        class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
        @mousedown="startDrag"
      >
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
              <th class="py-3.5 px-4 min-w-60">Schedule Description</th>
              <th class="py-3.5 px-4 text-center">Effective Year</th>
              <th class="py-3.5 px-4 text-center">Effective Date</th>
              <th class="py-3.5 px-4 text-right">Salary Floor</th>
              <th class="py-3.5 px-4 text-right">Salary Ceiling</th>
              <th class="py-3.5 px-4 text-center">Rate (%)</th>
              <th class="py-3.5 px-4 text-center">EE / ER Split</th>
              <th class="py-3.5 px-4 text-right">Min Premium</th>
              <th class="py-3.5 px-4 text-right">Max Premium</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-center">Actions</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
            <tr
              v-for="schedule in schedulesList"
              :key="schedule.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
            >
              <!-- Description -->
              <td class="py-3.5 px-4">
                <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                  <i class="mdi mdi-file-document-outline text-cyan-600 dark:text-cyan-400 shrink-0 text-base"></i>
                  <span>{{ schedule.description }}</span>
                </div>
                <p v-if="schedule.notes" class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5">
                  {{ schedule.notes }}
                </p>
              </td>

              <!-- Effective Year -->
              <td class="py-3.5 px-4 text-center">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white font-bold font-mono text-xs">
                  {{ schedule.effective_year }}
                </span>
              </td>

              <!-- Effective Date -->
              <td class="py-3.5 px-4 text-center font-mono text-slate-700 dark:text-slate-300">
                {{ schedule.effective_date }}
              </td>

              <!-- Salary Floor -->
              <td class="py-3.5 px-4 text-right font-mono text-slate-900 dark:text-white font-bold">
                {{ formatCurrency(schedule.salary_floor) }}
              </td>

              <!-- Salary Ceiling -->
              <td class="py-3.5 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 font-bold">
                {{ formatCurrency(schedule.salary_ceiling) }}
              </td>

              <!-- Contribution Rate -->
              <td class="py-3.5 px-4 text-center">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 border border-cyan-200/60 dark:border-cyan-800/40 text-cyan-800 dark:text-cyan-200 font-bold font-mono">
                  {{ Number(schedule.contribution_rate).toFixed(2) }}%
                </span>
              </td>

              <!-- EE / ER Split -->
              <td class="py-3.5 px-4 text-center font-mono text-slate-700 dark:text-slate-300">
                <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ schedule.ee_share_ratio }}%</span> /
                <span class="text-teal-600 dark:text-teal-400 font-bold">{{ schedule.er_share_ratio }}%</span>
              </td>

              <!-- Min Premium (Floor) -->
              <td class="py-3.5 px-4 text-right font-mono text-slate-700 dark:text-slate-300">
                {{ formatCurrency((schedule.salary_floor * schedule.contribution_rate) / 100) }}
              </td>

              <!-- Max Premium (Ceiling) -->
              <td class="py-3.5 px-4 text-right font-mono font-black text-cyan-600 dark:text-cyan-400 text-sm">
                {{ formatCurrency((schedule.salary_ceiling * schedule.contribution_rate) / 100) }}
              </td>

              <!-- Status Badge -->
              <td class="py-3.5 px-4 text-center">
                <StatusBadge :status="Number(schedule.is_active) === 1 ? 'active' : 'inactive'" />
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-center">
                <div class="flex items-center justify-center gap-1">
                  <button
                    @click="openEditModal(schedule)"
                    title="Edit Schedule"
                    class="rounded-lg p-1.5 text-slate-500 hover:text-cyan-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                  >
                    <i class="mdi mdi-pencil-outline text-base"></i>
                  </button>

                  <button
                    @click="openDeleteConfirm(schedule.id)"
                    title="Delete Schedule"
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
          title="No PhilHealth Schedules Found"
          description="No PhilHealth statutory parameters match your search query or active filters."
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
        v-if="schedulesList.length > 0"
        class="border-t border-slate-200 dark:border-slate-700 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/40 flex justify-end"
      >
        <Pagination
          :data="paginationData"
          :currentPage="currentPage"
          :totalPages="totalPages"
          :isLoading="isLoading"
          @page-changed="fetchSchedules"
        />
      </div>
    </div>

    <!-- Add / Edit Schedule Form Modal -->
    <PhilhealthFormModal
      :isOpen="isFormModalOpen"
      :scheduleData="selectedSchedule"
      @close="isFormModalOpen = false"
      @save="handleSaveSchedule"
    />

    <!-- Interactive Calculator Lookup Modal -->
    <PhilhealthCalculatorModal
      :isOpen="isCalculatorModalOpen"
      :initialSalary="45000"
      @close="isCalculatorModalOpen = false"
    />

    <!-- Delete Confirmation Modal -->
    <ConfirmAlert
      :show="isConfirmDeleteOpen"
      @update:show="isConfirmDeleteOpen = $event"
      title="Delete PhilHealth Contribution Schedule"
      message="Are you sure you want to delete this PhilHealth contribution schedule? This action cannot be undone."
      type="danger"
      confirmText="Yes, Delete Schedule"
      @confirm="confirmDelete"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';

import PhilhealthFormModal from './components/PhilhealthFormModal.vue';
import PhilhealthCalculatorModal from './components/PhilhealthCalculatorModal.vue';

import { usePhilhealthContributionTable } from './composables/usePhilhealthContributionTable';

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '/payroll/government-routines' },
  { label: 'PhilHealth Contribution Table', active: true },
];

const yearOptions = [
  { value: '2026', label: 'Year 2026 Schedule' },
  { value: '2025', label: 'Year 2025 Schedule' },
  { value: '2024', label: 'Year 2024 Schedule' },
  { value: 'all', label: 'All Schedule Years' },
];

const statusOptions = [
  { value: 'all', label: 'All Statuses' },
  { value: 'active', label: 'Active Only' },
  { value: 'inactive', label: 'Disabled Only' },
];

const {
  isLoading,
  schedulesList,
  totalItems,
  currentPage,
  itemsPerPage,
  stats,
  searchQuery,
  effectiveYear,
  statusFilter,
  isFormModalOpen,
  isCalculatorModalOpen,
  isConfirmDeleteOpen,
  selectedSchedule,
  toastMessage,
  fetchSchedules,
  openCreateModal,
  openEditModal,
  openDeleteConfirm,
  confirmDelete,
  handleSaveSchedule,
  openCalculatorModal,
  resetFilters,
  formatCurrency,
} = usePhilhealthContributionTable();

const totalPages = computed(() => Math.ceil(totalItems.value / itemsPerPage.value) || 1);

const paginationData = computed(() => {
  const from = totalItems.value === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1;
  const to = Math.min(currentPage.value * itemsPerPage.value, totalItems.value);
  return {
    from,
    to,
    total: totalItems.value,
  };
});

// Drag to Scroll Table
const tableContainer = ref(null);
let isMouseDown = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e) {
  if (!tableContainer.value) return;
  isMouseDown = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  const onMouseMove = (ev) => {
    if (!isMouseDown || !tableContainer.value) return;
    ev.preventDefault();
    const x = ev.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    isMouseDown = false;
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}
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
</style>