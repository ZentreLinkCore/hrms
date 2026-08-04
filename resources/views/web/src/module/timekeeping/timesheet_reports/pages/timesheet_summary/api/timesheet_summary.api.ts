import http from '@/app/axios/axiosInstance';
import type { TimesheetSummaryItem, TimesheetSummaryFilters, ApiResponse } from '../types/types.timesheet_summary';

export function useTimesheetSummaryApi() {
  return {
    getProcessedSummaries: async (params: Record<string, any> = {}) => {
      const response = await http.get("api/timekeeping/timesheet-processing/roster", { params });
      return response.data;
    },
    getPeriodsList: async () => {
      const response = await http.get("api/timekeeping/timesheet-closing/periods", {
        params: { current_only: 1 }
      });
      return response.data;
    },
    getPayGroupsList: async () => {
      const response = await http.get("api/payroll/payGroup", { params: { entries: 100 } });
      return response.data;
    }
  };
}
