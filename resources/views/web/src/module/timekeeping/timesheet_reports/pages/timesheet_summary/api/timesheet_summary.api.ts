import http from '@/app/axios/axiosInstance';
import type { TimesheetSummaryItem, TimesheetSummaryFilters, ApiResponse } from '../types/types.timesheet_summary';
export function useTimesheetSummaryApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-processing/roster", { params });
      return response.data;
    }
  };
}
