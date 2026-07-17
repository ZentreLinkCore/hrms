<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <!-- Table header bar -->
    <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/10">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-bank-outline text-cyan-500 text-lg"></i>
        <h5 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">
          Employee Loans
        </h5>
        <span class="bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 px-2 py-0.5 rounded-lg text-[10px] font-black uppercase font-mono">
          {{ total }} record{{ total !== 1 ? 's' : '' }}
        </span>
      </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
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
          <!-- Skeleton loading state -->
          <template v-if="isLoading">
            <TableSkeleton :cols="9" :rows="5" />
          </template>

          <!-- Empty state -->
          <tr v-else-if="!loans.length">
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
                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500 to-sky-600 flex items-center justify-center text-white text-[10px] font-black shrink-0">
                  {{ initials(loan.employee?.fullname) }}
                </div>
                <div class="min-w-0">
                  <p class="font-bold text-slate-800 dark:text-white text-xs truncate">{{ loan.employee?.fullname ?? '—' }}</p>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">{{ loan.employee?.empid }} · {{ loan.employee?.unit }}</p>
                </div>
              </div>
            </td>

            <!-- Loan Type -->
            <td class="px-4 py-3">
              <span class="bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide">
                {{ loan.loan_type?.name ?? '—' }}
              </span>
            </td>

            <!-- Reference -->
            <td class="px-4 py-3 text-slate-600 dark:text-slate-300 font-mono text-[11px]">
              {{ loan.reference_no ?? '—' }}
            </td>

            <!-- Principal -->
            <td class="px-4 py-3 text-right text-slate-700 dark:text-slate-300 font-semibold font-mono">
              {{ formatCurrency(loan.principal) }}
            </td>

            <!-- Amort/Period -->
            <td class="px-4 py-3 text-right text-slate-600 dark:text-slate-400 font-mono">
              {{ formatCurrency(loan.amort_amount) }}
            </td>

            <!-- Balance (emphasized) -->
            <td class="px-4 py-3 text-right">
              <span
                class="font-black font-mono text-sm"
                :class="loan.balance <= 0
                  ? 'text-emerald-600 dark:text-emerald-400'
                  : loan.status === 'suspended'
                    ? 'text-amber-600 dark:text-amber-400'
                    : 'text-cyan-600 dark:text-cyan-400'"
              >
                {{ formatCurrency(loan.balance) }}
              </span>
            </td>

            <!-- Terms -->
            <td class="px-4 py-3 text-center">
              <div class="flex flex-col items-center gap-1">
                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">
                  {{ loan.paid_terms ?? 0 }} / {{ loan.term_count }}
                </span>
                <!-- mini progress bar -->
                <div class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                  <div
                    class="h-full rounded-full transition-all duration-300"
                    :class="loan.status === 'paid' ? 'bg-emerald-500' : loan.status === 'suspended' ? 'bg-amber-400' : 'bg-cyan-500'"
                    :style="{ width: `${Math.min(((loan.paid_terms ?? 0) / loan.term_count) * 100, 100)}%` }"
                  ></div>
                </div>
              </div>
            </td>

            <!-- Status badge -->
            <td class="px-4 py-3 text-center">
              <StatusBadge :status="loan.status" />
            </td>

            <!-- Actions -->
            <td class="px-4 py-3">
              <div class="flex items-center justify-center gap-1">
                <!-- Ledger -->
                <button
                  @click="$emit('openLedger', loan)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-900/20 dark:hover:text-cyan-400 transition-colors"
                  title="View Amortization Schedule"
                >
                  <i class="mdi mdi-table-of-contents text-base"></i>
                </button>
                <!-- Edit -->
                <button
                  v-if="loan.status !== 'paid'"
                  @click="$emit('editLoan', loan)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-900/20 dark:hover:text-amber-400 transition-colors"
                  title="Edit Loan"
                >
                  <i class="mdi mdi-pencil-outline text-base"></i>
                </button>
                <!-- Suspend / Resume toggle -->
                <button
                  v-if="loan.status === 'active'"
                  @click="$emit('suspendLoan', loan)"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-900/20 dark:hover:text-orange-400 transition-colors"
                  title="Suspend Loan"
                >
                  <i class="mdi mdi-pause-circle-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination footer -->
    <div
      v-if="!isLoading && loans.length > 0"
      class="px-5 py-3 border-t border-slate-100 dark:border-slate-700/80 flex flex-col sm:flex-row items-center justify-between gap-3"
    >
      <p class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold">
        Showing
        <span class="text-slate-700 dark:text-slate-300 font-black">{{ paginationFrom }}</span>
        –
        <span class="text-slate-700 dark:text-slate-300 font-black">{{ paginationTo }}</span>
        of
        <span class="text-slate-700 dark:text-slate-300 font-black">{{ total }}</span>
        loans
      </p>
      <Pagination
        :current-page="currentPage"
        :last-page="lastPage"
        @page-changed="(p) => $emit('pageChanged', p)"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { formatCurrency } from '@/src/utils/currency';
import type { PayrollLoan } from '../types/types.loans';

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
}>();

function initials(name?: string): string {
  if (!name) return '?';
  return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
}
</script>
