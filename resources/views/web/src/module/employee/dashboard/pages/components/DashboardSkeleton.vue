<template>
  <div class="space-y-6 animate-pulse" aria-label="Loading dashboard content">
    <!-- Header Banner Skeleton -->
    <div class="h-40 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700"></div>

    <!-- 4x KPI Cards Skeleton -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-5">
      <div v-for="i in 4" :key="i" class="h-36 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 flex flex-col justify-between">
        <div class="flex justify-between">
          <div class="space-y-2">
            <div class="h-3 w-20 bg-slate-300 dark:bg-slate-700 rounded"></div>
            <div class="h-8 w-28 bg-slate-300 dark:bg-slate-700 rounded-lg"></div>
          </div>
          <div class="w-11 h-11 bg-slate-300 dark:bg-slate-700 rounded-xl"></div>
        </div>
        <div class="h-4 w-full bg-slate-300/60 dark:bg-slate-700/60 rounded"></div>
      </div>
    </div>

    <!-- Row 1: Attendance Card + Announcements Banner Skeleton (Side by Side) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <!-- Attendance Card Skeleton (7 cols) -->
      <div class="lg:col-span-7 h-64 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
        <div class="flex justify-between">
          <div class="h-5 w-48 bg-slate-300 dark:bg-slate-700 rounded"></div>
          <div class="h-5 w-24 bg-slate-300 dark:bg-slate-700 rounded"></div>
        </div>
        <div class="grid grid-cols-3 gap-4">
          <div v-for="j in 3" :key="j" class="h-20 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
        </div>
        <div class="h-3 bg-slate-300/60 dark:bg-slate-700/60 rounded-full"></div>
      </div>

      <!-- Announcements Banner Carousel Skeleton (5 cols) -->
      <div class="lg:col-span-5 h-64 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 space-y-3 flex flex-col justify-between">
        <div class="flex justify-between items-center">
          <div class="h-5 w-40 bg-slate-300 dark:bg-slate-700 rounded"></div>
          <div class="h-4 w-16 bg-slate-300 dark:bg-slate-700 rounded"></div>
        </div>
        <div class="h-36 bg-slate-300/60 dark:bg-slate-700/60 rounded-2xl"></div>
        <div class="flex justify-center gap-1.5">
          <div v-for="d in 3" :key="d" class="h-1.5 w-3 bg-slate-300 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>
    </div>

    <!-- Row 2: Lower 12-Column Grid Skeleton (8 cols Left / 4 cols Right) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
      <!-- Left Column (8 cols) -->
      <div class="xl:col-span-8 space-y-6">
        <!-- Recent Applications Skeleton -->
        <div class="h-80 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
          <div class="flex justify-between">
            <div class="h-5 w-40 bg-slate-300 dark:bg-slate-700 rounded"></div>
            <div class="h-8 w-60 bg-slate-300 dark:bg-slate-700 rounded-xl"></div>
          </div>
          <div class="space-y-3 pt-2">
            <div v-for="k in 4" :key="k" class="h-12 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
          </div>
        </div>

        <!-- Financials Skeleton -->
        <div class="h-64 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
          <div class="h-5 w-44 bg-slate-300 dark:bg-slate-700 rounded"></div>
          <div class="grid grid-cols-2 gap-4">
            <div class="h-40 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
            <div class="h-40 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
          </div>
        </div>
      </div>

      <!-- Right Column (4 cols) -->
      <div class="xl:col-span-4 space-y-6">
        <!-- Quick Actions Skeleton -->
        <div class="h-72 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-3">
          <div class="h-5 w-32 bg-slate-300 dark:bg-slate-700 rounded"></div>
          <div class="grid grid-cols-2 gap-2.5">
            <div v-for="m in 6" :key="m" class="h-16 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
          </div>
        </div>

        <!-- Schedule Skeleton -->
        <div class="h-56 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-3">
          <div class="h-5 w-36 bg-slate-300 dark:bg-slate-700 rounded"></div>
          <div class="grid grid-cols-7 gap-1.5">
            <div v-for="n in 7" :key="n" class="h-20 bg-slate-300/60 dark:bg-slate-700/60 rounded-xl"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Visual loading skeleton matching the 12-column layout
</script>
