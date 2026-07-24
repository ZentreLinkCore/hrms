// api/special_pay.api.ts — Gate 2: hard-coded stubs replaced with live HTTP calls.
// Endpoint prefix: api/payroll/... (Payroll portal — see Project Profile).
import http from '@/app/axios/axiosInstance';
import type { SpecialPayEmployee, SpecialPayGates, SpecialPayPeriod } from '../types/types.special_pay';

export function useSpecialPayApi() {
  return {
    /**
     * Fetch special pay roster for a given cutoff period.
     * Returns: { period, gates, employees[], count }
     * Endpoint: GET api/payroll/special-pay/roster
     */
    getRoster: async (params: Record<string, any> = {}): Promise<{
      period: SpecialPayPeriod;
      gates: SpecialPayGates;
      employees: SpecialPayEmployee[];
      count: number;
    }> => {
      const response = await http.get('api/payroll/special-pay/roster', { params });
      return response.data;
    },

    /**
     * Trigger special pay batch calculations for selected employee IDs.
     * Returns: { idpayrun, processed, total_gross, total_net }
     * Endpoint: POST api/payroll/special-pay/process
     */
    processSpecialPay: async (empIds: (string | number)[], period: Record<string, any> = {}): Promise<any> => {
      const response = await http.post('api/payroll/special-pay/process', {
        ...period,
        emp_ids: empIds,
      });
      return response.data;
    },

    /**
     * Fetch list of periods for dropdown filter.
     * Endpoint: GET api/payroll/payroll-closing/periods
     */
    getPeriodsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: { for_processing: 1 },
      });
      return response.data;
    },
  };
}
