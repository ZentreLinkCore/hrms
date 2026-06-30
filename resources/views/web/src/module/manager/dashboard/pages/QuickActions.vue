<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingCount: { type: Number, default: 0 },
  holidays: { type: Array, default: () => [] }
});

const router = useRouter();

const actions = [
  {
    id: 1,
    title: 'Review Pending',
    description: 'Approve or decline team requests',
    icon: 'clipboard-check',
    color: 'indigo',
    primary: true,
    path: '/manager/dashboard',
    query: { filter: 'pending' }
  },
  {
    id: 2,
    title: 'Team Attendance',
    description: "View today's team check-ins",
    icon: 'users',
    color: 'emerald',
    path: '/manager/myteam/attendance'
  },
  {
    id: 3,
    title: 'File on Behalf',
    description: 'Submit request for a team member',
    icon: 'user-plus',
    color: 'amber',
    path: '/manager/myteam/filing-in-behalf'
  },
  {
    id: 4,
    title: 'Management Reports',
    description: 'Tardiness, absences, YTD stats',
    icon: 'chart',
    color: 'slate',
    path: '/manager/management-reports/tardiness-report'
  },
  {
    id: 5,
    title: 'Duty Roster',
    description: 'Manage staff schedules',
    icon: 'calendar',
    color: 'slate',
    path: '/manager/staff-scheduler/duty-roster'
  }
];

const safeHolidays = computed(() => (Array.isArray(props.holidays) ? props.holidays : []));

const upcomingItems = computed(() => {
  const items = [];
  if (props.pendingCount > 0) {
    items.push({
      id: 'pending',
      title: `${props.pendingCount} approval${props.pendingCount !== 1 ? 's' : ''} pending`,
      time: 'Needs your action',
      type: 'pending'
    });
  }
  const nextHoliday = safeHolidays.value[0];
  if (nextHoliday) {
    items.push({
      id: 'holiday',
      title: nextHoliday.title,
      time: `${nextHoliday.monthname} ${nextHoliday.day}`,
      type: 'holiday'
    });
  }
  if (items.length === 0) {
    items.push({
      id: 'clear',
      title: 'All caught up!',
      time: 'No urgent items',
      type: 'clear'
    });
  }
  return items.slice(0, 3);
});

const navigate = (path, query) => {
  if (query) router.push({ path, query });
  else router.push(path);
};
</script>

<template>
  <div class="card h-full flex flex-col">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common manager tasks at your fingertips</p>
    </div>

    <div class="p-4 md:p-6 flex-1">
      <div class="grid grid-cols-1 gap-3">
        <button
          v-for="action in actions"
          :key="action.id"
          @click="navigate(action.path, action.query)"
          :class="[
            'relative flex items-center gap-4 p-4 rounded-xl text-left transition-all duration-200 border group',
            action.primary
              ? 'bg-gradient-to-r from-indigo-600 to-indigo-500 border-indigo-500 text-white shadow-sm hover:shadow-md hover:from-indigo-700 hover:to-indigo-600'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-indigo-200 dark:hover:border-indigo-600 hover:bg-indigo-50/30 dark:hover:bg-indigo-900/20'
          ]"
        >
          <div
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary
                ? 'bg-white/20'
                : action.color === 'indigo' ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400' : '',
              !action.primary && action.color === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
              !action.primary && action.color === 'amber' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
              !action.primary && action.color === 'slate' ? 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400' : ''
            ]"
          >
            <svg v-if="action.icon === 'clipboard-check'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <svg v-else-if="action.icon === 'users'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else-if="action.icon === 'user-plus'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            <svg v-else-if="action.icon === 'chart'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <svg v-else-if="action.icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>

          <div class="flex-1 min-w-0">
            <p :class="['text-sm font-medium', action.primary ? 'text-white' : 'text-slate-900 dark:text-white']">
              {{ action.title }}
            </p>
            <p :class="['text-xs mt-0.5', action.primary ? 'text-white/70' : 'text-slate-500 dark:text-slate-400']">
              {{ action.description }}
            </p>
          </div>

          <div
            v-if="action.id === 1 && pendingCount > 0"
            class="absolute top-3 right-10 w-5 h-5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
          >
            {{ pendingCount }}
          </div>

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

    <div class="p-4 md:p-6 pt-0 border-t border-slate-100 dark:border-slate-700 mt-auto">
      <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3 mt-4">Reminders</h4>
      <div class="space-y-2">
        <div
          v-for="item in upcomingItems"
          :key="item.id"
          class="flex items-center gap-3 p-2 -mx-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
        >
          <div
            :class="[
              'w-2 h-2 rounded-full flex-shrink-0',
              item.type === 'pending' ? 'bg-amber-500 animate-pulse' : '',
              item.type === 'holiday' ? 'bg-indigo-500' : '',
              item.type === 'clear' ? 'bg-emerald-500' : ''
            ]"
          />
          <div class="flex-1 min-w-0">
            <p class="text-sm text-slate-700 dark:text-slate-300 truncate">{{ item.title }}</p>
          </div>
          <span class="text-xs text-slate-400 dark:text-slate-500 flex-shrink-0">{{ item.time }}</span>
        </div>
      </div>
    </div>
  </div>
</template>
