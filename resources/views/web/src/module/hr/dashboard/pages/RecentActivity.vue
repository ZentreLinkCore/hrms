<script setup>
import { ref } from 'vue'

const activeFilter = ref('all')

const filters = [
  { id: 'all', label: 'All Activity' },
  { id: 'leaves', label: 'Leaves' },
  { id: 'hiring', label: 'Hiring' },
  { id: 'updates', label: 'Updates' },
]

const activities = ref([
  {
    id: 1,
    type: 'leave_approved',
    user: { name: 'Michael Chen', avatar: 'MC', role: 'Software Engineer' },
    action: 'Leave request approved',
    description: '3 days vacation from Feb 15-17',
    time: '2 minutes ago',
    icon: 'check',
    color: 'emerald'
  },
  {
    id: 2,
    type: 'new_hire',
    user: { name: 'Emily Rodriguez', avatar: 'ER', role: 'Product Designer' },
    action: 'New employee onboarded',
    description: 'Joined the Design team',
    time: '45 minutes ago',
    icon: 'user-plus',
    color: 'teal'
  },
  {
    id: 3,
    type: 'leave_pending',
    user: { name: 'David Kim', avatar: 'DK', role: 'Marketing Manager' },
    action: 'Leave request pending',
    description: 'Sick leave for Feb 10',
    time: '1 hour ago',
    icon: 'clock',
    color: 'amber'
  },
  {
    id: 4,
    type: 'profile_update',
    user: { name: 'Sarah Thompson', avatar: 'ST', role: 'HR Specialist' },
    action: 'Profile updated',
    description: 'Emergency contact information changed',
    time: '2 hours ago',
    icon: 'edit',
    color: 'slate'
  },
  {
    id: 5,
    type: 'promotion',
    user: { name: 'James Wilson', avatar: 'JW', role: 'Senior Developer' },
    action: 'Promoted to Tech Lead',
    description: 'Engineering department',
    time: '3 hours ago',
    icon: 'star',
    color: 'teal'
  },
  {
    id: 6,
    type: 'training',
    user: { name: 'Lisa Park', avatar: 'LP', role: 'Sales Representative' },
    action: 'Completed training',
    description: 'Advanced Sales Techniques certification',
    time: '5 hours ago',
    icon: 'award',
    color: 'emerald'
  },
])
</script>

<template>
  <div class="card">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Recent Activity</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Latest updates from your team</p>
        </div>
        
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all duration-200',
              activeFilter === filter.id 
                ? 'bg-teal-50 dark:bg-teal-900/50 text-teal-700 dark:text-teal-400' 
                : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-slate-300'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <!-- Activity List -->
    <div class="divide-y divide-slate-100 dark:divide-slate-800">
      <article 
        v-for="activity in activities" 
        :key="activity.id"
        class="p-4 md:px-6 hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer group"
      >
        <div class="flex items-start gap-4">
          <!-- Avatar -->
          <div class="relative flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-700 dark:to-slate-800 flex items-center justify-center text-sm font-semibold text-slate-600 dark:text-slate-300">
              {{ activity.user.avatar }}
            </div>
            <!-- Activity type indicator -->
            <div 
              :class="[
                'absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full flex items-center justify-center ring-2 ring-white dark:ring-slate-900',
                activity.color === 'emerald' ? 'bg-emerald-500' : '',
                activity.color === 'teal' ? 'bg-teal-500' : '',
                activity.color === 'amber' ? 'bg-amber-500' : '',
                activity.color === 'slate' ? 'bg-slate-400 dark:bg-slate-500' : '',
              ]"
            >
              <!-- Check Icon -->
              <template v-if="activity.icon === 'check'">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </template>
              
              <!-- User Plus Icon -->
              <template v-else-if="activity.icon === 'user-plus'">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
              </template>
              
              <!-- Clock Icon -->
              <template v-else-if="activity.icon === 'clock'">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </template>
              
              <!-- Edit Icon -->
              <template v-else-if="activity.icon === 'edit'">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </template>
              
              <!-- Star Icon -->
              <template v-else-if="activity.icon === 'star'">
                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
              </template>
              
              <!-- Award Icon -->
              <template v-else-if="activity.icon === 'award'">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
              </template>
            </div>
          </div>

          <!-- Content -->
          <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-2">
              <div>
                <p class="text-sm font-medium text-slate-900 dark:text-white">
                  {{ activity.user.name }}
                  <span class="font-normal text-slate-500 dark:text-slate-400">·</span>
                  <span class="font-normal text-slate-500 dark:text-slate-400">{{ activity.user.role }}</span>
                </p>
                <p class="text-sm text-slate-700 dark:text-slate-300 mt-0.5">{{ activity.action }}</p>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ activity.description }}</p>
              </div>
              <span class="flex-shrink-0 text-xs text-slate-400 dark:text-slate-500 whitespace-nowrap">
                {{ activity.time }}
              </span>
            </div>
          </div>

          <!-- Action Arrow (visible on hover) -->
          <div class="hidden sm:flex items-center opacity-0 group-hover:opacity-100 transition-opacity">
            <svg class="w-5 h-5 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </article>
    </div>

    <!-- Footer -->
    <div class="p-4 md:px-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
      <button class="w-full py-2 text-sm font-medium text-teal-600 hover:text-teal-700 transition-colors">
        View All Activity
      </button>
    </div>
  </div>
</template>
