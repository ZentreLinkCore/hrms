<template>
  <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 md:p-6 shadow-sm">
    <!-- Header Row -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-750">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-black shadow-inner">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
        <div>
          <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Earnings & Annual YTD Progress</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Summary of latest payslip disbursement and annual cumulative earnings</p>
        </div>
      </div>

      <!-- Masking Button -->
      <button
        type="button"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl border border-slate-200/80 dark:border-slate-750 bg-slate-50 dark:bg-slate-900/40 text-slate-600 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 hover:border-[#CB793A]/50 dark:hover:border-[#E2A35A]/50 transition-colors shadow-sm"
        @click="toggleMask"
      >
        <svg v-if="isMasked" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
        </svg>
        <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <span>{{ isMasked ? 'Reveal Figures' : 'Mask Figures' }}</span>
      </button>
    </div>

    <!-- 2 Column Financial Split -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
      <!-- Left: Latest Payslip Snapshot -->
      <div class="p-4 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-750 flex flex-col justify-between hover:border-emerald-500/30 transition-colors">
        <div>
          <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-200/60 dark:border-slate-750">
            <div>
              <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Latest Processed Payslip</span>
              <p class="text-xs font-extrabold text-slate-900 dark:text-white">{{ latestPayslip.pay_period }}</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
              {{ latestPayslip.status }}
            </span>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
              <span>Gross Earnings</span>
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ formatCurrency(latestPayslip.gross_pay) }}</span>
            </div>
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
              <span>Statutory & Loan Deductions</span>
              <span class="font-mono font-bold text-rose-600 dark:text-rose-400">-{{ formatCurrency(latestPayslip.deductions) }}</span>
            </div>

            <!-- Spotlight Take-Home Pay Pill -->
            <div class="p-3 rounded-xl bg-gradient-to-r from-emerald-500/10 via-emerald-500/5 to-transparent border border-emerald-200/70 dark:border-emerald-900/40 flex items-center justify-between">
              <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 dark:text-emerald-300">Take-Home Pay</span>
                <p class="text-lg font-black text-emerald-700 dark:text-emerald-300 font-mono tracking-tight">{{ formatCurrency(latestPayslip.net_pay) }}</p>
              </div>
              <span class="text-[10px] text-slate-400 font-medium">Disbursed on {{ latestPayslip.paydate }}</span>
            </div>
          </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-slate-750 flex items-center justify-between text-xs">
          <span class="text-[11px] text-slate-400">Basic: {{ formatCurrency(latestPayslip.basic_salary) }}</span>
          <router-link
            to="/employee/payslip"
            class="font-extrabold text-emerald-600 dark:text-emerald-400 hover:underline flex items-center gap-1"
          >
            <span>View Full Slip</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </router-link>
        </div>
      </div>

      <!-- Right: Year-to-Date (YTD) Summary -->
      <div class="p-4 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-750 flex flex-col justify-between hover:border-[#CB793A]/30 transition-colors">
        <div>
          <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-200/60 dark:border-slate-750">
            <div>
              <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Year-to-Date (YTD) Accumulation</span>
              <p class="text-xs font-extrabold text-slate-900 dark:text-white">Annual Calendar Year {{ ytdSummary.year }}</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#CB793A]/15 text-[#CB793A] dark:bg-[#E2A35A]/20 dark:text-[#E2A35A] border border-[#CB793A]/20 dark:border-[#E2A35A]/30">
              Taxable & 13th
            </span>
          </div>

          <div class="space-y-2.5 text-xs">
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
              <span>Cumulative Gross Income</span>
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ formatCurrency(ytdSummary.gross_earnings) }}</span>
            </div>
            <div class="flex items-center justify-between text-slate-600 dark:text-slate-400">
              <span>Total Withholding Tax Paid</span>
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">{{ formatCurrency(ytdSummary.total_tax_withheld) }}</span>
            </div>

            <!-- Spotlight 13th Month Accrual -->
            <div class="p-3 rounded-xl bg-gradient-to-r from-teal-500/10 via-teal-500/5 to-transparent border border-teal-200/70 dark:border-teal-900/40 flex items-center justify-between">
              <div>
                <div class="flex items-center gap-1">
                  <span class="text-[10px] font-bold uppercase tracking-wider text-teal-800 dark:text-teal-300">Est. 13th Month Accrual</span>
                </div>
                <p class="text-lg font-black text-teal-700 dark:text-teal-300 font-mono tracking-tight">{{ formatCurrency(ytdSummary.thirteenth_month_accrued) }}</p>
              </div>
              <span class="text-[10px] text-slate-400 font-medium">Accumulated YTD</span>
            </div>
          </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-slate-750 flex items-center justify-between text-xs">
          <span class="text-[11px] text-slate-400">SSS, PhilHealth, Pag-IBIG</span>
          <router-link
            to="/employee/year-to-date"
            class="font-extrabold text-[#CB793A] dark:text-[#E2A35A] hover:underline flex items-center gap-1"
          >
            <span>Open YTD Report</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { LatestPayslipSummary, YtdFinancialSummary } from '../../types/dashboard.types';
import { useDashboardPrivacy } from '../../composables/useDashboardPrivacy';

defineProps<{
  latestPayslip: LatestPayslipSummary;
  ytdSummary: YtdFinancialSummary;
}>();

const { isMasked, toggleMask, formatCurrency } = useDashboardPrivacy();
</script>
