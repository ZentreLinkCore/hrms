import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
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

    getLocations: async () => {
      const response = await http.get("api/timekeeping/duty-roster/locations");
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
    },

    publishDraftSchedules: async (startDate, endDate) => {
      const payload = {
        startDate,
        endDate
      };
      const response = await http.post("api/timekeeping/duty-roster/publish", payload);
      return response.data;
    },

    parseRosterFile: async (fileName, fileContent) => {
      const formData = new FormData();
      formData.append("file", fileContent);
      formData.append("fileName", fileName);

      const response = await http.post("api/timekeeping/duty-roster/upload", formData, {
        headers: {
          "Content-Type": "multipart/form-data"
        }
      });
      return response.data;
    },

    saveBulkRoster: async (schedules = []) => {
      const payload = {
        schedules
      };
      const response = await http.post("api/timekeeping/duty-roster/save-bulk", payload);
      return response.data;
    }
  };
}
