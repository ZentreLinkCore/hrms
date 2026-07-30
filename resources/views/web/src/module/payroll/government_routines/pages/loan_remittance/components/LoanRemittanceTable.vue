<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden space-y-0">
    <!-- Loading Skeleton -->
    <TableSkeleton v-if="isLoading" :rows="8" :cols="9" />

    <!-- Data Table Content -->
    <div
      v-else-if="loans.length > 0"
      ref="scrollContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none"
      @mousedown="startDrag"
    >
      <table class="w-full text-left text-xs border-collapse min-w-[1100px]">
        <thead>
          <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-900/60 text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider">
            <th class="py-3.5 px-4">Employee Details</th>
            <th class="py-3.5 px-4">Dept / Unit</th>
            <th class="py-3.5 px-4">Category</th>
            <th class="py-3.5 px-4">Loan Type</th>
            <th class="py-3.5 px-4">Loan Ref No.</th>
            <th class="py-3.5 px-4 text-center">Seq / Term</th>
            <th class="py-3.5 px-4 text-right">Deduction (₱)</th>
            <th class="py-3.5 px-4 text-right">Balance (₱)</th>
            <th class="py-3.5 px-4 text-center">Status</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
          <tr
            v-for="item in loans"
            :key="item.idloan"
            class="hover:bg-slate-50/60 dark:hover:bg-slate-700/40 transition-colors"
          >
            <!-- Employee Info Avatar Circle -->
            <td class="py-3 px-4 min-w-[220px]">
              <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-600 to-teal-600 text-white font-black text-xs shadow-xs">
                  {{ item.fullname.charAt(0) }}
                </div>
                <div class="min-w-0 flex flex-col justify-center gap-0.5">
                  <div class="flex items-center gap-1.5 truncate">
                    <span class="font-bold text-slate-900 dark:text-white truncate">{{ item.fullname }}</span>
                  </div>
                  <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5">
                    <span class="font-mono px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 font-semibold text-[10px]">{{ item.empid }}</span>
                  </div>
                  <div v-if="item.position" class="text-[11px] font-semibold text-slate-700 dark:text-slate-300 truncate mt-0.5">
                    {{ item.position }}
                  </div>
                </div>
              </div>
            </td>

            <!-- Dept / Unit -->
            <td class="py-3 px-4 whitespace-nowrap text-slate-700 dark:text-slate-300 font-medium">
              {{ item.unit }}
            </td>

            <!-- Category -->
            <td class="py-3 px-4 whitespace-nowrap">
              <span
                :class="[
                  'px-2.5 py-0.5 text-[10px] font-extrabold rounded-full uppercase tracking-wider border',
                  item.loan_type.category === 'Government'
                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/60'
                    : item.loan_type.category === 'Company'
                    ? 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300 border-sky-200/60 dark:border-sky-800/60'
                    : 'bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300 border-purple-200/60 dark:border-purple-800/60'
                ]"
              >
                {{ item.loan_type.category }}
              </span>
            </td>

            <!-- Loan Type -->
            <td class="py-3 px-4 whitespace-nowrap">
              <div class="font-bold text-slate-900 dark:text-white">
                {{ item.loan_type.code }}
              </div>
              <div class="text-[11px] text-slate-500 dark:text-slate-400">
                {{ item.loan_type.desc }}
              </div>
            </td>

            <!-- Loan Ref No. (Monospace Straight Formatting per UI standard) -->
            <td class="py-3 px-4 font-mono">
              <div
                v-if="item.reference_no"
                class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200 text-xs tracking-wider whitespace-nowrap"
              >
                <i class="mdi mdi-pound text-cyan-600 dark:text-cyan-400 text-base shrink-0"></i>
                <span>{{ item.reference_no }}</span>
              </div>
              <div
                v-else
                class="flex items-center gap-1 text-amber-600 dark:text-amber-400 font-bold text-xs whitespace-nowrap"
              >
                <i class="mdi mdi-alert-circle-outline text-base shrink-0"></i>
                <span>Missing Ref #</span>
              </div>
            </td>

            <!-- Seq / Term -->
            <td class="py-3 px-4 text-center font-mono text-xs font-semibold whitespace-nowrap text-slate-700 dark:text-slate-300">
              {{ item.seq }} / {{ item.term_count }}
            </td>

            <!-- Deduction Amount -->
            <td class="py-3 px-4 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400 whitespace-nowrap">
              {{ formatCurrency(item.deduction_amount) }}
            </td>

            <!-- Outstanding Balance -->
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300 whitespace-nowrap">
              {{ formatCurrency(item.outstanding_balance) }}
            </td>

            <!-- Status -->
            <td class="py-3 px-4 text-center whitespace-nowrap">
              <StatusBadge :status="item.status.toLowerCase().replace(' ', '_')" />
            </td>
          </tr>
        </tbody>

        <!-- Sticky Footer Row for Loan Totals -->
        <tfoot class="border-t-2 border-slate-300 dark:border-slate-700 bg-slate-100/90 dark:bg-slate-900/90 font-black text-slate-900 dark:text-white">
          <tr>
            <td class="py-3 px-4 font-bold uppercase tracking-wider" colspan="6">
              Filtered Loan Remittance Totals ({{ loans.length }} Records):
            </td>
            <td class="py-3 px-4 text-right font-mono text-cyan-600 dark:text-cyan-400 text-sm">
              {{ formatCurrency(totalDeductions) }}
            </td>
            <td class="py-3 px-4 text-right font-mono text-slate-700 dark:text-slate-300 text-sm">
              {{ formatCurrency(totalBalance) }}
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Empty State Component -->
    <div v-else class="p-8">
      <EmptyState
        title="No Loan Remittance Records Found"
        description="No loan repayment records match your selected loan category, period, or search query."
        icon="mdi-file-cancel-outline"
      >
        <template #actions>
          <button
            @click="$emit('resetFilters')"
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
      v-if="loans.length > 0"
      class="border-t border-slate-200 dark:border-slate-700 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/40 flex justify-end"
    >
      <Pagination
        :data="paginationData"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :isLoading="isLoading"
        @page-changed="$emit('page-changed', $event)"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import TableSkeleton from '@/src/components/TableSkeleton.vue';
import EmptyState from '@/src/components/EmptyState.vue';
import StatusBadge from '@/src/components/StatusBadge.vue';
import Pagination from '@/src/components/Pagination.vue';

const props = defineProps({
  isLoading: { type: Boolean, default: false },
  loans: { type: Array, default: () => [] },
  totalItems: { type: Number, default: 0 },
  currentPage: { type: Number, default: 1 },
  itemsPerPage: { type: Number, default: 15 }
});

defineEmits(['page-changed', 'resetFilters']);

// ── Drag-to-scroll ────────────────────────────────────────────────────────────
const scrollContainer = ref(null);
let isDragging  = false;
let startX      = 0;
let scrollLeft  = 0;

function startDrag(e) {
  if (!scrollContainer.value) return;
  isDragging = true;
  startX     = e.pageX - scrollContainer.value.offsetLeft;
  scrollLeft = scrollContainer.value.scrollLeft;

  window.addEventListener('mousemove', handleMouseMove);
  window.addEventListener('mouseup', stopDrag);
}

function handleMouseMove(e) {
  if (!isDragging || !scrollContainer.value) return;
  e.preventDefault();
  const x    = e.pageX - scrollContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  scrollContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
  window.removeEventListener('mousemove', handleMouseMove);
  window.removeEventListener('mouseup', stopDrag);
}

onBeforeUnmount(() => {
  stopDrag();
});

const totalPages = computed(() => Math.ceil(props.totalItems / props.itemsPerPage) || 1);

const paginationData = computed(() => {
  const from = props.totalItems === 0 ? 0 : (props.currentPage - 1) * props.itemsPerPage + 1;
  const to = Math.min(props.currentPage * props.itemsPerPage, props.totalItems);
  return {
    from,
    to,
    total: props.totalItems
  };
});

const totalDeductions = computed(() => {
  return props.loans.reduce((sum, item) => sum + (item.deduction_amount || 0), 0);
});

const totalBalance = computed(() => {
  return props.loans.reduce((sum, item) => sum + (item.outstanding_balance || 0), 0);
});
</script>
