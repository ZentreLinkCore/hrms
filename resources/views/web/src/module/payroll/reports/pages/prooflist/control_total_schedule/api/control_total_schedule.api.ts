import http from '@/app/axios/axiosInstance';
import type {
  ControlTotalScheduleItem,
  ControlTotalSummary,
  DepartmentDetailItem,
  PayrollPeriodOption,
} from '../types/control_total_schedule.types';

export function useControlTotalScheduleApi() {
  return {
    /**
     * Get available payroll periods for the dropdown filter.
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/periods
     */
    getPayrollPeriods: async (
      params: Record<string, any> = {}
    ): Promise<PayrollPeriodOption[]> => {
      const response = await http.get(
        'api/payroll/payroll-reports/prooflist/control-total-schedule/periods',
        { params }
      );
      return response.data;
    },

    /**
     * Fetch Control Total Schedule breakdown by department.
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule
     */
    getControlTotalSchedule: async (
      params: Record<string, any> = {}
    ): Promise<{
      items: ControlTotalScheduleItem[];
      summary: ControlTotalSummary;
      period: PayrollPeriodOption;
    }> => {
      const response = await http.get(
        'api/payroll/payroll-reports/prooflist/control-total-schedule',
        { params }
      );
      return response.data;
    },

    /**
     * Get employee line items under a specific department.
     * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/{departmentId}/employees
     */
    getDepartmentEmployees: async (
      departmentId: number,
      params: Record<string, any> = {}
    ): Promise<DepartmentDetailItem[]> => {
      const response = await http.get(
        `api/payroll/payroll-reports/prooflist/control-total-schedule/${departmentId}/employees`,
        { params }
      );
      return response.data;
    },
  };
}
