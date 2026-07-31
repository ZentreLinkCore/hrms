import http from '@/app/axios/axiosInstance';
import type { ThirteenthMonthDetailsResponse } from '../types/types.13th_month_details';

export function use13thMonthDetailsApi() {
  return {
    /**
     * Fetch 13th Month Pay Prooflist data from the live backend.
     * GET /api/payroll/payroll-reports/13th-month-details
     * Params: year, search, department, status, page, per_page
     */
    get13thMonthDetails: async (params: Record<string, any> = {}): Promise<ThirteenthMonthDetailsResponse> => {
      const response = await http.get('api/payroll/payroll-reports/13th-month-details', { params });
      return response.data;
    },

    /**
     * Fetch available processing years for dropdown selector.
     * GET /api/payroll/payroll-closing/periods
     */
    getYearsList: async (): Promise<any> => {
      try {
        const response = await http.get('api/payroll/payroll-closing/periods');
        return response.data;
      } catch (err) {
        return [
          { value: '2026', label: '2026 Calendar Year' },
          { value: '2025', label: '2025 Calendar Year' },
          { value: '2024', label: '2024 Calendar Year' },
        ];
      }
    },
  };
}
