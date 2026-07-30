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
        <i class="mdi mdi-check-decagram text-cyan-500"></i> Active Contributors
      </p>
    </div>

    <!-- Card 2: Total Salary Basis -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Gross Basis</p>
          <h3 class="mt-1 text-base font-black text-slate-900 dark:text-white font-mono">
            {{ formatCurrency(summary?.total_contributable_gross || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/40">
          <i class="mdi mdi-chart-line text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-shield-half-full text-blue-500"></i> Contributable Gross
      </p>
    </div>

    <!-- Card 3: Total EE Share -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total EE Share</p>
          <h3 class="mt-1 text-base font-black text-cyan-600 dark:text-cyan-400 font-mono">
            {{ formatCurrency(summary?.total_ee_share || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
          <i class="mdi mdi-account-minus text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-shield-account text-cyan-500"></i> Employee Deductions
      </p>
    </div>

    <!-- Card 4: Total ER Share (+EC) -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total ER Share (+EC)</p>
          <h3 class="mt-1 text-base font-black text-teal-600 dark:text-teal-400 font-mono">
            {{ formatCurrency(summary?.total_er_share || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40">
          <i class="mdi mdi-office-building text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-plus-box-outline text-teal-500"></i> Employer Liabilities
      </p>
    </div>

    <!-- Card 5: Grand Total Remittance -->
    <div class="rounded-2xl border border-emerald-500/40 dark:border-emerald-500/30 bg-gradient-to-br from-cyan-700 via-cyan-600 to-teal-700 p-4 text-white shadow-md hover:shadow-lg transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-cyan-100">Grand Total Remittance</p>
          <h3 class="mt-1 text-lg font-black text-white font-mono">
            {{ formatCurrency(summary?.grand_total_remittance || 0) }}
          </h3>
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white backdrop-blur-md border border-white/20">
          <i class="mdi mdi-bank-transfer text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-cyan-100 flex items-center gap-1">
        <i class="mdi mdi-check-all"></i> Statutory Remittance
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
  },
  activeAgency: {
    type: String,
    default: 'all'
  }
});
</script>
