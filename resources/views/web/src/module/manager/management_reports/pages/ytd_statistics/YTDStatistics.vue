<template>
  <div class="page-content p-6 space-y-6">
    <!-- Loading Screen -->
    <LoadingState :isVisible="isLoading" message="Generating YTD statistics..." />

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <nav class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-sm mb-2 font-medium">
          <span class="hover:text-teal-600 cursor-pointer">Manager Portal</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="hover:text-teal-600 cursor-pointer">Management Reports</span>
          <i class="mdi mdi-chevron-right text-xs"></i>
          <span class="text-teal-600 dark:text-teal-400">YTD Statistics</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
          Year-to-Date Attendance Statistics
        </h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
          Historical overview of team attendance trends, division performances, and compliance indicators.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-wrap items-center gap-2">
        <button 
          @click="refresh" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
          title="Refresh Data"
        >
          <i class="mdi mdi-sync text-lg"></i>
          <span>Refresh</span>
        </button>
        <button 
          @click="print" 
          class="btn-secondary h-10 px-4 gap-2 text-sm cursor-pointer"
        >
          <i class="mdi mdi-printer text-lg"></i>
          <span>Print Summary</span>
        </button>
      </div>
    </div>

    <div v-if="ytdData" class="space-y-6">
      <!-- Row 1: Dashboard Top Metric Widgets -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Attendance Rate Ring Card -->
        <div class="card p-6 flex items-center justify-between bg-white dark:bg-slate-800">
          <div class="space-y-2">
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Attendance Rate</p>
            <h3 class="text-4xl font-black text-teal-650 dark:text-teal-400 tracking-tight">
              {{ ytdData.attendance_rate }}%
            </h3>
            <p class="text-xs text-slate-400">
              Total {{ ytdData.total_absences }} absences logged YTD.
            </p>
          </div>
          <!-- Premium Radial Indicator -->
          <div class="relative w-20 h-20">
            <svg class="w-full h-full transform -rotate-90">
              <circle cx="40" cy="40" r="32" stroke="currentColor" stroke-width="6" class="text-slate-100 dark:text-slate-700" fill="transparent" />
              <circle cx="40" cy="40" r="32" stroke="currentColor" stroke-width="6" class="text-teal-500" fill="transparent"
                :stroke-dasharray="2 * Math.PI * 32"
                :stroke-dashoffset="2 * Math.PI * 32 * (1 - ytdData.attendance_rate / 100)"
                stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center text-xs font-bold text-teal-650 dark:text-teal-400">
              Optimal
            </div>
          </div>
        </div>

        <!-- Late arrivals card -->
        <div class="card p-6 flex items-center justify-between bg-white dark:bg-slate-800">
          <div class="space-y-2">
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tardiness Compliance</p>
            <h3 class="text-4xl font-black text-amber-600 dark:text-amber-400 tracking-tight">
              {{ ytdData.total_late_instances }} <span class="text-xs font-semibold text-slate-400">cases</span>
            </h3>
            <p class="text-xs text-slate-450 dark:text-slate-400">
              Average delay duration: <span class="font-bold text-rose-500">{{ ytdData.avg_late_minutes }} mins</span>
            </p>
          </div>
          <div class="w-14 h-14 bg-amber-50 dark:bg-amber-950/20 rounded-2xl flex items-center justify-center text-amber-600 dark:text-amber-400">
            <i class="mdi mdi-clock-alert-outline text-3xl"></i>
          </div>
        </div>

        <!-- Resolution rate speed card -->
        <div class="card p-6 flex items-center justify-between bg-white dark:bg-slate-800">
          <div class="space-y-2">
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Resolution Efficiency</p>
            <h3 class="text-4xl font-black text-indigo-650 dark:text-indigo-400 tracking-tight">
              {{ ytdData.resolution_rate }}%
            </h3>
            <p class="text-xs text-slate-400">
              Resolved disputes on discrepancies.
            </p>
          </div>
          <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-950/20 rounded-2xl flex items-center justify-center text-indigo-650 dark:text-indigo-400">
            <i class="mdi mdi-check-circle-outline text-3xl"></i>
          </div>
        </div>
      </div>

      <!-- Row 2: Charts and Graphs (Trend Curve & Department Progress) -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Attendance Trends (SVG Curve chart) -->
        <div class="card p-6 bg-white dark:bg-slate-800 flex flex-col space-y-4">
          <div>
            <h3 class="text-base font-bold text-slate-850 dark:text-white">Monthly Attendance & Lates Trend</h3>
            <p class="text-xs text-slate-400">YTD analysis showing monthly compliance indicators.</p>
          </div>
          
          <!-- Premium SVG Chart -->
          <div class="relative h-60 w-full pt-4">
            <svg viewBox="0 0 500 200" class="w-full h-full overflow-visible">
              <!-- Grid lines -->
              <line x1="40" y1="20" x2="480" y2="20" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
              <line x1="40" y1="80" x2="480" y2="80" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
              <line x1="40" y1="140" x2="480" y2="140" stroke="currentColor" stroke-width="1" class="text-slate-100 dark:text-slate-700/60" stroke-dasharray="4,4" />
              <line x1="40" y1="180" x2="480" y2="180" stroke="currentColor" stroke-width="1" class="text-slate-200 dark:text-slate-700" />

              <!-- X-Axis Labels -->
              <text v-for="(item, i) in ytdData.monthly_trends" :key="i"
                :x="40 + i * 85" y="195" fill="currentColor" class="text-slate-400 text-[10px] font-bold text-center" text-anchor="middle">
                {{ item.month }}
              </text>

              <!-- Attendance Rate curve (Teal) -->
              <!-- Points mapping (40 + i*85, calculated Y) -->
              <!-- e.g. 95.8% mapped to 180 - (rate - 90)*16 -->
              <path d="M 40 87.2 Q 82.5 75 125 80.8 T 210 68 T 295 98.4 T 380 76 T 465 71.2"
                fill="none" stroke="currentColor" stroke-width="3" class="text-teal-500" stroke-linecap="round" />
              
              <!-- Sparkle points for hover -->
              <circle v-for="(item, i) in ytdData.monthly_trends" :key="'p'+i"
                :cx="40 + i * 85" :cy="180 - (item.rate - 90) * 16" r="4" fill="white" stroke="currentColor" stroke-width="2" class="text-teal-500 cursor-pointer" />

              <!-- Tooltips/Hover value placeholders -->
              <g v-for="(item, i) in ytdData.monthly_trends" :key="'t'+i" class="opacity-0 hover:opacity-100 transition-opacity duration-200">
                <rect :x="40 + i * 85 - 25" :y="180 - (item.rate - 90) * 16 - 25" width="50" height="18" rx="4" fill="currentColor" class="text-slate-800 dark:text-slate-900" />
                <text :x="40 + i * 85" :y="180 - (item.rate - 90) * 16 - 13" fill="white" class="text-[9px] font-black" text-anchor="middle">
                  {{ item.rate }}%
                </text>
              </g>

              <!-- Late cases bars (Rose bars) -->
              <rect v-for="(item, i) in ytdData.monthly_trends" :key="'b'+i"
                :x="40 + i * 85 - 8" :y="180 - item.lates * 8" width="6" :height="item.lates * 8" rx="2" fill="currentColor" class="text-rose-450/40 dark:text-rose-500/20" />
              <text v-for="(item, i) in ytdData.monthly_trends" :key="'l'+i"
                :x="40 + i * 85 - 5" :y="180 - item.lates * 8 - 4" fill="currentColor" class="text-rose-600 dark:text-rose-400 text-[8px] font-bold" text-anchor="middle">
                {{ item.lates }}
              </text>
            </svg>
          </div>
          
          <div class="flex items-center gap-4 text-xs font-bold self-center pt-2">
            <span class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400">
              <span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span>
              Attendance rate (%)
            </span>
            <span class="flex items-center gap-1.5 text-rose-500">
              <span class="w-2.5 h-1.5 rounded-xs bg-rose-500/30"></span>
              Late cases count
            </span>
          </div>
        </div>

        <!-- Department performance analysis -->
        <div class="card p-6 bg-white dark:bg-slate-800 flex flex-col space-y-4">
          <div>
            <h3 class="text-base font-bold text-slate-850 dark:text-white">Department Head-to-Head Comparison</h3>
            <p class="text-xs text-slate-400">Overview of metrics across different organizational divisions.</p>
          </div>

          <div class="space-y-4 flex-1 flex flex-col justify-center">
            <div v-for="dept in ytdData.department_stats" :key="dept.name" class="space-y-1.5">
              <div class="flex justify-between items-center text-xs font-bold">
                <span class="text-slate-700 dark:text-slate-350">{{ dept.name }} ({{ dept.members }} members)</span>
                <span class="text-teal-600 dark:text-teal-450">{{ dept.rate }}% Attendance</span>
              </div>
              
              <!-- Progress Bar -->
              <div class="w-full bg-slate-100 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                <div class="bg-teal-500 h-2.5 rounded-full" :style="{ width: dept.rate + '%' }"></div>
              </div>

              <!-- Indicators footer -->
              <div class="flex items-center gap-3 text-[10px] text-slate-400">
                <span>Lates logged: <strong class="text-rose-500 font-bold">{{ dept.lates }}</strong></span>
                <span>•</span>
                <span>Undertime hours: <strong class="text-amber-500 font-bold">{{ dept.undertime }}h</strong></span>
                <span>•</span>
                <span>Absences: <strong class="text-slate-600 dark:text-slate-300 font-bold">{{ dept.absences }}</strong></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 3: Detail summary panels (Tardy listings & warnings) -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Top tardiness occurrences -->
        <div class="card p-6 bg-white dark:bg-slate-800 lg:col-span-2 space-y-4">
          <div>
            <h3 class="text-base font-bold text-slate-850 dark:text-white">Top Tardiness Occurrences</h3>
            <p class="text-xs text-slate-400">Employees with highest delay frequencies this calendar year.</p>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 uppercase tracking-wider font-semibold">
                  <th class="py-2.5">Employee</th>
                  <th class="py-2.5">Designation</th>
                  <th class="py-2.5 text-center">Late Occurrences</th>
                  <th class="py-2.5 text-center">Total Lost Minutes</th>
                  <th class="py-2.5 text-right">Status Threshold</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-850">
                <tr v-for="emp in ytdData.top_violators" :key="emp.name" class="text-slate-700 dark:text-slate-300">
                  <td class="py-3 font-bold text-slate-900 dark:text-white">{{ emp.name }}</td>
                  <td class="py-3 text-slate-500">{{ emp.rank }}</td>
                  <td class="py-3 text-center text-rose-500 font-bold">{{ emp.lates }} cases</td>
                  <td class="py-3 text-center font-mono font-bold">{{ emp.mins }} mins</td>
                  <td class="py-3 text-right">
                    <span :class="[
                      emp.lates >= 10 ? 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-450 border-rose-100' : 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-450 border-amber-100',
                      'px-2 py-0.5 border rounded text-[10px] font-black uppercase tracking-wider'
                    ]">
                      {{ emp.lates >= 10 ? 'Action limit' : 'Warning state' }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Compliance & Warnings Widget -->
        <div class="card p-6 bg-white dark:bg-slate-800 space-y-4">
          <div>
            <h3 class="text-base font-bold text-slate-850 dark:text-white">Active Compliance Alerts</h3>
            <p class="text-xs text-slate-400">Trigger warnings for policy violations.</p>
          </div>

          <div class="space-y-3">
            <!-- Warning 1 -->
            <div class="p-3 bg-rose-500/5 border border-rose-200/50 dark:border-rose-900/20 rounded-xl flex gap-3 items-start">
              <i class="mdi mdi-alert-decagram text-rose-500 text-xl mt-0.5"></i>
              <div class="space-y-1">
                <p class="text-xs font-bold text-slate-850 dark:text-white">Tardiness Threshold Breached</p>
                <p class="text-[11px] text-slate-555 dark:text-slate-400 leading-relaxed">
                  <strong>Sarah L. Johnson</strong> reached 12 late entries. Code policy requires initiating coaching logs.
                </p>
              </div>
            </div>

            <!-- Warning 2 -->
            <div class="p-3 bg-amber-500/5 border border-amber-200/50 dark:border-amber-900/20 rounded-xl flex gap-3 items-start">
              <i class="mdi mdi-alert-octagon text-amber-600 text-xl mt-0.5"></i>
              <div class="space-y-1">
                <p class="text-xs font-bold text-slate-850 dark:text-white">AWOL Monitoring Alert</p>
                <p class="text-[11px] text-slate-555 dark:text-slate-400 leading-relaxed">
                  <strong>Min-Ji Kim</strong> absent for 3 consecutive rest swaps without leave application. HR case opened.
                </p>
              </div>
            </div>

            <!-- Policy info box -->
            <div class="p-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 rounded-xl text-center">
              <p class="text-[10px] text-slate-500 dark:text-slate-400">
                Need to amend team threshold levels? Please consult the <a href="#" @click.prevent class="text-teal-650 dark:text-teal-450 hover:underline">HR preference panel</a>.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import { useManagementReports } from "../../script/useManagementReports";
import LoadingState from "@/src/components/LoadingState.vue";

const {
  isLoading,
  ytdData,
  fetchYTD,
  print
} = useManagementReports();

onMounted(() => {
  fetchYTD();
});

function refresh() {
  fetchYTD();
}
</script>