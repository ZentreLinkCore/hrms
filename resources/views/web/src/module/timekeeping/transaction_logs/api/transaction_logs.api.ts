import type { TransactionLogsItem, TransactionLogsFilters, ApiResponse } from '../types/types.transaction_logs';
import http from "@/app/axios/axiosInstance";

export function useTransactionLogsApi() {
  return {
    getTransLogs: async (params = {}) => {
      const response = await http.get("api/timekeeping/transaction-logs", { params });
      return response.data;
    }
  };
}
