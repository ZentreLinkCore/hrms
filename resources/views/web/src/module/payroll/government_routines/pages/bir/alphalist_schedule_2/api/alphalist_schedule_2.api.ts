// api/alphalist_schedule_2.api.ts
// Field names match the spec's data contract / YtdDetail.$fillable / AccountDetailVW.
// Backend: GetAlphalistSchedule2Query (app/Queries/Payroll),
// exposed via PayrollReportsController@alphalistSchedule2.

import http from '@/app/axios/axiosInstance';
import type { AlphalistSchedule2Response } from '../types/types.alphalist_schedule_2';

export function useAlphalistSchedule2Api() {
  return {
    getRoster: async (params: Record<string, any> = {}): Promise<AlphalistSchedule2Response> => {
      const response = await http.get('api/payroll/payroll-reports/alphalist/schedule-2', { params });
      return response.data;
    },
  };
}
