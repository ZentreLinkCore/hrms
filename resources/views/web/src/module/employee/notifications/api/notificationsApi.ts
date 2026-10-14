import http from '@/app/axios/axiosInstance';
import type {
  NotificationListResponse,
  NotificationCountResponse,
  NotificationSettingsResponse,
  NotificationSettings,
  NotificationPreference,
} from '../types';

export function useNotificationsApi() {
  return {
    getNotifications: async (params: {
      page?: number;
      per_page?: number;
      category?: string;
      unread_only?: boolean | number;
      priority?: string;
    } = {}): Promise<NotificationListResponse> => {
      const response = await http.get('api/notifications', { params });
      return response.data;
    },

    getUnreadCount: async (): Promise<NotificationCountResponse> => {
      const response = await http.get('api/notifications/count');
      return response.data;
    },

    markAsRead: async (id: number): Promise<{ success: boolean; read_at: string; unread_count: number }> => {
      const response = await http.post(`api/notifications/${id}/read`);
      return response.data;
    },

    markAllAsRead: async (category?: string): Promise<{ success: boolean; updated_count: number; unread_count: number }> => {
      const response = await http.post('api/notifications/read-all', category ? { category } : {});
      return response.data;
    },

    dismissNotification: async (id: number): Promise<{ success: boolean; unread_count: number }> => {
      const response = await http.delete(`api/notifications/${id}`);
      return response.data;
    },

    getSettings: async (): Promise<NotificationSettingsResponse> => {
      const response = await http.get('api/notifications/settings');
      return response.data;
    },

    updateSettings: async (settings: Partial<NotificationSettings>): Promise<NotificationSettingsResponse> => {
      const response = await http.put('api/notifications/settings', settings);
      return response.data;
    },

    updatePreference: async (
      category: string,
      channels: { channel_in_app?: boolean; channel_push?: boolean; channel_email?: boolean }
    ): Promise<NotificationPreference> => {
      const response = await http.put(`api/notifications/preferences/${category}`, channels);
      return response.data;
    },
  };
}
