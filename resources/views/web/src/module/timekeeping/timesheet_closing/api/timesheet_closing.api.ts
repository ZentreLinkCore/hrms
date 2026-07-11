import http from '@/app/axios/axiosInstance';
import type { TimesheetClosingItem, TimesheetClosingFilters, ApiResponse } from '../types/types.timesheet_closing';
export function useTimesheetClosingApi() {
  return {
    getPeriodLockStatus: async (periodKey: any) => {
      const response = await http.get("api/timekeeping/timesheet-closing/status", {
        params: { period_key: periodKey }
      });
      return response.data;
    },

    getExceptions: async (periodKey: any) => {
      const response = await http.get("api/timekeeping/timesheet-closing/exceptions", {
        params: { period_key: periodKey }
      });
      return response.data;
    },

    getLockHistory: async () => {
      const response = await http.get("api/timekeeping/timesheet-closing/history");
      return response.data;
    },

    lockPeriod: async (periodKey: any, periodStart: any, periodEnd: any, comments: any) => {
      const response = await http.post("api/timekeeping/timesheet-closing/lock", {
        period_key: periodKey,
        comments: comments
      });
      return response.data;
    },

    unlockPeriod: async (periodKey: any, periodStart: any, periodEnd: any, comments: any) => {
      const response = await http.post("api/timekeeping/timesheet-closing/unlock", {
        period_key: periodKey,
        comments: comments
      });
      return response.data;
    }
  };
}
