<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <!-- Employees Withheld Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Employees Withheld
        </span>
        <div class="w-9 h-9 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
          <i class="mdi mdi-account-group-outline text-xl"></i>
        </div>
      </div>
      <div class="text-2xl font-black text-slate-800 dark:text-slate-100">
        {{ summary?.total_employees_withheld || 0 }}
      </div>
      <div class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400 flex items-center gap-1">
        <i class="mdi mdi-check-circle-outline text-emerald-500"></i>
        <span>Employees with tax liability</span>
      </div>
    </div>

    <!-- Total Taxable Compensation Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Taxable Compensation
        </span>
        <div class="w-9 h-9 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center">
          <i class="mdi mdi-cash-multiple text-xl"></i>
        </div>
      </div>
      <div class="text-2xl font-black text-slate-800 dark:text-slate-100">
        {{ formatCurrency(summary?.total_taxable_compensation || 0) }}
      </div>
      <div class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400">
        Total monthly gross taxable pay
      </div>
    </div>

    <!-- Gross ITW Withheld Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Gross ITW Tax
        </span>
        <div class="w-9 h-9 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
          <i class="mdi mdi-calculator-variant-outline text-xl"></i>
        </div>
      </div>
      <div class="text-2xl font-black text-slate-800 dark:text-slate-100">
        {{ formatCurrency(summary?.total_gross_tax_withheld || 0) }}
      </div>
      <div class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400">
        Base withholding tax calculated
      </div>
    </div>

    <!-- Tax Adjustments & Refunds Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-md transition-all">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          Adjustments / Refunds
        </span>
        <div class="w-9 h-9 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
          <i class="mdi mdi-scale-balance text-xl"></i>
        </div>
      </div>
      <div class="text-2xl font-black text-slate-800 dark:text-slate-100">
        {{ formatCurrency((summary?.total_tax_adjustments || 0) - (summary?.total_tax_refunds || 0)) }}
      </div>
      <div class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
        <span class="text-emerald-500 font-bold">+{{ formatCurrency(summary?.total_tax_adjustments || 0) }}</span>
        <span>/</span>
        <span class="text-rose-400 font-bold">-{{ formatCurrency(summary?.total_tax_refunds || 0) }}</span>
      </div>
    </div>

    <!-- Net Income Tax Withheld Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-cyan-500/40 dark:border-cyan-500/40 shadow-sm hover:shadow-md transition-all ring-1 ring-cyan-500/20">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-black uppercase tracking-wider text-cyan-600 dark:text-cyan-400">
          Net ITW Liability
        </span>
        <div class="w-9 h-9 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
          <i class="mdi mdi-file-document-check-outline text-xl"></i>
        </div>
      </div>
      <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400">
        {{ formatCurrency(summary?.total_net_tax_withheld || 0) }}
      </div>
      <div class="mt-1 text-[11px] font-bold text-emerald-600/90 dark:text-emerald-400/90">
        BIR Monthly ITW Target
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { formatCurrency } from '@/src/utils/currency';
import type { BirMonthlyItwSummaryStats } from '../../../../types/bir_monthly_itw.types';

defineProps<{
  summary?: BirMonthlyItwSummaryStats;
}>();
</script>
