import http from '@/app/axios/axiosInstance';
import type { PayrollSummaryRow, PayrollSummaryTotals, PayrollSummaryPeriod, PayrollLeaveType } from '../types/types.payroll_summary';

export function usePayrollSummaryApi() {
  return {
    getPayrollSummary: async (params: Record<string, any> = {}): Promise<{
      period: PayrollSummaryPeriod;
      run: { id: number; cycle: string; status: string };
      employees: PayrollSummaryRow[];
      totals: PayrollSummaryTotals;
      leave_types: PayrollLeaveType[];
      count: number;
    }> => {
      const response = await http.get('api/payroll/payroll-reports/payroll-summary', { params });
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
