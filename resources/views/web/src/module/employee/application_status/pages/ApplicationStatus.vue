<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- LoadingState while fetching -->
    <Teleport to="body">
      <LoadingState :isVisible="isLoading" message="Loading Application Status Portal..." />
    </Teleport>

    <!-- Header Banner -->
    <HeaderBanner
      portal="employee"
      :breadcrumbs="breadcrumbs"
      title="Application Status Portal"
      description="Track and monitor the status of your filed timekeeping applications — review approval workflows, pending requests, change shift schedules, overtime claims, official business trips, and leave applications."
      icon-class="mdi-clipboard-text-clock-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-amber-300 backdrop-blur-sm border border-amber-500/30"
            >
              <i class="mdi mdi-account-check-outline text-sm"></i>
              Employee Access
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-orange-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-orange-200 backdrop-blur-sm border border-orange-500/30"
            >
              <i class="mdi mdi-calendar-check-outline text-sm"></i>
              Year 2026
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Modules:</span>
            <span class="ml-1.5 font-bold text-white">{{ statusModules.length }} Application Statuses</span>
          </div>
        </div>
      </template>
    </HeaderBanner>

    <!-- Top Metrics Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Statuses</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">5 Modules</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40"
          >
            <i class="mdi mdi-apps text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Filed application status tracking</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Shifts & Logs</p>
            <h3 class="mt-1 text-2xl font-black text-violet-600 dark:text-violet-400">Tracking</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 border border-violet-200/50 dark:border-violet-800/40"
          >
            <i class="mdi mdi-clock-edit-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs font-medium text-violet-600 dark:text-violet-400 flex items-center gap-1">
          <i class="mdi mdi-check-decagram text-sm"></i> Log sheets & change shift
        </p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Overtime & Travel</p>
            <h3 class="mt-1 text-2xl font-black text-orange-600 dark:text-orange-400">Claims</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 border border-orange-200/50 dark:border-orange-800/40"
          >
            <i class="mdi mdi-account-clock-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">OT claims & official business</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Leave Tracking</p>
            <h3 class="mt-1 text-2xl font-black text-rose-600 dark:text-rose-400">Management</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/50 dark:border-rose-800/40"
          >
            <i class="mdi mdi-calendar-minus text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Leave requests & history</p>
      </div>
    </div>

    <!-- Filter Bar & Search Container -->
    <div
      class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4"
    >
      <!-- Category Tabs -->
      <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
        <button
          v-for="cat in categories"
          :key="cat.id"
          @click="activeCategory = cat.id"
          :class="[
            'inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition-all duration-200 cursor-pointer',
            activeCategory === cat.id
              ? 'bg-amber-600 text-white shadow-sm dark:bg-amber-600'
              : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'
          ]"
        >
          <i :class="['mdi', cat.icon, 'text-sm']"></i>
          <span>{{ cat.label }}</span>
          <span
            :class="[
              'rounded-full px-2 py-0.5 text-[10px] font-black',
              activeCategory === cat.id
                ? 'bg-white/20 text-white'
                : 'bg-slate-200 dark:bg-slate-600 text-slate-700 dark:text-slate-200'
            ]"
          >
            {{ getCategoryCount(cat.id) }}
          </span>
        </button>
      </div>

      <!-- Search Input -->
      <div class="relative min-w-60 max-w-xs">
        <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search application status..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-amber-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500/20 transition-all duration-200"
        />
        <button
          v-if="searchQuery"
          @click="searchQuery = ''"
          class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <i class="mdi mdi-close-circle text-sm"></i>
        </button>
      </div>
    </div>

    <!-- Modules Grid -->
    <div v-if="filteredModules.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-5">
      <div
        v-for="(module, index) in filteredModules"
        :key="index"
        class="group relative flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-lg hover:border-amber-500/50 dark:hover:border-amber-500/50 hover:-translate-y-1 transition-all duration-300"
      >
        <!-- Featured Badge -->
        <div
          v-if="module.featured"
          class="absolute -top-2.5 right-4 inline-flex items-center gap-1 rounded-full bg-linear-to-r from-amber-500 to-orange-500 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-white shadow-md"
        >
          <i class="mdi mdi-star text-xs"></i>
          Featured
        </div>

        <div>
          <!-- Card Header & Icon -->
          <div class="flex items-start justify-between gap-4">
            <div
              :class="[
                'flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border shadow-sm group-hover:scale-105 transition-transform duration-300',
                module.colorClasses
              ]"
            >
              <i :class="[module.icon, 'text-2xl']"></i>
            </div>

            <span
              class="rounded-full bg-slate-100 dark:bg-slate-700/60 px-2.5 py-1 text-[10px] font-bold text-slate-600 dark:text-slate-300"
            >
              {{ module.categoryLabel }}
            </span>
          </div>

          <!-- Module Title & Description -->
          <div class="mt-4">
            <h4
              class="text-base font-bold text-slate-900 dark:text-white group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors"
            >
              {{ module.name }}
            </h4>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
              {{ module.description }}
            </p>
          </div>

          <!-- Feature Tags -->
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span
              v-for="(tag, tIdx) in module.tags"
              :key="tIdx"
              class="inline-flex items-center rounded-md bg-slate-100 dark:bg-slate-700/50 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60"
            >
              {{ tag }}
            </span>
          </div>
        </div>

        <!-- Launch / View Button -->
        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60">
          <router-link
            :to="module.path"
            class="inline-flex w-full items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-900/60 group-hover:bg-amber-600 group-hover:text-white px-4 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all duration-200"
          >
            <span>View Status Report</span>
            <i class="mdi mdi-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
          </router-link>
        </div>
      </div>
    </div>

    <!-- Empty Search State -->
    <div
      v-else
      class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 p-12 text-center"
    >
      <div
        class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700 text-slate-400"
      >
        <i class="mdi mdi-file-search-outline text-3xl"></i>
      </div>
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Application Status Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No application status modules match your search "{{ searchQuery }}". Try clearing your search filter or
        selecting a different category tab.
      </p>
      <button
        @click="searchQuery = ''; activeCategory = 'all'"
        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-amber-600 px-4 py-2 text-xs font-bold text-white hover:bg-amber-500 transition-colors cursor-pointer"
      >
        <i class="mdi mdi-refresh"></i>
        Reset Filters
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import LoadingState from "@/src/components/LoadingState.vue";
import { useApplicationStatus } from "../composables/useApplicationStatus";

const breadcrumbs = [
  { label: "EMPLOYEE PORTAL", link: "/employee/dashboard" },
  { label: "Application Status", active: true }
];

const {
  isLoading,
  activeCategory,
  searchQuery,
  categories,
  statusModules,
  filteredModules,
  getCategoryCount,
} = useApplicationStatus();
</script>

<style scoped></style>
