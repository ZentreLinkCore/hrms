import http from '@/app/axios/axiosInstance';
import type { YtdData } from '../types/types.year_to_date';

export function useYearToDateApi() {
  return {
    /**
     * Retrieve employee Year-to-Date summary and monthly breakdown records.
     * GET /api/employee/year-to-date?year=:year
     */
    getYtdData: async (year: string = '2026'): Promise<YtdData> => {
      const response = await http.get('api/employee/year-to-date', { params: { year } });
      return response.data;
    }
  };
}
