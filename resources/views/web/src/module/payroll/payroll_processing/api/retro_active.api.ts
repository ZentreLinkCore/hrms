// api/retro_active.api.ts — Gate 2: hard-coded stubs replaced with live HTTP calls.
// Endpoint prefix: api/payroll/... (Payroll portal — see Project Profile).
// Response shape is identical to the Gate-1 hard-coded returns so no composable/page changes are needed.
import http from '@/app/axios/axiosInstance';

export function useRetroActiveApi() {
  return {
    /**
     * Fetch retro-active payroll roster for a given period.
     * Returns: { period, gates, employees[], count }
     * Endpoint: GET api/payroll/retro-active/roster
     */
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/retro-active/roster', { params });
      return response.data;
    },

    /**
     * Trigger retro payroll processing for selected employee IDs.
     * Returns: { success, processed, total_gross, total_net, message }
     * Endpoint: POST api/payroll/retro-active/process
     */
    processRetroPay: async (empIds: (string | number)[], period: Record<string, any> = {}): Promise<any> => {
      const response = await http.post('api/payroll/retro-active/process', {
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
        params: {
          for_processing: 1
        }
      });
      return response.data;
    }
  };
}
