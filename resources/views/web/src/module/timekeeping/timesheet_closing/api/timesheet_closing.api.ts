import http from '@/app/axios/axiosInstance';
import type { TimesheetClosingItem, TimesheetClosingFilters, ApiResponse } from '../types/types.timesheet_closing';
export function useTimesheetClosingApi() {
  return {
    // Accepts the raw period params (from/to/idperiod/prev/next/period/reload) so the
    // backend can resolve navigation, mirroring the timesheet processing roster.
    getPeriodLockStatus: async (params: any = {}) => {
      const response = await http.get("api/timekeeping/timesheet-closing/status", {
        params
      });
      return response.data;
    },

    getPeriodsList: async (year?: string) => {
      const response = await http.get("api/timekeeping/timesheet-closing/periods", {
        params: year ? { year } : {}
      });
      return response.data;
    },

    getExceptions: async (params: any = {}) => {
      const response = await http.get("api/timekeeping/timesheet-closing/exceptions", {
        params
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
