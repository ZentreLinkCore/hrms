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

      <!-- 8 Tiles Grid (Matches Mobile App Items with Descriptive Subtitles) -->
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

// Exactly matches Mobile App items & icons with rich descriptive subtitles
const allTiles: ActionTile[] = [
  {
    id: 'leave',
    title: 'File Leave',
    subtitle: 'VL, SL & other credits',
    categoryTag: 'Leave',
    path: '/employee/timekeeping-applications',
    query: { type: 'leave' },
    bgClass: 'bg-blue-50 dark:bg-blue-950/60 border-blue-200 dark:border-blue-800/60',
    textClass: 'text-blue-600 dark:text-blue-400',
    // Calendar Icon
    iconPath: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'
  },
  {
    id: 'overtime',
    title: 'Apply Overtime',
    subtitle: 'Regular & rest day OT',
    categoryTag: 'OT',
    path: '/employee/timekeeping-applications',
    query: { type: 'overtime' },
    bgClass: 'bg-amber-50 dark:bg-amber-950/60 border-amber-200 dark:border-amber-800/60',
    textClass: 'text-amber-600 dark:text-amber-400',
    // Clock Icon
    iconPath: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
  },
  {
    id: 'payslip',
    title: 'Payslip & YTD',
    subtitle: 'View earnings & tax report',
    categoryTag: 'Payroll',
    path: '/employee/payslip',
    bgClass: 'bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200 dark:border-emerald-800/60',
    textClass: 'text-emerald-600 dark:text-emerald-400',
    // Wallet Icon
    iconPath: 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'
  },
  {
    id: 'history',
    title: 'Attendance History',
    subtitle: 'Logs & daily time records',
    categoryTag: 'History',
    path: '/employee/timesheet-details',
    bgClass: 'bg-rose-50 dark:bg-rose-950/60 border-rose-200 dark:border-rose-800/60',
    textClass: 'text-rose-600 dark:text-rose-400',
    // RotateCcw / History Icon
    iconPath: 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'
  },
  {
    id: 'status',
    title: 'Application Status',
    subtitle: 'Track approval progress',
    categoryTag: 'Status',
    path: '/employee/application-status',
    bgClass: 'bg-purple-50 dark:bg-purple-950/60 border-purple-200 dark:border-purple-800/60',
    textClass: 'text-purple-600 dark:text-purple-400',
    // List / ClipboardList Icon
    iconPath: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'
  },
  {
    id: 'calendar',
    title: 'Work Calendar',
    subtitle: 'Shift schedule & roster',
    categoryTag: 'Schedule',
    path: '/employee/calendar',
    bgClass: 'bg-teal-50 dark:bg-teal-950/60 border-teal-200 dark:border-teal-800/60',
    textClass: 'text-teal-600 dark:text-teal-400',
    // CalendarDays Icon
    iconPath: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM9 14h.01M12 14h.01M15 14h.01M9 17h.01M12 17h.01M15 17h.01'
  },
  {
    id: 'loans',
    title: 'Loans & Ledgers',
    subtitle: 'View active loan balances',
    categoryTag: 'Finance',
    path: '/employee/loans',
    bgClass: 'bg-orange-50 dark:bg-orange-950/60 border-orange-200 dark:border-orange-800/60',
    textClass: 'text-orange-600 dark:text-orange-400',
    // CreditCard Icon
    iconPath: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'
  },
  {
    id: 'holidays',
    title: 'Upcoming Holidays',
    subtitle: 'Philippine regular & special',
    categoryTag: 'Holidays',
    path: '/employee/announcement',
    query: { tab: 'holidays' },
    bgClass: 'bg-pink-50 dark:bg-pink-950/60 border-pink-200 dark:border-pink-800/60',
    textClass: 'text-pink-600 dark:text-pink-400',
    // Sun / Holidays Icon
    iconPath: 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z'
  }
];
</script>
