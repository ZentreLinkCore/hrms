<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 flex flex-col h-full shadow-xs">
    <!-- Header -->
    <div class="pb-4 border-b border-slate-100 dark:border-slate-700/80">
      <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">Quick Actions</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Common manager operations & reporting shortcuts</p>
    </div>

    <!-- Tile Grid (Launchpad Layout matching HR) -->
    <div class="grid grid-cols-2 gap-3 mt-4 flex-1">
      <button
        v-for="action in actions"
        :key="action.id"
        type="button"
        @click="navigate(action)"
        class="relative flex flex-col items-start p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 hover:bg-white dark:hover:bg-slate-800 hover:border-red-300 dark:hover:border-red-600 hover:shadow-xs transition-all duration-200 text-left group cursor-pointer"
      >
        <!-- Icon & Badge Row -->
        <div class="flex items-center justify-between w-full mb-2.5">
          <div
            :class="[
              'w-9 h-9 rounded-xl flex items-center justify-center transition-transform group-hover:scale-105 shadow-2xs',
              action.accent === 'red' ? 'bg-red-100 dark:bg-red-950/80 text-red-600 dark:text-red-400' : '',
              action.accent === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400' : '',
              action.accent === 'indigo' ? 'bg-indigo-100 dark:bg-indigo-950/80 text-indigo-600 dark:text-indigo-400' : '',
              action.accent === 'amber' ? 'bg-amber-100 dark:bg-amber-950/80 text-amber-600 dark:text-amber-400' : '',
              action.accent === 'purple' ? 'bg-purple-100 dark:bg-purple-950/80 text-purple-600 dark:text-purple-400' : '',
              action.accent === 'teal' ? 'bg-teal-100 dark:bg-teal-950/80 text-teal-600 dark:text-teal-400' : '',
              action.accent === 'slate' ? 'bg-slate-100 dark:bg-slate-750 text-slate-600 dark:text-slate-300' : ''
            ]"
          >
            <i :class="['mdi', action.icon, 'text-lg']"></i>
          </div>

          <!-- Notification Badge on Action Items -->
          <span
            v-if="action.id === 'app_req' && pendingCount > 0"
            class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500 text-white shadow-2xs"
          >
            {{ pendingCount }}
          </span>
        </div>

        <p class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors leading-tight">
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
import type { Holiday } from '../types/types.dashboard';

const props = withDefaults(
  defineProps<{
    pendingCount?: number;
    holidays?: Holiday[];
  }>(),
  {
    pendingCount: 0,
    holidays: () => [],
  }
);

const router = useRouter();

interface ActionItem {
  id: string;
  title: string;
  subtitle: string;
  icon: string;
  accent: 'red' | 'emerald' | 'indigo' | 'amber' | 'purple' | 'teal' | 'slate';
  routeName?: string;
  path?: string;
}

const actions = computed<ActionItem[]>(() => [
  {
    id: 'app_req',
    title: 'Applications Request',
    subtitle: 'Approve or decline filings',
    icon: 'mdi-check-circle-outline',
    accent: 'red',
    path: '/manager/approvers-menu/applications-request',
  },
  {
    id: 'team_att',
    title: 'Team Attendance',
    subtitle: "Today's check-in logs",
    icon: 'mdi-account-clock',
    accent: 'emerald',
    routeName: 'manager_myteam_attendance',
  },
  {
    id: 'team_time',
    title: 'Team Timesheet',
    subtitle: 'Cutoff timesheet details',
    icon: 'mdi-calendar-check',
    accent: 'indigo',
    routeName: 'manager_myteam_timesheet',
  },
  {
    id: 'file_behalf',
    title: 'File on Behalf',
    subtitle: 'Submit for subordinates',
    icon: 'mdi-account-plus',
    accent: 'purple',
    routeName: 'manager_myteam_filing_in_behalf',
  },
  {
    id: 'roster',
    title: 'Duty Roster',
    subtitle: 'Manage shift schedules',
    icon: 'mdi-account-group',
    accent: 'teal',
    routeName: 'manager_staff_scheduler_duty_roster',
  },
  {
    id: 'rep_tardiness',
    title: 'Tardiness Report',
    subtitle: 'Late arrivals analysis',
    icon: 'mdi-clock-alert-outline',
    accent: 'amber',
    routeName: 'manager_management_reports_tardiness',
  },
  {
    id: 'rep_absences',
    title: 'Absences Report',
    subtitle: 'Absenteeism tracking',
    icon: 'mdi-account-remove-outline',
    accent: 'slate',
    routeName: 'manager_management_reports_absences',
  },
  {
    id: 'rep_ytd',
    title: 'YTD Statistics',
    subtitle: 'Annual attendance trends',
    icon: 'mdi-chart-line',
    accent: 'red',
    routeName: 'manager_management_reports_ytd_statistics',
  },
]);

const navigate = (action: ActionItem) => {
  if (action.routeName) {
    router.push({ name: action.routeName });
  } else if (action.path) {
    router.push(action.path);
  }
};
</script>
