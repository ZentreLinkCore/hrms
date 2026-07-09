import http from "@/app/axios/axiosInstance";

export function useApiRequest() {
  return {
    async getSchedule(params = {}) {
      const response = await http.get("api/timekeeping/calendar-schedule", { params });
      return response.data;
    },

    async getStats() {
      const response = await http.get("api/timekeeping/calendar-schedule/stats");
      return response.data;
    }
  };
}
