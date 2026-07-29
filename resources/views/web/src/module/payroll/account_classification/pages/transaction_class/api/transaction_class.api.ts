import http from '@/app/axios/axiosInstance';
import type {
  TransactionClassFilters,
  TransactionClassPayload,
  TransactionClassResponse,
} from '../types/types.transaction_class';

export function useTransactionClassApi() {
  return {
    getTransactionClasses: async (
      params: TransactionClassFilters = {}
    ): Promise<TransactionClassResponse> => {
      const response = await http.get('api/payroll/transactionClass', { params });
      return response.data;
    },

    saveTransactionClass: async (
      payload: TransactionClassPayload
    ): Promise<any> => {
      if (payload.id) {
        const response = await http.put(
          `api/payroll/transactionClass/${payload.id}`,
          payload
        );
        return response.data;
      }
      const response = await http.post('api/payroll/transactionClass', payload);
      return response.data;
    },

    deleteTransactionClass: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/transactionClass/${id}`);
      return response.data;
    },

    uploadTransactionClass: async (file: File): Promise<any> => {
      const formData = new FormData();
      formData.append('file', file);
      const response = await http.post(
        'api/payroll/uploadTransactionClass',
        formData,
        {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        }
      );
      return response.data;
    },
  };
}
