import type { CalendarScheduleItem, CalendarScheduleFilters, ApiResponse } from '../types/types.calendar_schedule';
import http from "@/app/axios/axiosInstance";

export function useCalendarScheduleApi() {
  return {
    async getSchedule(params: Record<string, any> = {}): Promise<any> {
      const response = await http.get("api/timekeeping/calendar-schedule", { params });
      return response.data;
    },

    async getStats() {
      const response = await http.get("api/timekeeping/calendar-schedule/stats");
      return response.data;
    }
  };
}
