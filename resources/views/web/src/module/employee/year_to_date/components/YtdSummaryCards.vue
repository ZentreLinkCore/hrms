<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <!-- YTD Gross Pay -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-indigo-50 dark:bg-indigo-900/10 rounded-full group-hover:scale-110 transition-transform duration-300"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-trending-up text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">YTD Gross Earnings</p>
          <p class="text-xl lg:text-22px font-black text-slate-900 dark:text-white leading-none tracking-tight tabular-nums">
            ₱{{ fmt(summary.gross) }}
          </p>
        </div>
      </div>
    </div>

    <!-- YTD Taxes Paid -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-50 dark:bg-amber-900/10 rounded-full group-hover:scale-110 transition-transform duration-300"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-percent text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">YTD Tax Withheld</p>
          <p class="text-xl lg:text-22px font-black text-slate-900 dark:text-white leading-none tracking-tight tabular-nums">
            ₱{{ fmt(summary.taxes) }}
          </p>
        </div>
      </div>
    </div>

    <!-- YTD Deductions -->
    <div class="relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 group">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-rose-55 dark:bg-rose-900/10 rounded-full group-hover:scale-110 transition-transform duration-300"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-minus-circle-outline text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">YTD Deductions & Loans</p>
          <p class="text-xl lg:text-22px font-black text-slate-900 dark:text-white leading-none tracking-tight tabular-nums">
            ₱{{ fmt(summary.deductions) }}
          </p>
        </div>
      </div>
    </div>

    <!-- YTD Net Pay -->
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 group shadow-emerald-100 dark:shadow-none">
      <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-110 transition-transform duration-300"></div>
      <div class="relative flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0 shadow-inner">
          <i class="mdi mdi-cash-multiple text-2xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[10px] font-bold text-emerald-100 uppercase tracking-wider mb-0.5">YTD Net Take-Home</p>
          <p class="text-xl lg:text-22px font-black text-white leading-none tracking-tight tabular-nums">
            ₱{{ fmt(summary.net) }}
          </p>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { fmt } from '../composables/useYearToDate';

defineProps({
  summary: {
    type: Object,
    required: true
  }
});
</script>
