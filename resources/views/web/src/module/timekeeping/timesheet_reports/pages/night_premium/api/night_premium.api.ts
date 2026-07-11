import type { NightPremiumItem, NightPremiumFilters, ApiResponse } from '../types/types.night_premium';
import http from '@/app/axios/axiosInstance';

export function useNightPremiumApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/night-premium", { params });
      return response.data;
    }
  };
}
