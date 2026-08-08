import http from '@/app/axios/axiosInstance';
import type { EmployeeProfileResponse } from '../types/employee_details.types';

/**
 * Service Layer for Employee Details module.
 * GATE 2 (Dynamic Data): Connected to live Laravel API endpoints.
 */
export function useEmployeeDetailsApi() {
  return {
    getProfile: async (params: Record<string, any> = {}): Promise<EmployeeProfileResponse> => {
      const response = await http.get('api/employee/profileDetails', { params });
      return response.data;
    },

    fetchTableData: async (params: Record<string, any>): Promise<any> => {
      const response = await http.post('api/employee/empOtherDetails', params);
      return response.data;
    },

    submitChangeRequest: async (formData: FormData): Promise<any> => {
      const response = await http.post('api/employee/profileDetails', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },

    updateProfileImage: async (payload: FormData | { remove: boolean }): Promise<any> => {
      const response = await http.post('api/employee/uploadProfileImage', payload);
      return response.data;
    },
  };
}
