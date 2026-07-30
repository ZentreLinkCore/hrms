import http from '@/app/axios/axiosInstance';
import type { EmployerDetailsResponse, UpdateEmployerPayload } from '../types/types.employer_details';

/**
 * useEmployerDetailsApi
 *
 * Service layer for the shared employer-details record behind the BIR, SSS,
 * PhilHealth and Pag-IBIG Government Routines pages.
 */
export function useEmployerDetailsApi() {
  return {
    getDetails: async (): Promise<EmployerDetailsResponse> => {
      const response = await http.get('api/payroll/employer-details');
      return response.data;
    },

    updateDetails: async (payload: UpdateEmployerPayload): Promise<any> => {
      const response = await http.post('api/payroll/employer-details', payload);
      return response.data;
    },
  };
}
