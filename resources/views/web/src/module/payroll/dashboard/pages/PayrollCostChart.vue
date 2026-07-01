<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  chartData: { type: Array, default: () => [] },
  grossPayroll: { type: Number, default: 0 },
  costChangeMoM: { type: Number, default: 0 },
  employeesIncluded: { type: Number, default: 0 },
  loading: { type: Boolean, default: false }
});

const activeTab = ref('gross');
const activePeriod = ref('yearly');

const tabs = [
  { id: 'gross', label: 'Gross' },
  { id: 'net', label: 'Net' },
  { id: 'deductions', label: 'Deductions' }
];

const periods = [
  { id: 'monthly', label: 'Monthly' },
  { id: 'quarterly', label: 'Quarterly' },
  { id: 'yearly', label: 'Yearly' }
];

const safeData = computed(() => (Array.isArray(props.chartData) ? props.chartData : []));
const maxValue = computed(() => Math.max(...safeData.value.map((d) => d.value), 1));
const minValue = computed(() => Math.min(...safeData.value.map((d) => d.value), 0));

const grossLabel = computed(() => {
  if (!props.grossPayroll) return '₱0';
  return '₱' + (props.grossPayroll / 1e6).toFixed(1) + 'M';
});
</script>

<template>
  <div class="card h-full">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Payroll Analytics</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Monthly payroll cost trends (₱M)</p>
        </div>
        <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-800 rounded-lg">
          <button
            v-for="period in periods"
            :key="period.id"
            @click="activePeriod = period.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-md transition-all duration-200',
              activePeriod === period.id
                ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
            ]"
          >
            {{ period.label }}
          </button>
        </div>
      </div>

      <div class="flex items-center gap-6 mt-4 border-b border-slate-100 dark:border-slate-700 -mb-px">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'pb-3 text-sm font-medium transition-colors relative',
            activeTab === tab.id
              ? 'text-sky-600 dark:text-sky-400'
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
          ]"
        >
          {{ tab.label }}
          <span v-if="activeTab === tab.id" class="absolute bottom-0 left-0 right-0 h-0.5 bg-sky-600 rounded-full" />
        </button>
      </div>
    </div>

    <div class="p-5 md:p-6">
      <div v-if="loading" class="animate-pulse space-y-4">
        <div class="h-10 w-48 bg-slate-200 dark:bg-slate-700 rounded"></div>
        <div class="h-48 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
      </div>

      <template v-else>
        <div class="flex flex-wrap items-center gap-6 sm:gap-8 mb-6">
          <div>
            <p class="text-3xl font-bold text-slate-900 dark:text-white">{{ grossLabel }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Current Period Gross</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div>
            <div class="flex items-center gap-1">
              <span class="text-lg font-semibold text-amber-600 dark:text-amber-400">+{{ costChangeMoM }}%</span>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Change vs last period</p>
          </div>
          <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
          <div class="hidden sm:block">
            <p class="text-lg font-semibold text-slate-700 dark:text-slate-300">{{ employeesIncluded.toLocaleString() }}</p>
            <p class="text-sm text-slate-500 dark:text-slate-400">Employees in run</p>
          </div>
        </div>

        <div v-if="safeData.length > 0" class="relative h-64">
          <div class="absolute left-0 top-0 bottom-8 w-12 flex flex-col justify-between text-xs text-slate-400">
            <span>{{ maxValue }}M</span>
            <span>{{ Math.round((maxValue + minValue) / 2) }}M</span>
            <span>{{ minValue }}M</span>
          </div>
          <div class="ml-14 h-full flex items-end gap-2 sm:gap-3 pb-8">
            <div v-for="(data, index) in safeData" :key="data.month" class="flex-1 flex flex-col items-center group">
              <div class="relative w-full flex justify-center mb-2">
                <div class="absolute bottom-full mb-2 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                  <div class="bg-slate-800 text-white text-xs font-medium px-2 py-1 rounded shadow-lg whitespace-nowrap">
                    ₱{{ data.value }}M
                  </div>
                </div>
                <div
                  :class="[
                    'w-full max-w-[32px] rounded-t-md transition-all duration-300 cursor-pointer hover:opacity-80',
                    index === safeData.length - 1 ? 'bg-sky-500' : 'bg-sky-200 dark:bg-sky-800'
                  ]"
                  :style="{ height: `${((data.value - minValue) / (maxValue - minValue || 1)) * 180 + 20}px` }"
                />
              </div>
              <span class="text-xs text-slate-400">{{ data.month }}</span>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-12 text-sm text-slate-400">No chart data available</div>
      </template>
    </div>
  </div>
</template>
