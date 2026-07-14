<style scoped>
.entry-card-glow:hover {
  box-shadow: 0 0 0 2px var(--card-accent-color, rgba(99, 102, 241, 0.3));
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
          <span class="text-indigo-600 dark:text-indigo-400">Adjustment Reports</span>
        </nav>
        <h1 class="text-xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
          Timesheet Adjustment Reports
        </h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Review all approved adjustment applications — shift changes, logsheet corrections, overtime filings, OB trips, and leave records.
        </p>
      </div>

      <!-- Module Count Badge -->
      <div
        class="flex items-center gap-3 self-start sm:self-auto bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 rounded-2xl px-4 py-3 shadow-sm shrink-0"
      >
        <div class="w-9 h-9 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
          <i class="mdi mdi-calendar-edit-outline text-lg"></i>
        </div>
        <div>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">{{ tkadj.length }}</p>
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-500 uppercase tracking-wider">Report Modules</p>
        </div>
      </div>
    </div>

    <!-- ── 2. Report Cards Grid ────────────────────────────────────────── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      <transition-group name="entry-card" appear>
        <router-link
          v-for="(tka, index) in tkadj"
          :key="tka.path"
          :to="tka.path"
          class="group relative flex flex-col bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 overflow-hidden no-underline entry-card-glow"
          :style="{ '--card-accent-color': tka.accentRing, 'transition-delay': `${index * 40}ms` }"
        >
          <!-- Accent top strip -->
          <div class="h-1 w-full" :class="tka.accentBar"></div>

          <div class="flex items-start gap-4 p-5">
            <!-- Icon blob -->
            <div
              class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110"
              :class="tka.iconBg"
            >
              <i :class="[tka.icon, 'text-2xl', tka.iconColor]"></i>
            </div>

            <!-- Text -->
            <div class="flex-1 min-w-0">
              <h3 class="text-sm font-black text-slate-900 dark:text-white truncate leading-snug">
                {{ tka.name }}
              </h3>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                {{ tka.description }}
              </p>
            </div>
          </div>

          <!-- Card footer link -->
          <div class="mt-auto px-5 pb-4">
            <div
              class="inline-flex items-center gap-1.5 text-[11px] font-bold transition-colors duration-150"
              :class="tka.linkColor"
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
const tkadj = [
  {
    name: 'Change Shift',
    description: 'View all approved shift change requests and their impact on scheduled working hours.',
    icon: 'mdi mdi-camera-switch-outline',
    path: '/payroll/timesheet-adjustment/change-shift',
    accentBar: 'bg-gradient-to-r from-indigo-500 to-violet-500',
    accentRing: 'rgba(99,102,241,0.35)',
    iconBg: 'bg-indigo-500/10 dark:bg-indigo-500/20',
    iconColor: 'text-indigo-600 dark:text-indigo-400',
    linkColor: 'text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300',
  },
  {
    name: 'Logsheet',
    description: 'Audit manually corrected biometric logs, missed punch corrections, and manual time entries.',
    icon: 'mdi mdi-account-edit',
    path: '/payroll/timesheet-adjustment/logsheet',
    accentBar: 'bg-gradient-to-r from-cyan-500 to-teal-500',
    accentRing: 'rgba(6,182,212,0.35)',
    iconBg: 'bg-cyan-500/10 dark:bg-cyan-500/20',
    iconColor: 'text-cyan-600 dark:text-cyan-400',
    linkColor: 'text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300',
  },
  {
    name: 'Overtime',
    description: 'Review filed overtime applications, approval status, and total rendered OT hours per employee.',
    icon: 'mdi mdi-clock-time-five',
    path: '/payroll/timesheet-adjustment/overtime',
    accentBar: 'bg-gradient-to-r from-purple-500 to-violet-500',
    accentRing: 'rgba(139,92,246,0.35)',
    iconBg: 'bg-purple-500/10 dark:bg-purple-500/20',
    iconColor: 'text-purple-600 dark:text-purple-400',
    linkColor: 'text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300',
  },
  {
    name: 'Official Business Trip',
    description: 'Track filed OB trip requests, covered dates, and their effect on attendance and time records.',
    icon: 'mdi mdi-airplane-clock',
    path: '/payroll/timesheet-adjustment/official-business-trip',
    accentBar: 'bg-gradient-to-r from-sky-500 to-blue-500',
    accentRing: 'rgba(14,165,233,0.35)',
    iconBg: 'bg-sky-500/10 dark:bg-sky-500/20',
    iconColor: 'text-sky-600 dark:text-sky-400',
    linkColor: 'text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300',
  },
  {
    name: 'Leaves',
    description: 'Monitor all approved leave applications, leave types used, and remaining entitlements per cut-off.',
    icon: 'mdi mdi-account-arrow-right-outline',
    path: '/payroll/timesheet-adjustment/leaves',
    accentBar: 'bg-gradient-to-r from-emerald-500 to-green-500',
    accentRing: 'rgba(16,185,129,0.35)',
    iconBg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
    iconColor: 'text-emerald-600 dark:text-emerald-400',
    linkColor: 'text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300',
  },
] as const;
</script>