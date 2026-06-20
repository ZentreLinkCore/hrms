export function useApiRequest() {
  return {
    getIncidentReports: async (params = {}) => {
      const response = await http.get("api/hr/incident-reports", { params });
      return response.data;
    },

    saveIncidentReport: async (params = {}) => {
      const response = await http.post("api/hr/incident-reports/save", params);
      return response.data;
    }
  };
}
