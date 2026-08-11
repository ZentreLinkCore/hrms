// api/loans.api.ts — GATE 2: Live HTTP endpoints wired to Laravel backend controllers.

import http from '@/app/axios/axiosInstance';
import type { LoanFormData } from '../types/types.loans';

export function useLoansApi() {
  return {
    /**
     * Fetch list of loan records for the authenticated employee.
     * GET /api/employee/loans
     */
    getLoans: async () => {
      const response = await http.get('api/employee/loans');
      return response.data;
    },
    
    /**
     * Submit a new company loan application.
     * POST /api/employee/loans
     */
    submitLoan: async (formData: LoanFormData) => {
      const response = await http.post('api/employee/loans', {
        loan_type: formData.loan_type,
        amount_requested: formData.amount_requested,
        tenure: formData.tenure,
        start_date: formData.start_date,
        reason: formData.reason,
        documents: (formData.documents || []).map((doc) => ({
          name: doc.name,
          size: doc.size,
          type: doc.type
        }))
      });
      return response.data;
    }
  };
}
