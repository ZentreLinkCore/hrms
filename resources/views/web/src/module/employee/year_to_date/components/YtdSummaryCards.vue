<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
    
    <!-- YTD Gross Earnings -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-[#CB793A]/5 dark:bg-[#CB793A]/10 rounded-full group-hover:scale-110 transition-transform duration-300 pointer-events-none"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#CB793A]/10 dark:bg-[#CB793A]/20 text-[#9C5A22] dark:text-[#E2A35A] flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-trending-up text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">YTD Gross Earnings</p>
          <p class="text-xl lg:text-2xl font-black text-slate-900 dark:text-white leading-tight tracking-tight tabular-nums truncate">
            ₱{{ fmt(summary.gross) }}
          </p>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">Basic + allowances & bonus</p>
        </div>
      </div>
    </div>

    <!-- YTD Taxes Paid -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-rose-500/5 dark:bg-rose-500/10 rounded-full group-hover:scale-110 transition-transform duration-300 pointer-events-none"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-file-percent-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">YTD Tax Withheld (BIR)</p>
          <p class="text-xl lg:text-2xl font-black text-slate-900 dark:text-white leading-tight tracking-tight tabular-nums truncate">
            ₱{{ fmt(summary.taxes) }}
          </p>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">Withholding compensation tax</p>
        </div>
      </div>
    </div>

    <!-- YTD Statutory Contributions & Deductions -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 p-5 shadow-xs hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-500/5 dark:bg-blue-500/10 rounded-full group-hover:scale-110 transition-transform duration-300 pointer-events-none"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-shield-account-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">Statutory & Loans</p>
          <p class="text-xl lg:text-2xl font-black text-slate-900 dark:text-white leading-tight tracking-tight tabular-nums truncate">
            ₱{{ fmt(summary.sss + summary.philhealth + summary.pagibig + summary.loans) }}
          </p>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">SSS, PHIC, HDMF & Loans</p>
        </div>
      </div>
    </div>

    <!-- YTD Net Pay Take-Home -->
    <div class="relative overflow-hidden bg-gradient-to-br from-[#9C5A22] via-[#CB793A] to-[#E2A35A] rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 group shadow-amber-900/10 dark:shadow-none">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform duration-300 pointer-events-none"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-cash-multiple text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-amber-100 uppercase tracking-wider mb-0.5">YTD Net Take-Home</p>
          <p class="text-xl lg:text-2xl font-black text-white leading-tight tracking-tight tabular-nums truncate">
            ₱{{ fmt(summary.net) }}
          </p>
          <p class="text-[10px] text-amber-100/90 font-medium mt-0.5">Actual released take-home</p>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import type { YtdSummary } from '../types/types.year_to_date';
import { fmt } from '../utils/year_to_date.utils';

defineProps<{
  summary: YtdSummary;
}>();
</script>
