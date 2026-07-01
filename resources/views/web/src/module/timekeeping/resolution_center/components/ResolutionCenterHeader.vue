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
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Resolution Center</span>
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
            <i class="mdi mdi-shield-alert-outline text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Resolution Center</h1>
            <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
              Scan timesheets to audit system exceptions, adjust punches, verify schedule variances, and coordinate directly with employees to resolve attendance disputes.
            </p>
          </div>
        </div>
        
        <!-- Premium scan trigger button with loading state -->
        <div class="shrink-0 no-print">
          <button 
            type="button"
            class="flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-lg shadow-blue-500/25 border border-blue-400/20 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
            :disabled="store.isScanning.value"
            @click="store.runAuditScan"
          >
            <i v-if="store.isScanning.value" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-radar text-sm"></i>
            <span>{{ store.isScanning.value ? 'Scanning Logs...' : 'Run Auto-Audit Scan' }}</span>
          </button>
        </div>
      </div>

      <!-- Progressive Audit Scanning Bar Overlay -->
      <div 
        v-if="store.isScanning.value" 
        class="relative mt-5 pt-3 border-t border-white/10 flex flex-col gap-2 transition-all duration-300"
      >
        <div class="flex items-center justify-between text-xs text-blue-100/90 font-semibold">
          <span>{{ store.scanMessage.value }}</span>
          <span>{{ store.scanProgress.value }}%</span>
        </div>
        <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
          <div 
            class="h-full bg-blue-400 transition-all duration-200" 
            :style="{ width: `${store.scanProgress.value}%` }"
          ></div>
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
