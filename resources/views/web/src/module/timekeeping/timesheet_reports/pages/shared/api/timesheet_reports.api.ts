import type { ReportType, TimesheetReportResponse, FilterOption } from '../types/types.timesheet_reports';
import http from '@/app/axios/axiosInstance';

/**
 * Every endpoint below is already live — this is a pure frontend refactor, so the shared
 * api layer calls the real routes from the start.
 * getPayPeriods reuses the Applications module's pay-period dropdown endpoint
 * (App\Http\Controllers\tk\ApplicationsController::payPeriods) rather than adding a new one.
 */
export function useTimesheetReportsApi() {
  return {
    getReport: async (type: ReportType, params: Record<string, any> = {}): Promise<TimesheetReportResponse> => {
      const response = await http.get(`api/timekeeping/timesheet-reports/${type}`, { params });
      return response.data;
    },

    getPayPeriods: async (): Promise<FilterOption[]> => {
      const response = await http.get('api/timekeeping/applications/pay-periods');
      // Drop the "All Pay Periods" sentinel — a timesheet report is always scoped to exactly one period.
      return (response.data || []).filter((p: FilterOption) => p.value !== 'all');
    },
  };
}
