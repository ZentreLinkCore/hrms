import http from '@/app/axios/axiosInstance';
import type {
  BirMonthlyItwParams,
  BirMonthlyItwResponse,
} from '../types/bir_monthly_itw.types';

/**
 * BIR Monthly ITW (Income Tax Withheld) Summary Report API Service Layer.
 *
 * GATE 2 (Dynamic Data): Connects live HTTP endpoints to Laravel backend.
 * Endpoint prefix: api/payroll (payroll portal)
 */
export function useBirMonthlyItwApi() {
  return {
    /**
     * Fetch BIR Monthly ITW Summary dataset.
     * GET api/payroll/payroll-reports/bir-monthly-itw
     */
    getReport: async (params: BirMonthlyItwParams = {}): Promise<BirMonthlyItwResponse> => {
      const response = await http.get('api/payroll/payroll-reports/bir-monthly-itw', { params });
      return response.data;
    },

    /**
     * Download Excel, CSV, or PDF report export file.
     * GET api/payroll/payroll-reports/bir-monthly-itw/export
     */
    exportReport: async (params: BirMonthlyItwParams & { format: string }): Promise<Blob> => {
      const response = await http.get('api/payroll/payroll-reports/bir-monthly-itw/export', {
        params,
        responseType: 'blob',
      });
      return response.data;
    },
  };
}
