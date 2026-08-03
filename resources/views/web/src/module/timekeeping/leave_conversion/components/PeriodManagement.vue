<template>
  <div class="space-y-6">
    <!-- Current Conversion Period Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-6 shadow-sm space-y-6">
      <!-- Section Header -->
      <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-calendar-check text-xl"></i>
          </div>
          <div>
            <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Current Conversion Period</h3>
            <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">Active leave encashment policy schedule detected for the current fiscal cycle.</p>
          </div>
        </div>

        <!-- Status Badge (Open) -->
        <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 inline-flex items-center gap-1.5">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          {{ activePeriod.status }}
        </span>
      </div>

      <!-- Title & Period Code Header -->
      <div class="space-y-1">
        <span class="px-2.5 py-0.5 rounded text-[10px] font-mono font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
          {{ activePeriod.code }}
        </span>
        <h2 class="text-lg md:text-xl font-black text-slate-850 dark:text-white tracking-tight mt-1">
          {{ activePeriod.title }}
        </h2>
      </div>

      <!-- 3 Key Parameter Info Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
        <!-- 1. Effective Date -->
        <div class="p-4 bg-slate-50/70 dark:bg-slate-900/40 rounded-xl border border-slate-200/50 dark:border-slate-800/80">
          <span class="text-[9px] uppercase font-black text-slate-400 tracking-wider block mb-1">Effective Date Range</span>
          <p class="text-sm font-black text-slate-800 dark:text-white font-mono">
            {{ activePeriod.range }}
          </p>
        </div>

        <!-- 2. Maximum Convertible Credits -->
        <div class="p-4 bg-slate-50/70 dark:bg-slate-900/40 rounded-xl border border-slate-200/50 dark:border-slate-800/80">
          <span class="text-[9px] uppercase font-black text-slate-400 tracking-wider block mb-1">Maximum Convertible Credits</span>
          <p class="text-sm font-black text-blue-600 dark:text-blue-400 font-mono">
            {{ activePeriod.maxConvertibleCredits.toFixed(0) }} Days
          </p>
        </div>

        <!-- 3. Minimum Leave Retention -->
        <div class="p-4 bg-slate-50/70 dark:bg-slate-900/40 rounded-xl border border-slate-200/50 dark:border-slate-800/80">
          <span class="text-[9px] uppercase font-black text-slate-400 tracking-wider block mb-1">Minimum Leave Retention</span>
          <p class="text-sm font-black text-slate-800 dark:text-white font-mono">
            {{ activePeriod.minLeaveRetain.toFixed(0) }} Days
          </p>
        </div>
      </div>
    </div>

    <!-- Conversion Period Schedule History -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-5 shadow-sm space-y-4">
      <div class="flex items-center justify-between">
        <h4 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-history text-blue-600"></i>
          Conversion Period Schedule History
        </h4>
        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Fiscal Records</span>
      </div>

      <div class="border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50/60 dark:bg-slate-900/30 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[10px]">
              <th class="px-5 py-3.5">Period Code</th>
              <th class="px-5 py-3.5">Title / Description</th>
              <th class="px-5 py-3.5">Effective Date Range</th>
              <th class="px-5 py-3.5 text-right">Max Credits</th>
              <th class="px-5 py-3.5 text-right">Min Retain</th>
              <th class="px-5 py-3.5 text-center">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
            <tr 
              v-for="period in periodHistory" 
              :key="period.id"
              class="hover:bg-slate-50/50 dark:hover:bg-slate-750/30 transition-colors"
            >
              <td class="px-5 py-3.5 font-mono font-bold text-slate-800 dark:text-slate-200">{{ period.code }}</td>
              <td class="px-5 py-3.5 font-bold text-slate-700 dark:text-slate-300">{{ period.title }}</td>
              <td class="px-5 py-3.5 text-slate-500 dark:text-slate-400 font-mono">{{ period.range }}</td>
              <td class="px-5 py-3.5 text-right font-mono font-bold text-slate-800 dark:text-slate-200">{{ period.maxConvertibleCredits.toFixed(0) }} Days</td>
              <td class="px-5 py-3.5 text-right font-mono text-slate-500 dark:text-slate-400">{{ period.minLeaveRetain.toFixed(0) }} Days</td>
              <td class="px-5 py-3.5 text-center">
                <span 
                  class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border"
                  :class="period.status === 'Open' || period.status === 'Active'
                    ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20'
                    : 'bg-slate-500/10 text-slate-500 border-slate-500/20'"
                >
                  {{ period.status }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  activePeriod: { type: Object, required: true },
  periodHistory: { type: Array, default: () => [] }
});
</script>
