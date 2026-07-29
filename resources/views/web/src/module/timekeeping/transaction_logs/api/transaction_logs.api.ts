import type { TransactionLogResponse } from '@/src/types/types.transaction_logs';
import http from "@/app/axios/axiosInstance";

export function useTransactionLogsApi() {
  return {
    /**
     * DYNAMIC DATA MODE: Live HTTP endpoint for Transaction Logs audit trail.
     */
    getTransactionLogs: async (params: Record<string, any> = {}): Promise<TransactionLogResponse> => {
      const response = await http.get("api/transLogs", { params });
      return response.data;
    },

    /** Legacy alias for backwards compatibility */
    getTransLogs: async (params: Record<string, any> = {}): Promise<TransactionLogResponse> => {
      const response = await http.get("api/transLogs", { params });
      return response.data;
    }
  };
}
