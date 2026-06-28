<template>
  <div class="card p-5 md:p-6 flex flex-col h-full bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 shadow-sm">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/80">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Leave Credits</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Your current available time-off balances</p>
      </div>
      <router-link 
        to="/employee/timekeeping-applications?type=leave" 
        class="inline-flex items-center gap-1 text-xs font-bold text-indigo-650 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors"
      >
        <span>Apply Leave</span>
        <i class="mdi mdi-arrow-right text-sm"></i>
      </router-link>
    </div>

    <!-- Credits Content -->
    <div class="flex-1 mt-5">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex flex-col gap-2">
          <div class="flex justify-between">
            <div class="h-4 w-24 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-4 w-12 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else-if="credits.length === 0" class="flex flex-col items-center justify-center py-8 text-center text-slate-400 dark:text-slate-500">
        <i class="mdi mdi-calendar-blank-outline text-4xl mb-2"></i>
        <p class="text-sm font-semibold">No leave credits available</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div 
          v-for="(credit, index) in credits" 
          :key="index" 
          class="p-4 rounded-xl border border-slate-100 dark:border-slate-750 bg-slate-50/50 dark:bg-slate-900/10 hover:shadow-md transition-all duration-300 group"
        >
          <div class="flex justify-between items-start">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                <i class="mdi mdi-calendar-check text-lg"></i>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-700 dark:text-slate-300 truncate" :title="credit.leavetype">
                  {{ credit.leavetype }}
                </p>
                <p class="text-[10px] text-slate-400 mt-0.5">Entitled: {{ credit.entitle }}</p>
              </div>
            </div>
            <div class="text-right">
              <span class="text-xl font-black text-slate-900 dark:text-white">{{ credit.balance }}</span>
              <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Available</span>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="mt-4">
            <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
              <div 
                class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 transition-all duration-500 group-hover:scale-y-110"
                :style="{ width: getLeaveProgress(credit) + '%' }"
              />
            </div>
          </div>

          <!-- Extra details -->
          <div class="flex justify-between items-center mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-750/50 text-[10px] text-slate-450 dark:text-slate-400 font-semibold">
            <span>Used: <strong class="text-slate-600 dark:text-slate-300">{{ credit.used }}</strong></span>
            <span>Pending: <strong class="text-amber-600 dark:text-amber-400">{{ credit.pending }}</strong></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  credits: {
    type: Array,
    default: () => []
  },
  loading: {
    type: Boolean,
    default: false
  }
});

const getLeaveProgress = (credit) => {
  if (!credit.entitle || parseFloat(credit.entitle) === 0) return 0;
  const balance = parseFloat(credit.balance) || 0;
  const entitle = parseFloat(credit.entitle) || 0;
  return Math.min(Math.round((balance / entitle) * 100), 100);
};
</script>
