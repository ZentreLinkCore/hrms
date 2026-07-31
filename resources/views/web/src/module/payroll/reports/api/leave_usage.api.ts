import type { LeaveUsageResponse } from '@/src/types/types.leave_usage';
import http from '@/app/axios/axiosInstance';

export function useLeaveUsageApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Leave Usage Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/leave-usage
     */
    getLeaveUsageReport: async (params: Record<string, any> = {}): Promise<LeaveUsageResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/leave-usage', { params });
      return response.data;
    }
  };
}
