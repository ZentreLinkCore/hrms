import type { DutyRosterItem, DutyRosterFilters, ApiResponse } from '../types/types.duty_roster';
export function useDutyRosterApi() {
  return {
    getRosterData: async (params = {}) => {
      const response = await http.get("api/timekeeping/duty-roster", { params });
      return response.data;
    },

    getMetrics: async (params = {}) => {
      const response = await http.get("api/timekeeping/duty-roster/metrics", { params });
      return response.data;
    },

    getShifts: async () => {
      const response = await http.get("api/timekeeping/duty-roster/shifts");
      return response.data;
    },

    saveShiftAssignment: async (employeeId, date, shiftData) => {
      const payload = {
        employeeId,
        date,
        ...shiftData
      };
      const response = await http.post("api/timekeeping/duty-roster/save", payload);
      return response.data;
    },

    deleteShiftAssignment: async (employeeId, date) => {
      const payload = {
        employeeId,
        date
      };
      const response = await http.post("api/timekeeping/duty-roster/delete", payload);
      return response.data;
    },

    swapShifts: async (empId1, date1, empId2, date2) => {
      const payload = {
        empId1,
        date1,
        empId2,
        date2
      };
      const response = await http.post("api/timekeeping/duty-roster/swap", payload);
      return response.data;
    }
  };
}
