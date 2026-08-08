<template>
  <div class="animate-pulse space-y-6">
    <!-- Cutoff Status Skeleton -->
    <div class="h-28 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm">
      <div class="h-4 w-48 bg-slate-200 dark:bg-slate-700 rounded-lg mb-3"></div>
      <div class="h-6 w-3/4 bg-slate-200 dark:bg-slate-700 rounded-lg mb-3"></div>
      <div class="h-3 w-1/2 bg-slate-100 dark:bg-slate-750 rounded-lg"></div>
    </div>

    <!-- KPI Grid Skeleton -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
      <div v-for="i in 5" :key="i" class="h-24 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 shadow-sm flex flex-col justify-between">
        <div class="h-3 w-16 bg-slate-200 dark:bg-slate-700 rounded-lg"></div>
        <div class="h-7 w-12 bg-slate-300 dark:bg-slate-600 rounded-lg"></div>
      </div>
    </div>

    <!-- Main Content 3-col Grid Skeleton -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <div class="xl:col-span-2 space-y-6">
        <div class="h-44 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
        <div class="h-56 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
        <div class="h-64 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
      </div>
      <div class="space-y-6">
        <div class="h-48 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
        <div class="h-52 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
        <div class="h-48 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm"></div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Skeleton pulse placeholder for initial loading state
</script>
