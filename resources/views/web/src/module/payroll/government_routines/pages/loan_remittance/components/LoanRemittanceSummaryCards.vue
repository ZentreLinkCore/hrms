<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <!-- Card 1: Total Headcount -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Headcount</p>
          <h3 class="mt-1 text-xl font-black text-slate-900 dark:text-white">
            {{ summary?.total_headcount || 0 }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
          <i class="mdi mdi-account-group text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-check-decagram text-cyan-500"></i> Active Loan Deductions
      </p>
    </div>

    <!-- Card 2: Government Loans (SSS/HDMF) -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Gov't Loans</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.by_category?.government || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
          <i class="mdi mdi-office-building-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-shield-check-outline text-emerald-500"></i> SSS & Pag-IBIG Loans
      </p>
    </div>

    <!-- Card 3: Company Loans -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-sky-600 dark:text-sky-400">Company Loans</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.by_category?.company || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border border-sky-200/50 dark:border-sky-800/40">
          <i class="mdi mdi-briefcase-account-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-cash-multiple text-sky-500"></i> Emergency & Vale
      </p>
    </div>

    <!-- Card 4: Cooperative / 3rd Party -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">Coop / 3rd Party</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.by_category?.third_party || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/40">
          <i class="mdi mdi-account-group-outline text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-handshake-outline text-purple-500"></i> Partner Institutions
      </p>
    </div>

    <!-- Card 5: Grand Total Remittance -->
    <div class="rounded-2xl border border-cyan-500/40 dark:border-cyan-500/30 bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-700 p-4 text-white shadow-md hover:shadow-lg transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-cyan-100">Grand Total Loans</p>
          <h3 class="mt-1 text-lg font-black text-white font-mono">
            {{ formatCurrency(summary?.total_deductions || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white backdrop-blur-md border border-white/20">
          <i class="mdi mdi-bank-transfer text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-cyan-100 flex items-center gap-1">
        <i class="mdi mdi-check-all"></i> Total Loan Remittance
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
