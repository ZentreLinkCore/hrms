import type { ObTripReportResponse } from '@/src/types/types.official_business_trip';
import http from '@/app/axios/axiosInstance';

export function useOfficialBusinessTripApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Fetches live Official Business Trip Adjustment Report data from backend.
     * Route: GET /api/payroll/payroll-reports/timekeeping/official-business-trip
     */
    getObTripReport: async (params: Record<string, any> = {}): Promise<ObTripReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/official-business-trip', { params });
      return response.data;
    }
  };
}
