import type { LogsheetReportResponse } from '@/src/types/types.logsheet';
import http from '@/app/axios/axiosInstance';

export function useLogsheetApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Logsheet Attendance Adjustment Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/logsheet
     */
    getLogsheetReport: async (params: Record<string, any> = {}): Promise<LogsheetReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/logsheet', { params });
      return response.data;
    }
  };
}
