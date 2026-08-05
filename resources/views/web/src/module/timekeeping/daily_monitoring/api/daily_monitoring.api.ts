import type { AttendanceBoardFilters } from '../types/types.daily_monitoring';
import http from '@/app/axios/axiosInstance';

export function useDailyMonitoringApi() {
  return {
    // Fetch live active employee list
    getEmployees: async () => {
      const response = await http.get('api/timekeeping/employees');
      return response.data;
    },

    // Fetch overview statistics for the Daily Monitoring Dashboard
    getDashboardStats: async () => {
      const response = await http.get('api/timekeeping/daily-monitoring/dashboard');
      return response.data;
    },

    // Fetch the real-time status of employees for the Attendance Board
    getAttendanceBoard: async (filters: AttendanceBoardFilters = {}) => {
      const response = await http.get('api/timekeeping/daily-monitoring/board', { params: filters });
      return response.data;
    },

    // Get DTR logs for employee
    getEmployeeDtr: async (empid: string, startDate: string | number | Date, endDate: string | number | Date) => {
      const response = await http.get('api/timekeeping/daily-monitoring/dtr', {
        params: {
          empid,
          from: startDate,
          to: endDate
        }
      });
      return response.data;
    }
  };
}