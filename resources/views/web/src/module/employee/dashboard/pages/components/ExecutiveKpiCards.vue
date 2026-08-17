<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-5 mb-6 items-stretch">
    <!-- Card 1: Leave Credits Balance -->
    <article class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 shadow-sm hover:shadow-lg hover:shadow-[#CB793A]/10 hover:-translate-y-1 transition-all duration-300 group h-full flex flex-col justify-between">
      <!-- Ambient Glow -->
      <div class="absolute -top-6 -right-6 w-28 h-28 bg-teal-500/10 dark:bg-teal-500/15 rounded-full blur-2xl group-hover:scale-150 transition-transform pointer-events-none"></div>

      <div class="flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Available Leaves</span>
            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>

          <div class="flex items-baseline gap-2 mb-2">
            <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
              {{ metrics.total_leave_balance }}
            </span>
            <span class="text-xs font-bold text-slate-400">Days Left</span>
          </div>

          <!-- Mini Leave Pill Breakdown -->
          <div class="flex items-center gap-1.5 flex-wrap my-1.5">
            <span
              v-for="(item, idx) in metrics.leave_credits"
              :key="idx"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-750 text-slate-600 dark:text-slate-300"
            >
              {{ item.leavetype.split(' ')[0] }}: <strong class="text-teal-600 dark:text-teal-400">{{ item.balance }}</strong>
            </span>
          </div>
        </div>
      </div>

      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center justify-between text-xs">
        <span class="text-[11px] text-slate-400">Vacation & Sick Balances</span>
        <router-link
          to="/employee/timekeeping-applications?type=leave"
          class="font-bold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 flex items-center gap-0.5 transition-colors"
        >
          <span>Apply</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>
    </article>

    <!-- Card 2: Pending Applications Pipeline -->
    <article class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 shadow-sm hover:shadow-lg hover:shadow-[#CB793A]/10 hover:-translate-y-1 transition-all duration-300 group h-full flex flex-col justify-between">
      <!-- Ambient Glow -->
      <div class="absolute -top-6 -right-6 w-28 h-28 bg-amber-500/10 dark:bg-amber-500/15 rounded-full blur-2xl group-hover:scale-150 transition-transform pointer-events-none"></div>

      <div class="flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pending Requests</span>
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>

          <div class="flex items-baseline gap-2 mb-2">
            <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
              {{ metrics.pending_total }}
            </span>
            <span
              :class="[
                'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase',
                metrics.pending_total > 0
                  ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300'
                  : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300'
              ]"
            >
              <span v-if="metrics.pending_total > 0" class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
              {{ metrics.pending_total > 0 ? 'Under Review' : 'All Clear' }}
            </span>
          </div>

          <p class="text-xs text-slate-500 dark:text-slate-400">
            {{ metrics.approved_total }} approved &bull; {{ metrics.declined_total }} declined
          </p>
        </div>
      </div>

      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center justify-between text-xs">
        <span class="text-[11px] text-slate-400">Timekeeping Queue</span>
        <router-link
          to="/employee/application-status"
          class="font-bold text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 flex items-center gap-0.5 transition-colors"
        >
          <span>Track Status</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>
    </article>

    <!-- Card 3: Latest Net Pay (with Eye Toggle) -->
    <article class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 shadow-sm hover:shadow-lg hover:shadow-[#CB793A]/10 hover:-translate-y-1 transition-all duration-300 group h-full flex flex-col justify-between">
      <!-- Ambient Glow -->
      <div class="absolute -top-6 -right-6 w-28 h-28 bg-emerald-500/10 dark:bg-emerald-500/15 rounded-full blur-2xl group-hover:scale-150 transition-transform pointer-events-none"></div>

      <div class="flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-1.5">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Latest Net Pay</span>
              <button
                type="button"
                class="p-1 rounded-md text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-750 transition-colors"
                :title="isMasked ? 'Reveal figures' : 'Mask figures'"
                @click="toggleMask"
              >
                <svg v-if="isMasked" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
                <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </button>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>

          <div class="mb-2">
            <span class="text-xl md:text-2xl font-black text-slate-900 dark:text-white tracking-tight font-mono">
              {{ formatCurrency(latestPayslip.net_pay) }}
            </span>
          </div>

          <p class="text-[11px] text-slate-400 truncate" :title="latestPayslip.pay_period">
            Cutoff: {{ latestPayslip.pay_period }}
          </p>
        </div>
      </div>

      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center justify-between text-xs">
        <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">{{ latestPayslip.status }}</span>
        <router-link
          to="/employee/payslip"
          class="font-bold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 flex items-center gap-0.5 transition-colors"
        >
          <span>View Payslip</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>
    </article>

    <!-- Card 4: Active Company Loans -->
    <article class="relative overflow-hidden rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-5 shadow-sm hover:shadow-lg hover:shadow-[#CB793A]/10 hover:-translate-y-1 transition-all duration-300 group h-full flex flex-col justify-between">
      <!-- Ambient Glow -->
      <div class="absolute -top-6 -right-6 w-28 h-28 bg-indigo-500/10 dark:bg-indigo-500/15 rounded-full blur-2xl group-hover:scale-150 transition-transform pointer-events-none"></div>

      <div class="flex-1 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Loan Balance</span>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
            </div>
          </div>

          <div class="mb-2">
            <span class="text-xl md:text-2xl font-black text-slate-900 dark:text-white tracking-tight font-mono">
              {{ formatCurrency(metrics.active_loan_balance) }}
            </span>
          </div>

          <p class="text-xs text-slate-500 dark:text-slate-400">
            Amortization: <strong class="font-mono text-slate-700 dark:text-slate-300">{{ formatCurrency(metrics.monthly_loan_deduction) }}</strong>/mo
          </p>
        </div>
      </div>

      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center justify-between text-xs">
        <span class="text-[11px] text-slate-400">{{ metrics.active_loans_count }} active loan(s)</span>
        <router-link
          to="/employee/loans"
          class="font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 flex items-center gap-0.5 transition-colors"
        >
          <span>Ledger</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </router-link>
      </div>
    </article>
  </div>
</template>

<script setup lang="ts">
import { DashboardMetrics, LatestPayslipSummary } from '../../types/dashboard.types';
import { useDashboardPrivacy } from '../../composables/useDashboardPrivacy';

defineProps<{
  metrics: DashboardMetrics;
  latestPayslip: LatestPayslipSummary;
}>();

const { isMasked, toggleMask, formatCurrency } = useDashboardPrivacy();
</script>
