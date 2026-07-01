<script setup>
import { computed } from 'vue';

const props = defineProps({
  employees: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const safeList = computed(() => (Array.isArray(props.employees) ? props.employees : []));
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Who's Clocked In</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Live headcount on active shifts</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
          </span>
          {{ safeList.length }} Live
        </span>
      </div>
    </div>

    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3 overflow-y-auto max-h-[320px]">
      <div v-if="loading" class="space-y-3">
        <div v-for="i in 3" :key="i" class="animate-pulse flex gap-3 p-2">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2 mt-1">
            <div class="h-3.5 w-3/4 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-2.5 w-1/2 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="safeList.length === 0" class="flex flex-col items-center justify-center py-10 text-center">
        <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">No employees on shift</p>
      </div>

      <div
        v-else
        v-for="emp in safeList"
        :key="emp.id"
        class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-900/10 hover:bg-slate-50 dark:hover:bg-slate-900/20 transition-colors"
      >
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center text-sm font-bold text-emerald-700 dark:text-emerald-400 uppercase shrink-0">
            {{ emp.name?.charAt(0) }}
          </div>
          <div class="min-w-0">
            <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ emp.name }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ emp.role }}</p>
          </div>
        </div>
        <div class="text-right shrink-0 ml-2">
          <p class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300">{{ emp.time }}</p>
          <p class="text-[9px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mt-0.5">Active</p>
        </div>
      </div>
    </div>
  </div>
</template>
