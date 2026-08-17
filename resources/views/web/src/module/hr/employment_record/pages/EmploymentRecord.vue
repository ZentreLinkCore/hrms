<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Header Banner -->
    <HeaderBanner
      portal="hr"
      :breadcrumbs="breadcrumbs"
      title="Employment Record Reports"
      description="Access and download report spreadsheets summarizing educational attainment, employment history, movement records, licenses, examinations, trainings, awards, and disciplinary logs."
      icon-class="mdi-folder-account-outline"
    >
      <template #actions>
        <div class="flex flex-col items-end gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30"
            >
              <i class="mdi mdi-shield-account-outline text-sm"></i>
              HR Records Portal
            </span>
            <span
              class="inline-flex items-center gap-1.5 rounded-full bg-teal-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-teal-200 backdrop-blur-sm border border-teal-500/30"
            >
              <i class="mdi mdi-account-group-outline text-sm"></i>
              All Personnel
            </span>
          </div>
          <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-xs text-slate-100 backdrop-blur-md">
            <span class="font-medium text-slate-300">Active Records:</span>
            <span class="ml-1.5 font-bold text-white">{{ reportModules.length }} Report Categories</span>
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
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Reports</p>
            <h3 class="mt-1 text-2xl font-black text-slate-900 dark:text-white">8 Modules</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/40"
          >
            <i class="mdi mdi-folder-multiple-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Personnel records repository</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Credentials &amp; Educ</p>
            <h3 class="mt-1 text-2xl font-black text-teal-600 dark:text-teal-400">3 Reports</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border border-teal-200/50 dark:border-teal-800/40"
          >
            <i class="mdi mdi-school-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Education, exams &amp; licenses</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Career &amp; Movement</p>
            <h3 class="mt-1 text-2xl font-black text-indigo-600 dark:text-indigo-400">3 Reports</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/40"
          >
            <i class="mdi mdi-briefcase-account-outline text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">History, movement &amp; trainings</p>
      </div>

      <div
        class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 shadow-sm hover:shadow-md transition-all duration-300"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Conduct &amp; Merit</p>
            <h3 class="mt-1 text-2xl font-black text-amber-600 dark:text-amber-400">2 Reports</h3>
          </div>
          <div
            class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/40"
          >
            <i class="mdi mdi-trophy-award text-2xl"></i>
          </div>
        </div>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Disciplinary logs &amp; awards</p>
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
              ? 'bg-emerald-600 text-white shadow-sm dark:bg-emerald-600'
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
          placeholder="Search employment reports..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 pl-10 pr-9 py-2 text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all duration-200"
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
    <div v-if="filteredModules.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <div
        v-for="(module, index) in filteredModules"
        :key="index"
        class="group relative flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5 shadow-sm hover:shadow-lg hover:border-emerald-500/50 dark:hover:border-emerald-500/50 hover:-translate-y-1 transition-all duration-300"
      >
        <!-- Featured Badge -->
        <div
          v-if="module.featured"
          class="absolute -top-2.5 right-4 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-emerald-600 to-teal-600 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-white shadow-md"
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
              <template v-if="module.image">
                <img :src="module.image" :alt="module.name" class="h-9 w-9 object-contain" />
              </template>
              <template v-else>
                <i :class="[module.icon, 'text-2xl']"></i>
              </template>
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
              class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors"
            >
              {{ module.name }}
            </h4>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-2">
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
            class="inline-flex w-full items-center justify-between rounded-xl bg-slate-50 dark:bg-slate-900/60 group-hover:bg-emerald-600 group-hover:text-white px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 transition-all duration-200 cursor-pointer"
          >
            <span>View Report</span>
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
      <h4 class="mt-4 text-base font-bold text-slate-900 dark:text-white">No Employment Report Found</h4>
      <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 max-w-md">
        No employment reports match your search "{{ searchQuery }}". Try clearing your search query or selecting a different category tab.
      </p>
      <button
        @click="searchQuery = ''; activeCategory = 'all'"
        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-500 transition-colors cursor-pointer"
      >
        <i class="mdi mdi-refresh"></i>
        Reset Filters
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import { useEmploymentRecord } from "../composables/useEmploymentRecord";

const breadcrumbs = [
  { label: "HR PORTAL", link: "/hr/dashboard" },
  { label: "Employment Record Reports", active: true }
];

const {
  activeCategory,
  searchQuery,
  categories,
  reportModules,
  filteredModules,
  getCategoryCount,
} = useEmploymentRecord();
</script>

<style scoped></style>