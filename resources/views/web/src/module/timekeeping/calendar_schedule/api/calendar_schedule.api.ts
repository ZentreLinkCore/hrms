import type {
  CalendarScheduleResponse,
  CalendarStatsResponse,
} from '../types/types.calendar_schedule';
import http from '@/app/axios/axiosInstance';

export function useCalendarScheduleApi() {
  return {
    /**
     * Fetch calendar days, assignments, and department options.
     * Sends startDate/endDate + optional search/department filters.
     */
    async getSchedule(
      params: Record<string, any> = {}
    ): Promise<CalendarScheduleResponse> {
      const response = await http.get('api/timekeeping/calendar-schedule', { params });
      return response.data;
    },

    /**
     * Fetch KPI stats (activeSchedules, coverageRate, pendingSwaps, nextPublish).
     * Accepts the same startDate/department params so cards stay in sync with
     * the main calendar view (fixes the stale-KPI bug — spec Finding 5).
     */
    async getStats(
      params: Record<string, any> = {}
    ): Promise<CalendarStatsResponse> {
      const response = await http.get('api/timekeeping/calendar-schedule/stats', { params });
      return response.data;
    },

    /**
     * Publish: delegates to the existing Duty Roster publish endpoint.
     * No new route is created — per spec Decision 1 / duplicate-prevention §5.
     */
    async publishWeek(startDate: string, endDate: string): Promise<any> {
      const response = await http.post('api/timekeeping/duty-roster/publish', {
        startDate,
        endDate,
      });
      return response.data;
    },
  };
}
