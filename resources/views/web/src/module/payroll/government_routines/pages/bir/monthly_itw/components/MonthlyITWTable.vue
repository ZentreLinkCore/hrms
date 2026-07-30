<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Draft Warning Banner if enabled -->
    <div
      v-if="includeDraft"
      class="bg-amber-500/10 dark:bg-amber-500/20 border-b border-amber-500/30 px-4 py-2.5 flex items-center gap-2 text-xs font-bold text-amber-700 dark:text-amber-300"
    >
      <i class="mdi mdi-alert-outline text-base shrink-0"></i>
      <span>Draft Warning: Unfinalized draft payroll runs are currently included in this report preview. Final tax remittance figures must be generated from locked/finalized payroll runs.</span>
    </div>

    <!-- Table Container with Drag-to-Scroll & Responsive Wrapper -->
    <div
      ref="tableContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none flex-1 min-h-[360px]"
      @mousedown="startDrag"
      @mousemove="onDrag"
      @mouseup="stopDrag"
      @mouseleave="stopDrag"
    >
      <table class="w-full text-left border-collapse min-w-[1150px]">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-900/80 border-b border-slate-200 dark:border-slate-700 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
            <th class="py-3.5 px-4 min-w-[220px] whitespace-nowrap">Employee</th>
            <th class="py-3.5 px-4 min-w-[140px] whitespace-nowrap">TIN Number</th>
            <th class="py-3.5 px-4 min-w-[160px] whitespace-nowrap">Department / Unit</th>
            <th class="py-3.5 px-4 min-w-[130px] text-right whitespace-nowrap">Taxable Comp</th>

            <!-- Dynamic Cutoff Headers -->
            <th
              v-for="hdr in activeCutoffHeaders"
              :key="hdr.key"
              class="py-3.5 px-4 min-w-[170px] text-right whitespace-nowrap"
            >
              {{ hdr.label }}
            </th>

            <th class="py-3.5 px-4 min-w-[130px] text-right whitespace-nowrap">Adj / Refunds</th>
            <th class="py-3.5 px-4 min-w-[140px] text-right text-emerald-600 dark:text-emerald-400 font-black whitespace-nowrap">
              Net ITW Tax
            </th>
            <th class="py-3.5 px-4 w-20 text-center whitespace-nowrap">Actions</th>
          </tr>
        </thead>

        <!-- Table Loading Skeleton -->
        <tbody v-if="isLoading">
          <tr v-for="n in 6" :key="n" class="border-b border-slate-100 dark:border-slate-700/50 animate-pulse">
            <td class="py-3.5 px-4">
              <div class="h-4 w-36 bg-slate-200 dark:bg-slate-700 rounded mb-1"></div>
              <div class="h-3 w-24 bg-slate-100 dark:bg-slate-800 rounded"></div>
            </td>
            <td class="py-3.5 px-4"><div class="h-4 w-28 bg-slate-200 dark:bg-slate-700 rounded"></div></td>
            <td class="py-3.5 px-4"><div class="h-4 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div></td>
            <td class="py-3.5 px-4 text-right"><div class="h-4 w-20 ml-auto bg-slate-200 dark:bg-slate-700 rounded"></div></td>
            <td v-for="hdr in activeCutoffHeaders" :key="hdr.key" class="py-3.5 px-4 text-right">
              <div class="h-4 w-16 ml-auto bg-slate-200 dark:bg-slate-700 rounded"></div>
            </td>
            <td class="py-3.5 px-4 text-right"><div class="h-4 w-16 ml-auto bg-slate-200 dark:bg-slate-700 rounded"></div></td>
            <td class="py-3.5 px-4 text-right"><div class="h-4 w-20 ml-auto bg-emerald-200 dark:bg-emerald-950/60 rounded"></div></td>
            <td class="py-3.5 px-4 text-center"><div class="h-7 w-7 mx-auto bg-slate-200 dark:bg-slate-700 rounded-lg"></div></td>
          </tr>
        </tbody>

        <!-- Empty State -->
        <tbody v-else-if="!employees || employees.length === 0">
          <tr>
            <td :colspan="7 + activeCutoffHeaders.length" class="py-12 px-4 text-center">
              <EmptyState
                title="No BIR Withholding Tax Entries Found"
                description="No posted or finalized payroll withholding tax records match the selected month, year, or filter criteria."
                icon="mdi mdi-file-search-outline"
                showAction
                actionText="Reset Report Filters"
                actionIcon="mdi mdi-refresh"
                @action="$emit('resetFilters')"
              />
            </td>
          </tr>
        </tbody>

        <!-- Data Rows -->
        <tbody v-else class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="emp in employees"
            :key="emp.idacct"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors group"
          >
            <!-- Employee Info -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <!-- Profile Avatar -->
                <div class="w-9 h-9 rounded-full overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700 bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 font-bold text-xs flex items-center justify-center shadow-xs">
                  <img
                    v-if="hasCustomProfile(emp.profile || null)"
                    :src="getProfileImage(emp.profile || null)"
                    :alt="emp.fullname"
                    class="w-full h-full object-cover"
                  />
                  <span v-else class="font-black text-xs">
                    {{ getInitials(emp.fullname) }}
                  </span>
                </div>

                <div>
                  <div class="font-bold text-slate-800 dark:text-slate-100 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors">
                    {{ emp.fullname }}
                  </div>
                  <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400 flex items-center gap-1">
                    <span>{{ emp.empid }}</span>
                    <span class="text-slate-300 dark:text-slate-600">•</span>
                    <span>{{ emp.position }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- TIN Number -->
            <td class="py-3.5 px-4">
              <div class="font-mono text-xs font-bold text-slate-700 dark:text-slate-200 whitespace-nowrap flex items-center gap-1.5">
                <i class="mdi mdi-card-account-details-outline text-slate-400 shrink-0 text-sm"></i>
                <span>{{ emp.tin || 'N/A' }}</span>
              </div>
            </td>

            <!-- Unit / Department & Paygroup -->
            <td class="py-3.5 px-4 font-medium text-slate-600 dark:text-slate-300">
              <div class="font-semibold text-slate-800 dark:text-slate-200">{{ emp.unit }}</div>
              <div class="text-[10px] text-slate-400">{{ emp.paygroup_name }}</div>
            </td>

            <!-- Taxable Compensation -->
            <td class="py-3.5 px-4 text-right font-bold text-slate-800 dark:text-slate-200">
              {{ formatCurrency(emp.taxable_compensation) }}
            </td>

            <!-- 1st Cutoff Tax -->
            <td class="py-3.5 px-4 text-right font-medium text-slate-700 dark:text-slate-300">
              {{ formatCurrency(emp.tax_cutoff_1) }}
            </td>

            <!-- 2nd Cutoff Tax -->
            <td class="py-3.5 px-4 text-right font-medium text-slate-700 dark:text-slate-300">
              {{ formatCurrency(emp.tax_cutoff_2) }}
            </td>

            <!-- Special / Retro Tax -->
            <td class="py-3.5 px-4 text-right font-medium text-slate-700 dark:text-slate-300">
              <span v-if="emp.tax_special_retro > 0" class="text-indigo-600 dark:text-indigo-400 font-bold">
                {{ formatCurrency(emp.tax_special_retro) }}
              </span>
              <span v-else class="text-slate-400">₱0.00</span>
            </td>

            <!-- Adjustments / Refunds -->
            <td class="py-3.5 px-4 text-right font-medium">
              <div v-if="emp.tax_adjustments !== 0 || emp.tax_refunds !== 0">
                <span v-if="emp.tax_adjustments > 0" class="text-emerald-600 dark:text-emerald-400 font-bold">
                  +{{ formatCurrency(emp.tax_adjustments) }}
                </span>
                <span v-if="emp.tax_refunds < 0" class="text-rose-500 font-bold ml-1">
                  {{ formatCurrency(emp.tax_refunds) }}
                </span>
              </div>
              <span v-else class="text-slate-400">₱0.00</span>
            </td>

            <!-- Net Tax Withheld -->
            <td class="py-3.5 px-4 text-right font-black text-emerald-600 dark:text-emerald-400 text-sm bg-emerald-500/5 dark:bg-emerald-500/10">
              {{ formatCurrency(emp.net_tax_withheld) }}
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center">
              <button
                type="button"
                @click="$emit('openDetail', emp)"
                class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-700/60 hover:bg-cyan-500/20 hover:text-cyan-600 text-slate-500 dark:text-slate-300 inline-flex items-center justify-center transition-all cursor-pointer"
                title="View Payroll Cutoff Breakdown"
              >
                <i class="mdi mdi-eye-outline text-base"></i>
              </button>
            </td>
          </tr>
        </tbody>

        <!-- Grand Summary Totals Footer (100% Column Aligned) -->
        <tfoot v-if="employees && employees.length > 0" class="bg-slate-100/90 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-700 font-extrabold text-slate-800 dark:text-slate-100 text-xs">
          <tr>
            <td class="py-3.5 px-4 uppercase tracking-wider text-slate-500 dark:text-slate-400" colspan="3">
              Grand Totals ({{ summaryTotals?.total_employees_withheld || employees.length }} Employees)
            </td>
            <!-- Taxable Comp Total -->
            <td class="py-3.5 px-4 text-right">
              {{ formatCurrency(summaryTotals?.total_taxable_compensation || totalTaxableComp) }}
            </td>
            <!-- Cutoff 1 Total -->
            <td class="py-3.5 px-4 text-right">
              {{ formatCurrency(totalCutoff1) }}
            </td>
            <!-- Cutoff 2 Total -->
            <td class="py-3.5 px-4 text-right">
              {{ formatCurrency(totalCutoff2) }}
            </td>
            <!-- Special/Retro Total -->
            <td class="py-3.5 px-4 text-right">
              {{ formatCurrency(totalSpecialRetro) }}
            </td>
            <!-- Net Adjustments Total -->
            <td class="py-3.5 px-4 text-right">
              {{ formatCurrency(totalAdjustmentsNet) }}
            </td>
            <!-- Net ITW Tax Grand Total -->
            <td class="py-3.5 px-4 text-right text-sm text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 dark:bg-emerald-500/20 font-black">
              {{ formatCurrency(summaryTotals?.total_net_tax_withheld || totalNetTaxWithheld) }}
            </td>
            <td class="py-3.5 px-4"></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Pagination Footer -->
    <div v-if="totalItems > 0" class="px-4 py-2.5 border-t border-slate-200/60 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/40">
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        @page-changed="(p: number) => $emit('page-changed', p)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type {
  BirMonthlyItwEmployeeRow,
  BirMonthlyItwSummaryStats,
  BirMonthlyItwCutoffHeader,
} from '../../../../types/bir_monthly_itw.types';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  isLoading?: boolean;
  employees: BirMonthlyItwEmployeeRow[];
  cutoffHeaders?: BirMonthlyItwCutoffHeader[];
  summaryTotals?: BirMonthlyItwSummaryStats;
  totalItems: number;
  currentPage: number;
  itemsPerPage: number;
  includeDraft?: boolean;
}>();

defineEmits<{
  (e: 'page-changed', page: number): void;
  (e: 'openDetail', employee: BirMonthlyItwEmployeeRow): void;
  (e: 'resetFilters'): void;
}>();

const defaultCutoffHeaders: BirMonthlyItwCutoffHeader[] = [
  { key: 'tax_cutoff_1', label: '1st Cutoff Tax' },
  { key: 'tax_cutoff_2', label: '2nd Cutoff Tax' },
  { key: 'tax_special_retro', label: 'Special / Retro Tax' },
];

const activeCutoffHeaders = computed(() => {
  return props.cutoffHeaders && props.cutoffHeaders.length > 0
    ? props.cutoffHeaders
    : defaultCutoffHeaders;
});

// Column Total Computations for tfoot
const totalTaxableComp = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.taxable_compensation || 0), 0);
});

const totalCutoff1 = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.tax_cutoff_1 || 0), 0);
});

const totalCutoff2 = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.tax_cutoff_2 || 0), 0);
});

const totalSpecialRetro = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.tax_special_retro || 0), 0);
});

const totalAdjustmentsNet = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.tax_adjustments || 0) + (emp.tax_refunds || 0), 0);
});

const totalNetTaxWithheld = computed(() => {
  return props.employees.reduce((acc, emp) => acc + (emp.net_tax_withheld || 0), 0);
});

const paginationData = computed(() => {
  const from = props.totalItems > 0 ? ((props.currentPage - 1) * props.itemsPerPage) + 1 : 0;
  const to = Math.min(props.currentPage * props.itemsPerPage, props.totalItems);
  return {
    from,
    to,
    total: props.totalItems,
  };
});

const totalPages = computed(() => {
  return Math.ceil(props.totalItems / props.itemsPerPage) || 1;
});

// Mouse Drag-to-Scroll Table Logic
const tableContainer = ref<HTMLDivElement | null>(null);
const isDragging = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging.value = true;
  startX.value = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft.value = tableContainer.value.scrollLeft;
}

function onDrag(e: MouseEvent) {
  if (!isDragging.value || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft.value - walk;
}

function stopDrag() {
  isDragging.value = false;
}
</script>
