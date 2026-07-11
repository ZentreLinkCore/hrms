import type { OvertimeItem, OvertimeFilters, ApiResponse } from '../types/types.overtime';
import http from '@/app/axios/axiosInstance';

export function useOvertimeApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/overtime", { params });
      return response.data;
    }
  };
}
