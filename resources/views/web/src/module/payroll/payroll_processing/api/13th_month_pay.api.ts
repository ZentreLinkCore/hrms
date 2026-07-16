// api/13th_month_pay.api.ts — Gate 2: live axios calls to backend endpoints.
import http from '@/app/axios/axiosInstance';

export function use13thMonthPayApi() {
  return {
    /**
     * Get 13th Month Pay roster for a given year.
     * Returns: { period, gates, employees[], count }
     */
    getRoster: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/13th-month/roster', { params });
      return response.data;
    },

    /**
     * Trigger 13th Month processing for selected employee IDs.
     */
    process13thMonthPay: async (empIds: (string | number)[], year: number): Promise<any> => {
      const response = await http.post('api/payroll/13th-month/process', {
        emp_ids: empIds,
        year
      });
      return response.data;
    },

    /**
     * Get available years list.
     */
    getYearsList: async (): Promise<any> => {
      const response = await http.get('api/payroll/13th-month/years');
      return response.data;
    }
  };
}
