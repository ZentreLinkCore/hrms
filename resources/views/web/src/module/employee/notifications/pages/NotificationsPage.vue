<template>
  <div class="p-4 sm:p-6 max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
      <div class="flex items-center gap-3">
        <div class="p-3 bg-teal-500/10 text-teal-600 dark:text-teal-400 rounded-xl">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
          </svg>
        </div>
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Notification Center</h1>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            {{ store.unreadCount }} unread notification{{ store.unreadCount === 1 ? '' : 's' }} across all modules
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button
          v-if="store.unreadCount > 0"
          @click="store.markAllAsRead(store.activeTab)"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-teal-600 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded-xl transition-colors cursor-pointer border border-teal-200 dark:border-teal-800"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Mark all read
        </button>

        <router-link
          to="/notifications/settings"
          class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer border border-slate-200 dark:border-slate-700"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          Settings
        </router-link>
      </div>
    </div>

    <!-- Category Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-thin">
      <button
        v-for="tab in categoryTabs"
        :key="tab.id"
        @click="selectTab(tab.id)"
        :class="[
          'px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-all cursor-pointer flex items-center gap-2',
          store.activeTab === tab.id
            ? 'bg-teal-500 text-white shadow-sm shadow-teal-500/20'
            : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 border border-slate-200 dark:border-slate-700'
        ]"
      >
        <span>{{ tab.label }}</span>
        <span
          v-if="getTabCount(tab.id) > 0"
          :class="[
            'text-[10px] px-1.5 py-0.5 rounded-full font-bold',
            store.activeTab === tab.id
              ? 'bg-white/20 text-white'
              : 'bg-teal-500/10 text-teal-600 dark:text-teal-400'
          ]"
        >
          {{ getTabCount(tab.id) }}
        </span>
      </button>
    </div>

    <!-- Filters Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
      <div class="flex items-center gap-4 flex-wrap">
        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300 cursor-pointer">
          <input
            type="checkbox"
            v-model="store.filterUnreadOnly"
            @change="applyFilters"
            class="rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500"
          />
          Unread only
        </label>

        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
          <span>Priority:</span>
          <select
            v-model="store.filterPriority"
            @change="applyFilters"
            class="text-sm bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg px-2.5 py-1 text-slate-800 dark:text-slate-200 focus:ring-teal-500 focus:border-teal-500"
          >
            <option value="all">All Priorities</option>
            <option value="critical">Critical</option>
            <option value="high">High</option>
            <option value="normal">Normal</option>
            <option value="low">Low</option>
          </select>
        </div>
      </div>

      <div class="text-xs text-slate-400">
        Showing {{ store.notifications.length }} of {{ store.totalCount }} notifications
      </div>
    </div>

    <!-- Notifications List -->
    <div v-if="store.loading" class="flex justify-center items-center py-16">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-teal-500"></div>
    </div>

    <div v-else-if="store.notifications.length === 0" class="text-center py-16 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-8">
      <div class="w-16 h-16 mx-auto mb-4 p-4 bg-slate-100 dark:bg-slate-700/50 rounded-2xl text-slate-400">
        <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
      </div>
      <h3 class="text-base font-semibold text-slate-900 dark:text-white">No notifications</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">
        You're all caught up! No notifications found matching your current filter.
      </p>
    </div>

    <div v-else class="space-y-3">
      <div
        v-for="item in store.notifications"
        :key="item.id"
        :class="[
          'bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 border transition-all hover:shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4',
          item.is_read ? 'border-slate-200 dark:border-slate-700' : 'border-teal-200 dark:border-teal-800/60 bg-teal-50/10 dark:bg-teal-900/5',
          getPriorityBorderClass(item.priority)
        ]"
      >
        <div class="flex items-start gap-4 flex-1">
          <!-- Priority / Category Icon -->
          <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0 mt-0.5', getCategoryColorClass(item.category)]">
            <span class="text-base" v-html="getCategoryIcon(item.category)"></span>
          </div>

          <div class="space-y-1 flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="text-xs font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider" :class="getCategoryTagClass(item.category)">
                {{ formatCategory(item.category) }}
              </span>

              <span v-if="item.priority === 'critical'" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400">
                CRITICAL
              </span>
              <span v-else-if="item.priority === 'high'" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                HIGH
              </span>

              <span v-if="!item.is_read" class="w-2 h-2 rounded-full bg-teal-500"></span>
            </div>

            <h4 class="text-sm sm:text-base font-semibold text-slate-900 dark:text-white">
              {{ item.title }}
            </h4>

            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              {{ item.body }}
            </p>

            <div class="flex items-center gap-3 pt-1 text-xs text-slate-400 dark:text-slate-500">
              <span v-if="item.actor">By {{ item.actor.fullname }}</span>
              <span>{{ item.time_ago }}</span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
          <button
            v-if="item.is_actionable"
            @click="navigateAction(item)"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-teal-500 text-white hover:bg-teal-600 transition-colors cursor-pointer"
          >
            View Details
          </button>

          <button
            v-if="!item.is_read"
            @click="store.markAsRead(item.id)"
            title="Mark as read"
            class="p-2 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </button>

          <button
            @click="store.dismissNotification(item.id)"
            title="Dismiss notification"
            class="p-2 text-slate-400 hover:text-red-600 dark:hover:text-red-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="store.totalPages > 1" class="flex items-center justify-between pt-4">
      <button
        :disabled="store.currentPage <= 1"
        @click="goToPage(store.currentPage - 1)"
        class="px-4 py-2 text-sm font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
      >
        Previous
      </button>

      <span class="text-sm text-slate-500 dark:text-slate-400">
        Page {{ store.currentPage }} of {{ store.totalPages }}
      </span>

      <button
        :disabled="store.currentPage >= store.totalPages"
        @click="goToPage(store.currentPage + 1)"
        class="px-4 py-2 text-sm font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
      >
        Next
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useNotificationStore } from '../store/useNotificationStore';
import type { NotificationItem } from '../types';

const router = useRouter();
const store = useNotificationStore();

const categoryTabs = [
  { id: 'all', label: 'All' },
  { id: 'applications_approvals', label: 'Approvals & Requests' },
  { id: 'attendance', label: 'Attendance & Timekeeping' },
  { id: 'payroll_compensation', label: 'Payroll & Payslips' },
  { id: 'announcements', label: 'Announcements' },
  { id: 'hr_lifecycle', label: 'HR Notices' },
  { id: 'messages', label: 'Messages' },
];

onMounted(async () => {
  await store.fetchNotifications(1);
  await store.fetchUnreadCount();
});

const selectTab = (tabId: string) => {
  store.activeTab = tabId;
  store.fetchNotifications(1);
};

const applyFilters = () => {
  store.fetchNotifications(1);
};

const goToPage = (page: number) => {
  store.fetchNotifications(page);
};

const getTabCount = (tabId: string): number => {
  if (tabId === 'all') return store.unreadCount;
  return store.categoryCounts[tabId] || 0;
};

const formatCategory = (category: string): string => {
  const map: Record<string, string> = {
    applications_approvals: 'Approvals',
    attendance: 'Timekeeping',
    payroll_compensation: 'Payroll',
    announcements: 'Announcements',
    hr_lifecycle: 'HR Notice',
    system_alerts: 'Security',
    messages: 'Chat',
  };
  return map[category] || category;
};

const getPriorityBorderClass = (priority: string): string => {
  switch (priority) {
    case 'critical':
      return 'border-l-4 border-l-red-500';
    case 'high':
      return 'border-l-4 border-l-amber-500';
    default:
      return 'border-l-4 border-l-teal-500';
  }
};

const getCategoryColorClass = (category: string): string => {
  switch (category) {
    case 'applications_approvals':
      return 'bg-blue-500/10 text-blue-600 dark:text-blue-400';
    case 'attendance':
      return 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400';
    case 'payroll_compensation':
      return 'bg-violet-500/10 text-violet-600 dark:text-violet-400';
    case 'announcements':
      return 'bg-amber-500/10 text-amber-600 dark:text-amber-400';
    case 'hr_lifecycle':
      return 'bg-rose-500/10 text-rose-600 dark:text-rose-400';
    case 'system_alerts':
      return 'bg-red-500/10 text-red-600 dark:text-red-400';
    case 'messages':
      return 'bg-sky-500/10 text-sky-600 dark:text-sky-400';
    default:
      return 'bg-teal-500/10 text-teal-600 dark:text-teal-400';
  }
};

const getCategoryTagClass = (category: string): string => {
  switch (category) {
    case 'applications_approvals':
      return 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300';
    case 'attendance':
      return 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300';
    case 'payroll_compensation':
      return 'bg-violet-50 dark:bg-violet-900/30 text-violet-700 dark:text-violet-300';
    case 'announcements':
      return 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300';
    case 'hr_lifecycle':
      return 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300';
    default:
      return 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300';
  }
};

const getCategoryIcon = (category: string): string => {
  switch (category) {
    case 'payroll_compensation':
      return '💰';
    case 'attendance':
      return '⏱️';
    case 'applications_approvals':
      return '📋';
    case 'announcements':
      return '📢';
    case 'hr_lifecycle':
      return '⚖️';
    case 'system_alerts':
      return '🛡️';
    case 'messages':
      return '💬';
    default:
      return '🔔';
  }
};

const navigateAction = (item: NotificationItem) => {
  store.markAsRead(item.id);
  if (item.resource_type === 'payslip') {
    router.push('/payslip');
  } else if (item.category === 'attendance') {
    router.push('/attendance');
  } else if (item.category === 'announcements') {
    router.push('/announcements');
  } else if (item.category === 'messages') {
    router.push('/messages');
  }
};
</script>
