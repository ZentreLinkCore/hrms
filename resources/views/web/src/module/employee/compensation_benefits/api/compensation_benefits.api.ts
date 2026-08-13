// api/compensation_benefits.api.ts — Gate 2: hard-coded stubs replaced with live http calls.
// Response shapes are identical to the Gate-1 design-first stubs — no downstream changes needed.
import http from '@/app/axios/axiosInstance';

export function useCompensationBenefitsApi() {
  return {
    /**
     * GET /api/employee/compensation-benefits
     * Returns: { success, data: { salary, allowances, contributions, hmo, insurance } }
     */
    getCompensationDetails: async (): Promise<any> => {
      const response = await http.get('api/employee/compensation-benefits');
      return response.data;
    },

    /**
     * GET /api/employee/compensation-benefits/claims
     * Params: entries, status, search
     * Returns: { success, data: [...claims], meta: { current_page, last_page, per_page, total } }
     */
    getClaims: async (params: Record<string, any> = {}): Promise<any> => {
      const response = await http.get('api/employee/compensation-benefits/claims', { params });
      return response.data;
    },

    /**
     * POST /api/employee/compensation-benefits/claims
     * Body: FormData (claim_type, amount, description, receipt?)
     * Returns: { success, message, data: { id, claim_type, amount, date_filed, status, receipt } }
     */
    submitClaim: async (formData: FormData): Promise<any> => {
      const response = await http.post('api/employee/compensation-benefits/claims', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      return response.data;
    },
  };
}
