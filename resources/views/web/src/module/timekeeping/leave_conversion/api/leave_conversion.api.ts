import http from '@/app/axios/axiosInstance';
import type { LeaveConversionItem, LeaveConversionFilters, ApiResponse } from '../types/types.leave_conversion';
// API request layer for Leave Conversion module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useLeaveConversionApi() {
  return {
    // Get active leave conversion period details
    getActivePeriod: async () => {
      const response = await http.get("api/timekeeping/leave-conversion/period");
      return response.data;
    },

    // Toggle period status (Open/Closed)
    updatePeriodStatus: async (newStatus: any) => {
      const response = await http.post("api/timekeeping/leave-conversion/period/status", {
        status: newStatus
      });
      return response.data;
    },

    // Get current logged-in employee profile & balances
    getEmployeeProfile: async () => {
      const response = await http.get("api/timekeeping/leave-conversion/employee-profile");
      return response.data;
    },

    // Get list of all employees (for admin view/selection)
    getAllEmployees: async () => {
      const response = await http.get("api/timekeeping/leave-conversion/employees");
      return response.data;
    },

    // Get all requests with filters
    getRequests: async (filters: LeaveConversionFilters = {}) => {
      const response = await http.get("api/timekeeping/leave-conversion/requests", {
        params: {
          search: filters.search,
          status: filters.status,
          leaveType: filters.leaveType
        }
      });
      return response.data;
    },

    // Submit new leave conversion request
    submitRequest: async (requestData: any) => {
      const response = await http.post("api/timekeeping/leave-conversion/requests/submit", requestData);
      return response.data;
    },

    // Process approval/rejection (HR Admin action)
    processRequest: async (requestId: any, { status, adminRemarks, approvedBy }: any) => {
      const response = await http.post("api/timekeeping/leave-conversion/requests/process", {
        id: requestId,
        status: status,
        adminRemarks: adminRemarks,
        approvedBy: approvedBy
      });
      return response.data;
    },

    // Get leave configurations
    getLeaveTypes: async () => {
      const response = await http.get("api/timekeeping/leave-conversion/types");
      return response.data;
    },

    // Update configuration
    updateLeaveTypeConfig: async (id: any, updatedConfig: any, auditLogText: any) => {
      const response = await http.post("api/timekeeping/leave-conversion/types/config", {
        id: id,
        updated: updatedConfig,
        auditLogText: auditLogText
      });
      return response.data;
    },

    // Get audit logs
    getLeaveTypeAuditLogs: async () => {
      const response = await http.get("api/timekeeping/leave-conversion/types/audit-logs");
      return response.data;
    }
  };
}
