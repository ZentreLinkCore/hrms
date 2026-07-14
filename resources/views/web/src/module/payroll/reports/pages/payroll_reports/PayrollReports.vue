<style scoped>
.entry-card-glow:hover {
  box-shadow: 0 0 0 2px var(--card-accent-color, rgba(6, 182, 212, 0.3));
}

.entry-card-enter-active {
  transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

.entry-card-enter-from {
  opacity: 0;
  transform: translateY(12px) scale(0.97);
}
</style>

<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none bg-slate-50/70 dark:bg-slate-950/40">

    <!-- ── 1. Header Banner ──────────────────────────────────────────────── -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-1.5 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">
          <span>Payroll Access</span>
          <i class="mdi mdi-chevron-right text-base leading-none"></i>
          <span>Reports</span>
          <i class="mdi mdi-chevron-right text-base leading-none"></i>
          <span class="text-cyan-600 dark:text-cyan-400">Payroll Reports</span>
        </nav>
        <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
          Payroll Reports
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Access payslips, salary summaries, year-to-date records, and 13th month computations.
        </p>
      </div>

      <!-- Module Count Badge -->
      <div
        class="flex items-center gap-3 self-start sm:self-auto bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl px-4 py-3 shadow-sm shrink-0"
      >
        <div class="w-9 h-9 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
          <i class="mdi mdi-chart-bar text-lg"></i>
        </div>
        <div>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ payreports.length }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Report Modules</p>
        </div>
      </div>
    </div>

    <!-- ── 2. Report Cards Grid ────────────────────────────────────────── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      <transition-group name="entry-card" appear>
        <router-link
          v-for="(pr, index) in payreports"
          :key="pr.path"
          :to="pr.path"
          class="group relative flex flex-col bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 overflow-hidden no-underline entry-card-glow"
          :style="{ '--card-accent-color': pr.accentRing, 'transition-delay': `${index * 40}ms` }"
        >
          <!-- Accent top strip -->
          <div class="h-1 w-full" :class="pr.accentBar"></div>

          <div class="flex items-start gap-4 p-5">
            <!-- Icon blob -->
            <div
              class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110"
              :class="pr.iconBg"
            >
              <i :class="[pr.icon, 'text-2xl', pr.iconColor]"></i>
            </div>

            <!-- Text -->
            <div class="flex-1 min-w-0">
              <h3 class="text-sm font-black text-slate-900 dark:text-white truncate leading-snug">
                {{ pr.name }}
              </h3>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                {{ pr.description }}
              </p>
            </div>
          </div>

          <!-- Card footer link -->
          <div class="mt-auto px-5 pb-4">
            <div
              class="inline-flex items-center gap-1.5 text-[11px] font-bold transition-colors duration-150"
              :class="pr.linkColor"
            >
              <span>View Report</span>
              <i class="mdi mdi-arrow-right text-sm transition-transform duration-150 group-hover:translate-x-1"></i>
            </div>
          </div>
        </router-link>
      </transition-group>
    </div>

  </div>
</template>

<script setup lang="ts">
const payreports = [
  {
    name: 'Payroll Summary',
    description: 'Consolidated gross pay, deductions, and net pay register for all employees in a given cutoff period.',
    icon: 'mdi mdi-finance',
    path: '/payroll/payroll-reports/payroll-summary',
    accentBar: 'bg-gradient-to-r from-cyan-500 to-teal-500',
    accentRing: 'rgba(6,182,212,0.35)',
    iconBg: 'bg-cyan-500/10 dark:bg-cyan-500/20',
    iconColor: 'text-cyan-600 dark:text-cyan-400',
    linkColor: 'text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300',
  },
  {
    name: 'Payslip',
    description: 'Generate and view individual employee payslips with full earnings and deduction line-item breakdowns.',
    icon: 'mdi mdi-file-eye',
    path: '/payroll/payroll-reports/payslip',
    accentBar: 'bg-gradient-to-r from-emerald-500 to-green-500',
    accentRing: 'rgba(16,185,129,0.35)',
    iconBg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    linkColor: 'text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300',
  },
  {
    name: 'YTD Report',
    description: 'Year-to-date earnings and deduction totals per employee, useful for compliance and tax filing.',
    icon: 'mdi mdi-file-table-outline',
    path: '/payroll/payroll-reports/ytd-report',
    accentBar: 'bg-gradient-to-r from-indigo-500 to-violet-500',
    accentRing: 'rgba(99,102,241,0.35)',
    iconBg: 'bg-indigo-500/10 dark:bg-indigo-500/20',
    iconColor: 'text-indigo-600 dark:text-indigo-400',
    linkColor: 'text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300',
  },
  {
    name: '13th Month Pro-rate',
    description: 'Compute pro-rated 13th month pay per employee based on actual months of service rendered.',
    icon: 'mdi mdi-calendar-month',
    path: '/payroll/payroll-reports/13th-month-pro-rate',
    accentBar: 'bg-gradient-to-r from-amber-500 to-orange-500',
    accentRing: 'rgba(245,158,11,0.35)',
    iconBg: 'bg-amber-500/10 dark:bg-amber-500/20',
    iconColor: 'text-amber-600 dark:text-amber-400',
    linkColor: 'text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300',
  },
] as const;
</script>