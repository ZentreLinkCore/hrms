<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 flex flex-col h-full shadow-xs">
    <!-- Header -->
    <div class="pb-4 border-b border-slate-100 dark:border-slate-700/80">
      <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Quick Actions</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Common HR management and operations tasks</p>
    </div>

    <!-- Tile Grid (Decision 4 Option C Launchpad) -->
    <div class="grid grid-cols-2 gap-3 mt-4 flex-1">
      <button
        v-for="action in actions"
        :key="action.id"
        type="button"
        @click="navigate(action)"
        class="relative flex flex-col items-start p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 hover:bg-white dark:hover:bg-slate-800 hover:border-emerald-300 dark:hover:border-emerald-600 hover:shadow-xs transition-all duration-200 text-left group cursor-pointer"
      >
        <!-- Icon & Badge Container -->
        <div class="flex items-center justify-between w-full mb-2.5">
          <div
            :class="[
              'w-9 h-9 rounded-xl flex items-center justify-center transition-transform group-hover:scale-105 shadow-2xs',
              action.accent === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400' : '',
              action.accent === 'teal' ? 'bg-teal-100 dark:bg-teal-950/80 text-teal-600 dark:text-teal-400' : '',
              action.accent === 'amber' ? 'bg-amber-100 dark:bg-amber-950/80 text-amber-600 dark:text-amber-400' : '',
              action.accent === 'blue' ? 'bg-blue-100 dark:bg-blue-950/80 text-blue-600 dark:text-blue-400' : '',
              action.accent === 'violet' ? 'bg-violet-100 dark:bg-violet-950/80 text-violet-600 dark:text-violet-400' : '',
              action.accent === 'cyan' ? 'bg-cyan-100 dark:bg-cyan-950/80 text-cyan-600 dark:text-cyan-400' : ''
            ]"
          >
            <!-- User Plus -->
            <svg v-if="action.icon === 'user-plus'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <!-- Leave Requests -->
            <svg v-else-if="action.icon === 'calendar-check'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <!-- Company Events -->
            <svg v-else-if="action.icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <!-- Business Units / Org Structure -->
            <svg v-else-if="action.icon === 'domain'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <!-- Profile / Settings -->
            <svg v-else-if="action.icon === 'settings'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <!-- Cash / Payroll Hand-off -->
            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>

          <!-- Pending Count Badge (AC-7) -->
          <span
            v-if="action.showBadge && pendingLeaves > 0"
            class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500 text-white shadow-2xs"
          >
            {{ pendingLeaves }}
          </span>
        </div>

        <p class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors leading-tight">
          {{ action.title }}
        </p>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5 leading-snug truncate w-full">
          {{ action.subtitle }}
        </p>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = withDefaults(
  defineProps<{
    pendingLeaves?: number;
  }>(),
  {
    pendingLeaves: 0
  }
);

const router = useRouter();

const actions = computed(() => [
  {
    id: 'employees',
    title: 'Employees Masterlist',
    subtitle: 'Manage active workforce',
    icon: 'user-plus',
    accent: 'emerald',
    path: '/hr/employees'
  },
  {
    id: 'leaves',
    title: 'Review Leave Requests',
    subtitle: 'Pending applications',
    icon: 'calendar-check',
    accent: 'amber',
    path: '/hr/leave-records',
    showBadge: true
  },
  {
    id: 'events',
    title: 'Company Events',
    subtitle: 'Schedule & milestones',
    icon: 'calendar',
    accent: 'violet',
    path: '/hr/company-events'
  },
  {
    id: 'units',
    title: 'Business Units',
    subtitle: 'Departments & org structure',
    icon: 'domain',
    accent: 'teal',
    path: '/hr/business-units'
  },
  {
    id: 'company_profile',
    title: 'Company Profile',
    subtitle: 'HR preferences & branding',
    icon: 'settings',
    accent: 'blue',
    path: '/hr/company-profile'
  },
  {
    id: 'payroll_handoff',
    title: 'Payroll Portal',
    subtitle: 'Go to payroll processing',
    icon: 'cash',
    accent: 'cyan',
    path: '/payroll/dashboard'
  }
]);

function navigate(action: { path: string }) {
  if (action.path) {
    router.push(action.path);
  }
}
</script>
