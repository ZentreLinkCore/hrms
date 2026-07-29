import http from '@/app/axios/axiosInstance';
import type { PayrollGroupFormData } from '../types/types.payroll_groups';

export function usePayrollGroupsApi() {
  return {
    getPayGroups: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/payGroup', { params });
      return response.data;
    },

    createPayGroup: async (payload: PayrollGroupFormData): Promise<any> => {
      const response = await http.post('api/payroll/payGroup', payload);
      return response.data;
    },

    updatePayGroup: async (id: number, payload: PayrollGroupFormData): Promise<any> => {
      const response = await http.put(`api/payroll/payGroup/${id}`, payload);
      return response.data;
    },

    deletePayGroup: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/payGroup/${id}`);
      return response.data;
    },

    uploadPayGroup: async (formData: FormData): Promise<any> => {
      const response = await http.post('api/payroll/uploadPayGroup', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },
  };
}
