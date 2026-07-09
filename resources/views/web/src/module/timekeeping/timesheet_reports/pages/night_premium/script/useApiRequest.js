import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/night-premium", { params });
      return response.data;
    }
  };
}
