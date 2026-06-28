<template>
  <div class="card bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col h-full overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Upcoming Holidays</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">National public and company holidays</p>
    </div>

    <!-- Holidays Content -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[350px]">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex gap-3 py-1.5 border-b border-slate-100 dark:border-slate-750">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-lg"></div>
          <div class="flex-1 space-y-2 mt-1">
            <div class="h-3 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-1/2 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="holidays.length === 0" class="flex flex-col items-center justify-center py-10 text-center text-slate-400 dark:text-slate-550">
        <i class="mdi mdi-umbrella-beach-outline text-4xl mb-2 text-slate-400"></i>
        <p class="text-xs font-bold">No upcoming holidays scheduled</p>
      </div>

      <div v-else class="flex flex-col gap-3.5">
        <div 
          v-for="(holiday, index) in holidays.slice(0, 5)" 
          :key="index" 
          class="flex items-center gap-3.5 p-2.5 rounded-xl border border-slate-100/50 dark:border-slate-750/30 bg-slate-50/30 dark:bg-slate-900/5 hover:bg-slate-50 dark:hover:bg-slate-900/20 transition-all group"
        >
          <!-- Date Box (Calendar block style) -->
          <div class="w-11 h-11 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-650 dark:text-indigo-400 flex flex-col items-center justify-center border border-indigo-100/30 dark:border-indigo-900/30 shrink-0 select-none shadow-sm transition-transform duration-300 group-hover:scale-105">
            <span class="text-[9px] font-black uppercase tracking-wider leading-none mb-0.5">{{ holiday.monthname }}</span>
            <span class="text-sm font-black font-mono leading-none">{{ holiday.day }}</span>
          </div>

          <!-- Holiday Details -->
          <div class="min-w-0 flex-1">
            <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
              {{ holiday.title }}
            </h4>
            <span 
              :class="[
                'inline-block text-[9px] font-bold mt-1 px-1.5 py-0.5 rounded',
                holiday.type === 'Regular Holiday' 
                  ? 'bg-red-50 dark:bg-red-950/30 text-red-650 dark:text-red-400' 
                  : 'bg-amber-50 dark:bg-amber-950/30 text-amber-650 dark:text-amber-400'
              ]"
            >
              {{ holiday.type }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  holidays: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
});
</script>
