import http from '@/app/axios/axiosInstance';

export function useEmployeePayslipApi() {
  return {
    getPayslips: async (params: { year: string }): Promise<any> => {
      const response = await http.get('api/employee/payslips', { params });
      return response.data;
    },
    
    getPayslipDetail: async (params: { id: string }): Promise<any> => {
      const response = await http.get('api/employee/payslip/detail', { params });
      return response.data;
    }
  };
}
