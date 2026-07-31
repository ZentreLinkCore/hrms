<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
    <!-- Drag to scroll container -->
    <div
      ref="tableContainer"
      class="grow overflow-x-auto scrollbar-thin cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table v-if="!isLoading && transactions.length > 0" class="w-full text-left border-collapse min-w-[1100px]">
        <thead>
          <tr class="border-b border-slate-200/80 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/50 text-[11px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
            <th class="py-3 px-4 min-w-[180px]">Employee / ID</th>
            <th class="py-3 px-4 min-w-[140px]">Department</th>
            <th class="py-3 px-4 min-w-[180px]">Transaction Code & Name</th>
            <th class="py-3 px-4 text-center min-w-[130px]">Class</th>
            <th class="py-3 px-4 text-center min-w-[110px]">Taxability</th>
            <th class="py-3 px-4 text-right min-w-[130px] text-cyan-600 dark:text-cyan-400">Amount</th>
            <th class="py-3 px-4 min-w-[180px]">Remarks / Note</th>
            <th class="py-3 px-4 text-center min-w-[100px]">Status</th>
            <th class="py-3 px-4 text-center min-w-[80px]">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
          <tr
            v-for="item in transactions"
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

            <!-- Transaction Code & Name -->
            <td class="py-3 px-4">
              <div class="font-bold text-slate-700 dark:text-slate-200">
                {{ item.transaction_name }}
              </div>
              <div class="font-mono text-[11px] text-cyan-600 dark:text-cyan-400 font-semibold">
                {{ item.transaction_code }}
              </div>
            </td>

            <!-- Transaction Class Badge -->
            <td class="py-3 px-4 text-center">
              <span
                class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider"
                :class="{
                  'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400': item.transaction_class === 'Allowance',
                  'bg-sky-100 text-sky-700 dark:bg-sky-950/40 dark:text-sky-400': item.transaction_class === 'Earning',
                  'bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-400': item.transaction_class === 'Deduction',
                  'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400': item.transaction_class === 'Adjustment'
                }"
              >
                {{ item.transaction_class }}
              </span>
            </td>

            <!-- Taxability -->
            <td class="py-3 px-4 text-center">
              <span
                class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                :class="item.is_taxable ? 'bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'"
              >
                {{ item.is_taxable ? 'Taxable' : 'Non-Taxable' }}
              </span>
            </td>

            <!-- Amount -->
            <td class="py-3 px-4 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400 bg-cyan-50/20 dark:bg-cyan-950/10">
              {{ formatCurrency(item.amount) }}
            </td>

            <!-- Remarks -->
            <td class="py-3 px-4 text-slate-500 dark:text-slate-400 italic text-[11px] truncate max-w-[200px]">
              {{ item.remarks || 'No remarks provided' }}
            </td>

            <!-- Status -->
            <td class="py-3 px-4 text-center">
              <StatusBadge
                :status="item.status === 'Processed' || item.status === 'Approved' ? 'Active' : 'Draft'"
                :custom-label="item.status"
              />
            </td>

            <!-- Action Button -->
            <td class="py-3 px-4 text-center">
              <button
                type="button"
                class="p-1.5 text-slate-500 hover:text-cyan-600 dark:text-slate-400 dark:hover:text-cyan-400 transition-colors rounded-lg cursor-pointer"
                title="View Itemized Transaction Breakdown & Audit Log"
                @click="$emit('viewDetail', item)"
              >
                <i class="mdi mdi-eye text-lg"></i>
              </button>
            </td>
          </tr>
        </tbody>
        <!-- Table Footer / Totals Row -->
        <tfoot>
          <tr class="border-t-2 border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 font-black text-xs text-slate-800 dark:text-slate-100">
            <td colspan="5" class="py-3 px-4 uppercase tracking-wider">Total Summary</td>
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400">{{ formatCurrency(summaryTotal) }}</td>
            <td colspan="3"></td>
          </tr>
        </tfoot>
      </table>

      <!-- Table Skeleton Loader -->
      <TableSkeleton v-else-if="isLoading" :rows="6" :cols="9" />

      <!-- Empty State -->
      <EmptyState
        v-else
        title="No Transaction Records Found"
        description="No employee payroll transaction items matched your search or period criteria."
        icon="mdi-file-document-outline"
      />
    </div>

    <!-- Pagination (Global Component) -->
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
import type { TransactionItem, TransactionSummary } from '../types/types.transaction_details';
import { formatCurrency } from '@/src/utils/currency';

const props = defineProps<{
  transactions: TransactionItem[];
  summary: TransactionSummary;
  total: number;
  isLoading: boolean;
  currentPage: number;
  perPage: number;
}>();

defineEmits<{
  (e: 'viewDetail', item: TransactionItem): void;
  (e: 'update:currentPage', page: number): void;
}>();

const summaryTotal = computed(() => {
  return (props.summary.total_allowances || 0) +
         (props.summary.total_earnings || 0) +
         (props.summary.total_adjustments || 0) -
         (props.summary.total_deductions || 0);
});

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
