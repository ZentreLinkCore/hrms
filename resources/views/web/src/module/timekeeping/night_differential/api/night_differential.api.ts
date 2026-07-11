import http from '@/app/axios/axiosInstance';
import type { NightDifferentialItem, NightDifferentialFilters, ApiResponse } from '../types/types.night_differential';
// API request layer for Night Differential module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useNightDifferentialApi() {
  return {
    // 1. Get Night Differential logs with filtering
    getLogs: async (params:NightDifferentialFilters = {}) => {
      const response = await http.get("api/timekeeping/nsd/logs", {
        params: {
          search: params.search,
          department: params.department,
          status: params.status
        }
      });
      return response.data;
    },

    // 2. Get stats summary
    getStats: async () => {
      const response = await http.get("api/timekeeping/nsd/stats");
      return response.data;
    },

    // 3. Get policy configuration
    getPolicy: async () => {
      const response = await http.get("api/timekeeping/nsd/policy");
      return response.data;
    },

    // 4. Update policy configuration
    updatePolicy: async (payload: any) => {
      const response = await http.post("api/timekeeping/nsd/policy", payload);
      return response.data;
    },

    // 5. Override log hours and status
    overrideLog: async (id: any, { overrideHours, remarks }: any) => {
      const response = await http.post("api/timekeeping/nsd/override", {
        id: id,
        overrideHours: overrideHours,
        remarks: remarks
      });
      return response.data;
    },

    // 6. Recalculate pending logs in period
    recalculatePeriod: async () => {
      const response = await http.post("api/timekeeping/nsd/recalculate");
      return response.data;
    },

    // 7. Get distinct departments list
    getDepartments: async () => {
      const response = await http.get("api/timekeeping/nsd/departments");
      return response.data;
    }
  };
}
