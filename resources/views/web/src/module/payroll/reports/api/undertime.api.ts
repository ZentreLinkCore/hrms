import http from '@/app/axios/axiosInstance';
import type { UndertimeReportResponse } from '@/src/types/types.undertime';

export function useUndertimeApi() {
  return {
    /**
     * GATE 2 / Live Endpoint:
     * GET /api/payroll/payroll-reports/timekeeping/undertime
     */
    getUndertimeReport: async (params: Record<string, any> = {}): Promise<UndertimeReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/undertime', { params });
      return response.data;
    },
  };
}
