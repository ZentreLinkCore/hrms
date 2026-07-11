import type { TardinessItem, TardinessFilters, ApiResponse } from '../types/types.tardiness';
import http from '@/app/axios/axiosInstance';

export function useTardinessApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/tardiness", { params });
      return response.data;
    }
  };
}
