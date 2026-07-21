// api/alphalist_schedule_1.api.ts
// Field names match the spec's data contract / YtdDetail.$fillable / AccountDetailVW.
// Backend: GetAlphalistSchedule1Query (app/Queries/Payroll),
// exposed via PayrollReportsController@alphalistSchedule1.

import http from '@/app/axios/axiosInstance';
import type { AlphalistSchedule1Response } from '../types/types.alphalist_schedule_1';

export function useAlphalistSchedule1Api() {
  return {
    getRoster: async (params: Record<string, any> = {}): Promise<AlphalistSchedule1Response> => {
      const response = await http.get('api/payroll/payroll-reports/alphalist/schedule-1', { params });
      return response.data;
    },
  };
}
