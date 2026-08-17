<template>
  <div class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700/80 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 p-4 md:p-5 shadow-sm">
    <div>
      <!-- Header -->
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-750">
        <div>
          <h3 class="text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
            <span>Quick Actions</span>
            <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-[#CB793A]/10 text-[#CB793A] dark:bg-[#E2A35A]/20 dark:text-[#E2A35A] border border-[#CB793A]/20 dark:border-[#E2A35A]/30">
              8 Fast Actions
            </span>
          </h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">1-Click self-service filings and request launchers</p>
        </div>
      </div>

      <!-- 8 Tiles Grid (All 8 visible at a glance without tab clutter) -->
      <div class="grid grid-cols-2 gap-2 mt-3">
        <router-link
          v-for="action in allTiles"
          :key="action.id"
          :to="{ path: action.path, query: action.query }"
          class="group relative flex flex-col items-start p-2.5 rounded-xl border border-slate-200/70 dark:border-slate-700/70 bg-slate-50/50 dark:bg-slate-900/30 hover:bg-white dark:hover:bg-slate-750 hover:border-[#CB793A]/50 dark:hover:border-[#E2A35A]/50 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200"
        >
          <div class="flex items-center justify-between w-full mb-1.5">
            <div
              :class="[
                'w-7 h-7 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110 shadow-xs border',
                action.bgClass,
                action.textClass
              ]"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="action.iconPath" />
              </svg>
            </div>

            <span class="text-[9px] font-extrabold uppercase tracking-wider px-1.5 py-0.2 rounded bg-slate-100 dark:bg-slate-700/60 text-slate-500 dark:text-slate-400">
              {{ action.categoryTag }}
            </span>
          </div>

          <span class="text-[11px] font-extrabold text-slate-900 dark:text-white group-hover:text-[#CB793A] dark:group-hover:text-[#E2A35A] transition-colors leading-tight">
            {{ action.title }}
          </span>
          <span class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 line-clamp-1">
            {{ action.subtitle }}
          </span>

          <!-- Hover Arrow -->
          <div class="absolute bottom-2 right-2 text-slate-300 dark:text-slate-600 opacity-0 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all duration-200">
            <svg class="w-3 h-3 text-[#CB793A] dark:text-[#E2A35A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface ActionTile {
  id: string;
  title: string;
  subtitle: string;
  categoryTag: string;
  path: string;
  query?: Record<string, string>;
  bgClass: string;
  textClass: string;
  iconPath: string;
}

const allTiles: ActionTile[] = [
  {
    id: 'leave',
    title: 'File Leave',
    subtitle: 'VL, SL & other credits',
    categoryTag: 'Leave',
    path: '/employee/timekeeping-applications',
    query: { type: 'leave' },
    bgClass: 'bg-teal-50 dark:bg-teal-950/60 border-teal-200 dark:border-teal-800/60',
    textClass: 'text-teal-600 dark:text-teal-400',
    iconPath: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'
  },
  {
    id: 'overtime',
    title: 'Apply Overtime',
    subtitle: 'Regular / Rest day OT',
    categoryTag: 'OT',
    path: '/employee/timekeeping-applications',
    query: { type: 'overtime' },
    bgClass: 'bg-amber-50 dark:bg-amber-950/60 border-amber-200 dark:border-amber-800/60',
    textClass: 'text-amber-600 dark:text-amber-400',
    iconPath: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
  },
  {
    id: 'shift',
    title: 'Change Shift',
    subtitle: 'Roster / Schedule swap',
    categoryTag: 'Shift',
    path: '/employee/timekeeping-applications',
    query: { type: 'change_shift' },
    bgClass: 'bg-blue-50 dark:bg-blue-950/60 border-blue-200 dark:border-blue-800/60',
    textClass: 'text-blue-600 dark:text-blue-400',
    iconPath: 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'
  },
  {
    id: 'logsheet',
    title: 'Log Sheet (AA)',
    subtitle: 'Missed time-in / time-out',
    categoryTag: 'Logs',
    path: '/employee/timekeeping-applications',
    query: { type: 'attendance_adjustment' },
    bgClass: 'bg-purple-50 dark:bg-purple-950/60 border-purple-200 dark:border-purple-800/60',
    textClass: 'text-purple-600 dark:text-purple-400',
    iconPath: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
  },
  {
    id: 'businesstrip',
    title: 'Business Trip (OBT)',
    subtitle: 'Official business travel',
    categoryTag: 'Travel',
    path: '/employee/timekeeping-applications',
    query: { type: 'official_business' },
    bgClass: 'bg-indigo-50 dark:bg-indigo-950/60 border-indigo-200 dark:border-indigo-800/60',
    textClass: 'text-indigo-600 dark:text-indigo-400',
    iconPath: 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
  },
  {
    id: 'benefit',
    title: 'Benefit Claim',
    subtitle: 'Medical, dental & wellness',
    categoryTag: 'Claim',
    path: '/employee/compensation-benefits',
    bgClass: 'bg-rose-50 dark:bg-rose-950/60 border-rose-200 dark:border-rose-800/60',
    textClass: 'text-rose-600 dark:text-rose-400',
    iconPath: 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'
  },
  {
    id: 'loan',
    title: 'Apply Loan',
    subtitle: 'Company emergency loan',
    categoryTag: 'Finance',
    path: '/employee/loans',
    bgClass: 'bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200 dark:border-emerald-800/60',
    textClass: 'text-emerald-600 dark:text-emerald-400',
    iconPath: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'
  },
  {
    id: 'payslip',
    title: 'Payslip & YTD',
    subtitle: 'View earnings & tax report',
    categoryTag: 'Payroll',
    path: '/employee/payslip',
    bgClass: 'bg-cyan-50 dark:bg-cyan-950/60 border-cyan-200 dark:border-cyan-800/60',
    textClass: 'text-cyan-600 dark:text-cyan-400',
    iconPath: 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
  }
];
</script>
