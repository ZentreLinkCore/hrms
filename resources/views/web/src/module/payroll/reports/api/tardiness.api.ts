import http from '@/app/axios/axiosInstance';
import type { TardinessReportResponse } from '@/src/types/types.tardiness';

export function useTardinessApi() {
  return {
    /**
     * GATE 2 (Live API Wiring):
     * GET /api/payroll/payroll-reports/timekeeping/tardiness
     */
    getTardinessReport: async (params: Record<string, any> = {}): Promise<TardinessReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/tardiness', { params });
      return response.data;
    },
  };
}
