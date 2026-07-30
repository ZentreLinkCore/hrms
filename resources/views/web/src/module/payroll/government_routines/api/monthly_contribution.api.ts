import http from '@/app/axios/axiosInstance';
import type {
  MonthlyContributionParams,
  MonthlyContributionResponse,
} from '../types/types.monthly_contribution';

/**
 * Monthly Contribution Report API service layer.
 *
 * Gate 2: hard-coded mock replaced with live HTTP calls.
 * Endpoint prefix: api/payroll (payroll portal)
 * Response shape is identical to the Gate-1 mock so composable and components are untouched.
 */
export function useMonthlyContributionApi() {
  return {
    /**
     * Fetch monthly contribution report dataset (SSS, PhilHealth, Pag-IBIG).
     * GET api/payroll/payroll-reports/monthly-contribution
     */
    getReport: async (params: MonthlyContributionParams = {}): Promise<MonthlyContributionResponse> => {
      const response = await http.get('api/payroll/payroll-reports/monthly-contribution', { params });
      return response.data;
    },

    /**
     * Download agency remittance file (SSS R-3, PhilHealth EPRS, Pag-IBIG MCRF, or All-agencies CSV).
     * GET api/payroll/payroll-reports/monthly-contribution/export
     */
    exportReport: async (params: MonthlyContributionParams & { format: string }): Promise<Blob> => {
      const response = await http.get('api/payroll/payroll-reports/monthly-contribution/export', {
        params,
        responseType: 'blob',
      });
      return response.data;
    },
  };
}
