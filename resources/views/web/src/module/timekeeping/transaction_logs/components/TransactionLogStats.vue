<template>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 no-print">
    <!-- Total Audits -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-clipboard-text-clock-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest truncate">Total Audit Logs</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.total_audits || store.stats.value.totalAudits || 0 }} <span class="text-[10px] text-slate-400 font-normal">records</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Total Inserts -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-plus-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest truncate">Total Inserts</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.total_inserts || 0 }} <span class="text-[10px] text-slate-400 font-normal">created</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Total Updates -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-pencil-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest truncate">Total Updates</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.total_updates || 0 }} <span class="text-[10px] text-slate-400 font-normal">modified</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Total Deletes -->
    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
          <i class="mdi mdi-delete-circle-outline text-xl"></i>
        </div>
        <div class="min-w-0">
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-widest truncate">Total Deletes</p>
          <p class="text-lg font-black text-slate-900 dark:text-white leading-tight mt-0.5">
            {{ store.stats.value.total_deletes || 0 }} <span class="text-[10px] text-slate-400 font-normal">removed</span>
          </p>
        </div>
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
