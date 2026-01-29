export function useApiRequest() {
  return {
    getTimesheetDetails: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet_details", { params });
      return response.data;
    }, 
  }
}