<template>
  <div class="space-y-6" aria-label="Loading Manager Dashboard">
    <!-- Welcome Banner Skeleton -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs h-32 rounded-2xl p-6 flex flex-col justify-between">
      <div class="flex justify-between items-center">
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-48 rounded"></div>
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-6 w-24 rounded-full"></div>
      </div>
      <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-4 w-72 rounded"></div>
    </div>

    <!-- Alerts Banner Skeleton Placeholder -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div v-for="n in 2" :key="`alert-skel-${n}`" class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs h-20 rounded-2xl p-4 flex items-center gap-3">
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-10 w-10 rounded-xl shrink-0"></div>
        <div class="flex-1 space-y-2">
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3.5 w-32 rounded"></div>
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3 w-48 rounded"></div>
        </div>
      </div>
    </div>

    <!-- Overview KPI Cards Skeleton (4 Cards Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
      <div v-for="n in 4" :key="`kpi-skel-${n}`" class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs h-36 rounded-2xl p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3.5 w-28 rounded"></div>
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-10 w-10 rounded-xl"></div>
        </div>
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-8 w-36 rounded mt-1"></div>
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3 w-32 rounded mt-1"></div>
        <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-1.5 w-full rounded-full mt-2"></div>
      </div>
    </div>

    <!-- Main Content Layout Grid Skeleton (2 Cols Left, 1 Col Right) -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <!-- Left Column (2 Cols on XL) -->
      <div class="xl:col-span-2 space-y-6">
        <!-- Cutoff Approval Summary Chart Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1.5">
              <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-44 rounded"></div>
              <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3 w-64 rounded"></div>
            </div>
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-8 w-36 rounded-xl"></div>
          </div>
          <div class="flex items-center gap-6 pt-2">
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-10 w-28 rounded"></div>
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-10 w-28 rounded"></div>
          </div>
          <div class="h-28 bg-slate-200/70 dark:bg-slate-750 animate-pulse rounded-xl"></div>
        </div>

        <!-- Pending Approvals Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-48 rounded"></div>
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-4 w-20 rounded"></div>
          </div>
          <div class="space-y-3 pt-2">
            <div v-for="l in 3" :key="`app-skel-${l}`" class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-14 rounded-xl"></div>
          </div>
        </div>

        <!-- Team Analytics & Trends Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-36 rounded"></div>
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-7 w-48 rounded-xl"></div>
          </div>
          <div class="grid grid-cols-4 gap-3 pt-2">
            <div v-for="s in 4" :key="`stat-skel-${s}`" class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-14 rounded-xl"></div>
          </div>
          <div class="h-44 bg-slate-200/70 dark:bg-slate-750 animate-pulse rounded-xl"></div>
        </div>
      </div>

      <!-- Right Column (1 Col on XL) -->
      <div class="space-y-6">
        <!-- Quick Actions Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-4">
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-32 rounded"></div>
          <div class="grid grid-cols-2 gap-3 pt-2">
            <div v-for="q in 8" :key="`qa-skel-${q}`" class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-20 rounded-xl"></div>
          </div>
        </div>

        <!-- Team Attendance Snapshot Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-40 rounded"></div>
            <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-3.5 w-16 rounded"></div>
          </div>
          <div class="space-y-3 pt-2">
            <div v-for="d in 4" :key="`dept-skel-${d}`" class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-12 rounded-xl"></div>
          </div>
        </div>

        <!-- Attendance Watchlist Skeleton -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 shadow-xs rounded-2xl p-6 space-y-4">
          <div class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-5 w-36 rounded"></div>
          <div class="space-y-3 pt-2">
            <div v-for="w in 3" :key="`watch-skel-${w}`" class="bg-slate-200/70 dark:bg-slate-750 animate-pulse h-12 rounded-xl"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
