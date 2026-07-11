import http from "@/app/axios/axiosInstance";

export function useTimesheetDetailsApi() {
  return {
    getTimesheetDetails: async (params: Record<string, any> = {}) => {
      const response = await http.get("api/timekeeping/timesheet_details", { params });
      return response.data;
    }, 
  }
}