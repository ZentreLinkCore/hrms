<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card 1: Statutory Circular -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Statutory Framework</p>
          <h3 class="mt-1 text-lg font-black text-slate-900 dark:text-white">HDMF Circular 460</h3>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40">
          <i class="mdi mdi-home-city text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-clock-outline text-cyan-500"></i> Effective Feb 2024 – Present ({{ stats.effective_year }})
      </p>
    </div>

    <!-- Card 2: Max Compensation Cap -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Max Compensation Cap</p>
          <h3 class="mt-1 text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono">
            ₱{{ stats.max_monthly_compensation.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
          </h3>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40">
          <i class="mdi mdi-calculator-variant text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
        Monthly Salary Basis Threshold Cap
      </p>
    </div>

    <!-- Card 3: Standard EE Share Cap -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Mandatory EE Cap</p>
          <h3 class="mt-1 text-lg font-black text-cyan-600 dark:text-cyan-400 font-mono">
            ₱{{ stats.max_ee_contribution.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
          </h3>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border border-sky-200/50 dark:border-sky-800/40">
          <i class="mdi mdi-account-cash text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
        Employee Statutory Share (2.0% max)
      </p>
    </div>

    <!-- Card 4: Standard ER Share Cap -->
    <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Mandatory ER Cap</p>
          <h3 class="mt-1 text-lg font-black text-indigo-600 dark:text-indigo-400 font-mono">
            ₱{{ stats.max_er_contribution.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}
          </h3>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40">
          <i class="mdi mdi-domain text-2xl"></i>
        </div>
      </div>
      <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
        Employer Matching Share (2.0% max)
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PagibigTableStats } from '../types/types.pagibig_contribution';

defineProps<{
  stats: PagibigTableStats;
}>();
</script>
