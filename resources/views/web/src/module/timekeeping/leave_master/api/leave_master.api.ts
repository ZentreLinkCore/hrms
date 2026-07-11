import http from '@/app/axios/axiosInstance';
import type { LeaveMasterItem, LeaveMasterFilters, ApiResponse } from '../types/types.leave_master';
// API request layer for Leave Master (Policies) module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useLeaveMasterApi() {
  return {
    // 1. Get policies with filtering
    getPolicies: async (filters: LeaveMasterFilters = {}) => {
      const response = await http.get("api/timekeeping/leaves/policies", {
        params: {
          search: filters.search,
          paid: filters.paid,
          status: filters.status
        }
      });
      return response.data;
    },

    // 2. Create new policy
    createPolicy: async (data: any) => {
      const response = await http.post("api/timekeeping/leaves/policies/save", data);
      return response.data;
    },

    // 3. Update existing policy
    updatePolicy: async (id: any, data: any) => {
      const response = await http.post("api/timekeeping/leaves/policies/update", {
        id: id,
        ...data
      });
      return response.data;
    },

    // 4. Delete policy
    deletePolicy: async (id: any) => {
      const response = await http.post("api/timekeeping/leaves/policies/delete", {
        id: id
      });
      return response.data;
    },

    // 5. Toggle active/inactive status
    togglePolicyStatus: async (id: any) => {
      const response = await http.post("api/timekeeping/leaves/policies/toggle-status", {
        id: id
      });
      return response.data;
    },

    // 6. Get stats summary
    getStatistics: async () => {
      const response = await http.get("api/timekeeping/leaves/policies/statistics");
      return response.data;
    }
  };
}
