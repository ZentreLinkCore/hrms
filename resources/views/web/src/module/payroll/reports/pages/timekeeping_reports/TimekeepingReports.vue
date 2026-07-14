<style scoped>
.entry-card-glow:hover {
  box-shadow: 0 0 0 2px var(--card-accent-color, rgba(20, 184, 166, 0.3));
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
          <span class="text-teal-600 dark:text-teal-400">Timekeeping Reports</span>
        </nav>
        <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
          Timekeeping Reports
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Access payroll-side timekeeping analytics — leave usage, overtime, absences, tardiness, and more.
        </p>
      </div>

      <!-- Module Count Badge -->
      <div
        class="flex items-center gap-3 self-start sm:self-auto bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl px-4 py-3 shadow-sm shrink-0"
      >
        <div class="w-9 h-9 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center">
          <i class="mdi mdi-chart-box-multiple-outline text-lg"></i>
        </div>
        <div>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ tkreports.length }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Report Modules</p>
        </div>
      </div>
    </div>

    <!-- ── 2. Report Cards Grid ────────────────────────────────────────── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      <transition-group name="entry-card" appear>
        <router-link
          v-for="(tkr, index) in tkreports"
          :key="tkr.path"
          :to="tkr.path"
          class="group relative flex flex-col bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 overflow-hidden no-underline entry-card-glow"
          :style="{ '--card-accent-color': tkr.accentRing, 'transition-delay': `${index * 40}ms` }"
        >
          <!-- Accent top strip -->
          <div class="h-1 w-full" :class="tkr.accentBar"></div>

          <div class="flex items-start gap-4 p-5">
            <!-- Icon blob -->
            <div
              class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110"
              :class="tkr.iconBg"
            >
              <i :class="[tkr.icon, 'text-2xl', tkr.iconColor]"></i>
            </div>

            <!-- Text -->
            <div class="flex-1 min-w-0">
              <h3 class="text-sm font-black text-slate-900 dark:text-white truncate leading-snug">
                {{ tkr.name }}
              </h3>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                {{ tkr.description }}
              </p>
            </div>
          </div>

          <!-- Card footer link -->
          <div class="mt-auto px-5 pb-4">
            <div
              class="inline-flex items-center gap-1.5 text-[11px] font-bold transition-colors duration-150"
              :class="tkr.linkColor"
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
const tkreports = [
  {
    name: 'Leave Usage',
    description: 'Track approved leave applications, leave type distributions, and remaining leave balances per employee.',
    icon: 'mdi mdi-account-arrow-right',
    path: 'timekeeping-reports/leave-usage',
    accentBar: 'bg-gradient-to-r from-teal-500 to-emerald-500',
    accentRing: 'rgba(20,184,166,0.35)',
    iconBg: 'bg-teal-500/10 dark:bg-teal-500/20',
    iconColor: 'text-teal-600 dark:text-teal-400',
    linkColor: 'text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300',
  },
  {
    name: 'Overtime',
    description: 'Audit pre-approved overtime hours, regular OT, holiday OT, and rest day OT computations per pay period.',
    icon: 'mdi mdi-sort-clock-descending',
    path: 'timekeeping-reports/overtime',
    accentBar: 'bg-gradient-to-r from-purple-500 to-violet-500',
    accentRing: 'rgba(139,92,246,0.35)',
    iconBg: 'bg-purple-500/10 dark:bg-purple-500/20',
    iconColor: 'text-purple-600 dark:text-purple-400',
    linkColor: 'text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300',
  },
  {
    name: 'Night Differential',
    description: 'Monitor shifts within night differential schedules and their associated pay premium credits.',
    icon: 'mdi mdi-timer-settings-outline',
    path: 'timekeeping-reports/night-differential',
    accentBar: 'bg-gradient-to-r from-sky-500 to-cyan-500',
    accentRing: 'rgba(14,165,233,0.35)',
    iconBg: 'bg-sky-500/10 dark:bg-sky-500/20',
    iconColor: 'text-sky-600 dark:text-sky-400',
    linkColor: 'text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300',
  },
  {
    name: 'Absences',
    description: 'View unexcused absences, missing shift logs, and unpaid day totals for the selected pay period.',
    icon: 'mdi mdi-account-minus',
    path: 'timekeeping-reports/absences',
    accentBar: 'bg-gradient-to-r from-rose-500 to-pink-500',
    accentRing: 'rgba(244,63,94,0.35)',
    iconBg: 'bg-rose-500/10 dark:bg-rose-500/20',
    iconColor: 'text-rose-600 dark:text-rose-400',
    linkColor: 'text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300',
  },
  {
    name: 'Tardiness',
    description: 'Review late clock-in instances, cumulative late minutes, and tardiness frequency across cutoff periods.',
    icon: 'mdi mdi-account-alert-outline',
    path: 'timekeeping-reports/tardiness',
    accentBar: 'bg-gradient-to-r from-amber-500 to-orange-500',
    accentRing: 'rgba(245,158,11,0.35)',
    iconBg: 'bg-amber-500/10 dark:bg-amber-500/20',
    iconColor: 'text-amber-600 dark:text-amber-400',
    linkColor: 'text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300',
  },
  {
    name: 'Undertime',
    description: 'Track early check-out records and shifts that ended before the scheduled end time.',
    icon: 'mdi mdi-account-convert',
    path: 'timekeeping-reports/undertime',
    accentBar: 'bg-gradient-to-r from-orange-500 to-red-500',
    accentRing: 'rgba(249,115,22,0.35)',
    iconBg: 'bg-orange-500/10 dark:bg-orange-500/20',
    iconColor: 'text-orange-600 dark:text-orange-400',
    linkColor: 'text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300',
  },
] as const;
</script>