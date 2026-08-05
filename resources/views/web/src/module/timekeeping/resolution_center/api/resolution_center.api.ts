import http from '@/app/axios/axiosInstance';
import type { ResolutionCenterItem, ResolutionCenterFilters, ApiResponse } from '../types/types.resolution_center';
// API request layer for Timekeeping Resolution Center module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useResolutionCenterApi() {
  return {
    // 1. Get system exceptions with filters
    getExceptions: async (filters: ResolutionCenterFilters = {}) => {
      const response = await http.get("api/timekeeping/resolution-center/exceptions", {
        params: {
          search: filters.search,
          unit: filters.unit,
          severity: filters.severity,
          issue_type: filters.issue_type,
          status: filters.status,
          pay_period_id: filters.pay_period_id
        }
      });
      return response.data;
    },

    // 2. Get disputes list with filters
    getDisputes: async (filters: ResolutionCenterFilters = {}) => {
      const response = await http.get("api/timekeeping/resolution-center/disputes", {
        params: {
          search: filters.search,
          unit: filters.unit,
          status: filters.status,
          pay_period_id: filters.pay_period_id
        }
      });
      return response.data;
    },

    // Get pay periods list
    getPayPeriods: async () => {
      const response = await http.get("api/timekeeping/applications/pay-periods");
      return response.data;
    },

    // 3. Resolve exception
    resolveException: async (id: any, payload: any) => {
      const response = await http.post(`api/timekeeping/resolution-center/exceptions/${id}/resolve`, payload);
      return response.data;
    },

    // 4. Update dispute details (timeline comments, approve, reject, request info)
    processDispute: async (id: any, status: any, details: any) => {
      const response = await http.post(`api/timekeeping/resolution-center/disputes/${id}/process`, {
        status: status,
        details: details
      });
      return response.data;
    },

    // 5. Get statistics for dashboards
    getStatistics: async () => {
      const response = await http.get("api/timekeeping/resolution-center/statistics");
      return response.data;
    },

    // 6. Run simulated Auto-Audit scan
    runAutoAuditScan: async (payload: Record<string, any> = {}) => {
      const response = await http.post("api/timekeeping/resolution-center/auto-audit-scan", payload);
      return response.data;
    }
  };
}
