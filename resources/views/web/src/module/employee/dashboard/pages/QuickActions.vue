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
    title: 'File a Leave',
    description: 'Apply for paid time-off',
    icon: 'calendar',
    color: 'teal',
    primary: true,
    path: '/employee/timekeeping-applications',
    query: { type: 'leave' }
  },
  {
    id: 2,
    title: 'File Overtime',
    description: 'Claim extra rendered hours',
    icon: 'clock',
    color: 'emerald',
    path: '/employee/timekeeping-applications',
    query: { type: 'ot' }
  },
  {
    id: 3,
    title: 'Request Change Shift',
    description: 'Swap or adjust shift timing',
    icon: 'swap',
    color: 'amber',
    path: '/employee/timekeeping-applications',
    query: { type: 'cs' }
  },
  {
    id: 4,
    title: 'Apply for a Loan',
    description: 'Submit salary or emergency loan',
    icon: 'cash',
    color: 'slate',
    path: '/employee/loans'
  },
  {
    id: 5,
    title: 'View Payslip',
    description: 'Check breakdown of earnings',
    icon: 'document',
    color: 'slate',
    path: '/employee/payslip'
  }
];

const upcomingItems = computed(() => {
  const items = [];
  if (props.pendingCount > 0) {
    items.push({
      id: 'pending',
      title: `${props.pendingCount} pending request${props.pendingCount !== 1 ? 's' : ''}`,
      time: 'Needs your attention',
      type: 'pending'
    });
  }
  const nextHoliday = props.holidays?.[0];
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
  <div class="card h-full flex flex-col border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common tasks at your fingertips</p>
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
              ? 'bg-gradient-to-r from-[#CB793A] to-[#B5722F] border-[#CB793A] text-white shadow-sm hover:shadow-md hover:from-[#B5722F] hover:to-[#9C5A22]'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-[#E2A35A]/50 dark:hover:border-[#E2A35A]/60 hover:bg-[#FBF0E3]/40 dark:hover:bg-[#CB793A]/10'
          ]"
        >
          <div
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary
                ? 'bg-white/20'
                : action.color === 'teal' ? 'bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400' : '',
              !action.primary && action.color === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
              !action.primary && action.color === 'amber' ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
              !action.primary && action.color === 'slate' ? 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400' : ''
            ]"
          >
            <svg v-if="action.icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <svg v-else-if="action.icon === 'clock'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else-if="action.icon === 'swap'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
            </svg>
            <svg v-else-if="action.icon === 'cash'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <svg v-else-if="action.icon === 'document'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
            v-if="action.id === 2 && pendingCount > 0"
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

    <!-- Upcoming / reminders -->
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
              item.type === 'holiday' ? 'bg-amber-500' : '',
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
