import type { LeaveAdjustmentReportResponse } from '@/src/types/types.leave_adjustment';
import http from '@/app/axios/axiosInstance';

export function useLeaveAdjustmentApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Leave Application Adjustment Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/leave-adjustment
     */
    getLeaveAdjustmentReport: async (params: Record<string, any> = {}): Promise<LeaveAdjustmentReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/leave-adjustment', { params });
      return response.data;
    }
  };
}
