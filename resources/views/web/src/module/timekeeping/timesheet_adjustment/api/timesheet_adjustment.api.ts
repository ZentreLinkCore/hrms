import http from '@/app/axios/axiosInstance';
import type {
  TimesheetAdjustmentFilterParams,
  TimesheetAdjustmentMetrics,
  TimesheetAdjustmentRecord,
  FilterOption,
} from '../types/types.timesheet_adjustment';

/**
 * Timesheet Adjustment API Client
 * Endpoint prefix: api/timekeeping/timesheet-adjustments
 */
export function useTimesheetAdjustmentApi() {
  return {
    getList: async (
      params: TimesheetAdjustmentFilterParams = {}
    ): Promise<{
      data: TimesheetAdjustmentRecord[];
      total: number;
      page: number;
      per_page: number;
      departments: FilterOption[];
      pay_periods: FilterOption[];
    }> => {
      const response = await http.get('api/timekeeping/timesheet-adjustments', { params });
      const payload = response.data?.data ?? {};
      return {
        data: payload.data ?? [],
        total: payload.total ?? 0,
        page: payload.current_page ?? params.page ?? 1,
        per_page: payload.per_page ?? params.per_page ?? 10,
        departments: payload.departments ?? [],
        pay_periods: payload.pay_periods ?? [],
      };
    },

    getStatistics: async (params: TimesheetAdjustmentFilterParams = {}): Promise<TimesheetAdjustmentMetrics> => {
      const response = await http.get('api/timekeeping/timesheet-adjustments/statistics', { params });
      const payload = response.data?.data ?? {};
      return {
        total: payload.total ?? 0,
        pending: payload.pending ?? 0,
        approved: payload.approved ?? 0,
        disapproved: payload.rejected ?? 0,
      };
    },
  };
}
