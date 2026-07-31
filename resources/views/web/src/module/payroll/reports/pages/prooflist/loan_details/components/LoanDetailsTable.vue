<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Drag to scroll container -->
    <div
      ref="tableContainer"
      class="grow overflow-x-auto scrollbar-thin cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table v-if="!isLoading && loans.length > 0" class="w-full text-left border-collapse min-w-[1100px]">
        <thead>
          <tr class="border-b border-slate-200/80 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
            <th class="py-3 px-4 min-w-[180px]">Employee / ID</th>
            <th class="py-3 px-4 min-w-[140px]">Department</th>
            <th class="py-3 px-4 min-w-[180px]">Loan Type & Code</th>
            <th class="py-3 px-4 text-right min-w-[130px]">Principal Amount</th>
            <th class="py-3 px-4 text-right min-w-[130px]">Monthly Amort.</th>
            <th class="py-3 px-4 text-right min-w-[130px] text-cyan-600 dark:text-cyan-400">Current Deduction</th>
            <th class="py-3 px-4 text-right min-w-[130px]">Total Paid</th>
            <th class="py-3 px-4 text-right min-w-[140px]">Remaining Balance</th>
            <th class="py-3 px-4 text-center min-w-[100px]">Status</th>
            <th class="py-3 px-4 text-center min-w-[80px]">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="item in loans"
            :key="item.id"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/30 transition-colors"
          >
            <!-- Employee Column -->
            <td class="py-3 px-4">
              <div class="font-bold text-slate-800 dark:text-slate-100">
                {{ item.fullname }}
              </div>
              <div class="font-mono text-[11px] text-slate-500 dark:text-slate-400 font-semibold whitespace-nowrap flex items-center gap-1 mt-0.5">
                <i class="mdi mdi-card-account-details-outline shrink-0 text-slate-400"></i>
                {{ item.empid }}
              </div>
            </td>

            <!-- Department -->
            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-medium">
              <div>{{ item.department }}</div>
              <div class="text-[10px] text-slate-400">{{ item.position }}</div>
            </td>

            <!-- Loan Type & Code -->
            <td class="py-3 px-4">
              <div class="font-bold text-slate-700 dark:text-slate-200">
                {{ item.loan_type }}
              </div>
              <div class="font-mono text-[11px] text-cyan-600 dark:text-cyan-400 font-semibold">
                {{ item.loan_code }}
              </div>
            </td>

            <!-- Principal Amount -->
            <td class="py-3 px-4 text-right font-mono font-semibold text-slate-700 dark:text-slate-300">
              {{ formatCurrency(item.principal_amount) }}
            </td>

            <!-- Monthly Amortization -->
            <td class="py-3 px-4 text-right font-mono text-slate-600 dark:text-slate-400">
              {{ formatCurrency(item.monthly_amortization) }}
            </td>

            <!-- Current Cutoff Deduction -->
            <td class="py-3 px-4 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400 bg-cyan-50/30 dark:bg-cyan-950/10">
              {{ formatCurrency(item.current_deduction) }}
            </td>

            <!-- Total Paid -->
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400 font-semibold">
              {{ formatCurrency(item.total_paid) }}
            </td>

            <!-- Remaining Balance -->
            <td class="py-3 px-4 text-right font-mono font-bold" :class="item.remaining_balance > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400'">
              {{ formatCurrency(item.remaining_balance) }}
            </td>

            <!-- Status -->
            <td class="py-3 px-4 text-center">
              <StatusBadge
                :status="item.status === 'Active' ? 'Active' : (item.status === 'Fully Paid' ? 'Completed' : 'Inactive')"
                :custom-label="item.status"
              />
            </td>

            <!-- Action: View Schedule Modal -->
            <td class="py-3 px-4 text-center">
              <button
                type="button"
                class="p-1.5 text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 transition-colors rounded-lg cursor-pointer"
                title="View Amortization Schedule & Audit Log"
                @click="$emit('viewSchedule', item)"
              >
                <i class="mdi mdi-eye text-lg"></i>
              </button>
            </td>
          </tr>
        </tbody>
        <!-- Table Footer / Totals Row -->
        <tfoot>
          <tr class="border-t-2 border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 font-black text-xs text-slate-800 dark:text-slate-100">
            <td colspan="3" class="py-3 px-4 uppercase tracking-wider">Total Summary</td>
            <td class="py-3 px-4 text-right font-mono">{{ formatCurrency(summary.total_principal) }}</td>
            <td class="py-3 px-4 text-right font-mono text-slate-400">-</td>
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(summary.total_current_deductions) }}</td>
            <td class="py-3 px-4 text-right font-mono text-emerald-600 dark:text-emerald-400">-</td>
            <td class="py-3 px-4 text-right font-mono text-amber-600 dark:text-amber-400">{{ formatCurrency(summary.total_remaining_balance) }}</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>

      <!-- Table Skeleton Loader -->
      <TableSkeleton v-else-if="isLoading" :rows="6" :cols="10" />

      <!-- Empty State -->
      <EmptyState
        v-else
        title="No Loan Records Found"
        description="No employee loan amortizations matched your search or period criteria."
        icon="mdi-cash-refund"
      />
    </div>

    <!-- Pagination -->
    <div v-if="total > 0" class="p-4 border-t border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
      <Pagination
        :data="paginationData"
        :current-page="currentPage"
        :total-pages="totalPages"
        :is-loading="isLoading"
        :limit="3"
        @page-changed="$emit('update:currentPage', $event)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onUnmounted } from 'vue';
import type { LoanItem, LoanSummary } from '../types/types.loan_details';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  loans: LoanItem[];
  summary: LoanSummary;
  total: number;
  isLoading: boolean;
  currentPage: number;
  perPage: number;
}>();

defineEmits<{
  (e: 'viewSchedule', item: LoanItem): void;
  (e: 'update:currentPage', page: number): void;
}>();

// Compute totalPages and paginationData object expected by global <Pagination> component
const totalPages = computed(() => Math.ceil((props.total || 0) / (props.perPage || 10)) || 1);

const paginationData = computed(() => {
  const from = (props.currentPage - 1) * props.perPage + 1;
  const to = Math.min(props.currentPage * props.perPage, props.total);
  return {
    from: props.total > 0 ? from : 0,
    to: props.total > 0 ? to : 0,
    total: props.total || 0,
  };
});

// Mouse Drag-to-Scroll handling for wide tabular data
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
  window.addEventListener('mousemove', onDragging);
  window.addEventListener('mouseup', stopDrag);
}

function onDragging(e: MouseEvent) {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', onDragging);
  window.removeEventListener('mouseup', stopDrag);
}

onUnmounted(() => {
  stopDrag();
});
</script>
