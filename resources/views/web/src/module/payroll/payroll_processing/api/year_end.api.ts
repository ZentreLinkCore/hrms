// api/year_end.api.ts — Gate 2: hard-coded methods replaced with live HTTP calls.
// Endpoint prefix: api/payroll/year-end/... (auth:sanctum, payroll portal).
// Response shape is identical to the design-first stub so composable + pages are unchanged.
import http from '@/app/axios/axiosInstance';

export function useYearEndApi() {
  return {
    /**
     * GET api/payroll/year-end/roster?year=<year>
     * Returns: { period, gates, employees[], count }
     */
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/year-end/roster', { params });
      return response.data;
    },

    /**
     * POST api/payroll/year-end/process
     * Body: { emp_ids: string[], year: number }
     * Returns: { success, processed_count, idpayrun, message }
     */
    processYearEnd: async (empIds: (string | number)[], year: number): Promise<any> => {
      const response = await http.post('api/payroll/year-end/process', {
        emp_ids: empIds,
        year,
      });
      return response.data;
    },

    /**
     * GET api/payroll/year-end/years
     * Returns: { years: number[] }
     */
    getYearsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/year-end/years');
      return response.data;
    },
  };
}
