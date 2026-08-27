import http from '@/app/axios/axiosInstance';
import type { DashboardSummary, TimekeepingAnalyticsData } from '../types/types.dashboard';

// api/dashboard.api.ts — Gate 2: live HTTP calls replacing hard-coded stubs.
// Endpoint: GET /api/timekeeping/dashboard/summary  (URL prefix = timekeeping, never tk)
// Response shape matches DashboardSummary from types/types.dashboard.ts (unchanged from Gate 1).
export function useDashboardApi() {
  return {
    getSummary: async (params: Record<string, any> = {}): Promise<DashboardSummary> => {
      const response = await http.get('api/timekeeping/dashboard/summary', { params });
      return response.data;
    },
    getAnalytics: async (params: Record<string, any> = {}): Promise<TimekeepingAnalyticsData> => {
      const response = await http.get('api/timekeeping/dashboard/analytics', { params });
      return response.data;
    }
  };
}
