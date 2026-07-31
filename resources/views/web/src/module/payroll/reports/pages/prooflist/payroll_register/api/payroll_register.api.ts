import http from '@/app/axios/axiosInstance';
import type { PayrollRegisterRow, PayrollRegisterPeriod, PayrollRegisterLeaveType } from '../types/types.payroll_register';

export function usePayrollRegisterApi() {
  return {
    getPayrollRegister: async (params: Record<string, any> = {}): Promise<{
      period: PayrollRegisterPeriod;
      run: { id: number; cycle: string; status: string } | null;
      employees: PayrollRegisterRow[];
      leave_types: PayrollRegisterLeaveType[];
      count: number;
    }> => {
      const response = await http.get('api/payroll/payroll-reports/payroll-register', { params });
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
