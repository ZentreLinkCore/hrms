import http from '@/app/axios/axiosInstance';
import type { PayrollProcessingItem } from '../types/types.payroll_processing';

export function usePayrollProcessingApi() {
  return {
    /**
     * Get active employee roster for the period with calculations
     */
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/payroll-processing/roster', { params });
      return response.data;
    },

    /**
     * Trigger batch calculations for selected employee IDs
     */
    processPayroll: async (empIds: (string | number)[], period: Record<string, any> = {}): Promise<any> => {
      const response = await http.post('api/payroll/payroll-processing/process', {
        ...period,
        emp_ids: empIds
      });
      return response.data;
    },

    /**
     * Fetch list of periods for dropdown filter
     */
    getPeriodsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: {
          for_processing: 1
        }
      });
      return response.data;
    }
  };
}
