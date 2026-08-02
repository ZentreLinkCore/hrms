<template>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Cost Trends Chart Card (2 Cols) -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 md:p-6 shadow-sm flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between mb-4">
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Payroll Cost Trends (Gross vs Net)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Multi-period comparison of recent processed payroll cycles</p>
          </div>
          <div v-if="costTrends.length > 0" class="flex items-center gap-3 text-xs">
            <span class="flex items-center gap-1.5 font-medium text-slate-600 dark:text-slate-300">
              <span class="w-3 h-3 rounded-sm bg-cyan-600"></span> Gross Pay
            </span>
            <span class="flex items-center gap-1.5 font-medium text-slate-600 dark:text-slate-300">
              <span class="w-3 h-3 rounded-sm bg-emerald-500"></span> Net Pay
            </span>
          </div>
        </div>

        <!-- Custom SVG Bar Chart -->
        <div v-if="costTrends.length > 0" class="h-56 w-full pt-4 flex items-end justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-2">
          <div
            v-for="item in costTrends"
            :key="item.month"
            class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end group relative"
          >
            <!-- Tooltip -->
            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-150 absolute -top-10 bg-slate-900 text-white text-[10px] py-1 px-2 rounded shadow-lg whitespace-nowrap z-10 pointer-events-none">
              {{ item.month }}: Gross ₱{{ formatCurrency(item.grossAmount) }} | Net ₱{{ formatCurrency(item.netAmount) }}
            </div>

            <!-- Bars container -->
            <div class="w-full max-w-[36px] flex items-end justify-center gap-1 h-44">
              <div
                class="w-3 bg-cyan-600 dark:bg-cyan-500 rounded-t transition-all duration-300 group-hover:bg-cyan-700"
                :style="{ height: `${maxGross > 0 ? (item.grossAmount / maxGross) * 100 : 0}%` }"
              ></div>
              <div
                class="w-3 bg-emerald-500 dark:bg-emerald-400 rounded-t transition-all duration-300 group-hover:bg-emerald-600"
                :style="{ height: `${maxGross > 0 ? (item.netAmount / maxGross) * 100 : 0}%` }"
              ></div>
            </div>
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">{{ item.month }}</span>
          </div>
        </div>

        <!-- Empty State Fallback -->
        <EmptyState
          v-else
          title="No Cost Data Available"
          description="There are no closed or processed payroll runs available to display monthly cost trends."
          icon="mdi mdi-chart-bar"
        />
      </div>

      <div v-if="costTrends.length > 0" class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 mt-4">
        <span>Average Monthly Gross: <strong class="text-slate-800 dark:text-slate-200">₱{{ formatCurrency(averageGross) }}</strong></span>
        <span>Average Net Payout: <strong class="text-slate-800 dark:text-slate-200">₱{{ formatCurrency(averageNet) }}</strong></span>
      </div>
    </div>

    <!-- Department Distribution Card (1 Col) -->
    <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-xl p-5 md:p-6 shadow-sm flex flex-col justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight mb-1">Department Payroll Share</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Gross payroll distribution by department</p>

        <div v-if="departmentDistribution.length > 0" class="space-y-3.5">
          <div v-for="dept in departmentDistribution" :key="dept.departmentName" class="space-y-1">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-slate-800 dark:text-slate-200">{{ dept.departmentName }}</span>
              <span class="font-medium text-slate-500 dark:text-slate-400">
                ₱{{ formatCurrency(dept.totalGross) }} ({{ dept.percentage }}%)
              </span>
            </div>
            <div class="w-full bg-slate-100 dark:bg-slate-700/60 rounded-full h-2 overflow-hidden">
              <div
                class="bg-gradient-to-r from-cyan-600 to-sky-500 h-2 rounded-full transition-all duration-500"
                :style="{ width: `${dept.percentage}%` }"
              ></div>
            </div>
            <div class="text-[10px] text-slate-400 dark:text-slate-500 flex justify-between">
              <span>{{ dept.employeeCount }} employees</span>
            </div>
          </div>
        </div>

        <EmptyState
          v-else
          title="No Department Allocations"
          description="No active employee department payroll data to display."
          icon="mdi mdi-account-group-outline"
        />
      </div>

      <div v-if="departmentDistribution.length > 0" class="pt-4 border-t border-slate-100 dark:border-slate-700/60 mt-4 text-xs text-center text-cyan-600 dark:text-cyan-400 font-semibold cursor-pointer hover:underline">
        View Full Department Breakdown &rarr;
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { CostTrendPoint, DepartmentDistribution } from '../types/types.dashboard';

const props = defineProps<{
  costTrends: CostTrendPoint[];
  departmentDistribution: DepartmentDistribution[];
}>();

const maxGross = computed(() => {
  if (!props.costTrends.length) return 100;
  return Math.max(...props.costTrends.map((c) => c.grossAmount)) * 1.15;
});

const averageGross = computed(() => {
  if (!props.costTrends.length) return 0;
  const sum = props.costTrends.reduce((acc, curr) => acc + curr.grossAmount, 0);
  return sum / props.costTrends.length;
});

const averageNet = computed(() => {
  if (!props.costTrends.length) return 0;
  const sum = props.costTrends.reduce((acc, curr) => acc + curr.netAmount, 0);
  return sum / props.costTrends.length;
});

function formatCurrency(val: number): string {
  if (!val) return '0.00';
  if (val >= 1_000_000) {
    return (val / 1_000_000).toFixed(2) + 'M';
  }
  if (val >= 1_000) {
    return (val / 1_000).toFixed(1) + 'K';
  }
  return val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
</script>
