import http from '@/app/axios/axiosInstance';
import type { DashboardSummaryResponse } from '../types/types.dashboard';

export function useDashboardApi() {
  return {
    getDashboardSummary: async (params: Record<string, any> = {}): Promise<DashboardSummaryResponse> => {
      const response = await http.get('api/payroll/dashboard/summary', { params });
      return response.data;
    }
  };
}
