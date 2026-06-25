export function useApiRequest() {
  return {
    getDevices: async (params = {}) => {
      const response = await http.get("api/hr/device-management", { params });
      return response.data;
    }
  };
}
