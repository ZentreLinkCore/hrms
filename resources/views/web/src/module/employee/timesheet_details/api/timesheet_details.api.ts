import http from "@/app/axios/axiosInstance";
import type { TimesheetParams, TimesheetResponseData } from "../types/types.timesheet_details";

export function useTimesheetDetailsApi() {
  return {
    getTimesheetDetails: async (params: TimesheetParams = {}): Promise<TimesheetResponseData> => {
      const response = await http.get("api/timekeeping/timesheet_details", { params });
      return response.data;
    },
  };
}