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
          class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-medium text-teal-700 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded-xl transition-colors cursor-pointer border border-teal-200 dark:border-teal-800"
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
            ? 'bg-teal-700 text-white shadow-sm shadow-teal-700/20'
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
              : 'bg-teal-500/10 text-teal-700 dark:text-teal-400'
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

      <div class="text-xs text-slate-500 dark:text-slate-400">
        Showing {{ store.notifications.length }} of {{ store.totalCount }} notifications
      </div>
    </div>

    <!-- Notifications List -->
    <div v-if="store.loading" class="flex justify-center items-center py-16">
      <Spinner color="#0F766E" size="36px" />
    </div>

    <div v-else-if="store.notifications.length === 0" class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
      <EmptyState
        title="No notifications"
        description="You're all caught up! No notifications found matching your current filter."
        icon="mdi mdi-bell-off-outline"
      />
    </div>

    <div v-else class="space-y-3 @container">
      <div
        v-for="item in store.notifications"
        :key="item.id"
        @click="navigateAction(item)"
        :class="[
          'bg-white dark:bg-slate-800 rounded-2xl p-4 sm:p-5 border transition-all hover:shadow-md flex flex-col @md:flex-row @md:items-center justify-between gap-4 cursor-pointer',
          item.is_read ? 'border-slate-200 dark:border-slate-700' : 'border-teal-200 dark:border-teal-800/60 bg-teal-50/10 dark:bg-teal-900/5',
        ]"
      >
        <div class="flex items-start gap-4 flex-1">
          <!-- Priority / Category Icon -->
          <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0 mt-0.5', getCategoryColorClass(item.category)]">
            <component :is="getCategoryIcon(item.category)" class="w-5 h-5" />
          </div>

          <div class="space-y-1 flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="text-xs font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider" :class="getCategoryTagClass(item.category)">
                {{ formatCategory(item.category) }}
              </span>

              <span v-if="item.priority === 'critical'" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400">
                CRITICAL
              </span>
              <span v-else-if="item.priority === 'high'" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                HIGH
              </span>

              <!-- Slack-Like Thread Replies Badge -->
              <span
                v-if="!item.is_read && item.data?.unread_replies_count && item.data.unread_replies_count > 1"
                class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-700/50"
              >
                {{ item.data.unread_replies_count }} new replies
              </span>
              <span
                v-else-if="!item.is_read && item.data?.unread_replies_count === 1"
                class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-700/50"
              >
                1 new reply
              </span>

              <span v-if="!item.is_read" class="w-2 h-2 rounded-full bg-teal-500"></span>
            </div>

            <h4 class="text-sm sm:text-base font-semibold text-slate-900 dark:text-white">
              {{ item.title }}
            </h4>

            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              {{ item.body }}
            </p>

            <div class="flex items-center gap-3 pt-1 text-xs text-slate-500 dark:text-slate-400">
              <span v-if="item.data?.conversation_name">
                in {{ item.data.is_direct ? 'Direct Message' : '#' + item.data.conversation_name.replace(/^#/, '') }}
              </span>
              <span v-if="item.actor">By {{ item.actor.fullname }}</span>
              <span>{{ item.time_ago }}</span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 self-end @md:self-center shrink-0">
          <button
            v-if="item.is_actionable"
            @click.stop="navigateAction(item)"
            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-teal-700 text-white hover:bg-teal-800 transition-colors cursor-pointer"
          >
            View Details
          </button>

          <button
            v-if="!item.is_read"
            @click.stop="store.markAsRead(item.id)"
            title="Mark as read"
            class="p-2 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </button>

          <button
            @click.stop="store.dismissNotification(item.id)"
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
import {
  Wallet,
  Clock,
  CheckSquare,
  Megaphone,
  ShieldAlert,
  AlertTriangle,
  MessageSquare,
  Bell,
} from 'lucide-vue-next';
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


const getCategoryColorClass = (category: string): string => {
  switch (category) {
    case 'applications_approvals':
      return 'bg-cat-approvals/10 text-cat-approvals dark:text-cat-approvals-dark';
    case 'attendance':
      return 'bg-cat-attendance/10 text-cat-attendance dark:text-cat-attendance-dark';
    case 'payroll_compensation':
      return 'bg-cat-payroll/10 text-cat-payroll dark:text-cat-payroll-dark';
    case 'announcements':
      return 'bg-cat-announcements/10 text-cat-announcements dark:text-cat-announcements-dark';
    case 'hr_lifecycle':
      return 'bg-cat-hr/10 text-cat-hr dark:text-cat-hr-dark';
    case 'system_alerts':
      return 'bg-cat-system/10 text-cat-system dark:text-cat-system-dark';
    case 'messages':
      return 'bg-cat-messages/10 text-cat-messages dark:text-cat-messages-dark';
    default:
      return 'bg-teal-500/10 text-teal-600 dark:text-teal-400';
  }
};

const getCategoryTagClass = (category: string): string => {
  switch (category) {
    case 'applications_approvals':
      return 'bg-cat-approvals-bg dark:bg-cat-approvals-bg-dark text-cat-approvals-text dark:text-cat-approvals-text-dark';
    case 'attendance':
      return 'bg-cat-attendance-bg dark:bg-cat-attendance-bg-dark text-cat-attendance-text dark:text-cat-attendance-text-dark';
    case 'payroll_compensation':
      return 'bg-cat-payroll-bg dark:bg-cat-payroll-bg-dark text-cat-payroll-text dark:text-cat-payroll-text-dark';
    case 'announcements':
      return 'bg-cat-announcements-bg dark:bg-cat-announcements-bg-dark text-cat-announcements-text dark:text-cat-announcements-text-dark';
    case 'hr_lifecycle':
      return 'bg-cat-hr-bg dark:bg-cat-hr-bg-dark text-cat-hr-text dark:text-cat-hr-text-dark';
    case 'system_alerts':
      return 'bg-cat-system-bg dark:bg-cat-system-bg-dark text-cat-system-text dark:text-cat-system-text-dark';
    case 'messages':
      return 'bg-cat-messages-bg dark:bg-cat-messages-bg-dark text-cat-messages-text dark:text-cat-messages-text-dark';
    default:
      return 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300';
  }
};

const getCategoryIcon = (category: string) => {
  switch (category) {
    case 'payroll_compensation':
      return Wallet;
    case 'attendance':
      return Clock;
    case 'applications_approvals':
      return CheckSquare;
    case 'announcements':
      return Megaphone;
    case 'hr_lifecycle':
      return ShieldAlert;
    case 'system_alerts':
      return AlertTriangle;
    case 'messages':
      return MessageSquare;
    default:
      return Bell;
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
    const convId = item.data?.conversation_id || item.resource_id;
    const msgId = item.data?.message_id;
    const threadRootId = item.data?.thread_root_id;
    if (convId) {
      router.push({
        path: '/messages',
        query: {
          conversation_id: String(convId),
          ...(msgId ? { message_id: String(msgId) } : {}),
          ...(threadRootId ? { thread_root_id: String(threadRootId) } : {}),
        },
      });
    } else {
      router.push('/messages');
    }
  }
};
</script>
