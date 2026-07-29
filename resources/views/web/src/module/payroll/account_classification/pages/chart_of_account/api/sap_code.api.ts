import http from '@/app/axios/axiosInstance';
import type {
  SapCodeListResponse,
  SapCodePayload,
  SapCodeSaveResponse,
} from '../types/types.sap_code';

export function useSapCodeApi() {
  return {
    getData: async (params: Record<string, any> = {}): Promise<SapCodeListResponse> => {
      const response = await http.get('api/payroll/sapCodes', { params });
      return response.data;
    },

    saveData: async (payload: SapCodePayload): Promise<SapCodeSaveResponse> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/sapCodes/${payload.id}`, payload);
        return response.data;
      }
      const response = await http.post('api/payroll/sapCodes', payload);
      return response.data;
    },

    deleteData: async (id: number): Promise<{ success: boolean; message: string }> => {
      const response = await http.delete(`api/payroll/sapCodes/${id}`);
      return response.data;
    },

    uploadData: async (file: File): Promise<{ success: boolean; message?: string; duplicates?: any[] }> => {
      const formData = new FormData();
      formData.append('file', file);
      const response = await http.post('api/payroll/uploadSapCodes', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    },
  };
}
