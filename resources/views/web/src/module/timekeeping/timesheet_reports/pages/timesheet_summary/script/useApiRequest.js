export function useApiRequest() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-processing/roster", { params });
      return response.data;
    }
  };
}
