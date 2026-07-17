import http from '@/app/axios/axiosInstance';
import type { ThirteenthMonthResponse } from '../types/types.thirteenth_month';

export function useThirteenthMonthApi() {
  return {
    getThirteenthMonth: async (params: Record<string, any> = {}): Promise<ThirteenthMonthResponse> => {
      const response = await http.get('api/payroll/payroll-reports/13th-month-pro-rate', { params });
      return response.data;
    },
  };
}
