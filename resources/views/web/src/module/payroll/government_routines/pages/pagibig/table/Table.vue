<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState Overlay -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Processing Pag-IBIG Statutory Schedules..." />
    </Teleport>



    <!-- Header Banner -->
    <HeaderBanner portal="payroll" :breadcrumbs="breadcrumbs" title="Pag-IBIG Contribution Table & Parameter Reference"
      description="Official Home Development Mutual Fund (HDMF / Pag-IBIG Fund) statutory contribution rates, monthly compensation limits, and EE/ER share split schedules under HDMF Circular No. 460."
      icon-class="mdi-home-city">
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30">
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              HDMF Circular 460 Compliant
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30">
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Active Schedule {{ stats.effective_year }}
            </span>
          </div>

          <router-link to="/payroll/government-routines?agency=pagibig"
            class="inline-flex items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition-all cursor-pointer">
            <i class="mdi mdi-arrow-left"></i>
            Back to Pag-IBIG Hub
          </router-link>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview Cards -->
    <PagibigTableSummaryCards :stats="stats" />

    <!-- Filters & Toolbar Card (Matched to PhilHealth layout) -->
    <div
      class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-4 shadow-sm space-y-3">
      <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Search & Filter Controls Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 flex-1">
          <!-- Search Bar -->
          <div class="relative lg:col-span-2">
            <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
            <input v-model="searchQuery" type="text" placeholder="Search by description, year, or notes..."
              class="w-full h-10 pl-10 pr-9 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all" />
            <button v-if="searchQuery" @click="searchQuery = ''" type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
              <i class="mdi mdi-close-circle text-sm"></i>
            </button>
          </div>

          <!-- Year Filter -->
          <div>
            <VDatePicker v-model:value="yearFilterValue" type="year" valueType="format" format="YYYY"
              placeholder="Filter by Year (All)" class="w-full"
              input-class="w-full h-10 px-3.5 text-xs font-bold font-mono rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 focus:border-cyan-500 transition-all cursor-pointer" />
          </div>

          <!-- Status Filter -->
          <div>
            <CSelect v-model="statusFilter" :options="statusOptions" placeholder="All Statuses" :clearable="true" />
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2">
          <!-- Interactive Calculator Modal Trigger -->
          <button type="button" @click="openCalculatorModal"
            class="inline-flex items-center gap-1.5 rounded-xl border border-cyan-200 dark:border-cyan-800 bg-cyan-50 dark:bg-cyan-950/60 px-4 py-2 text-xs font-bold text-cyan-700 dark:text-cyan-300 hover:bg-cyan-100 dark:hover:bg-cyan-900/80 transition-colors shadow-sm cursor-pointer">
            <i class="mdi mdi-calculator-variant text-base"></i>
            <span>Test Calculator</span>
          </button>

          <!-- Add Schedule Button -->
          <button type="button" @click="openCreateModal"
            class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-500 transition-colors shadow-sm cursor-pointer">
            <i class="mdi mdi-plus text-base"></i>
            <span>Add Schedule</span>
          </button>
        </div>
      </div>

      <!-- Summary & Pagination Control Bar -->
      <div
        class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/40 text-xs text-slate-500 dark:text-slate-400">
        <div class="flex items-center gap-2">
          <span>Show</span>
          <select v-model="itemsPerPage"
            class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:outline-none focus:ring-1 focus:ring-cyan-500">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
          <span>entries per page</span>
        </div>

        <div>
          <span>Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }}
            records</span>
        </div>
      </div>
    </div>

    <!-- Data Table Container with Drag-to-Scroll Support -->
    <div
      class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
      <div ref="tableContainer" @mousedown="startDrag" @mouseleave="stopDrag" @mouseup="stopDrag" @mousemove="doDrag"
        class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse min-w-[900px]">
          <thead>
            <tr
              class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
              <th class="py-3.5 px-4 min-w-64">Schedule Description</th>
              <th class="py-3.5 px-4 text-center">Effective Year</th>
              <th class="py-3.5 px-4 text-center">Effective Date</th>
              <th class="py-3.5 px-4">Monthly Compensation Range</th>
              <th class="py-3.5 px-4 text-center">EE Rate</th>
              <th class="py-3.5 px-4 text-center">ER Rate</th>
              <th class="py-3.5 px-4 text-right">Max Basis Cap</th>
              <th class="py-3.5 px-4 text-right">Max EE / ER Share</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-center">Actions</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
            <tr v-for="rule in paginatedRules" :key="rule.id"
              class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors">
              <!-- Description -->
              <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white">
                <div class="flex flex-col">
                  <span>{{ rule.description }}</span>
                  <span v-if="rule.notes" class="text-[10px] text-slate-400 font-normal line-clamp-1">{{ rule.notes
                  }}</span>
                </div>
              </td>

              <!-- Effective Year -->
              <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-700 dark:text-slate-300">
                {{ rule.effective_year }}
              </td>

              <!-- Effective Date -->
              <td class="py-3.5 px-4 text-center font-mono text-slate-600 dark:text-slate-400 whitespace-nowrap">
                {{ rule.effective_date }}
              </td>

              <!-- Monthly Compensation Range -->
              <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
                <span>₱{{ rule.monthly_compensation_from.toLocaleString(undefined, { minimumFractionDigits: 2 })
                }}</span>
                <span class="text-slate-400 font-normal mx-1">to</span>
                <span v-if="rule.monthly_compensation_to !== null">
                  ₱{{ rule.monthly_compensation_to.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
                </span>
                <span v-else
                  class="inline-flex items-center text-cyan-600 dark:text-cyan-400 font-sans text-[11px] font-semibold">
                  No Upper Bound (Max Cap)
                </span>
              </td>

              <!-- EE Rate -->
              <td class="py-3.5 px-4 text-center font-mono font-bold text-cyan-600 dark:text-cyan-400">
                {{ (rule.ee_rate * 100).toFixed(1) }}%
              </td>

              <!-- ER Rate -->
              <td class="py-3.5 px-4 text-center font-mono font-bold text-indigo-600 dark:text-indigo-400">
                {{ (rule.er_rate * 100).toFixed(1) }}%
              </td>

              <!-- Max Basis Cap -->
              <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900 dark:text-white">
                ₱{{ rule.max_monthly_compensation.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </td>

              <!-- Max EE / ER Share -->
              <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">
                ₱{{ rule.max_ee_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }} / ₱{{
                  rule.max_er_contribution.toLocaleString(undefined, { minimumFractionDigits: 2 }) }}
              </td>

              <!-- Status Badge -->
              <td class="py-3.5 px-4 text-center">
                <span :class="[
                  'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider',
                  rule.is_active
                    ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40'
                    : 'bg-slate-100 dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-700'
                ]">
                  <i
                    :class="['mdi text-xs', rule.is_active ? 'mdi-check-circle-outline' : 'mdi-minus-circle-outline']"></i>
                  {{ rule.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>

              <!-- Actions -->
              <td class="py-3.5 px-4 text-center">
                <div class="flex items-center justify-center gap-1.5">
                  <button type="button" @click="openEditModal(rule)"
                    class="p-1.5 rounded-lg text-slate-500 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-950/50 transition-colors cursor-pointer"
                    title="Edit Rule Schedule">
                    <i class="mdi mdi-pencil text-base"></i>
                  </button>
                  <button type="button" @click="openDeleteConfirm(rule.id!)"
                    class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50 transition-colors cursor-pointer"
                    title="Delete Rule Schedule">
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </td>
            </tr>

            <!-- Zero State -->
            <tr v-if="paginatedRules.length === 0">
              <td colspan="10" class="py-12 text-center text-slate-400 dark:text-slate-500 text-xs">
                <i class="mdi mdi-table-off text-3xl block mb-2 opacity-60"></i>
                No Pag-IBIG contribution rules matched your active search or filter criteria.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Component -->
      <div v-if="paginationData.total > itemsPerPage"
        class="p-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
        <Pagination :currentPage="currentPage" :lastPage="paginationData.lastPage"
          @page-change="currentPage = $event" />
      </div>
    </div>

    <!-- Calculator Modal Overlay -->
    <PagibigCalculatorModal :isOpen="isCalculatorModalOpen" @close="closeCalculatorModal" />

    <!-- Rule Edit / Create Modal Overlay -->
    <PagibigRuleModal :isOpen="isFormModalOpen" :rule="selectedRule" @close="closeFormModal" @save="handleSaveRule" />

    <!-- Delete Confirmation Modal -->
    <ConfirmAlert :show="isConfirmDeleteOpen" @update:show="isConfirmDeleteOpen = $event"
      title="Delete Pag-IBIG Contribution Schedule"
      message="Are you sure you want to delete this Pag-IBIG contribution schedule rule? This action cannot be undone."
      type="danger" confirmText="Yes, Delete Schedule" @confirm="confirmDelete" />
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import VDatePicker from 'vue-datepicker-next';
import 'vue-datepicker-next/index.css';
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import Pagination from '@/src/components/Pagination.vue';
import ConfirmAlert from '@/src/components/ConfirmAlert.vue';
import { usePagibigContributionTable } from './composables/usePagibigContributionTable';
import PagibigTableSummaryCards from './components/PagibigTableSummaryCards.vue';
import PagibigCalculatorModal from './components/PagibigCalculatorModal.vue';
import PagibigRuleModal from './components/PagibigRuleModal.vue';

const breadcrumbs = [
  { label: 'Payroll', to: '/payroll' },
  { label: 'Government Compliance', to: '/payroll/government-routines' },
  { label: 'Pag-IBIG Contribution Table' },
];

const yearOptions = [
  { value: 'all', label: 'All Schedule Years' },
  { value: '2026', label: 'Year 2026 Schedule' },
  { value: '2025', label: 'Year 2025 Schedule' },
  { value: '2024', label: 'Year 2024 Schedule' },
];

const statusOptions = [
  { value: 'all', label: 'All Statuses' },
  { value: 'active', label: 'Active Only' },
  { value: 'inactive', label: 'Disabled Only' },
];

const {
  isLoading,
  paginatedRules,
  paginationData,
  searchQuery,
  yearFilter,
  statusFilter,
  itemsPerPage,
  currentPage,
  stats,
  isFormModalOpen,
  isCalculatorModalOpen,
  isConfirmDeleteOpen,
  selectedRule,
  openCreateModal,
  openEditModal,
  closeFormModal,
  openCalculatorModal,
  closeCalculatorModal,
  handleSaveRule,
  openDeleteConfirm,
  confirmDelete,
} = usePagibigContributionTable();

// Year Filter DatePicker computed binding
const yearFilterValue = computed({
  get: () => (yearFilter.value && yearFilter.value !== 'all' ? String(yearFilter.value) : ''),
  set: (val: string | null) => {
    yearFilter.value = val ? val : 'all';
  },
});

// Table mouse drag-to-scroll support
const tableContainer = ref<HTMLElement | null>(null);
const isDragging = ref(false);
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging.value = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
}

function stopDrag() {
  isDragging.value = false;
}

function doDrag(e: MouseEvent) {
  if (!isDragging.value || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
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