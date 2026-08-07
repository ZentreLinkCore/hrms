import http from '@/app/axios/axiosInstance';
import type { ShiftScheduleItem, ShiftScheduleFilters, ApiResponse } from '../types/types.shift_schedule';
// API request layer for Timekeeping Shift Schedule module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useShiftScheduleApi() {
  return {
    // 1. Get shift templates with filtering & pagination
    getShifts: async (params: ShiftScheduleFilters = {}) => {
      const response = await http.get("api/timekeeping/shifts", {
        params: {
          search: params.search,
          status: params.status,
          timeBand: params.timeBand,
          page: params.page,
          perPage: params.perPage
        }
      });
      return response.data;
    },

    // 2. Get stats computed on shift templates
    getStats: async () => {
      const response = await http.get("api/timekeeping/shifts/stats");
      return response.data;
    },

    // 3. Get shift policy configuration
    getPolicy: async () => {
      const response = await http.get("api/timekeeping/shifts/policy");
      return response.data;
    },

    // 4. Update shift policy configuration
    updatePolicy: async (payload: any) => {
      const response = await http.post("api/timekeeping/shifts/policy", payload);
      return response.data;
    },

    // 5. Create shift template
    createShift: async (payload: any) => {
      const response = await http.post("api/timekeeping/shifts/save", payload);
      return response.data;
    },

    // 6. Update shift template
    updateShift: async (id: any, payload: any) => {
      const response = await http.post("api/timekeeping/shifts/update", {
        id: id,
        ...payload
      });
      return response.data;
    },

    // 7. Toggle active/inactive status of shift template
    toggleShiftStatus: async (id: any) => {
      const response = await http.post("api/timekeeping/shifts/toggle-status", {
        id: id
      });
      return response.data;
    },

    // 8. Duplicate shift template
    duplicateShift: async (id: any) => {
      const response = await http.post("api/timekeeping/shifts/duplicate", {
        id: id
      });
      return response.data;
    },

    // 9. Delete shift template (supports optional replacementShiftId)
    deleteShift: async (id: any, replacementShiftId?: any) => {
      const response = await http.post("api/timekeeping/shifts/delete", {
        id: id,
        replacementShiftId: replacementShiftId,
      });
      return response.data;
    }
  };
}
