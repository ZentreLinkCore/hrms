import http from '@/app/axios/axiosInstance';
import type {
  PayrollLoan,
  PayrollLoanSchedule,
  LoanType,
  PayrollPeriod,
  LoanFormPayload,
  LoansFilters,
  GeneratePreviewItem,
} from '../types/types.loans';

function extractArray(resData: any): any[] {
  if (!resData) return [];
  if (Array.isArray(resData)) return resData;
  if (Array.isArray(resData.data)) return resData.data;
  if (Array.isArray(resData.loantype?.data)) return resData.loantype.data;
  if (Array.isArray(resData.loantype)) return resData.loantype;
  if (Array.isArray(resData.data?.data)) return resData.data.data;
  if (Array.isArray(resData.items)) return resData.items;
  return [];
}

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
    getLoans: async (filters: Partial<LoansFilters> = {}): Promise<any> => {
      const response = await http.get('api/payroll/loans', { params: filters });
      const raw = response.data;
      if (Array.isArray(raw)) {
        return { data: raw, current_page: 1, last_page: 1, total: raw.length };
      }
      if (Array.isArray(raw?.data?.data)) {
        return {
          data: raw.data.data,
          current_page: raw.data.current_page ?? 1,
          last_page: raw.data.last_page ?? 1,
          total: raw.data.total ?? raw.data.data.length,
        };
      }
      if (Array.isArray(raw?.data)) {
        return {
          data: raw.data,
          current_page: raw.current_page ?? 1,
          last_page: raw.last_page ?? 1,
          total: raw.total ?? raw.data.length,
        };
      }
      return { data: [], current_page: 1, last_page: 1, total: 0 };
    },

    /**
     * GET api/payroll/loans/:id
     */
    getLoan: async (id: number): Promise<PayrollLoan> => {
      const response = await http.get(`api/payroll/loans/${id}`);
      return response.data?.data ?? response.data;
    },

    /**
     * POST api/payroll/loans
     */
    storeLoan: async (payload: LoanFormPayload): Promise<PayrollLoan> => {
      const response = await http.post('api/payroll/loans', payload);
      return response.data?.data ?? response.data;
    },

    /**
     * PUT api/payroll/loans/:id
     */
    updateLoan: async (id: number, payload: Partial<LoanFormPayload>): Promise<PayrollLoan> => {
      const response = await http.put(`api/payroll/loans/${id}`, payload);
      return response.data?.data ?? response.data;
    },

    /**
     * DELETE api/payroll/loans/:id
     */
    destroyLoan: async (id: number): Promise<void> => {
      await http.delete(`api/payroll/loans/${id}`);
    },

    /**
     * GET api/payroll/loans/:id/ledger
     * Returns loan header + schedule amortization rows.
     */
    getLedger: async (id: number): Promise<{
      loan: PayrollLoan;
      schedule: PayrollLoanSchedule[];
    }> => {
      const response = await http.get(`api/payroll/loans/${id}/ledger`);
      return response.data?.data ?? response.data;
    },

    /**
     * GET api/payroll/loanTypes  (existing route on LoanTypeController)
     * Returns active loan types for dropdown.
     */
    getLoanTypes: async (): Promise<LoanType[]> => {
      const response = await http.get('api/payroll/loanTypes', {
        params: { entries: 100 },
      });
      const items = extractArray(response.data);
      return items.map((lt: any) => ({
        id:   lt.id,
        name: lt.desc ?? lt.name ?? lt.code ?? `Type #${lt.id}`,
        code: lt.code ?? '',
      }));
    },

    /**
     * GET api/payroll/batch-entries/pay-periods or api/payroll/payPeriod
     * Returns payroll periods for dropdowns.
     */
    getPeriods: async (): Promise<PayrollPeriod[]> => {
      try {
        const response = await http.get('api/payroll/batch-entries/pay-periods');
        const items = extractArray(response.data);
        if (items.length) {
          return items.map((p: any) => ({
            id: p.id,
            period_start: p.period_start ?? '',
            period_end: p.period_end ?? '',
            period: p.period_name ?? p.period ?? `Period #${p.id}`,
            status: p.is_closed ? 1 : 0,
          }));
        }
      } catch (e) {
        // Fallback below
      }
      const response = await http.get('api/payroll/payPeriod', {
        params: { entries: 200 },
      });
      const items = extractArray(response.data);
      return items.map((p: any) => ({
        id: p.id,
        period_start: p.period_start ?? p.startdate ?? '',
        period_end: p.period_end ?? p.enddate ?? '',
        period: p.period_name ?? p.period ?? `Period #${p.id}`,
        status: p.status ?? 0,
      }));
    },

    /**
     * GET api/payroll/recurring-entries/employees
     * Returns active employees list for dropdown.
     */
    getEmployees: async (): Promise<{ id: number; empid: string; fullname: string; full_name: string }[]> => {
      const response = await http.get('api/payroll/recurring-entries/employees');
      const items = extractArray(response.data);
      return items.map((e: any) => ({
        id: e.id,
        empid: e.empid ?? '',
        fullname: e.full_name ?? e.fullname ?? `${e.empid}`,
        full_name: e.full_name ?? e.fullname ?? `${e.empid}`,
      }));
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
