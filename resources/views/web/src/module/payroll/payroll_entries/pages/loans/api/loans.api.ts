import http from '@/app/axios/axiosInstance';
import type {
  PayrollLoan,
  PayrollLoanSchedule,
  LoanType,
  PayrollPeriod,
  LoanFormPayload,
  LoanFilters,
  GeneratePreviewItem,
} from '../types/types.loans';

/**
 * Loans API — Gate 2: hard-coded stubs replaced with live HTTP calls.
 * Endpoint prefix: api/payroll/* (payroll portal, auth:sanctum).
 * Response shapes are identical to the Gate-1 hard-coded contract.
 */
export function useLoansApi() {
  return {
    /**
     * GET api/payroll/loans
     * Paginated loans list with employee + loan type resolved.
     */
    getLoans: async (filters: Partial<LoanFilters> = {}): Promise<any> => {
      const response = await http.get('api/payroll/loans', { params: filters });
      return response.data; // { data: PayrollLoan[], current_page, last_page, total, ... }
    },

    /**
     * POST api/payroll/loans
     * Issue a new employee loan.
     */
    storeLoan: async (payload: LoanFormPayload): Promise<{ message: string; id: number }> => {
      const response = await http.post('api/payroll/loans', payload);
      return response.data;
    },

    /**
     * PUT api/payroll/loans/{id}
     * Edit or suspend an existing loan.
     */
    updateLoan: async (id: number, payload: Partial<LoanFormPayload>): Promise<{ message: string; data: PayrollLoan }> => {
      const response = await http.put(`api/payroll/loans/${id}`, payload);
      return response.data;
    },

    /**
     * DELETE api/payroll/loans/{id}
     * Delete a loan (blocked if any schedule rows are paid).
     */
    destroyLoan: async (id: number): Promise<{ message: string }> => {
      const response = await http.delete(`api/payroll/loans/${id}`);
      return response.data;
    },

    /**
     * GET api/payroll/loans/{id}/ledger
     * Full amortization schedule for a single loan.
     */
    getLedger: async (id: number): Promise<{ loan: PayrollLoan; schedule: PayrollLoanSchedule[] }> => {
      const response = await http.get(`api/payroll/loans/${id}/ledger`);
      return response.data; // { loan: {...}, schedule: [...] }
    },

    /**
     * GET api/payroll/loanTypes  (existing route on LoanTypeController)
     * Returns active loan types for dropdown.
     */
    getLoanTypes: async (): Promise<LoanType[]> => {
      const response = await http.get('api/payroll/loanTypes', {
        params: { entries: 100, status: 1 },
      });
      // LoanTypeController returns { data: [...], ... } via paginate
      const items = response.data?.data ?? response.data ?? [];
      return items.map((lt: any) => ({
        id:   lt.id,
        name: lt.desc ?? lt.name ?? '',
        code: lt.code ?? '',
      }));
    },

    /**
     * GET api/payroll/payPeriod  (existing route on PayPeriodController)
     * Returns payroll periods for dropdowns.
     */
    getPeriods: async (): Promise<PayrollPeriod[]> => {
      const response = await http.get('api/payroll/payPeriod', {
        params: { entries: 200 },
      });
      // PayPeriodController returns { data: [...], ... }
      return response.data?.data ?? response.data ?? [];
    },

    /**
     * POST api/payroll/loans/generate?preview=1
     * Preview loans eligible for deduction this period without writing.
     */
    previewGenerate: async (idperiod: number): Promise<{
      items: GeneratePreviewItem[];
      total_amount: number;
    }> => {
      const response = await http.post('api/payroll/loans/generate', {
        idperiod,
        preview: true,
      });
      return response.data; // { items: [...], total_amount: N }
    },

    /**
     * POST api/payroll/loans/generate
     * Generate amortization deductions for the selected period (idempotent).
     */
    generateAmortizations: async (idperiod: number): Promise<{ message: string; count: number }> => {
      const response = await http.post('api/payroll/loans/generate', {
        idperiod,
        preview: false,
      });
      return response.data; // { message: '...', count: N }
    },
  };
}
