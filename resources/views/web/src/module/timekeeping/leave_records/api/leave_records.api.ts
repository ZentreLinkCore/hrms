import type { LeaveRecordsItem, LeaveRecordsFilters, ApiResponse } from '../types/types.leave_records';
import http from "@/app/axios/axiosInstance";

export function useLeaveRecordsApi() {
  return {
    // Get leave balances list
    getLeaveBalances: async (filters = {}) => {
      const response = await http.get("api/timekeeping/leave-records/balances", { params: filters });
      return response.data;
    },

    // Get leave usage records log
    getLeaveUsage: async (filters = {}) => {
      const response = await http.get("api/timekeeping/leave-records/usage", { params: filters });
      return response.data;
    },

    // Get ledger audit trail for a single employee
    getLedgerHistory: async (empid: any) => {
      const response = await http.get("api/timekeeping/leave-records/ledger-history", { params: { empid } });
      return response.data;
    }
  };
}
