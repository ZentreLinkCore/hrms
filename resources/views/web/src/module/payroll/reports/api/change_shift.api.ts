import type { ChangeShiftReportResponse } from '@/src/types/types.change_shift';
import http from '@/app/axios/axiosInstance';

export function useChangeShiftApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Change Shift Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/change-shift
     */
    getChangeShiftReport: async (params: Record<string, any> = {}): Promise<ChangeShiftReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/change-shift', { params });
      return response.data;
    }
  };
}
