<template>
  <header class="space-y-6">
    <!-- Breadcrumbs -->
    <nav aria-label="Breadcrumb" class="no-print">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Holidays</span>
        </li>
      </ol>
    </nav>

    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-800 to-slate-800 p-6 md:p-8 shadow-sm">
      <!-- Decorative background svg grid pattern -->
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
      
      <!-- Ambient light effect -->
      <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>

      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
            <i class="mdi mdi-calendar-star text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Holiday Management</h1>
            <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
              Configure national, regional, and company holidays. Setup custom premium wage rates and multi-holiday calendar structures for accurate automated payroll processing.
            </p>
          </div>
        </div>
        
        <div class="flex items-center gap-3 shrink-0 no-print">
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
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
