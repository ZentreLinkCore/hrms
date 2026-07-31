import type { LeaveUsageResponse } from '@/src/types/types.leave_usage';
import http from '@/app/axios/axiosInstance';

export function useLeaveUsageApi() {
  const getLeaveUsageReport = async (params: Record<string, any> = {}): Promise<LeaveUsageResponse> => {
    const response = await http.get('api/payroll/payroll-reports/timekeeping/leave-usage', { params });
    return response.data;
  };

  return {
    getLeaveUsageReport,
    getLeaveUsage: getLeaveUsageReport
  };
}
