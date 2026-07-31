import type { AbsencesReportResponse } from '@/src/types/types.absences';
import http from '@/app/axios/axiosInstance';

export function useAbsencesApi() {
  return {
    /**
     * GET /api/payroll/payroll-reports/timekeeping/absences
     * Params: search, department, absence_type, status, pay_period, date_from, date_to,
     *         page, emp_page, per_page
     */
    getAbsencesReport: async (params: Record<string, any> = {}): Promise<AbsencesReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/timekeeping/absences', { params });
      return response.data;
    },
  };
}
