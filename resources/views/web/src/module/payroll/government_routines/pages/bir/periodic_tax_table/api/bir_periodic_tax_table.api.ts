import http from '@/app/axios/axiosInstance';
import type {
  PayrollFrequency,
  TaxLookupResult,
  BirPeriodicTaxFormData,
} from '../types/bir_periodic_tax_table.types';

export function useBirPeriodicTaxTableApi() {
  return {
    /**
     * Fetches periodic tax table brackets from live backend API.
     */
    getBrackets: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/payroll/bir-periodic-tax-table', { params });
      return response.data;
    },

    /**
     * Saves (creates or updates) a BIR periodic tax bracket record.
     */
    saveBracket: async (payload: BirPeriodicTaxFormData): Promise<any> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/bir-periodic-tax-table/${payload.id}`, payload);
        return response.data;
      }
      const response = await http.post('api/payroll/bir-periodic-tax-table', payload);
      return response.data;
    },

    /**
     * Soft-deletes / removes a tax bracket record.
     */
    deleteBracket: async (id: number): Promise<any> => {
      const response = await http.delete(`api/payroll/bir-periodic-tax-table/${id}`);
      return response.data;
    },

    /**
     * Interactive tax lookup calculator sandbox query.
     */
    lookupTax: async (payroll_frequency: PayrollFrequency, taxable_compensation: number): Promise<TaxLookupResult> => {
      const response = await http.get('api/payroll/bir-periodic-tax-table/lookup', {
        params: {
          payroll_frequency,
          taxable_compensation,
        },
      });
      return response.data;
    },
  };
}
