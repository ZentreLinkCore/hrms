import http from '@/app/axios/axiosInstance';
import type { OvertimeDetailsResponse } from '../types/types.overtime_details';

export function useOvertimeDetailsApi() {
  return {
    /**
     * Fetch Overtime Details Prooflist from the live backend.
     * GET /api/payroll/payroll-reports/overtime-details
     * Params: idperiod, year, search, ot_type, department, per_page, page
     */
    getOvertimeDetails: async (params: Record<string, any> = {}): Promise<OvertimeDetailsResponse> => {
      const response = await http.get('api/payroll/payroll-reports/overtime-details', { params });
      return response.data;
    },

    /**
     * Fetch closed pay periods list for selector dropdown.
     * GET /api/payroll/payroll-closing/periods
     */
    getPeriodsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/periods');
      return response.data;
    },
  };
}
