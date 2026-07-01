<template>
  <div>
    <div v-if="store.isLoading.value" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 animate-pulse">
      <div v-for="i in 6" :key="i" class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/50 dark:border-slate-700/80 h-44"></div>
    </div>
    
    <div v-else-if="store.dataList.value.data.length === 0" class="text-center py-8 text-slate-450 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
      No transaction logs match current filters.
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div 
        v-for="log in store.dataList.value.data" 
        :key="log.id" 
        class="p-5 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
      >
        <!-- Top header row -->
        <div class="flex items-start justify-between gap-3">
          <div class="flex flex-col gap-0.5">
            <span class="text-[10px] font-mono font-bold text-slate-450">{{ log.date }} • {{ log.time }}</span>
          </div>
          
          <span 
            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase border select-none shrink-0"
            :class="getModuleClasses(log.module)"
          >
            {{ log.module }}
          </span>
        </div>

        <!-- Description -->
        <div class="mt-3">
          <p class="text-xs font-bold text-slate-800 dark:text-white leading-relaxed">
            {{ log.action }}
          </p>
        </div>

        <!-- Value diff section -->
        <div class="mt-4 p-2.5 rounded-xl bg-slate-50/50 dark:bg-slate-900/60 border border-slate-200/40 dark:border-slate-750/30 flex items-center justify-between">
          <span class="text-[9px] uppercase font-black text-slate-400">Change:</span>
          <div class="flex items-center gap-1.5 min-w-0">
            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 dark:bg-rose-950/20 dark:text-rose-450 font-mono text-[9px] border border-rose-100/50 dark:border-rose-900/30 line-through truncate max-w-[80px]">
              {{ log.oldvalue }}
            </span>
            <i class="mdi mdi-arrow-right text-slate-400 text-xs shrink-0"></i>
            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-450 font-mono text-[9px] border border-emerald-100/50 dark:border-emerald-900/30 truncate max-w-[80px]">
              {{ log.newvalue }}
            </span>
          </div>
        </div>

        <!-- Executor details footer -->
        <div class="flex items-center justify-between gap-3 mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/60">
          <span class="text-[9px] font-black uppercase text-slate-400 tracking-wider">Executed By:</span>
          <div class="flex items-center gap-2">
            <div class="text-right">
              <p class="text-xs font-bold text-slate-800 dark:text-slate-200 leading-none">{{ log.createdby }}</p>
            </div>
            <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-350 font-black flex items-center justify-center text-[10px] shrink-0 border border-slate-200/40 dark:border-slate-650">
              {{ getInitials(log.createdby) }}
            </div>
          </div>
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

// Helper: Extract initials
const getInitials = (name) => {
  if (!name) return "";
  const parts = name.split(" ");
  return parts.map(p => p[0]).slice(0, 2).join("").toUpperCase();
};

// Helper: Module colors
const getModuleClasses = (mod) => {
  if (mod === "Timesheet Processing") {
    return "bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30";
  }
  if (mod === "Timesheet Adjustment") {
    return "bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/25 dark:text-amber-400 dark:border-amber-900/30";
  }
  if (mod === "Leave Records") {
    return "bg-emerald-50 text-emerald-700 border-emerald-200/50 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-900/30";
  }
  if (mod === "Timesheet Closing") {
    return "bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-900/30";
  }
  if (mod === "Biometric Sync") {
    return "bg-purple-50 text-purple-700 border-purple-200/50 dark:bg-purple-950/20 dark:text-purple-400 dark:border-purple-900/30";
  }
  return "bg-slate-50 text-slate-700 border-slate-200/50 dark:bg-slate-800/40 dark:text-slate-400 dark:border-slate-700/30";
};
</script>
