<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col min-h-[360px]">
    <!-- Sub-header -->
    <div class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/60 dark:bg-slate-900/10 flex flex-col sm:flex-row items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Eligible Employees &amp; Share Preview</h5>
        <span class="bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 px-2.5 py-0.5 rounded-lg text-[10px] font-black font-mono">
          {{ filteredTotal }}<template v-if="searchQuery && filteredTotal !== pagination.total"> / {{ pagination.total }}</template> eligible
        </span>
      </div>
      <!-- Right: method label + search -->
      <div class="flex items-center gap-3">
        <div class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
          <span class="uppercase tracking-wider mr-1">Method:</span>
          <span class="font-bold text-slate-700 dark:text-slate-200 capitalize">{{ method }}</span>
        </div>
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm pointer-events-none"></i>
          <input
            id="eligible-preview-search"
            type="text"
            :value="localSearch"
            placeholder="Search employee…"
            class="pl-8 pr-3 py-1.5 text-[11px] rounded-lg border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700/60 text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/40 w-44 transition"
            @input="onSearchInput"
          />
        </div>
      </div>
    </div>

    <!-- Computation Rate Banner -->
    <div v-if="poolAmount > 0 && totalWeight > 0" class="px-5 py-2.5 border-b border-slate-100 dark:border-slate-700/60 bg-cyan-50/60 dark:bg-cyan-900/10 flex flex-wrap items-center gap-x-6 gap-y-1.5">
      <!-- Hours method: show the SC hourly rate formula -->
      <template v-if="method === 'hours'">
        <div class="flex items-center gap-1.5 text-[11px]">
          <i class="mdi mdi-calculator-variant text-cyan-600 dark:text-cyan-400 text-sm"></i>
          <span class="text-slate-500 dark:text-slate-400 uppercase tracking-wider font-semibold">SC Rate</span>
          <span class="font-mono text-slate-400 dark:text-slate-500">=</span>
          <span class="font-mono font-bold text-cyan-700 dark:text-cyan-300">{{ formatCurrency(poolAmount) }}</span>
          <span class="text-slate-400">÷</span>
          <span class="font-mono font-bold text-slate-700 dark:text-slate-200">{{ formatWeight(totalWeight) }}</span>
          <span class="text-slate-400">=</span>
          <span class="font-mono font-black text-emerald-700 dark:text-emerald-400">{{ formatRate(scHourlyRate) }}/hr</span>
          <span class="text-[10px] text-slate-400 dark:text-slate-500 ml-1">(4-decimal exact)</span>
        </div>
        <div class="text-[10px] text-slate-400 dark:text-slate-500">
          Each employee's share = their worked hours × {{ formatRate(scHourlyRate) }}/hr — use this exact rate to verify manually.
        </div>
      </template>
      <!-- Equal method: show per-head amount -->
      <template v-else>
        <div class="flex items-center gap-1.5 text-[11px]">
          <i class="mdi mdi-calculator-variant text-cyan-600 dark:text-cyan-400 text-sm"></i>
          <span class="text-slate-500 dark:text-slate-400 uppercase tracking-wider font-semibold">Per Employee</span>
          <span class="font-mono text-slate-400 dark:text-slate-500">=</span>
          <span class="font-mono font-bold text-cyan-700 dark:text-cyan-300">{{ formatCurrency(poolAmount) }}</span>
          <span class="text-slate-400">÷</span>
          <span class="font-mono font-bold text-slate-700 dark:text-slate-200">{{ totalEligible }} employees</span>
          <span class="text-slate-400">≈</span>
          <span class="font-mono font-black text-emerald-700 dark:text-emerald-400">{{ formatCurrency(perHeadAmount) }}</span>
        </div>
        <div class="text-[10px] text-slate-400 dark:text-slate-500">
          Pool is split equally; the centavo remainder goes to the largest share.
        </div>
      </template>
    </div>

    <!-- Table -->
    <TableSkeleton v-if="isLoading" :cols="6" :rows="6" class="p-4" />

    <div v-else-if="rows.length > 0" class="overflow-x-auto flex-1">
      <table class="w-full text-left border-collapse min-w-[860px]">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
            <th class="py-3 px-4">Employee</th>
            <th class="py-3 px-4">Unit / Position</th>
            <th class="py-3 px-4 text-center">{{ method === 'hours' ? 'Worked Hours' : 'Weight' }}</th>
            <th class="py-3 px-4 text-center">Computation</th>
            <th class="py-3 px-4 text-right">Share %</th>
            <th class="py-3 px-4 text-right">Share Amount</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="emp in rows"
            :key="emp.idacct"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">{{ emp.fullname }}</div>
              <div class="text-[11px] font-mono text-slate-400">{{ emp.empid }}</div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-medium text-slate-700 dark:text-slate-300">{{ emp.unit }}</div>
              <div class="text-[11px] text-slate-400">{{ emp.position }}</div>
            </td>
            <td class="py-3.5 px-4 text-center">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-100 dark:bg-slate-700/60 rounded-lg font-bold font-mono">
                {{ formatWeight(emp.weight) }}
              </span>
            </td>
            <!-- Computation breakdown column -->
            <td class="py-3.5 px-4 text-center">
              <span v-if="method === 'hours' && scHourlyRate > 0" class="inline-flex items-center gap-1 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                <span class="text-slate-700 dark:text-slate-300 font-semibold">{{ formatWeight(emp.weight) }}</span>
                <span class="text-slate-400">×</span>
                <span class="text-cyan-700 dark:text-cyan-400 font-semibold">{{ formatRate(scHourlyRate) }}/hr</span>
              </span>
              <span v-else-if="method === 'equal' && perHeadAmount > 0" class="inline-flex items-center gap-1 font-mono text-[11px] text-slate-500 dark:text-slate-400">
                <span class="text-cyan-700 dark:text-cyan-400 font-semibold">{{ formatCurrency(poolAmount) }}</span>
                <span class="text-slate-400">÷</span>
                <span class="text-slate-700 dark:text-slate-300 font-semibold">{{ totalEligible }}</span>
              </span>
              <span v-else class="text-slate-300 dark:text-slate-600">—</span>
            </td>
            <td class="py-3.5 px-4 text-right">
              <div class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ sharePercent(emp) }}</div>
              <!-- Show the division that produced the %: hours÷total or 1÷headcount -->
              <div class="font-mono text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                <template v-if="method === 'hours' && totalWeight > 0">
                  {{ Number(emp.weight).toLocaleString('en-US', { maximumFractionDigits: 2 }) }}
                  ÷
                  {{ Number(totalWeight).toLocaleString('en-US', { maximumFractionDigits: 2 }) }}
                </template>
                <template v-else-if="method === 'equal' && totalEligible > 0">
                  1 ÷ {{ totalEligible }}
                </template>
              </div>
            </td>
            <td class="py-3.5 px-4 text-right font-bold font-mono text-sm text-slate-900 dark:text-white">
              {{ formatCurrency(emp.share) }}
            </td>
          </tr>
        </tbody>
        <!-- Totals row: must equal the pool (reconciled remainder) -->
        <tfoot>
          <tr class="border-t-2 border-slate-200 dark:border-slate-600 bg-slate-50/80 dark:bg-slate-900/40 text-xs font-bold">
            <td class="py-3 px-4 text-slate-700 dark:text-slate-200" colspan="2">
              Totals ({{ pagination.total }} employees)
            </td>
            <td class="py-3 px-4 text-center font-mono text-slate-700 dark:text-slate-200">{{ formatWeight(totalWeight) }}</td>
            <td class="py-3 px-4"></td>
            <td class="py-3 px-4 text-right font-mono text-slate-500 dark:text-slate-400">100%</td>
            <td class="py-3 px-4 text-right">
              <div class="font-mono text-sm text-slate-900 dark:text-white">{{ formatCurrency(distributedTotal) }}</div>
              <div
                class="text-[10px] font-semibold mt-0.5"
                :class="isReconciled ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400'"
              >
                <i :class="isReconciled ? 'mdi mdi-check-circle-outline' : 'mdi mdi-alert-outline'"></i>
                Pool {{ formatCurrency(poolAmount) }}
              </div>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Empty State -->
    <EmptyState
      v-else
      class="flex-1"
      title="No Eligible Employees"
      :description="emptyDescription"
      icon="mdi-account-off-outline"
    />

    <!-- Pagination -->
    <div v-if="pagination.total > 0" class="mt-auto px-5 py-2 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10">
      <Pagination
        :data="{ from: pagination.from, to: pagination.to, total: pagination.total }"
        :currentPage="pagination.currentPage"
        :totalPages="pagination.lastPage"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import type { EligibleShare, ServiceChargeMethod } from '../types/types.service_charges';
import { formatCurrency } from '@/src/utils/currency';
import { debounce } from '@/src/utils/debounce';

const props = defineProps<{
  rows: EligibleShare[];
  method: ServiceChargeMethod;
  totalWeight: number;
  distributedTotal: number;
  poolAmount: number;
  /** SC hourly rate = pool ÷ total worked hours (hours method). */
  scHourlyRate: number;
  /** Per-head amount = pool ÷ headcount (equal method). */
  perHeadAmount: number;
  isLoading: boolean;
  searchQuery: string;
  pagination: { from: number; to: number; total: number; currentPage: number; lastPage: number };
  /** Total eligible before search filter — used in the badge and equal formula. */
  totalEligible: number;
}>();

const emit = defineEmits<{
  (e: 'page-changed', page: number): void;
  (e: 'search-changed', query: string): void;
}>();

// Mirrors the prop so the input stays visually responsive on every keystroke,
// while the actual filter fires only after the debounce delay.
const localSearch = ref(props.searchQuery);

const emitSearchDebounced = debounce((value: string) => {
  emit('search-changed', value);
}, 300);

function onSearchInput(event: Event) {
  const value = (event.target as HTMLInputElement).value;
  localSearch.value = value;
  emitSearchDebounced(value);
}

// Badge: how many rows match the current filter.
const filteredTotal = computed(() => props.pagination.total);

function formatWeight(w: number): string {
  return props.method === 'hours'
    ? `${Number(w).toLocaleString('en-US', { maximumFractionDigits: 2 })}h`
    : Number(w).toLocaleString('en-US');
}

/**
 * Format a rate value with 4 decimal places so users can manually verify
 * computations without rounding discrepancy (e.g. 105.4523 not 105.45).
 */
function formatRate(rate: number): string {
  return `₱${Number(rate).toLocaleString('en-US', { minimumFractionDigits: 4, maximumFractionDigits: 4 })}`;
}

function sharePercent(emp: EligibleShare): string {
  if (props.poolAmount > 0 && emp.share > 0) {
    return `${((emp.share / props.poolAmount) * 100).toFixed(2)}%`;
  }
  if (props.totalWeight <= 0) return '0.00%';
  return `${((emp.weight / props.totalWeight) * 100).toFixed(2)}%`;
}

// Σ shares must equal pool exactly (spec §6). Tolerance for float display noise.
const isReconciled = computed(() =>
  props.poolAmount > 0 && Math.abs(props.distributedTotal - props.poolAmount) < 0.005
);

const emptyDescription = computed(() =>
  props.poolAmount > 0
    ? 'No employees with an active service-charge status (sc_stat) were found for this period.'
    : 'Select a pay period and enter a pool amount to preview each eligible employee\'s share.'
);
</script>
