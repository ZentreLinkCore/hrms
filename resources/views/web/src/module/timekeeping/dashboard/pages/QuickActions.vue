<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingTotal: { type: Number, default: 0 },
  alertCount: { type: Number, default: 0 }
});

const emit = defineEmits(['assign-shift']);

const router = useRouter();

const actions = [
  {
    id: 1,
    title: 'Assign Shift',
    description: 'Add or modify roster assignment',
    icon: 'plus',
    color: 'emerald',
    primary: true,
    action: 'assign'
  },
  {
    id: 2,
    title: 'Review Approval Queue',
    description: 'Process pending sign-offs',
    icon: 'clipboard',
    color: 'amber',
    path: '/timekeeping/dashboard',
    query: { section: 'queue' }
  },
  {
    id: 3,
    title: 'View Roster Calendar',
    description: 'Inspect team schedules',
    icon: 'calendar',
    color: 'teal',
    path: '/timekeeping/dashboard',
    query: { section: 'schedule' }
  },
  {
    id: 4,
    title: 'Attendance Reports',
    description: 'Tardiness & absence logs',
    icon: 'chart',
    color: 'slate',
    path: '/timekeeping/reports'
  }
];

const reminders = computed(() => {
  const items = [];
  if (props.pendingTotal > 0) {
    items.push({ id: 'queue', title: `${props.pendingTotal} pending approval${props.pendingTotal !== 1 ? 's' : ''}`, time: 'Needs review', type: 'pending' });
  }
  if (props.alertCount > 0) {
    items.push({ id: 'alerts', title: `${props.alertCount} urgent alert${props.alertCount !== 1 ? 's' : ''}`, time: 'Resolve now', type: 'alert' });
  }
  if (items.length === 0) {
    items.push({ id: 'clear', title: 'Operations running smoothly', time: 'No urgent items', type: 'clear' });
  }
  return items;
});

function handleAction(action) {
  if (action.action === 'assign') {
    emit('assign-shift');
    return;
  }
  if (action.query) router.push({ path: action.path, query: action.query });
  else if (action.path) router.push(action.path);
}
</script>

<template>
  <div class="card h-full flex flex-col">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common timekeeping operations</p>
    </div>

    <div class="p-4 md:p-6 flex-1">
      <div class="grid grid-cols-1 gap-3">
        <button
          v-for="action in actions"
          :key="action.id"
          @click="handleAction(action)"
          :class="[
            'relative flex items-center gap-4 p-4 rounded-xl text-left transition-all duration-200 border group',
            action.primary
              ? 'bg-gradient-to-r from-blue-600 to-blue-500 border-blue-500 text-white shadow-sm hover:shadow-md hover:from-blue-700 hover:to-blue-600'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-blue-200 dark:hover:border-blue-600 hover:bg-blue-50/30 dark:hover:bg-blue-900/20'
          ]"
        >
          <div
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary ? 'bg-white/20' : 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400'
            ]"
          >
            <svg v-if="action.icon === 'plus'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <svg v-else-if="action.icon === 'clipboard'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <svg v-else-if="action.icon === 'calendar'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <svg v-else-if="action.icon === 'chart'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p :class="['text-sm font-medium', action.primary ? 'text-white' : 'text-slate-900 dark:text-white']">{{ action.title }}</p>
            <p :class="['text-xs mt-0.5', action.primary ? 'text-white/70' : 'text-slate-500 dark:text-slate-400']">{{ action.description }}</p>
          </div>
          <div
            v-if="action.id === 2 && pendingTotal > 0"
            class="absolute top-3 right-10 w-5 h-5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
          >
            {{ pendingTotal }}
          </div>
          <svg :class="['w-5 h-5 flex-shrink-0 transition-transform group-hover:translate-x-1', action.primary ? 'text-white/70' : 'text-slate-300']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>

    <div class="p-4 md:p-6 pt-0 border-t border-slate-100 dark:border-slate-700 mt-auto">
      <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3 mt-4">Reminders</h4>
      <div class="space-y-2">
        <div v-for="item in reminders" :key="item.id" class="flex items-center gap-3 p-2 -mx-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
          <div
            :class="[
              'w-2 h-2 rounded-full flex-shrink-0',
              item.type === 'pending' ? 'bg-amber-500 animate-pulse' : '',
              item.type === 'alert' ? 'bg-rose-500 animate-pulse' : '',
              item.type === 'clear' ? 'bg-emerald-500' : ''
            ]"
          />
          <div class="flex-1 min-w-0">
            <p class="text-sm text-slate-700 dark:text-slate-300 truncate">{{ item.title }}</p>
          </div>
          <span class="text-xs text-slate-400 flex-shrink-0">{{ item.time }}</span>
        </div>
      </div>
    </div>
  </div>
</template>
