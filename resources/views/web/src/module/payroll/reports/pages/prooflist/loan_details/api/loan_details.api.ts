import http from '@/app/axios/axiosInstance';
import type { LoanItem, LoanSummary, LoanDetailsPeriod } from '../types/types.loan_details';

export function useLoanDetailsApi() {
  return {
    getLoanDetails: async (params: Record<string, any> = {}): Promise<{
      period: LoanDetailsPeriod;
      summary: LoanSummary;
      loans: LoanItem[];
      total: number;
    }> => {
      const response = await http.get('api/payroll/payroll-reports/loan-details', { params });
      return response.data;
    },

    getPeriodsList: async (): Promise<any> => {
      const currentYear = new Date().getFullYear().toString();
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: {
          only_closed: 1,
          year: currentYear
        }
      });
      return response.data;
    }
  };
}
