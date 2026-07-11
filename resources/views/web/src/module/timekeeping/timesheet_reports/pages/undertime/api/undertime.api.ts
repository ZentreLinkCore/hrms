import type { UndertimeItem, UndertimeFilters, ApiResponse } from '../types/types.undertime';
import http from '@/app/axios/axiosInstance';

export function useUndertimeApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/undertime", { params });
      return response.data;
    }
  };
}
