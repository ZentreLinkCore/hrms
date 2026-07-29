import http from '@/app/axios/axiosInstance';
import type {
  ChartOfAccountListResponse,
  ChartOfAccountPayload,
  ChartOfAccountSaveResponse,
} from '../types/types.chart_of_account';

export function useChartOfAccountApi() {
  return {
    getData: async (params: Record<string, any> = {}): Promise<ChartOfAccountListResponse> => {
      const response = await http.get('api/payroll/chartOfAccount', { params });
      return response.data;
    },

    saveData: async (payload: ChartOfAccountPayload): Promise<ChartOfAccountSaveResponse> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/chartOfAccount/${payload.id}`, payload);
        return response.data;
      }
      const response = await http.post('api/payroll/chartOfAccount', payload);
      return response.data;
    },

    deleteData: async (id: number): Promise<{ success: boolean; message: string }> => {
      const response = await http.delete(`api/payroll/chartOfAccount/${id}`);
      return response.data;
    },

    uploadData: async (file: File): Promise<{ success: boolean; message?: string; duplicates?: any[] }> => {
      const formData = new FormData();
      formData.append('file', file);
      const response = await http.post('api/payroll/uploadChartOfAccount', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    },
  };
}
