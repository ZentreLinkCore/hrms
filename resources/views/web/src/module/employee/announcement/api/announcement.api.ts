// api/announcement.api.ts — Gate 2: live HTTP endpoints wired to Laravel backend.
// Endpoint prefix: /api/employee/announcements  (matches routes/api/employee.php)
// Response shape is identical to the Gate 1 hard-coded contract so no downstream changes needed.

import http from '@/app/axios/axiosInstance';
import type { AnnouncementItem } from '../types/types.announcement';

export function useAnnouncementApi() {
  return {
    /**
     * Fetch list of active announcements with the authenticated employee's read state.
     * GET /api/employee/announcements
     */
    getAnnouncements: async (): Promise<{ data: AnnouncementItem[] }> => {
      const response = await http.get('api/employee/announcements');
      return response.data;
    },

    /**
     * Fetch list of upcoming company and national holidays.
     * GET /api/employee/dashboard
     */
    getUpcomingHolidays: async (): Promise<any[]> => {
      try {
        const response = await http.get('api/employee/dashboard');
        return response.data?.data?.upcoming_holidays || response.data?.upcoming_holidays || [];
      } catch (err) {
        console.warn('Failed to fetch holidays from dashboard, trying holidays endpoint', err);
        const res = await http.get('api/timekeeping/holidays');
        return res.data?.data || res.data || [];
      }
    },

    /**
     * Mark a single announcement as read. Idempotent.
     * POST /api/employee/announcements/:id/read
     */
    markAsRead: async (id: string): Promise<{ success: boolean; id: string }> => {
      const response = await http.post(`api/employee/announcements/${id}/read`);
      return response.data;
    },

    /**
     * Mark all active announcements as read for the authenticated employee.
     * POST /api/employee/announcements/mark-all-read
     */
    markAllAsRead: async (): Promise<{ success: boolean }> => {
      const response = await http.post('api/employee/announcements/mark-all-read');
      return response.data;
    },
  };
}
