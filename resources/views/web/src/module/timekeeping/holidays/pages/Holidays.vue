<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Full-screen loading states -->
    <LoadingState :isVisible="store.isLoading.value" message="Syncing Holiday Schedules..." />

    <!-- Breadcrumb & Hero Banner Header -->
    <HolidaysHeader :store="store" />

    <!-- KPI Statistics Deck -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Holidays -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-multiselect text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.total }} <span class="text-[10px] text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Total Year Holidays
          </p>
        </div>
      </div>

      <!-- Remaining Holidays YTD -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.remaining }} <span class="text-[10px] text-slate-400 font-normal">upcoming</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Remaining Holidays
          </p>
        </div>
      </div>

      <!-- Regular Holidays count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-450 flex items-center justify-center shrink-0">
          <i class="mdi mdi-card-bulleted-settings-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.regular }} <span class="text-xs text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Regular Holidays</p>
        </div>
      </div>

      <!-- Special Holidays count -->
      <div
        class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div
          class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-calendar-heart text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
            {{ store.stats.value.special }} <span class="text-[10px] text-slate-400 font-normal">days</span>
          </p>
          <p class="text-[9px] font-black text-slate-450 uppercase tracking-widest truncate mt-0.5">Special Holidays</p>
        </div>
      </div>
    </div>

    <!-- Active Table View layout component -->
    <HolidaysList :store="store" />

    <!-- Holiday Add/Edit Modal overlay -->
    <HolidayModal :show="store.isHolidayModalOpen.value" :holiday="store.selectedHoliday.value"
      :form="store.holidayForm" :isLoading="store.isLoading.value"
      @update:show="(val) => store.isHolidayModalOpen.value = val" @submit-holiday="store.submitHoliday" />
  </div>
</template>

<script setup>
import { useHolidays } from "../composables/useHolidays";
import LoadingState from "@/src/components/LoadingState.vue";
import HolidaysHeader from "../components/HolidaysHeader.vue";
import HolidaysList from "../components/HolidaysList.vue";
import HolidayModal from "../components/HolidayModal.vue";

const store = useHolidays();
</script>