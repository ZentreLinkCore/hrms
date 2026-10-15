import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { useNotificationsApi } from '../api/notificationsApi';
import { getEcho } from '@/app/echo';
import type {
  NotificationItem,
  NotificationSettings,
  NotificationPreference,
} from '../types';

export const useNotificationStore = defineStore('notifications', () => {
  const api = useNotificationsApi();

  const notifications = ref<NotificationItem[]>([]);
  const unreadCount = ref<number>(0);
  const categoryCounts = ref<Record<string, number>>({});
  const loading = ref<boolean>(false);
  const currentPage = ref<number>(1);
  const totalPages = ref<number>(1);
  const totalCount = ref<number>(0);

  const activeTab = ref<string>('all');
  const filterUnreadOnly = ref<boolean>(false);
  const filterPriority = ref<string>('all');

  const settings = ref<NotificationSettings | null>(null);
  const preferences = ref<NotificationPreference[]>([]);

  let echoChannelName: string | null = null;

  const hasUnread = computed(() => unreadCount.value > 0);

  /**
   * Fetch paginated notifications with active filters.
   */
  const fetchNotifications = async (page: number = 1) => {
    loading.value = true;
    try {
      const params: any = {
        page,
        per_page: 15,
      };

      if (activeTab.value !== 'all') {
        params.category = activeTab.value;
      }
      if (filterUnreadOnly.value) {
        params.unread_only = 1;
      }
      if (filterPriority.value !== 'all') {
        params.priority = filterPriority.value;
      }

      const response = await api.getNotifications(params);
      notifications.value = response.data;
      currentPage.value = response.current_page;
      totalPages.value = response.last_page;
      totalCount.value = response.total;
    } catch (err) {
      console.error('Failed to fetch notifications:', err);
    } finally {
      loading.value = false;
    }
  };

  /**
   * Fetch unread counts and category breakdown.
   */
  const fetchUnreadCount = async () => {
    try {
      const response = await api.getUnreadCount();
      unreadCount.value = response.total_unread;
      categoryCounts.value = response.by_category;
    } catch (err) {
      console.error('Failed to fetch unread count:', err);
    }
  };

  /**
   * Mark a single notification as read.
   */
  const markAsRead = async (id: number) => {
    // Optimistic update
    const target = notifications.value.find((n) => n.id === id);
    if (target && !target.is_read) {
      target.is_read = true;
      target.read_at = new Date().toISOString();
      if (unreadCount.value > 0) {
        unreadCount.value--;
      }
    }

    try {
      const res = await api.markAsRead(id);
      if (res && typeof res.unread_count === 'number') {
        unreadCount.value = res.unread_count;
      }
    } catch (err) {
      console.error('Failed to mark notification read:', err);
    }
  };

  /**
   * Mark all unread notifications as read.
   */
  const markAllAsRead = async (category?: string) => {
    // Optimistic update
    notifications.value.forEach((n) => {
      if (!category || category === 'all' || n.category === category) {
        n.is_read = true;
        n.read_at = new Date().toISOString();
      }
    });
    if (!category || category === 'all') {
      unreadCount.value = 0;
    }

    try {
      const res = await api.markAllAsRead(category);
      if (res && typeof res.unread_count === 'number') {
        unreadCount.value = res.unread_count;
      }
    } catch (err) {
      console.error('Failed to mark all notifications read:', err);
    }
  };

  /**
   * Soft-delete/dismiss a notification.
   */
  const dismissNotification = async (id: number) => {
    const idx = notifications.value.findIndex((n) => n.id === id);
    if (idx !== -1) {
      const item = notifications.value[idx];
      if (!item.is_read && unreadCount.value > 0) {
        unreadCount.value--;
      }
      notifications.value.splice(idx, 1);
    }

    try {
      const res = await api.dismissNotification(id);
      if (res && typeof res.unread_count === 'number') {
        unreadCount.value = res.unread_count;
      }
    } catch (err) {
      console.error('Failed to dismiss notification:', err);
    }
  };

  /**
   * Fetch settings and preferences.
   */
  const fetchSettings = async () => {
    try {
      const res = await api.getSettings();
      settings.value = res.settings;
      preferences.value = res.preferences;
    } catch (err) {
      console.error('Failed to fetch notification settings:', err);
    }
  };

  /**
   * Update master settings.
   */
  const updateSettings = async (payload: Partial<NotificationSettings>) => {
    try {
      const res = await api.updateSettings(payload);
      settings.value = res.settings;
      preferences.value = res.preferences;
      return true;
    } catch (err) {
      console.error('Failed to update settings:', err);
      throw err;
    }
  };

  /**
   * Update category preference.
   */
  const updatePreference = async (
    category: string,
    channels: { channel_in_app?: boolean; channel_push?: boolean; channel_email?: boolean }
  ) => {
    try {
      const updated = await api.updatePreference(category, channels);
      const idx = preferences.value.findIndex((p) => p.category === category);
      if (idx !== -1) {
        preferences.value[idx] = updated;
      }
      return updated;
    } catch (err) {
      console.error('Failed to update preference:', err);
      throw err;
    }
  };

  /**
   * Subscribe to real-time Echo WebSocket channel for this user.
   */
  const subscribeEcho = (userId: number) => {
    if (!userId || echoChannelName) return;
    try {
      const echo = getEcho();
      if (!echo) return;

      echoChannelName = `user.${userId}`;
      const channel = echo.private(echoChannelName);

      channel.listen('.NotificationCreated', (payload: any) => {
        const item: NotificationItem = payload.notification || payload;
        // Check if item already exists (e.g. updated thread reply notification)
        const idx = notifications.value.findIndex((n) => n.id === item.id);
        if (idx !== -1) {
          notifications.value.splice(idx, 1);
          notifications.value.unshift(item);
        } else {
          notifications.value.unshift(item);
          totalCount.value++;
        }
        if (typeof payload.unread_count === 'number') {
          unreadCount.value = payload.unread_count;
        } else if (!item.is_read) {
          unreadCount.value++;
        }
      });

      channel.listen('.NotificationCountUpdated', (payload: any) => {
        if (typeof payload.unread_count === 'number') {
          unreadCount.value = payload.unread_count;
        }
      });
    } catch (err) {
      console.error('Echo subscription error for notifications:', err);
    }
  };

  /**
   * Unsubscribe from Echo.
   */
  const unsubscribeEcho = () => {
    if (echoChannelName) {
      try {
        getEcho()?.leave(echoChannelName);
      } catch (err) {}
      echoChannelName = null;
    }
  };

  return {
    notifications,
    unreadCount,
    categoryCounts,
    loading,
    currentPage,
    totalPages,
    totalCount,
    activeTab,
    filterUnreadOnly,
    filterPriority,
    settings,
    preferences,
    hasUnread,
    fetchNotifications,
    fetchUnreadCount,
    markAsRead,
    markAllAsRead,
    dismissNotification,
    fetchSettings,
    updateSettings,
    updatePreference,
    subscribeEcho,
    unsubscribeEcho,
  };
});
