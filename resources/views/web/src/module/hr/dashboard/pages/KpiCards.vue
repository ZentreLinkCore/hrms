<script setup>
import { ref } from 'vue'

const kpiCards = ref([
  {
    id: 1,
    title: 'Total Employees',
    value: '1,284',
    change: '+12',
    changeType: 'positive',
    changeLabel: 'from last month',
    icon: 'users',
    color: 'teal'
  },
  {
    id: 2,
    title: 'Open Positions',
    value: '23',
    change: '+5',
    changeType: 'positive',
    changeLabel: 'new this week',
    icon: 'briefcase',
    color: 'emerald'
  },
  {
    id: 3,
    title: 'Pending Leaves',
    value: '18',
    change: '-3',
    changeType: 'negative',
    changeLabel: 'vs last week',
    icon: 'calendar',
    color: 'slate'
  },
  {
    id: 4,
    title: 'Attendance Rate',
    value: '94.2%',
    change: '+2.1%',
    changeType: 'positive',
    changeLabel: 'from last month',
    icon: 'clock',
    color: 'teal'
  },
])
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
    <article 
      v-for="card in kpiCards" 
      :key="card.id"
      class="card p-5 md:p-6 group cursor-pointer"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            {{ card.value }}
          </p>
          <div class="flex items-center gap-1.5 mt-2">
            <span 
              :class="[
                'inline-flex items-center px-1.5 py-0.5 rounded-md text-xs font-semibold',
                card.changeType === 'positive' 
                  ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400' 
                  : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400'
              ]"
            >
              <svg 
                v-if="card.changeType === 'positive'"
                class="w-3 h-3 mr-0.5" 
                fill="currentColor" 
                viewBox="0 0 20 20"
              >
                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
              <svg 
                v-else
                class="w-3 h-3 mr-0.5" 
                fill="currentColor" 
                viewBox="0 0 20 20"
              >
                <path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
              {{ card.change }}
            </span>
            <span class="text-xs text-slate-400 dark:text-slate-500">{{ card.changeLabel }}</span>
          </div>
        </div>

        <!-- Icon container with different color backgrounds -->
        <div 
          :class="[
            'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110',
            card.color === 'teal' ? 'bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
            card.color === 'slate' ? 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' : '',
          ]"
        >
          <!-- Users Icon -->
          <template v-if="card.icon === 'users'">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </template>

          <!-- Briefcase Icon -->
          <template v-else-if="card.icon === 'briefcase'">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
          </template>

          <!-- Calendar Icon -->
          <template v-else-if="card.icon === 'calendar'">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </template>

          <!-- Clock Icon -->
          <template v-else-if="card.icon === 'clock'">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </template>
        </div>
      </div>

      <!-- Subtle progress indicator -->
      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>Progress</span>
          <span>{{ card.id === 4 ? '94%' : card.id === 1 ? '85%' : card.id === 2 ? '72%' : '45%' }}</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div 
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'teal' ? 'bg-teal-500' : '',
              card.color === 'emerald' ? 'bg-emerald-500' : '',
              card.color === 'slate' ? 'bg-slate-400' : '',
            ]"
            :style="{ width: card.id === 4 ? '94%' : card.id === 1 ? '85%' : card.id === 2 ? '72%' : '45%' }"
          />
        </div>
      </div>
    </article>
  </div>
</template>
