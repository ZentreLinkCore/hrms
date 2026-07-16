// api/final_pay.api.ts — Gate 2: hard-coded stubs replaced with live HTTP calls.
// Endpoint prefix: api/payroll/... (Payroll portal — see Project Profile).
// Response shape is identical to the Gate-1 hard-coded returns so no composable/page changes are needed.
import http from '@/app/axios/axiosInstance';

export function useFinalPayApi() {
  return {
    /**
     * Fetch the Final Pay roster for a given period.
     * Returns: { period, gates, employees[], count }
     * Endpoint: GET api/payroll/final-pay/roster
     */
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/final-pay/roster', { params });
      return response.data;
    },

    /**
     * Trigger final pay computation for selected employee IDs.
     * Returns: { idpayrun, processed, total_gross, total_net, skipped_* }
     * Endpoint: POST api/payroll/final-pay/process
     */
    processFinalPay: async (empIds: (string | number)[]): Promise<any> => {
      const response = await http.post('api/payroll/final-pay/process', {
        emp_ids: empIds,
      });
      return response.data;
    },
  };
}
