import type { AbsencesItem, AbsencesFilters, ApiResponse } from '../types/types.absences';
import http from '@/app/axios/axiosInstance';

export function useAbsencesApi() {
  return {
    getProcessedSummaries: async (params = {}) => {
      const response = await http.get("api/timekeeping/timesheet-reports/absences", { params });
      return response.data;
    }
  };
}
