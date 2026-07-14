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
          <span class="text-cyan-600 dark:text-cyan-400">Entries Hub</span>
        </nav>
        <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
          Payroll Entries
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Select an entry type below to manage and review payroll data inputs.
        </p>
      </div>

      <!-- Entry Count Badge -->
      <div
        class="flex items-center gap-3 self-start sm:self-auto bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl px-4 py-3 shadow-sm shrink-0"
      >
        <div class="w-9 h-9 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
          <i class="mdi mdi-view-grid-outline text-lg"></i>
        </div>
        <div>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ payentries.length }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Entry Modules</p>
        </div>
      </div>
    </div>

    <!-- ── 2. Entry Type Cards Grid ────────────────────────────────────── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      <transition-group name="entry-card" appear>
        <router-link
          v-for="(entry, index) in payentries"
          :key="entry.path"
          :to="entry.path"
          class="group relative flex flex-col bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 overflow-hidden no-underline entry-card-glow"
          :style="{ '--card-accent-color': entry.accentRing, 'transition-delay': `${index * 40}ms` }"
        >
          <!-- Accent top strip -->
          <div
            class="h-1 w-full"
            :class="entry.accentBar"
          ></div>

          <div class="flex items-start gap-4 p-5">
            <!-- Icon blob -->
            <div
              class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110"
              :class="entry.iconBg"
            >
              <i :class="[entry.icon, 'text-2xl', entry.iconColor]"></i>
            </div>

            <!-- Text content -->
            <div class="flex-1 min-w-0">
              <h3 class="text-sm font-black text-slate-900 dark:text-white truncate leading-snug">
                {{ entry.name }}
              </h3>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                {{ entry.description }}
              </p>
            </div>
          </div>

          <!-- Card footer -->
          <div class="mt-auto px-5 pb-4">
            <div
              class="inline-flex items-center gap-1.5 text-[11px] font-bold transition-colors duration-150"
              :class="entry.linkColor"
            >
              <span>Open Module</span>
              <i class="mdi mdi-arrow-right text-sm transition-transform duration-150 group-hover:translate-x-1"></i>
            </div>
          </div>
        </router-link>
      </transition-group>
    </div>

  </div>
</template>

<script setup lang="ts">
const payentries = [
  {
    name: 'Timesheet Summary',
    description: 'Review and consolidate employee attendance data into payroll-ready summaries.',
    icon: 'mdi mdi-text-box-check-outline',
    path: '/payroll/timesheet-summary',
    accentBar: 'bg-gradient-to-r from-cyan-500 to-teal-500',
    accentRing: 'rgba(6,182,212,0.35)',
    iconBg: 'bg-cyan-500/10 dark:bg-cyan-500/20',
    iconColor: 'text-cyan-600 dark:text-cyan-400',
    linkColor: 'text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300',
  },
  {
    name: 'Batch Entries',
    description: 'Import and process multiple payroll entry records in bulk via structured files.',
    icon: 'mdi mdi-file-import',
    path: '/payroll/batch-entries',
    accentBar: 'bg-gradient-to-r from-indigo-500 to-violet-500',
    accentRing: 'rgba(99,102,241,0.35)',
    iconBg: 'bg-indigo-500/10 dark:bg-indigo-500/20',
    iconColor: 'text-indigo-600 dark:text-indigo-400',
    linkColor: 'text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300',
  },
  {
    name: 'Recurring Entries',
    description: 'Manage fixed, repeating payroll line items that apply every pay cycle.',
    icon: 'mdi mdi-file-document-refresh-outline',
    path: '/payroll/recurring-entries',
    accentBar: 'bg-gradient-to-r from-teal-500 to-emerald-500',
    accentRing: 'rgba(20,184,166,0.35)',
    iconBg: 'bg-teal-500/10 dark:bg-teal-500/20',
    iconColor: 'text-teal-600 dark:text-teal-400',
    linkColor: 'text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300',
  },
  {
    name: 'Service Charge',
    description: 'Distribute and allocate collected service charges across eligible employees.',
    icon: 'mdi mdi-cash-refund',
    path: '/payroll/service-charges',
    accentBar: 'bg-gradient-to-r from-amber-500 to-orange-500',
    accentRing: 'rgba(245,158,11,0.35)',
    iconBg: 'bg-amber-500/10 dark:bg-amber-500/20',
    iconColor: 'text-amber-600 dark:text-amber-400',
    linkColor: 'text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300',
  },
  {
    name: 'Loans',
    description: 'Track and deduct employee loan amortizations across the payroll cycle.',
    icon: 'mdi mdi-cash-minus',
    path: '/payroll/loans',
    accentBar: 'bg-gradient-to-r from-rose-500 to-pink-500',
    accentRing: 'rgba(244,63,94,0.35)',
    iconBg: 'bg-rose-500/10 dark:bg-rose-500/20',
    iconColor: 'text-rose-600 dark:text-rose-400',
    linkColor: 'text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300',
  },
  {
    name: 'Bonus / Special',
    description: 'Manage one-time incentives, 13th month pay, and other special pay adjustments.',
    icon: 'mdi mdi-cash-clock',
    path: '/payroll/bonus-special',
    accentBar: 'bg-gradient-to-r from-emerald-500 to-green-500',
    accentRing: 'rgba(16,185,129,0.35)',
    iconBg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    linkColor: 'text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300',
  },
] as const;
</script>