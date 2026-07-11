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
    },

    // Adjust leave credits (Add / Deduct)
    adjustCredits: async ({ empid, leaveType, operation, amount, comments, operator = "Timekeeper" }: {
      empid: any;
      leaveType: any;
      operation: any;
      amount: any;
      comments: any;
      operator?: any;
    }) => {
      const response = await http.post("api/timekeeping/leave-records/adjust", {
        empid,
        leaveType,
        operation,
        amount,
        comments,
        operator
      });
      return response.data;
    }
  };
}
