import http from '@/app/axios/axiosInstance';

export function useGovernmentRoutinesApi() {
  return {
    /**
     * Live API service layer for government compliance routines.
     */
    getSummaryStatus: async (): Promise<any> => {
      const response = await http.get('api/payroll/payroll-reports/monthly-contribution');
      return response.data;
    },
  };
}
