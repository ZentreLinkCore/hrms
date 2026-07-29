<template>
  <!-- Skeleton loading state -->
  <TableSkeleton v-if="isLoading" :columns="9" :rows="5" :has-avatar="true" />

  <div v-else class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <!-- Table header bar -->
    <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/10">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-bank-outline text-cyan-500 text-lg"></i>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Employee Loans
        </h5>
        <span class="bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 px-2 py-0.5 rounded-lg text-[10px] font-black uppercase font-mono">
          {{ total }} record{{ total !== 1 ? 's' : '' }}
        </span>
      </div>

      <!-- Action Buttons on Table Side -->
      <div class="flex items-center gap-2 shrink-0">
        <button
          @click="$emit('openGenerate')"
          class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60 rounded-xl border border-slate-200 dark:border-slate-700 shadow-2xs transition-all cursor-pointer hover:border-cyan-500/40"
        >
          <i class="mdi mdi-eye-outline text-cyan-500 text-sm"></i>
          <span>Preview Cutoff Deductions</span>
        </button>
        <button
          @click="$emit('openAddLoan')"
          class="flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl shadow-xs transition-all cursor-pointer"
        >
          <i class="mdi mdi-plus text-sm"></i>
          <span>Issue Loan</span>
        </button>
      </div>
    </div>

    <!-- Table (Drag to scroll) -->
    <div
      ref="scrollContainerRef"
      @mousedown="startDrag"
      @mouseleave="stopDrag"
      @mouseup="stopDrag"
      @mousemove="onMouseMove"
      class="overflow-x-auto transition-colors"
      :class="isDragging ? 'cursor-grabbing select-none' : 'cursor-grab'"
    >
      <table class="w-full text-xs">
        <thead>
          <tr class="bg-slate-50/70 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60">
            <th class="text-left px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Employee</th>
            <th class="text-left px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Loan Type</th>
            <th class="text-left px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Reference</th>
            <th class="text-right px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Principal</th>
            <th class="text-right px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Amort/Period</th>
            <th class="text-right px-4 py-3 font-black text-[10px] uppercase tracking-wider text-cyan-600 dark:text-cyan-400">Balance</th>
            <th class="text-center px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Terms (Paid/Total)</th>
            <th class="text-center px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
            <th class="text-center px-4 py-3 font-black text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400 w-28">Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Empty state -->
          <tr v-if="!loans.length">
            <td colspan="9" class="py-16 text-center">
              <EmptyState
                icon="mdi-bank-off-outline"
                title="No Loans Found"
                description="No employee loans match the current filters. Issue a new loan to get started."
              />
            </td>
          </tr>

          <!-- Loan rows -->
          <tr
            v-else
            v-for="loan in loans"
            :key="loan.id"
            class="border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50/60 dark:hover:bg-slate-700/20 transition-colors duration-150"
          >
            <!-- Employee -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-linear-to-br from-cyan-500 to-sky-600 flex items-center justify-center text-white text-[10px] font-black shrink-0">
                  {{ initials(loan.employee?.fullname) }}
                </div>
                <div class="min-w-0">
                  <p class="font-bold text-slate-800 dark:text-white truncate">
                    {{ loan.employee?.fullname ?? `Employee #${loan.idacct}` }}
                  </p>
                  <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono">
                    {{ loan.employee?.empid ?? `ID: ${loan.idacct}` }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Loan Type -->
            <td class="px-4 py-3 font-medium text-slate-700 dark:text-slate-300">
              <span class="inline-flex items-center gap-1.5">
                <i class="mdi mdi-tag-outline text-slate-400 text-xs"></i>
                {{ loan.loan_type?.name ?? `Type #${loan.idloantype}` }}
              </span>
            </td>

            <!-- Reference No -->
            <td class="px-4 py-3 font-mono text-slate-500 dark:text-slate-400">
              {{ loan.reference_no || '—' }}
            </td>

            <!-- Principal -->
            <td class="px-4 py-3 text-right font-mono font-bold text-slate-800 dark:text-white">
              {{ formatCurrency(loan.principal) }}
            </td>

            <!-- Amort Amount -->
            <td class="px-4 py-3 text-right font-mono font-bold text-cyan-600 dark:text-cyan-400">
              {{ formatCurrency(loan.amort_amount) }}
            </td>

            <!-- Balance -->
            <td class="px-4 py-3 text-right font-mono font-black text-cyan-700 dark:text-cyan-300">
              {{ formatCurrency(loan.balance) }}
            </td>

            <!-- Terms -->
            <td class="px-4 py-3 text-center">
              <div class="inline-flex flex-col items-center">
                <span class="font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300">
                  {{ loan.paid_terms ?? 0 }} / {{ loan.term_count }}
                </span>
                <div class="w-16 h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full mt-1 overflow-hidden">
                  <div
                    class="h-full bg-cyan-500 rounded-full transition-all duration-300"
                    :style="{ width: `${Math.min(100, ((loan.paid_terms ?? 0) / loan.term_count) * 100)}%` }"
                  ></div>
                </div>
              </div>
            </td>

            <!-- Status -->
            <td class="px-4 py-3 text-center">
              <span
                v-if="loan.status === 'active'"
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/40 uppercase tracking-wider"
              >
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Active
              </span>
              <span
                v-else-if="loan.status === 'paid'"
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-50 dark:bg-sky-950/40 text-sky-600 dark:text-sky-400 border border-sky-200 dark:border-sky-800/40 uppercase tracking-wider"
              >
                <i class="mdi mdi-check-circle-outline text-xs"></i>
                Paid
              </span>
              <span
                v-else
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800/40 uppercase tracking-wider"
              >
                <i class="mdi mdi-pause-circle-outline text-xs"></i>
                Suspended
              </span>
            </td>

            <!-- Actions -->
            <td class="px-4 py-3 text-center">
              <div class="flex items-center justify-center gap-1">
                <button
                  @click="$emit('openLedger', loan)"
                  class="p-1.5 text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-900/30 rounded-lg transition-colors"
                  title="View Ledger"
                >
                  <i class="mdi mdi-book-open-outline text-base"></i>
                </button>
                <button
                  @click="$emit('editLoan', loan)"
                  class="p-1.5 text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-sky-900/30 rounded-lg transition-colors"
                  title="Edit Loan"
                >
                  <i class="mdi mdi-pencil-outline text-base"></i>
                </button>
                <button
                  @click="$emit('suspendLoan', loan)"
                  class="p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-lg transition-colors"
                  :title="loan.status === 'suspended' ? 'Activate / Resume Loan' : 'Suspend Loan'"
                >
                  <i
                    class="mdi text-base"
                    :class="loan.status === 'suspended' ? 'mdi-play-circle-outline text-emerald-600 dark:text-emerald-400' : 'mdi-pause-circle-outline text-amber-500'"
                  ></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination footer -->
    <div
      v-if="loans.length > 0"
      class="px-5 py-2 border-t border-slate-100 dark:border-slate-700/80"
    >
      <Pagination
        :data="{ from: paginationFrom, to: paginationTo, total: total }"
        :current-page="currentPage"
        :total-pages="lastPage"
        :is-loading="isLoading"
        @page-changed="(p: number) => $emit('pageChanged', p)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { defineAsyncComponent, ref } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { PayrollLoan } from '../types/types.loans';

const TableSkeleton = defineAsyncComponent(() => import('@/src/components/TableSkeleton.vue'));
const EmptyState = defineAsyncComponent(() => import('@/src/components/EmptyState.vue'));
const Pagination = defineAsyncComponent(() => import('@/src/components/Pagination.vue'));

const scrollContainerRef = ref<HTMLDivElement | null>(null);
const isDragging = ref(false);
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!scrollContainerRef.value) return;
  const target = e.target as HTMLElement;
  if (target.closest('button, a, input, select, textarea')) return;

  isDragging.value = true;
  startX = e.pageX - scrollContainerRef.value.offsetLeft;
  scrollLeft = scrollContainerRef.value.scrollLeft;
}

function stopDrag() {
  isDragging.value = false;
}

function onMouseMove(e: MouseEvent) {
  if (!isDragging.value || !scrollContainerRef.value) return;
  e.preventDefault();
  const x = e.pageX - scrollContainerRef.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  scrollContainerRef.value.scrollLeft = scrollLeft - walk;
}

defineProps<{
  loans: PayrollLoan[];
  isLoading: boolean;
  total: number;
  currentPage: number;
  lastPage: number;
  paginationFrom: number;
  paginationTo: number;
}>();

defineEmits<{
  (e: 'editLoan', loan: PayrollLoan): void;
  (e: 'openLedger', loan: PayrollLoan): void;
  (e: 'suspendLoan', loan: PayrollLoan): void;
  (e: 'pageChanged', page: number): void;
  (e: 'openGenerate'): void;
  (e: 'openAddLoan'): void;
}>();

function initials(name?: string): string {
  if (!name) return '?';
  return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
}
</script>
