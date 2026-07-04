<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeper\'s Access' },
      { label: 'Holidays' }
    ]"
    title="Holiday Management"
    description="Configure national, regional, and company holidays. Setup custom premium wage rates and multi-holiday calendar structures for accurate automated payroll processing."
    icon-class="mdi-calendar-star"
  >
    <template #actions>
      <!-- Import button -->
      <button 
        type="button"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-slate-700 hover:text-blue-600 bg-white hover:bg-blue-50 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
        :disabled="store.isImporting.value"
        @click="store.importHolidaysList"
      >
        <i v-if="store.isImporting.value" class="mdi mdi-loading mdi-spin text-sm"></i>
        <i v-else class="mdi mdi-cloud-download-outline text-sm"></i>
        <span>Import Defaults</span>
      </button>

      <!-- Add Button -->
      <button 
        type="button"
        class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-lg shadow-blue-500/25 border border-blue-400/20 transition-all duration-200 cursor-pointer"
        @click="store.openAddModal"
      >
        <i class="mdi mdi-plus-thick text-sm"></i>
        <span>Add Holiday</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
