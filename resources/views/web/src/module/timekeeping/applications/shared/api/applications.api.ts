import http from '@/app/axios/axiosInstance';
import type {
  ApplicationFilterParams,
  ApplicationMetrics,
  ApplicationRecord,
  ReportType,
} from '../types/types.applications';

export function useApplicationsApi() {
  return {
    getDepartments: async (): Promise<{ value: string; label: string }[]> => {
      const response = await http.get('api/timekeeping/applications/departments');
      return response.data;
    },

    getPayPeriods: async (): Promise<{ value: string; label: string }[]> => {
      const response = await http.get('api/timekeeping/applications/pay-periods');
      return response.data;
    },

    getList: async (
      type: ReportType,
      params: ApplicationFilterParams = {}
    ): Promise<{ data: ApplicationRecord[]; total: number; page: number; per_page: number }> => {
      const response = await http.get(`api/timekeeping/applications/${type}`, { params });
      return response.data;
    },

    getStatistics: async (type: ReportType, params: ApplicationFilterParams = {}): Promise<ApplicationMetrics> => {
      const response = await http.get(`api/timekeeping/applications/${type}/statistics`, { params });
      return response.data;
    },

    getDetail: async (type: ReportType, id: number): Promise<ApplicationRecord | null> => {
      const response = await http.get(`api/timekeeping/applications/${type}/${id}`);
      return response.data;
    },
  };
}
