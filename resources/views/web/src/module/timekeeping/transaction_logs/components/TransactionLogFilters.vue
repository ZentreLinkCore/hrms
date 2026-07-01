<template>
  <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm no-print">
    <div class="flex flex-col xl:flex-row gap-4 items-center justify-between">
      <!-- In-line Filters Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 w-full xl:w-auto xl:flex-1">
        <!-- Search Keyword -->
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
          <input 
            v-model="store.filter.action" 
            type="text" 
            placeholder="Search action or creator..." 
            class="w-full pl-10 pr-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors"
          />
        </div>

        <!-- Module Category Select -->
        <div>
          <select 
            v-model="store.filter.module" 
            class="w-full px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-855 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors cursor-pointer"
          >
            <option value="All">All Modules</option>
            <option value="Timesheet Processing">Timesheet Processing</option>
            <option value="Timesheet Adjustment">Timesheet Adjustment</option>
            <option value="Leave Records">Leave Records</option>
            <option value="Timesheet Closing">Timesheet Closing</option>
            <option value="Biometric Sync">Biometric Sync</option>
          </select>
        </div>

        <!-- Date From -->
        <div class="relative">
          <input 
            v-model="store.filter.datefrom" 
            type="date"
            class="w-full px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-850 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors"
            placeholder="Date From"
          />
        </div>

        <!-- Date To -->
        <div class="relative">
          <input 
            v-model="store.filter.dateto" 
            type="date"
            class="w-full px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900 text-slate-850 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 dark:focus:border-blue-400 transition-colors"
            placeholder="Date To"
          />
        </div>
      </div>

      <!-- Action Area -->
      <div class="flex items-center gap-3 w-full xl:w-auto justify-end">
        <!-- View toggler -->
        <div class="flex items-center gap-1 border border-slate-200 dark:border-slate-700 rounded-xl p-1 bg-slate-50/50 dark:bg-slate-900">
          <button 
            type="button" 
            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-150 cursor-pointer"
            :class="store.viewMode.value === 'table' 
              ? 'bg-blue-600 text-white shadow-sm' 
              : 'text-slate-400 dark:text-slate-500 hover:text-slate-750 dark:hover:text-slate-350'"
            @click="store.viewMode.value = 'table'"
            title="List Table View"
          >
            <i class="mdi mdi-view-list text-lg"></i>
          </button>
          <button 
            type="button" 
            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-150 cursor-pointer"
            :class="store.viewMode.value === 'grid' 
              ? 'bg-blue-600 text-white shadow-sm' 
              : 'text-slate-400 dark:text-slate-500 hover:text-slate-750 dark:hover:text-slate-350'"
            @click="store.viewMode.value = 'grid'"
            title="Grid Cards View"
          >
            <i class="mdi mdi-view-grid text-lg"></i>
          </button>
        </div>

        <!-- Reset Button -->
        <button 
          type="button"
          class="flex items-center gap-1 px-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-750 bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-750 text-slate-650 dark:text-slate-300 text-xs font-black uppercase transition-all active:scale-[0.98] cursor-pointer"
          @click="store.resetFilters"
        >
          <i class="mdi mdi-refresh text-base"></i>
        </button>

        <!-- Excel Export -->
        <button 
          type="button"
          class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-750 bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-250 text-xs font-black uppercase shadow-xs hover:shadow-sm transition-all active:scale-[0.98] cursor-pointer"
          @click="store.exportExcel"
        >
          <i class="mdi mdi-export-variant text-base"></i>
          <span>Excel</span>
        </button>

        <!-- Print -->
        <button 
          type="button"
          class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase shadow-xs hover:shadow-sm transition-all active:scale-[0.98] cursor-pointer"
          @click="store.printLogs"
        >
          <i class="mdi mdi-printer text-base"></i>
          <span>Print</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
