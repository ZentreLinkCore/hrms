import http from '@/app/axios/axiosInstance';

export function useRoleManagementApi() {
  return {
    getAccessTypes: async (): Promise<any> => {
      const response = await http.get('api/admin/access-types');
      return response.data;
    },

    createAccessType: async (payload: Record<string, any>): Promise<any> => {
      const response = await http.post('api/admin/access-types', payload);
      return response.data;
    },

    updateAccessType: async (id: number | string, payload: Record<string, any>): Promise<any> => {
      const response = await http.put(`api/admin/access-types/${id}`, payload);
      return response.data;
    },

    deleteAccessType: async (id: number | string): Promise<any> => {
      const response = await http.delete(`api/admin/access-types/${id}`);
      return response.data;
    },
  };
}
