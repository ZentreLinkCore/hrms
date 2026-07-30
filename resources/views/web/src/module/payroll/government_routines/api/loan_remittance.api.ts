import http from '@/app/axios/axiosInstance';
import type { LoanRemittanceParams, LoanRemittanceResponse } from '../types/types.loan_remittance';

/**
 * useLoanRemittanceApi
 *
 * Gate 2 — hard-coded mock methods replaced with live API calls.
 * Endpoints: /api/payroll/payroll-reports/loan-remittance (GET)
 *            /api/payroll/payroll-reports/loan-remittance/export (GET, blob)
 *
 * Response shape is identical to the Gate-1 hard-coded contract, so
 * composables, pages, and components are unchanged.
 */
export function useLoanRemittanceApi() {
  return {
    /**
     * Fetch loan remittance report data.
     *
     * Params: category, loantype_id, period_id, year, month,
     *         department, search, per_page, page, include_draft
     */
    getReport: async (params: LoanRemittanceParams = {}): Promise<LoanRemittanceResponse> => {
      const response = await http.get('api/payroll/payroll-reports/loan-remittance', { params });
      return response.data;
    },

    /**
     * Download a loan remittance export file (CSV / SSS ML2 / Pag-IBIG STLRF).
     *
     * Params: category, format (csv|sss_txt|pagibig_stlrf), year, month, period_id, loantype_id
     */
    exportReport: async (params: LoanRemittanceParams & { format: string }): Promise<Blob> => {
      const response = await http.get('api/payroll/payroll-reports/loan-remittance/export', {
        params,
        responseType: 'blob',
      });
      return response.data;
    },
  };
}
