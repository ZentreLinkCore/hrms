import http from '@/app/axios/axiosInstance';
import type { BankFormData } from '../types/types.bank_list';

export function useBankListApi() {
  return {
    getBankList: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/bankList', { params });
      return response.data;
    },

    createBank: async (payload: BankFormData): Promise<any> => {
      const response = await http.post('api/payroll/bankList', payload);
      return response.data;
    },

    updateBank: async (id: number, payload: BankFormData): Promise<any> => {
      const response = await http.put(`api/payroll/bankList/${id}`, payload);
      return response.data;
    },

    deleteBank: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/bankList/${id}`);
      return response.data;
    },

    uploadBankList: async (formData: FormData): Promise<any> => {
      const response = await http.post('api/payroll/uploadBankList', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },
  };
}
