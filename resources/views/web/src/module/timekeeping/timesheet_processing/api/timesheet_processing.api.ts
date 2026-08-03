import http from '@/app/axios/axiosInstance';
import type { TimesheetProcessingItem, TimesheetProcessingFilters, ApiResponse } from '../types/types.timesheet_processing';
export function useTimesheetProcessingApi() {
  return {
    getEmployeesProcessingStatus: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-processing/roster", { params });
      return response.data;
    },

    processTimesheets: async (empIds: any, period = {}) => {
      const response = await http.post("api/timekeeping/timesheet-processing/process", {
        emp_ids: empIds,
        period: period
      });
      return response.data;
    },

    toggleLockStatus: async (empIds: any, isLocked: any, period = {}) => {
      const response = await http.post("api/timekeeping/timesheet-processing/toggle-lock", {
        emp_ids: empIds,
        is_locked: isLocked,
        period: period
      });
      return response.data;
    },

    getPeriodLockStatus: async (periodKey: any) => {
      const response = await http.get("api/timekeeping/timesheet-closing/status", {
        params: { period_key: periodKey }
      });
      return response.data;
    }
  };
}
