<template>
  <div class="space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="BIR Tax Table & Statutory Bracket Reference"
      description="Official Bureau of Internal Revenue (BIR) withholding tax schedules prescribed for regular payroll frequencies (Daily, Weekly, Bi-Weekly, Semi-Monthly, Monthly, and Annual Year-End) under Republic Act No. 10963 (TRAIN Law) and BIR RR 2-2023."
      icon-class="mdi-cash-register"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-2.5">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30"
            >
              <i class="mdi mdi-shield-check-outline text-sm"></i>
              RA 10963 TRAIN Law Compliant
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30"
            >
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Active Effective {{ stats.effective_date }}
            </span>
          </div>

          <router-link
            to="/payroll/government-routines?agency=bir"
            class="inline-flex items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition-all cursor-pointer"
          >
            <i class="mdi mdi-arrow-left"></i>
            Back to BIR Hub
          </router-link>
        </div>
      </template>
    </HeaderBanner>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Statutory Framework Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Statutory Law
            </p>
            <h3 class="mt-1 text-lg font-black text-slate-900 dark:text-white">RA 10963 TRAIN</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-file-document-check-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-cyan-500"></i> BIR Revenue Regs. RR 2-2023
        </p>
      </div>

      <!-- Active Schedule Brackets Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Frequency Brackets
            </p>
            <h3 class="mt-1 text-lg font-black text-emerald-600 dark:text-emerald-400 font-mono">
              {{ stats.total_brackets }} Steps Loaded
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-format-list-numbered text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          Mode: <span class="font-bold text-slate-700 dark:text-slate-300">{{ frequencyLabel(stats.active_frequency) }}</span>
        </p>
      </div>

      <!-- Exemption Threshold Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              0% Tax Floor
            </p>
            <h3 class="mt-1 text-base font-black text-cyan-600 dark:text-cyan-400 font-mono">
              Up to {{ formatCurrency(stats.exemption_threshold) }}
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 border border-cyan-200/50 dark:border-cyan-800/40"
          >
            <i class="mdi mdi-shield-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          Zero withholding tax ceiling
        </p>
      </div>

      <!-- Top Rate Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Max Bracket Rate
            </p>
            <h3 class="mt-1 text-lg font-black text-teal-600 dark:text-teal-400 font-mono">
              {{ stats.top_rate.toFixed(2) }}% Top Tier
            </h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40"
          >
            <i class="mdi mdi-percent-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
          Applies on excess compensation
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import type { BirPeriodicTaxSummaryStats, PayrollFrequency } from '../types/bir_periodic_tax_table.types';

defineProps<{
  stats: BirPeriodicTaxSummaryStats;
  formatCurrency: (val: number) => string;
}>();

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '/payroll/government-routines' },
  { label: 'BIR Periodic Tax Table', active: true },
];

function frequencyLabel(freq: PayrollFrequency): string {
  const map: Record<PayrollFrequency, string> = {
    SEMI_MONTHLY: 'Semi-Monthly',
    MONTHLY: 'Monthly',
    DAILY: 'Daily',
    WEEKLY: 'Weekly',
    BI_WEEKLY: 'Bi-Weekly',
    ANNUAL: 'Annual (Year-End / 2316)',
  };
  return map[freq] || freq;
}
</script>
