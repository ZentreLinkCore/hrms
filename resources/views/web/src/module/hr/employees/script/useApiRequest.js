export function useApiRequest() {

  return {
    getEmployees: async (params = {}) => {
      const response = await http.get("api/hr/employees", { params });
      return response.data;
    },

    getEmployeeDetails: async (params = {}) => {
      const response = await http.get("api/hr/getEmployeeDetails", { params });
      return response.data;
    },
  }
}