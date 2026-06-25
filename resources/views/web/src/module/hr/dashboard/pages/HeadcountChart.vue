<script setup>
import { ref } from 'vue'

const activeTab = ref('headcount')
const activePeriod = ref('yearly')

const tabs = [
  { id: 'headcount', label: 'Headcount' },
  { id: 'turnover', label: 'Turnover' },
  { id: 'hiring', label: 'Hiring' },
]

const periods = [
  { id: 'monthly', label: 'Monthly' },
  { id: 'quarterly', label: 'Quarterly' },
  { id: 'yearly', label: 'Yearly' },
]

// Placeholder data for the chart visualization
const chartData = ref([
  { month: 'Jan', value: 1180 },
  { month: 'Feb', value: 1195 },
  { month: 'Mar', value: 1210 },
  { month: 'Apr', value: 1225 },
  { month: 'May', value: 1240 },
  { month: 'Jun', value: 1255 },
  { month: 'Jul', value: 1248 },
  { month: 'Aug', value: 1262 },
  { month: 'Sep', value: 1270 },
  { month: 'Oct', value: 1280 },
  { month: 'Nov', value: 1278 },
  { month: 'Dec', value: 1284 },
])

const maxValue = Math.max(...chartData.value.map(d => d.value))
const minValue = Math.min(...chartData.value.map(d => d.value))
</script>

<template>
  <div class="card h-full">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Workforce Analytics</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Employee headcount trends over time</p>
        </div>
        
        <!-- Period Toggle -->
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

      <!-- Tabs -->
      <div class="flex items-center gap-6 mt-4 border-b border-slate-100 dark:border-slate-700 -mb-px">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'pb-3 text-sm font-medium transition-colors relative',
            activeTab === tab.id 
              ? 'text-teal-600' 
              : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300'
          ]"
        >
          {{ tab.label }}
          <span 
            v-if="activeTab === tab.id"
            class="absolute bottom-0 left-0 right-0 h-0.5 bg-teal-600 rounded-full"
          />
        </button>
      </div>
    </div>

    <!-- Chart Content -->
    <div class="p-5 md:p-6">
      <!-- Summary Stats -->
      <div class="flex items-center gap-8 mb-6">
        <div>
          <p class="text-3xl font-bold text-slate-900 dark:text-white">1,284</p>
          <p class="text-sm text-slate-500 dark:text-slate-400">Total Employees</p>
        </div>
        <div class="h-10 w-px bg-slate-200 dark:bg-slate-700" />
        <div>
          <div class="flex items-center gap-1">
            <span class="text-lg font-semibold text-emerald-600 dark:text-emerald-400">+8.8%</span>
            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>
          </div>
          <p class="text-sm text-slate-500 dark:text-slate-400">Growth YoY</p>
        </div>
        <div class="h-10 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block" />
        <div class="hidden sm:block">
          <p class="text-lg font-semibold text-slate-700 dark:text-slate-300">104</p>
          <p class="text-sm text-slate-500 dark:text-slate-400">New Hires YTD</p>
        </div>
      </div>

      <!-- Chart Placeholder - Visual Bar Chart -->
      <div class="relative h-64">
        <!-- Y-Axis Labels -->
        <div class="absolute left-0 top-0 bottom-8 w-12 flex flex-col justify-between text-xs text-slate-400 dark:text-slate-500">
          <span>{{ maxValue }}</span>
          <span>{{ Math.round((maxValue + minValue) / 2) }}</span>
          <span>{{ minValue }}</span>
        </div>

        <!-- Chart Area -->
        <div class="ml-14 h-full flex items-end gap-2 sm:gap-3 pb-8">
          <div 
            v-for="(data, index) in chartData" 
            :key="data.month"
            class="flex-1 flex flex-col items-center group"
          >
            <!-- Bar -->
            <div class="relative w-full flex justify-center">
              <!-- Tooltip -->
              <div class="absolute bottom-full mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                <div class="bg-slate-800 dark:bg-slate-700 text-white text-xs font-medium px-2 py-1 rounded shadow-lg whitespace-nowrap">
                  {{ data.value }} employees
                </div>
              </div>
              
              <div 
                :class="[
                  'w-full max-w-[32px] rounded-t-md transition-all duration-300 cursor-pointer',
                  'hover:opacity-80',
                  index === chartData.length - 1 ? 'bg-teal-500' : 'bg-teal-200 dark:bg-teal-800'
                ]"
                :style="{ 
                  height: `${((data.value - minValue) / (maxValue - minValue)) * 180 + 20}px` 
                }"
              />
            </div>
            
            <!-- X-Axis Label -->
            <span class="mt-2 text-xs text-slate-400 dark:text-slate-500">{{ data.month }}</span>
          </div>
        </div>

        <!-- Grid Lines -->
        <div class="absolute left-14 right-0 top-0 bottom-8 pointer-events-none">
          <div class="h-full flex flex-col justify-between">
            <div class="border-t border-dashed border-slate-200 dark:border-slate-700" />
            <div class="border-t border-dashed border-slate-200 dark:border-slate-700" />
            <div class="border-t border-dashed border-slate-200 dark:border-slate-700" />
          </div>
        </div>
      </div>

      <!-- Legend -->
      <div class="flex items-center justify-center gap-6 mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center gap-2">
          <div class="w-3 h-3 rounded-sm bg-teal-200 dark:bg-teal-800" />
          <span class="text-xs text-slate-500 dark:text-slate-400">Previous Months</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-3 h-3 rounded-sm bg-teal-500" />
          <span class="text-xs text-slate-500 dark:text-slate-400">Current Month</span>
        </div>
      </div>
    </div>
  </div>
</template>
