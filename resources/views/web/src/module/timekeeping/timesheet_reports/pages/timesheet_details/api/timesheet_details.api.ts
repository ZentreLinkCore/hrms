import http from '@/app/axios/axiosInstance';
import type { TimesheetDetailsItem, TimesheetDetailsFilters, ApiResponse } from '../types/types.timesheet_details';
export function useTimesheetDetailsApi() {

  return {
    getTimesheetDetails: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet_details", { params });
      return response.data;
    },
    getEmployeesList: async () => {
      const response = await http.get("api/timekeeping/employees");
      return response.data;
    },
  }
}