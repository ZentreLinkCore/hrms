import http from '@/app/axios/axiosInstance';
import type { YtdReportResponse } from '../types/types.ytd_report';

export function useYtdReportApi() {
  return {
    getYtdReport: async (params: Record<string, any> = {}): Promise<YtdReportResponse> => {
      const response = await http.get('api/payroll/payroll-reports/ytd', { params });
      return response.data;
    },
  };
}
