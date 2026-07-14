import http from '@/app/axios/axiosInstance';

/**
 * API service layer for Payroll → Transaction Logs.
 * Endpoint: GET api/transLogs  (global route, registered in routes/api.php L106)
 *
 * Response shape (from TransactionLogsController@index):
 *   {
 *     translog: Laravel paginator { data: TransactionLog[], current_page, last_page, from, to, total },
 *     stats: { total_today, total_inserts, total_updates, total_deletes },
 *     modules: string[]   -- distinct module names for the module filter dropdown
 *   }
 */
export function useTransactionLogsApi() {
  return {
    getLogs: async (params: Record<string, any> = {}): Promise<any> => {
      // Always scope to "Payroll Access" so we only see payroll-portal logs
      const response = await http.get('api/transLogs', {
        params: { module: 'Payroll Access', ...params },
      });
      return response.data;
    },
  };
}
