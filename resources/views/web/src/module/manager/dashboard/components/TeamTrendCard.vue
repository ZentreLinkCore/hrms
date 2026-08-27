<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl flex flex-col h-full shadow-xs overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2.5">
            <h3 class="text-base md:text-lg font-bold text-slate-900 dark:text-white tracking-tight">Team Attendance Analytics</h3>
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-red-50 dark:bg-red-950/60 text-red-700 dark:text-red-400 border border-red-200/60 dark:border-red-800/60">
              YTD Performance
            </span>
          </div>
          <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-0.5">Year-to-date monthly trends, punctuality health & unit distribution</p>
        </div>

        <!-- Tab Switcher -->
        <div class="flex items-center gap-1 p-1 bg-slate-100 dark:bg-slate-900/60 rounded-xl self-start sm:self-auto border border-slate-200/60 dark:border-slate-800">
          <button
            type="button"
            @click="activeTab = 'trends'"
            :class="[
              'flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 cursor-pointer',
              activeTab === 'trends'
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-2xs font-bold'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'
            ]"
          >
            <i class="mdi mdi-chart-bell-curve-cumulative text-xs"></i>
            <span>Monthly Trends</span>
          </button>
          <button
            type="button"
            @click="activeTab = 'departments'"
            :class="[
              'flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-all duration-200 cursor-pointer',
              activeTab === 'departments'
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-2xs font-bold'
                : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200'
            ]"
          >
            <i class="mdi mdi-domain text-xs"></i>
            <span>Unit Breakdown</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Body -->
    <div class="p-5 md:p-6 flex-1 flex flex-col justify-between">
      <!-- Loading Skeleton -->
      <div v-if="loading" class="animate-pulse space-y-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div v-for="i in 4" :key="i" class="h-16 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
        </div>
        <div class="h-48 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
      </div>

      <!-- Error State with Retry -->
      <div v-else-if="error" class="flex flex-col items-center justify-center py-10 text-center">
        <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-3">
          <i class="mdi mdi-alert-circle-outline text-2xl"></i>
        </div>
        <p class="text-xs font-bold text-slate-900 dark:text-white">Unable to load team analytics</p>
        <p class="text-[11px] text-slate-400 mt-1 max-w-xs">{{ error }}</p>
        <button
          type="button"
          @click="$emit('retry')"
          class="mt-4 px-3.5 py-1.5 text-xs font-bold text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800/60 rounded-xl hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors inline-flex items-center gap-1.5 cursor-pointer shadow-2xs"
        >
          <i class="mdi mdi-refresh"></i>
          Retry Analytics
        </button>
      </div>

      <!-- Content -->
      <template v-else>
        <!-- Highlights Stat Row -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Avg Attendance</span>
            <p class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-0.5 font-mono">
              {{ attendanceRate != null ? `${attendanceRate}%` : '—' }}
            </p>
            <div class="flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5">
              <i class="mdi mdi-check-decagram text-xs"></i>
              <span>High Health</span>
            </div>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Resolution Rate</span>
            <p class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-0.5 font-mono">
              {{ resolutionRate != null ? `${resolutionRate}%` : '—' }}
            </p>
            <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mt-0.5">
              <i class="mdi mdi-progress-check text-xs"></i>
              <span>Timekeeping logs</span>
            </div>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Units Monitored</span>
            <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-0.5 font-mono">
              {{ safeDeptStats.length }}
            </p>
            <div class="flex items-center gap-1 text-[10px] text-slate-400 font-semibold mt-0.5">
              <i class="mdi mdi-domain text-xs"></i>
              <span>Active units</span>
            </div>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Benchmark Goal</span>
            <p class="text-xl font-extrabold text-red-600 dark:text-red-400 mt-0.5 font-mono">
              90.0%
            </p>
            <div class="flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold mt-0.5">
              <i class="mdi mdi-arrow-up-bold text-xs"></i>
              <span>+{{ Math.max(0, Math.round(((attendanceRate || 0) - 90) * 10) / 10) }}% above</span>
            </div>
          </div>
        </div>

        <!-- ─── TAB 1: MONTHLY TRENDS ──────────────────────────────────────── -->
        <div v-if="activeTab === 'trends'" class="space-y-4">
          <div v-if="safeTrends.length === 0" class="py-8">
            <EmptyState
              title="No Monthly Trend Data"
              description="There is no historical attendance data recorded for this year yet."
              icon="mdi mdi-chart-bell-curve"
            />
          </div>

          <div v-else class="space-y-3">
            <!-- Relative Chart Box with Reference Line -->
            <div class="relative h-48 pt-4 pb-2 border-b border-slate-100 dark:border-slate-700/80">
              <!-- Target Benchmark Line (90%) -->
              <div
                class="absolute left-0 right-0 border-t border-dashed border-red-300/80 dark:border-red-800/80 z-0 pointer-events-none"
                style="top: 25%;"
              >
                <span class="absolute right-2 -top-4 text-[9px] font-extrabold uppercase tracking-widest text-red-500 dark:text-red-400 bg-white dark:bg-slate-800 px-1 rounded">
                  90% Target
                </span>
              </div>

              <!-- Bar Columns -->
              <div class="h-full flex items-end justify-between gap-2 sm:gap-6 relative z-10 px-2">
                <div
                  v-for="trend in safeTrends"
                  :key="trend.month"
                  class="flex-1 flex flex-col items-center group relative max-w-15"
                >
                  <!-- Tooltip Card on Hover -->
                  <div class="absolute bottom-full mb-3 opacity-0 group-hover:opacity-100 transition-all duration-200 z-20 pointer-events-none scale-95 group-hover:scale-100">
                    <div class="bg-slate-900/95 dark:bg-slate-100 text-white dark:text-slate-900 text-[11px] p-2.5 rounded-xl shadow-2xl backdrop-blur-xs whitespace-nowrap space-y-1">
                      <p class="font-extrabold text-xs pb-1 border-b border-slate-700 dark:border-slate-200">{{ trend.month }}</p>
                      <p class="text-emerald-400 dark:text-emerald-600 font-bold font-mono flex items-center justify-between gap-3">
                        <span>Attendance:</span>
                        <span>{{ trend.attendance }}%</span>
                      </p>
                      <p v-if="trend.lates" class="text-amber-400 dark:text-amber-600 font-medium font-mono flex items-center justify-between gap-3">
                        <span>Lates:</span>
                        <span>{{ trend.lates }} instances</span>
                      </p>
                      <p v-if="trend.absences" class="text-rose-400 dark:text-rose-600 font-medium font-mono flex items-center justify-between gap-3">
                        <span>Absences:</span>
                        <span>{{ trend.absences }} days</span>
                      </p>
                    </div>
                  </div>

                  <!-- Pillar Bar -->
                  <div class="w-full flex items-end justify-center h-36">
                    <div
                      class="w-full rounded-t-xl bg-linear-to-t from-red-600 via-rose-500 to-rose-400 group-hover:from-red-700 group-hover:to-rose-500 transition-all duration-300 shadow-xs cursor-pointer"
                      :style="{ height: `${Math.max(15, ((trend.attendance || 0) / maxTrendAttendance) * 100)}%` }"
                    ></div>
                  </div>

                  <!-- Month Label -->
                  <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 mt-2 font-mono">
                    {{ trend.month }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Footer Controls -->
            <div class="flex items-center justify-between text-xs text-slate-400 pt-2 font-medium">
              <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                  <span>Monthly Attendance (%)</span>
                </span>
                <span class="hidden sm:flex items-center gap-1.5">
                  <span class="w-3 h-0.5 border-t border-dashed border-red-400"></span>
                  <span>90% Baseline</span>
                </span>
              </div>
              <router-link
                to="/manager/management-reports/ytd-statistics"
                class="text-red-600 dark:text-red-400 font-bold hover:underline flex items-center gap-1"
              >
                <span>Full YTD Report</span>
                <i class="mdi mdi-arrow-right text-xs"></i>
              </router-link>
            </div>
          </div>
        </div>

        <!-- ─── TAB 2: UNIT BREAKDOWN ──────────────────────────────────────── -->
        <div v-else class="space-y-3">
          <div v-if="safeDeptStats.length === 0" class="py-8">
            <EmptyState
              title="No Unit Statistics"
              description="Department breakdown is not available for this period."
              icon="mdi mdi-domain"
            />
          </div>

          <div
            v-else
            v-for="dept in safeDeptStats"
            :key="dept.name"
            class="p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-red-200 dark:hover:border-red-800 transition-colors group"
          >
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200 group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors truncate max-w-56">
                {{ dept.name }}
              </span>
              <div class="flex items-center gap-3">
                <span class="text-[11px] text-slate-400 font-medium">{{ dept.total }} members</span>
                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 font-mono">{{ dept.attendance_rate }}%</span>
              </div>
            </div>
            <div class="h-2 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
              <div
                class="h-full rounded-full bg-linear-to-r from-emerald-500 via-teal-500 to-cyan-500 transition-all duration-500"
                :style="{ width: `${dept.attendance_rate || 0}%` }"
              />
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import EmptyState from '@/src/components/EmptyState.vue';

const props = defineProps<{
  loading?: boolean;
  error?: string | null;
  monthlyTrends?: Array<Record<string, any>>;
  departmentStats?: Array<Record<string, any>>;
  attendanceRate?: number;
  resolutionRate?: number;
}>();

defineEmits<{
  (e: 'retry'): void;
}>();

const activeTab = ref<'trends' | 'departments'>('trends');

const safeTrends = computed(() => (Array.isArray(props.monthlyTrends) ? props.monthlyTrends : []));
const safeDeptStats = computed(() => (Array.isArray(props.departmentStats) ? props.departmentStats : []));

const maxTrendAttendance = computed(() => {
  if (safeTrends.value.length === 0) return 100;
  return Math.max(...safeTrends.value.map((t) => Number(t.attendance) || 0), 100);
});
</script>
