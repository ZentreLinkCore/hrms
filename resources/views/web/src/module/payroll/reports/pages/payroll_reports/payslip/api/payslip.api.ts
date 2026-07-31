import http from '@/app/axios/axiosInstance';

export function usePayslipApi() {
  return {
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/payroll-reports/payslip/roster', { params });
      return response.data;
    },
    
    getPayslip: async (params: { empid: string; period_id?: string; cycle?: string }): Promise<any> => {
      const response = await http.get('api/payroll/payroll-reports/payslip/detail', { params });
      return response.data;
    },

    release: async (payload: { period_id: string; employee_ids?: string[]; cycle?: string }): Promise<any> => {
      const response = await http.post('api/payroll/payroll-reports/payslip/release', payload);
      return response.data;
    },

    getPeriodsList: async (year?: string, cycle: string = 'regular'): Promise<any> => {
      const currentYear = new Date().getFullYear().toString();
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: {
          only_closed: 1,
          cycle,
          year: year || currentYear
        }
      });
      return response.data;
    }
  };
}
