import type { TimesheetProcessingItem, TimesheetProcessingFilters, ApiResponse } from '../types/types.timesheet_processing';
export function useTimesheetProcessingApi() {
  return {
    getEmployeesProcessingStatus: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-processing/roster", { params });
      return response.data;
    },

    processTimesheets: async (empIds, period = {}) => {
      const response = await http.post("api/timekeeping/timesheet-processing/process", {
        emp_ids: empIds,
        period: period
      });
      return response.data;
    },

    toggleLockStatus: async (empIds, isLocked) => {
      const response = await http.post("api/timekeeping/timesheet-processing/toggle-lock", {
        emp_ids: empIds,
        is_locked: isLocked
      });
      return response.data;
    },

    getPeriodLockStatus: async (periodKey) => {
      const response = await http.get("api/timekeeping/timesheet-closing/status", {
        params: { period_key: periodKey }
      });
      return response.data;
    }
  };
}
