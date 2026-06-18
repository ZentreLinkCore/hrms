export function useApiRequest() {
  return {
    getOrgStructure: async (params = {}) => {
      const response = await http.get('api/hr/org-structure', { params });
      return response.data;
    },

    updatePosition: async (params = {}) => {
      const response = await http.post('api/hr/org/update-position', params);
      return response.data;
    },

    moveNode: async (params = {}) => {
      const response = await http.post('api/hr/org/move-node', params);
      return response.data;
    },

    getFilters: async (params = {}) => {
      const response = await http.get('api/hr/org-structure/filters', { params });
      return response.data;
    },
  };
}
