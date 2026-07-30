<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Total SSS Loan Headcount -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">SSS Borrowers</p>
          <h3 class="mt-1 text-xl font-black text-slate-900 dark:text-white">
            {{ summary?.total_headcount || 0 }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
          <i class="mdi mdi-account-group text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-check-decagram text-cyan-500"></i> Active SSS Loan Deductions
      </p>
    </div>

    <!-- Card 2: SSS Salary Loan (SSS-SAL) -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">SSS Salary Loan</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.sss_salary_total || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
          <i class="mdi mdi-card-account-details-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-cash-fast text-blue-500"></i> Regular Salary Loan (SSS-SAL)
      </p>
    </div>

    <!-- Card 3: SSS Calamity Loan (SSS-CAL) -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-amber-600 dark:text-amber-400">SSS Calamity Loan</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.sss_calamity_total || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40">
          <i class="mdi mdi-weather-lightning-rainy text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-alert-decagram text-amber-500"></i> Calamity Loan (SSS-CAL)
      </p>
    </div>

    <!-- Card 4: Grand Total SSS Loan Remittance -->
    <div class="rounded-2xl border border-cyan-500/40 dark:border-cyan-500/30 bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-700 p-4 text-white shadow-md hover:shadow-lg transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-cyan-100">Grand Total SSS Loan</p>
          <h3 class="mt-1 text-lg font-black text-white font-mono">
            {{ formatCurrency(summary?.grand_total_sss_loan || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white backdrop-blur-md border border-white/20">
          <i class="mdi mdi-bank-transfer text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-cyan-100 flex items-center gap-1">
        <i class="mdi mdi-check-all"></i> Total SSS Remittance (ML2)
      </p>
    </div>
  </div>
</template>

<script setup>
import { formatCurrency } from '@/src/utils/currency';

defineProps({
  summary: {
    type: Object,
    default: null
  }
});
</script>
