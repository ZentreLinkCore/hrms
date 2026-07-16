import http from '@/app/axios/axiosInstance';
import type { PayrollClosingStatus, PayrollException, PayrollClosingItem } from '../types/types.payroll_closing';

export function usePayrollClosingApi() {
  return {
    /**
     * Get period lock status from backend
     */
    getPeriodLockStatus: async (params: any = {}): Promise<PayrollClosingStatus> => {
      const response = await http.get('api/payroll/payroll-closing/status', { params });
      return response.data;
    },

    /**
     * Fetch list of periods for year selection
     */
    getPeriodsList: async (year?: string, extraParams: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: {
          ...(year ? { year } : {}),
          ...extraParams
        }
      });
      return response.data;
    },

    getExceptions: async (params: any = {}): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/exceptions', { params });
      return response.data;
    },

    /**
     * Fetch lock/unlock audit log history
     */
    getLockHistory: async (): Promise<PayrollClosingItem[]> => {
      const response = await http.get('api/payroll/payroll-closing/history');
      return response.data;
    },

    /**
     * Finalize and lock the resolved payroll period
     */
    lockPeriod: async (periodKey: string, comments: string, cycle: string = 'regular'): Promise<any> => {
      const response = await http.post('api/payroll/payroll-closing/lock', {
        period_key: periodKey,
        comments,
        cycle
      });
      return response.data;
    },

    /**
     * Unlock the resolved payroll period for corrections
     */
    unlockPeriod: async (periodKey: string, comments: string, cycle: string = 'regular'): Promise<any> => {
      const response = await http.post('api/payroll/payroll-closing/unlock', {
        period_key: periodKey,
        comments,
        cycle
      });
      return response.data;
    }
  };
}
