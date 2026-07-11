import http from '@/app/axios/axiosInstance';
import type { HolidaysFilters } from '../types/types.holidays';
// API request layer for Timekeeping Holidays module
// Communicates with Sanctum authenticated Laravel backend endpoints.

export function useHolidaysApi() {
  return {
    // 1. Get holidays with filtering
    getHolidays: async (filters: HolidaysFilters = {}) => {
      const response = await http.get("api/timekeeping/holidays", {
        params: {
          year: filters.year,
          search: filters.search,
          type: filters.type
        }
      });
      return response.data;
    },

    // 2. Add new holiday
    createHoliday: async (data: any) => {
      const response = await http.post("api/timekeeping/holidays/save", data);
      return response.data;
    },

    // 3. Update existing holiday
    updateHoliday: async (id: any, data: any) => {
      const response = await http.post("api/timekeeping/holidays/update", {
        id: id,
        ...data
      });
      return response.data;
    },

    // 4. Delete holiday
    deleteHoliday: async (id: any) => {
      const response = await http.post("api/timekeeping/holidays/delete", {
        id: id
      });
      return response.data;
    },

    // 5. Import standard national holidays for a specific year
    importNationalHolidays: async (year: any) => {
      const response = await http.post("api/timekeeping/holidays/import", {
        year: year
      });
      return response.data;
    },

    // 6. Get stats computed on selected year
    getStatistics: async (year: any) => {
      const response = await http.get("api/timekeeping/holidays/statistics", {
        params: {
          year: year
        }
      });
      return response.data;
    }
  };
}
