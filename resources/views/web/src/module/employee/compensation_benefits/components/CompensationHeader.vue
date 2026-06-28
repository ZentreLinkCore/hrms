<template>
  <header class="space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="select-none">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-emerald-650 dark:hover:text-emerald-400 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Employee</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Compensation</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Compensation & Benefits</span>
        </li>
      </ol>
    </nav>

    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-gradient-to-r from-teal-700 via-teal-850 to-slate-900 p-6 md:p-8 shadow-sm">
      <!-- Grid overlay background -->
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.06%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
      
      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center shrink-0 border border-white/10">
            <i class="mdi mdi-gift text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Compensation & Benefits</h1>
            <p class="mt-1 text-sm text-teal-100/90 max-w-2xl">
              Inspect your basic base salary package, track statutory contribution portions, manage HMO dependent lines, and file medical claims.
            </p>
          </div>
        </div>
        <div class="shrink-0 flex items-center gap-3" v-if="activeTab === 'claims'">
          <button 
            type="button" 
            class="px-5 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 text-teal-900 font-extrabold rounded-xl text-xs transition-all flex items-center gap-2 shadow-md hover:shadow-lg cursor-pointer border-none"
            @click="$emit('open-modal')"
          >
            <i class="mdi mdi-plus text-base font-bold"></i>
            <span>File Reimbursement</span>
          </button>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
defineProps({
  activeTab: {
    type: String,
    required: true
  }
});
defineEmits(['open-modal']);
</script>
