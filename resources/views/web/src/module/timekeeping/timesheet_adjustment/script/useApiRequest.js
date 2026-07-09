// API request layer for Timesheet Adjustment module
// Communicates with Laravel backend

import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
  return {
    // Get list of adjustments with filters
    getAdjustments: async (filters = {}) => {
      const response = await http.get("api/timekeeping/timesheet-adjustments", { params: filters });
      return response.data;
    },

    // Get statistics summary for cards
    getStatistics: async () => {
      const response = await http.get("api/timekeeping/timesheet-adjustments/statistics");
      return response.data;
    },

    // Submit a new adjustment request
    createAdjustment: async (data) => {
      const response = await http.post("api/timekeeping/timesheet-adjustments/save", data);
      return response.data;
    },

    // Process approval
    approveAdjustment: async (id, comments = '') => {
      const response = await http.post(`api/timekeeping/timesheet-adjustments/${id}/approve`, { comments });
      return response.data;
    },

    // Process rejection
    rejectAdjustment: async (id, comments = '') => {
      const response = await http.post(`api/timekeeping/timesheet-adjustments/${id}/reject`, { comments });
      return response.data;
    },

    // Get list of employees for the Filing In Behalf selector
    getEmployeesList: async () => {
      const response = await http.get("api/timekeeping/timesheet-adjustments/employees");
      return response.data;
    }
  };
}
