import http from "@/app/axios/axiosInstance";

export function useApiRequest() {
  return {
    getTransLogs: async (params = {}) => {
      const response = await http.get("api/timekeeping/transaction-logs", { params });
      return response.data;
    }
  };
}
