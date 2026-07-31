import http from '@/app/axios/axiosInstance';
import type { NightDiffReportResponse } from '@/src/types/types.night_differential';

export function useNightDifferentialApi() {
  return {
    /**
     * GATE 2 DYNAMIC DATA: Calls live backend endpoint for Night Differential Report.
     * GET /api/payroll/payroll-reports/timekeeping/night-differential
     */
    getNightDifferentialReport: async (params: Record<string, any> = {}): Promise<NightDiffReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/night-differential', { params });
      return response.data;
    }
  };
}
