<template>
  <div class="space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="payroll"
      :breadcrumbs="breadcrumbs"
      title="BIR Annual Tax Table & Tax Annualization Reference"
      description="Official Bureau of Internal Revenue (BIR) annual income tax brackets prescribed under Republic Act No. 10963 (TRAIN Law) and BIR RR 2-2023 for Year-End Tax Annualization, BIR Form 2316 Certificate Generation, and BIR Alphalist Schedules 1 & 2."
      icon-class="mdi-calculator-variant-outline"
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

    <!-- Year-End Annualization & BIR Compliance Purpose Banner -->
    <div
      class="rounded-2xl border border-purple-200/70 dark:border-purple-900/60 bg-gradient-to-r from-purple-500/10 via-cyan-500/5 to-emerald-500/10 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
    >
      <div class="flex items-center gap-3">
        <div
          class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 dark:bg-purple-950/80 text-purple-600 dark:text-purple-300 border border-purple-200 dark:border-purple-800"
        >
          <i class="mdi mdi-file-certificate-outline text-xl"></i>
        </div>
        <div>
          <h4 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
            Year-End Tax Annualization Engine & Statutory Reports Scope
          </h4>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
            Drives full-year tax liability calculation, <span class="font-bold text-purple-600 dark:text-purple-400">BIR Form 2316</span> certificates, <span class="font-bold text-purple-600 dark:text-purple-400">Alphalist S1/S2</span> filings, and employee <span class="font-bold text-emerald-600 dark:text-emerald-400">Tax Refund</span> / <span class="font-bold text-amber-600 dark:text-amber-400">Collectible</span> adjustments.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <router-link
          to="/payroll/bir/bir-form-2316"
          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 transition-all"
        >
          <i class="mdi mdi-file-pdf-box text-rose-500 text-sm"></i>
          BIR 2316 Hub
        </router-link>
        <router-link
          to="/payroll/bir/schedule-1-alphalist-of-employees"
          class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 transition-all"
        >
          <i class="mdi mdi-table-account text-cyan-500 text-sm"></i>
          Alphalist S1
        </router-link>
      </div>
    </div>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Statutory Framework Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Statutory Basis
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

      <!-- Active Annual Brackets Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Annual Tax Brackets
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
          Year-End Tax & 2316 Engine
        </p>
      </div>

      <!-- Exemption Threshold Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              0% Tax Exemption Floor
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
          Zero annual tax liability threshold
        </p>
      </div>

      <!-- Top Bracket Rate Card -->
      <div
        class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Top Tier Tax Rate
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
          Applies on annual excess > ₱8M
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';
import type { BirAnnualTaxSummaryStats } from '../types/bir_annual_tax_table.types';

defineProps<{
  stats: BirAnnualTaxSummaryStats;
  formatCurrency: (val: number | null | undefined) => string;
}>();

const breadcrumbs = [
  { label: 'PAYROLL ACCESS', link: '/payroll/dashboard' },
  { label: 'Government Routines', link: '/payroll/government-routines' },
  { label: 'BIR Annual Tax Table', active: true },
];
</script>
