import http from '@/app/axios/axiosInstance';
import type { PayPeriodApiResponse, AnnualPeriodApiResponse } from '../types/types.payroll_periods';

export function usePayrollPeriodsApi() {
  return {
    // GET api/payroll/payPeriod
    getPayPeriods: async (params: Record<string, any> = {}): Promise<PayPeriodApiResponse> => {
      const response = await http.get('api/payroll/payPeriod', { params });
      return response.data;
    },

    // POST api/payroll/payPeriod or PUT api/payroll/payPeriod/{id}
    savePayPeriod: async (payload: Record<string, any>, id?: number): Promise<PayPeriodApiResponse> => {
      if (id) {
        const response = await http.put(`api/payroll/payPeriod/${id}`, payload);
        return response.data;
      } else {
        const response = await http.post('api/payroll/payPeriod', payload);
        return response.data;
      }
    },

    // DELETE api/payroll/payPeriod/{id}
    deletePayPeriod: async (id: number): Promise<PayPeriodApiResponse> => {
      const response = await http.delete(`api/payroll/payPeriod/${id}`);
      return response.data;
    },

    // POST api/payroll/uploadPayPeriod
    uploadPayPeriod: async (formData: FormData): Promise<PayPeriodApiResponse> => {
      const response = await http.post('api/payroll/uploadPayPeriod', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    },

    // GET api/payroll/payAnnualPeriod
    getAnnualPeriods: async (params: Record<string, any> = {}): Promise<AnnualPeriodApiResponse> => {
      const response = await http.get('api/payroll/payAnnualPeriod', { params });
      return response.data;
    },

    // POST api/payroll/payAnnualPeriod or PUT api/payroll/payAnnualPeriod/{id}
    saveAnnualPeriod: async (payload: Record<string, any>, id?: number): Promise<AnnualPeriodApiResponse> => {
      if (id) {
        const response = await http.put(`api/payroll/payAnnualPeriod/${id}`, payload);
        return response.data;
      } else {
        const response = await http.post('api/payroll/payAnnualPeriod', payload);
        return response.data;
      }
    },

    // DELETE api/payroll/payAnnualPeriod/{id}
    deleteAnnualPeriod: async (id: number): Promise<AnnualPeriodApiResponse> => {
      const response = await http.delete(`api/payroll/payAnnualPeriod/${id}`);
      return response.data;
    },
  };
}
