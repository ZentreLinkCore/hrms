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

    showSalary: async (params = {}) => {
      const response = await http.post("api/hr/employeeDetails/showSalary", params);
      return response.data;
    },

    getTableData: async (params = {}) => {
      const response = await http.post("api/hr/employeeDetails/fetchTableData", params);
      return response.data;
    },
  }
}