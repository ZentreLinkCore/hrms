import http from '@/app/axios/axiosInstance';

export function useUserManagementApi() {
  return {
    getUsers: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/admin/users', { params });
      return response.data;
    },

    createUser: async (payload: Record<string, any>): Promise<any> => {
      const response = await http.post('api/admin/users', payload);
      return response.data;
    },

    updateUser: async (id: number | string, payload: Record<string, any>): Promise<any> => {
      const response = await http.put(`api/admin/users/${id}`, payload);
      return response.data;
    },

    resetPassword: async (id: number | string, payload: Record<string, any>): Promise<any> => {
      const response = await http.post(`api/admin/users/${id}/reset-password`, payload);
      return response.data;
    },
  };
}
