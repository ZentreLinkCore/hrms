<template>
  <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    <!-- 1. Total JVs Count -->
    <div
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
    >
      <div
        class="w-10 h-10 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center shrink-0"
      >
        <i class="mdi mdi-notebook-text text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
          {{ stats.total_jvs }}
        </p>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
          Journal Vouchers
        </p>
      </div>
    </div>

    <!-- 2. Total Debits Posted -->
    <div
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
    >
      <div
        class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0"
      >
        <i class="mdi mdi-arrow-up-bold-circle-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-base font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
          {{ formatCurrency(stats.total_debit) }}
        </p>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
          Total Debits (Expenses)
        </p>
      </div>
    </div>

    <!-- 3. Total Credits Posted -->
    <div
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
    >
      <div
        class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0"
      >
        <i class="mdi mdi-arrow-down-bold-circle-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-base font-black text-slate-900 dark:text-white leading-tight font-mono truncate">
          {{ formatCurrency(stats.total_credit) }}
        </p>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
          Total Credits (Liabilities)
        </p>
      </div>
    </div>

    <!-- 4. Double-Entry Balance Status -->
    <div
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md"
    >
      <div
        class="w-10 h-10 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0"
      >
        <i class="mdi mdi-scale-balance text-xl"></i>
      </div>
      <div class="min-w-0">
        <div class="flex items-center gap-1.5">
          <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 text-xs font-bold border border-emerald-200/60 dark:border-emerald-800">
            <i class="mdi mdi-check-circle text-xs"></i> 100% Balanced
          </span>
        </div>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-1">
          Double-Entry Rule
        </p>
      </div>
    </div>

    <!-- 5. SAP Export Status -->
    <div
      class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md col-span-2 lg:col-span-1"
    >
      <div
        class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0"
      >
        <i class="mdi mdi-file-export-outline text-xl"></i>
      </div>
      <div class="min-w-0">
        <p class="text-sm font-black text-slate-900 dark:text-white leading-tight">
          {{ stats.exported_count }} / {{ stats.total_jvs }} Files Exported
        </p>
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate mt-0.5">
          SAP FI Direct Bridge
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { JvSummaryStats } from '../types/types.journal_voucher';
import { formatCurrency } from '@/src/utils/currency';

defineProps<{
  stats: JvSummaryStats;
}>();
</script>
