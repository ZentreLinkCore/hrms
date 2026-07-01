<script setup>
import { computed } from 'vue';

const props = defineProps({
  departments: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

const safeDepartments = computed(() => (Array.isArray(props.departments) ? props.departments : []));

const maxAmount = computed(() =>
  Math.max(...safeDepartments.value.map((d) => d.amount || 0), 1)
);
</script>

<template>
  <div class="card p-5 md:p-6 flex flex-col h-full">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700">
      <div>
        <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Payroll by Department</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Cost distribution this period (₱M)</p>
      </div>
    </div>

    <div class="flex-1 mt-5">
      <div v-if="loading" class="space-y-4">
        <div v-for="i in 4" :key="i" class="animate-pulse p-4 rounded-xl border border-slate-100 dark:border-slate-800">
          <div class="h-4 w-28 bg-slate-200 dark:bg-slate-700 rounded mb-3"></div>
          <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="dept in safeDepartments"
          :key="dept.name"
          class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-900/10"
        >
          <div class="flex items-center justify-between mb-2.5">
            <span class="text-sm font-medium text-slate-900 dark:text-white">{{ dept.name }}</span>
            <div class="flex items-center gap-2">
              <span class="text-lg font-bold text-slate-900 dark:text-white font-mono">₱{{ dept.amount }}M</span>
              <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-sky-100 dark:bg-sky-900/40 text-sky-700 dark:text-sky-400">
                {{ dept.employees }} emp
              </span>
            </div>
          </div>
          <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
            <div
              class="h-full rounded-full bg-gradient-to-r from-sky-500 to-blue-500 transition-all duration-500"
              :style="{ width: `${Math.round((dept.amount / maxAmount) * 100)}%` }"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
