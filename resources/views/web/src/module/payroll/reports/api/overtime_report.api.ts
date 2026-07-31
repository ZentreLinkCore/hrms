import http from '@/app/axios/axiosInstance';
import type { OvertimeReportResponse } from '@/src/types/types.overtime_report';

export function useOvertimeReportApi() {
  return {
    /**
     * GATE 2 DYNAMIC DATA: Calls live backend endpoint for Overtime Report.
     * GET /api/payroll/payroll-reports/timekeeping/overtime
     */
    getOvertimeReport: async (params: Record<string, any> = {}): Promise<OvertimeReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/overtime', { params });
      return response.data;
    }
  };
}
