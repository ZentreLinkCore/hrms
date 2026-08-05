import http from '@/app/axios/axiosInstance';
import type {
  NightDifferentialItem,
  NightDifferentialFilters,
  NightDifferentialStatistics,
  NightDifferentialPolicy,
  ApiResponse,
} from '../types/types.night_differential';

// GATE 2: Live backend endpoints for Night Differential module.
// Endpoint prefix: api/timekeeping/nsd/... (per Project Profile conventions)

export function useNightDifferentialApi() {
  return {
    // 1. Get Night Differential logs with filtering and pagination
    getLogs: async (params: NightDifferentialFilters = {}): Promise<ApiResponse<NightDifferentialItem[]>> => {
      const response = await http.get('api/timekeeping/nsd/logs', { params });
      return response.data;
    },

    // 2. Get stats summary
    getStats: async (): Promise<ApiResponse<NightDifferentialStatistics>> => {
      const response = await http.get('api/timekeeping/nsd/stats');
      return response.data;
    },

    // 3. Get policy configuration
    getPolicy: async (): Promise<ApiResponse<NightDifferentialPolicy>> => {
      const response = await http.get('api/timekeeping/nsd/policy');
      return response.data;
    },

    // 4. Update policy configuration
    updatePolicy: async (payload: any): Promise<ApiResponse<NightDifferentialPolicy>> => {
      const response = await http.post('api/timekeeping/nsd/policy', payload);
      return response.data;
    },

    // 5. Get distinct departments list
    getDepartments: async (): Promise<ApiResponse<string[]>> => {
      const response = await http.get('api/timekeeping/nsd/departments');
      return response.data;
    },
  };
}
