<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 md:p-6 shadow-sm">
    <!-- Header with Search and Category Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
      <div>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
          <svg class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
          Payroll Quick Actions & Sub-Modules
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Access core payroll processing workflows, reports, entry adjustments, and government routines in 1 click.
        </p>
      </div>

      <!-- Search Input -->
      <div class="relative w-full sm:w-64">
        <input
          v-model="searchQueryModel"
          type="text"
          placeholder="Search payroll modules…"
          class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-cyan-500 dark:focus:ring-cyan-400 transition-colors"
        />
        <svg class="w-4 h-4 text-slate-400 dark:text-slate-500 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </div>

    <!-- Category Pills -->
    <div class="flex items-center gap-1.5 overflow-x-auto pb-3 mb-5 border-b border-slate-100 dark:border-slate-700/60 no-scrollbar">
      <button
        v-for="cat in categories"
        :key="cat"
        type="button"
        class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-all duration-150"
        :class="[
          selectedCategoryModel === cat
            ? 'bg-cyan-600 text-white shadow-sm'
            : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
        ]"
        @click="selectedCategoryModel = cat"
      >
        {{ cat }}
      </button>
    </div>

    <!-- Quick Action Cards Grid -->
    <div v-if="filteredActions.length > 0" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5">
      <router-link
        v-for="action in filteredActions"
        :key="action.id"
        :to="{ name: action.routeName }"
        class="group p-4 rounded-xl border border-slate-200/60 dark:border-slate-700/70 bg-white dark:bg-slate-800/80 hover:bg-cyan-50/40 dark:hover:bg-cyan-950/20 hover:border-cyan-300 dark:hover:border-cyan-700 transition-all duration-200 flex items-start gap-3.5 relative overflow-hidden"
      >
        <div
          class="p-2.5 rounded-lg shrink-0 transition-colors"
          :class="[
            action.isPrimary
              ? 'bg-cyan-600 text-white shadow-sm group-hover:bg-cyan-700'
              : 'bg-slate-100 dark:bg-slate-700/80 text-slate-700 dark:text-slate-200 group-hover:bg-cyan-100 dark:group-hover:bg-cyan-900/60 group-hover:text-cyan-700 dark:group-hover:text-cyan-300'
          ]"
        >
          <!-- Dynamic Icon rendering based on name -->
          <svg v-if="action.icon === 'play-circle'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="action.icon === 'refresh-cw'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          <svg v-else-if="action.icon === 'file-text'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <svg v-else-if="action.icon === 'credit-card'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <svg v-else-if="action.icon === 'bar-chart-2'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 20V10m-6 10V4M6 20v-6" />
          </svg>
          <svg v-else-if="action.icon === 'edit-3'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          <svg v-else-if="action.icon === 'layers'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
          <svg v-else-if="action.icon === 'shield'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
          </svg>
          <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </div>

        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1">
            <h3 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors truncate">
              {{ action.label }}
            </h3>
            <span
              v-if="action.badge"
              class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 shrink-0"
            >
              {{ action.badge }}
            </span>
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-2 leading-snug">
            {{ action.description }}
          </p>
        </div>
      </router-link>
    </div>

    <!-- Empty Search State -->
    <EmptyState
      v-else
      title="No Matching Actions"
      description="No payroll sub-modules match your current search query or category filter."
      icon="mdi mdi-magnify-remove-outline"
    />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { QuickActionItem } from '../types/types.dashboard';

const props = defineProps<{
  filteredActions: QuickActionItem[];
  categories: string[];
  searchQuery: string;
  selectedCategory: string;
}>();

const emit = defineEmits<{
  (e: 'update:searchQuery', value: string): void;
  (e: 'update:selectedCategory', value: string): void;
}>();

const searchQueryModel = computed({
  get: () => props.searchQuery,
  set: (val: string) => emit('update:searchQuery', val)
});

const selectedCategoryModel = computed({
  get: () => props.selectedCategory,
  set: (val: string) => emit('update:selectedCategory', val)
});
</script>
