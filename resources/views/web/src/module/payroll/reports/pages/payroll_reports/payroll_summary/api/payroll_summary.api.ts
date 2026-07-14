import http from '@/app/axios/axiosInstance';
import type { PayrollSummaryRow, PayrollSummaryTotals, PayrollSummaryPeriod } from '../types/types.payroll_summary';

export function usePayrollSummaryApi() {
  return {
    getPayrollSummary: async (params: Record<string, any> = {}): Promise<{
      period: PayrollSummaryPeriod;
      run: { id: number; cycle: string; status: string };
      employees: PayrollSummaryRow[];
      totals: PayrollSummaryTotals;
      count: number;
    }> => {
      const response = await http.get('api/payroll/payroll-reports/payroll-summary', { params });
      return response.data;
    },

    getPeriodsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/periods');
      return response.data;
    }
  };
}
