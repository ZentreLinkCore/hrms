<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingLeaves: { type: Number, default: 0 }
});

const router = useRouter();

const actions = [
  { id: 1, title: 'Add New Employee', description: 'Onboard a new team member', icon: 'user-plus', color: 'emerald', primary: true, path: '/hr/employees/new' },
  { id: 2, title: 'Create Job Posting', description: 'Publish a new position', icon: 'briefcase', color: 'purple', path: '/hr/recruitment' },
  { id: 3, title: 'Review Leave Requests', description: 'Pending approvals', icon: 'calendar', color: 'amber', path: '/hr/dashboard', query: { section: 'leaves' }, badge: true },
  { id: 4, title: 'Run Payroll', description: 'Process monthly payments', icon: 'currency', color: 'slate', path: '/hr/payroll' }
];

function navigate(action) {
  if (action.query) router.push({ path: action.path, query: action.query });
  else if (action.path) router.push(action.path);
}
</script>

<template>
  <div class="card h-full flex flex-col">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common HR tasks at your fingertips</p>
    </div>

    <div class="p-4 md:p-6 flex-1">
      <div class="grid grid-cols-1 gap-3">
        <button
          v-for="action in actions"
          :key="action.id"
          @click="navigate(action)"
          :class="[
            'relative flex items-center gap-4 p-4 rounded-xl text-left transition-all duration-200 border group',
            action.primary
              ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 border-emerald-500 text-white shadow-sm hover:shadow-md hover:from-emerald-700 hover:to-emerald-600'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-emerald-200 dark:hover:border-emerald-600 hover:bg-emerald-50/30 dark:hover:bg-emerald-900/20'
          ]"
        >
          <div
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary ? 'bg-white/20' : 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400'
            ]"
          >
            <svg v-if="action.icon === 'user-plus'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <svg v-else-if="action.icon === 'briefcase'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <svg v-else-if="action.icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <svg v-else-if="action.icon === 'currency'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p :class="['text-sm font-medium', action.primary ? 'text-white' : 'text-slate-900 dark:text-white']">{{ action.title }}</p>
            <p :class="['text-xs mt-0.5', action.primary ? 'text-white/70' : 'text-slate-500 dark:text-slate-400']">{{ action.description }}</p>
          </div>
          <div
            v-if="action.badge && pendingLeaves > 0"
            class="absolute top-3 right-10 w-5 h-5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
          >
            {{ pendingLeaves }}
          </div>
          <svg :class="['w-5 h-5 flex-shrink-0 transition-transform group-hover:translate-x-1', action.primary ? 'text-white/70' : 'text-slate-300']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>
