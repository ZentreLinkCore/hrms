<script setup>
import { ref } from 'vue'

const quickActions = ref([
  {
    id: 1,
    title: 'Add New Employee',
    description: 'Onboard a new team member',
    icon: 'user-plus',
    color: 'teal',
    primary: true
  },
  {
    id: 2,
    title: 'Create Job Posting',
    description: 'Publish a new position',
    icon: 'briefcase',
    color: 'emerald',
    primary: false
  },
  {
    id: 3,
    title: 'Review Leave Requests',
    description: '3 pending approvals',
    icon: 'calendar',
    color: 'amber',
    primary: false,
    badge: 3
  },
  {
    id: 4,
    title: 'Run Payroll',
    description: 'Process monthly payments',
    icon: 'currency',
    color: 'slate',
    primary: false
  },
])

const upcomingEvents = ref([
  { id: 1, title: 'Team Meeting', time: 'Today, 2:00 PM', type: 'meeting' },
  { id: 2, title: 'Performance Reviews', time: 'Tomorrow, 10:00 AM', type: 'review' },
  { id: 3, title: 'New Hire Orientation', time: 'Feb 12, 9:00 AM', type: 'onboarding' },
])
</script>

<template>
  <div class="card h-full flex flex-col">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common tasks at your fingertips</p>
    </div>

    <!-- Actions Grid -->
    <div class="p-4 md:p-6 flex-1">
      <div class="grid grid-cols-1 gap-3">
        <button
          v-for="action in quickActions"
          :key="action.id"
          :class="[
            'relative flex items-center gap-4 p-4 rounded-xl text-left transition-all duration-200',
            'border group',
            action.primary 
              ? 'bg-gradient-to-r from-teal-600 to-teal-500 border-teal-500 text-white shadow-sm hover:shadow-md hover:from-teal-700 hover:to-teal-600' 
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-teal-200 dark:hover:border-teal-600 hover:bg-teal-50/30 dark:hover:bg-teal-900/20'
          ]"
        >
          <!-- Icon -->
          <div 
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary 
                ? 'bg-white/20' 
                : action.color === 'teal' ? 'bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400' : '',
              !action.primary && action.color === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
              !action.primary && action.color === 'amber' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
              !action.primary && action.color === 'slate' ? 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400' : '',
            ]"
          >
            <!-- User Plus Icon -->
            <template v-if="action.icon === 'user-plus'">
              <svg class="w-5 h-5" :class="action.primary ? 'text-white' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
              </svg>
            </template>
            
            <!-- Briefcase Icon -->
            <template v-else-if="action.icon === 'briefcase'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </template>
            
            <!-- Calendar Icon -->
            <template v-else-if="action.icon === 'calendar'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </template>
            
            <!-- Currency Icon -->
            <template v-else-if="action.icon === 'currency'">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </template>
          </div>

          <!-- Content -->
          <div class="flex-1 min-w-0">
            <p :class="['text-sm font-medium', action.primary ? 'text-white' : 'text-slate-900 dark:text-white']">
              {{ action.title }}
            </p>
            <p :class="['text-xs mt-0.5', action.primary ? 'text-white/70' : 'text-slate-500 dark:text-slate-400']">
              {{ action.description }}
            </p>
          </div>

          <!-- Badge (if exists) -->
          <div 
            v-if="action.badge"
            class="absolute top-3 right-3 w-5 h-5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
          >
            {{ action.badge }}
          </div>

          <!-- Arrow -->
          <svg 
            :class="['w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:translate-x-1', action.primary ? 'text-white/70' : 'text-slate-300 dark:text-slate-600']" 
            fill="none" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Upcoming Events -->
    <div class="p-4 md:p-6 pt-0 border-t border-slate-100 dark:border-slate-700 mt-auto">
      <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3 mt-4">Upcoming Events</h4>
      <div class="space-y-2">
        <div 
          v-for="event in upcomingEvents" 
          :key="event.id"
          class="flex items-center gap-3 p-2 -mx-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer"
        >
          <div 
            :class="[
              'w-2 h-2 rounded-full flex-shrink-0',
              event.type === 'meeting' ? 'bg-teal-500' : '',
              event.type === 'review' ? 'bg-amber-500' : '',
              event.type === 'onboarding' ? 'bg-emerald-500' : '',
            ]"
          />
          <div class="flex-1 min-w-0">
            <p class="text-sm text-slate-700 dark:text-slate-300 truncate">{{ event.title }}</p>
          </div>
          <span class="text-xs text-slate-400 dark:text-slate-500 flex-shrink-0">{{ event.time }}</span>
        </div>
      </div>
    </div>
  </div>
</template>
