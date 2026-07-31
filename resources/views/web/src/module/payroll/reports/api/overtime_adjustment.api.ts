import type { OvertimeAdjustmentReportResponse } from '@/src/types/types.overtime_adjustment';
import http from '@/app/axios/axiosInstance';

export function useOvertimeAdjustmentApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Overtime Adjustment Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/overtime-adjustment
     */
    getOvertimeAdjustmentReport: async (params: Record<string, any> = {}): Promise<OvertimeAdjustmentReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/overtime-adjustment', { params });
      return response.data;
    }
  };
}
