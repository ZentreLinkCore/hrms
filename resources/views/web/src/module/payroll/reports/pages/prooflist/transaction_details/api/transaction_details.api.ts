import http from '@/app/axios/axiosInstance';

export function useTransactionDetailsApi() {
  return {
    /**
     * Fetch itemized transaction detail prooflist.
     * GET api/payroll/payroll-reports/transaction-details
     * Params: idperiod, year, search, transaction_class, department, page, per_page
     */
    getTransactionDetails: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/payroll-reports/transaction-details', { params });
      return response.data;
    },

    /**
     * Fetch closed pay periods list for the period selector dropdown.
     * GET api/payroll/payroll-closing/periods
     */
    getPeriodsList: async (): Promise<any> => {
      const currentYear = new Date().getFullYear().toString();
      const response = await http.get('api/payroll/payroll-closing/periods', {
        params: {
          only_closed: 1,
          year: currentYear
        }
      });
      return response.data;
    }
  };
}
