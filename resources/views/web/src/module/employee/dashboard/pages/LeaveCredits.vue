<script setup>
const props = defineProps({
  credits: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const getLeaveProgress = (credit) => {
  if (!credit.entitle || parseFloat(credit.entitle) === 0) return 0;
  const balance = parseFloat(credit.balance) || 0;
  const entitle = parseFloat(credit.entitle) || 0;
  return Math.min(Math.round((balance / entitle) * 100), 100);
};

const getProgressColor = (pct) => {
  if (pct >= 60) return 'from-teal-500 to-emerald-500';
  if (pct >= 30) return 'from-amber-400 to-amber-500';
  return 'from-rose-400 to-rose-500';
};

const totalAvailable = () => {
  if (!props.credits?.length) return 0;
  return props.credits.reduce((sum, c) => sum + (parseFloat(c.balance) || 0), 0);
};
</script>

<template>
  <div class="card p-5 md:p-6 flex flex-col h-full border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700">
      <div>
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Leave Credits</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Available time-off balances</p>
      </div>
      <router-link
        to="/employee/timekeeping-applications?type=leave"
        class="inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:text-teal-700 dark:text-teal-400 transition-colors"
      >
        Apply
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>

    <div class="flex-1 mt-5">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-800">
          <div class="flex justify-between mb-3">
            <div class="h-4 w-28 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-6 w-10 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else-if="!credits?.length" class="flex flex-col items-center justify-center py-10 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center mb-3">
          <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No leave credits</p>
      </div>

      <template v-else>
        <!-- Summary pill -->
        <div class="flex items-center gap-3 p-3 mb-4 rounded-xl bg-teal-50 dark:bg-teal-900/20 border border-teal-100 dark:border-teal-900/40">
          <div class="w-10 h-10 rounded-lg bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div>
            <p class="text-xs font-medium text-teal-700 dark:text-teal-300">Total Available Days</p>
            <p class="text-xl font-bold text-teal-800 dark:text-teal-200">{{ totalAvailable() }}</p>
          </div>
        </div>

        <div class="space-y-3">
          <div
            v-for="(credit, index) in credits"
            :key="index"
            class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 hover:shadow-sm transition-all duration-200 group"
          >
            <div class="flex justify-between items-start gap-3">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-medium text-slate-800 dark:text-slate-200 truncate" :title="credit.leavetype">
                    {{ credit.leavetype }}
                  </p>
                  <p class="text-xs text-slate-400 mt-0.5">Entitled: {{ credit.entitle }} days</p>
                </div>
              </div>
              <div class="text-right shrink-0">
                <span class="text-xl font-bold text-slate-900 dark:text-white">{{ credit.balance }}</span>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">left</span>
              </div>
            </div>

            <div class="mt-3">
              <div class="flex justify-between text-xs text-slate-400 mb-1">
                <span>Remaining</span>
                <span>{{ getLeaveProgress(credit) }}%</span>
              </div>
              <div class="h-2 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                <div
                  :class="['h-full rounded-full bg-gradient-to-r transition-all duration-500', getProgressColor(getLeaveProgress(credit))]"
                  :style="{ width: getLeaveProgress(credit) + '%' }"
                />
              </div>
            </div>

            <div class="flex justify-between items-center mt-3 pt-2.5 border-t border-slate-200/60 dark:border-slate-700/60 text-xs">
              <span class="text-slate-500">
                Used: <strong class="text-slate-700 dark:text-slate-300">{{ credit.used }}</strong>
              </span>
              <span class="text-slate-500">
                Pending: <strong class="text-amber-600 dark:text-amber-400">{{ credit.pending }}</strong>
              </span>
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>
