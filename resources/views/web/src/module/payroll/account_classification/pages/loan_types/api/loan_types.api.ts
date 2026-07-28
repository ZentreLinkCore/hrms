import http from '@/app/axios/axiosInstance';
import type { LoanTypeFilters, LoanTypePayload, TransactionTypeOption } from '../types/types.loan_types';

export function useLoanTypesApi() {
  return {
    getLoanTypes: async (params: LoanTypeFilters = {}): Promise<any> => {
      const response = await http.get('api/payroll/loanTypes', { params });
      return response.data;
    },

    saveLoanType: async (payload: LoanTypePayload): Promise<any> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/loanTypes/${payload.id}`, payload);
        return response.data;
      }
      const response = await http.post('api/payroll/loanTypes', payload);
      return response.data;
    },

    deleteLoanType: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/loanTypes/${id}`);
      return response.data;
    },

    uploadLoanTypes: async (file: File): Promise<any> => {
      const formData = new FormData();
      formData.append('file', file);
      const response = await http.post('api/payroll/uploadLoanTypes', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    },

    getTransactionTypeOptions: async (): Promise<TransactionTypeOption[]> => {
      try {
        const response = await http.get('api/payroll/transactionTypes', { params: { entries: 500 } });
        if (response.data && response.data.transtype && Array.isArray(response.data.transtype.data)) {
          return response.data.transtype.data.map((item: any) => ({
            id: item.id,
            code: item.code || '',
            desc: item.desc || item.name || '',
          }));
        }
        if (response.data && response.data.filter && Array.isArray(response.data.filter.ttype_code)) {
          return response.data.filter.ttype_code.map((item: any) => ({
            id: item.id,
            code: item.code || item.name || '',
            desc: item.name || item.text || item.desc || '',
          }));
        }
        return [];
      } catch (err) {
        console.error('Error fetching transaction type options:', err);
        return [];
      }
    },
  };
}
