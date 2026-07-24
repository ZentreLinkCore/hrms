import http from '@/app/axios/axiosInstance';
import type {
  BonusRun,
  BonusRunEntry,
  BonusCandidate,
  PayPeriodOption,
  TransactionTypeOption,
  BonusRunFilterParams,
  BonusRunFormPayload,
} from '../types/types.bonus_special';

import { formatDate } from '@/src/utils/dateFormatter';

// Gate 2: All methods are now live HTTP calls replacing the Gate-1 hard-coded stubs.
// Backend prefix: api/payroll (per project-profile.md portal table).

export function useBonusSpecialApi() {
  return {
    /**
     * Fetch paginated bonus runs with optional filters.
     * GET api/payroll/bonus-special
     */
    getRuns: async (
      params: BonusRunFilterParams = {}
    ): Promise<{ data: BonusRun[]; total: number; current_page: number; last_page: number; per_page: number }> => {
      const response = await http.get('api/payroll/bonus-special', { params });
      // Laravel paginator shape: { data, current_page, last_page, total, per_page }
      return response.data;
    },

    /**
     * Fetch available pay periods for the period selector.
     * GET api/payroll/payPeriod — existing payPeriod resource route.
     * Response shape: { payrollperiod: { data: [...] }, list: N }
     * Filters for open (unclosed) periods and formats human-readable date ranges.
     */
    getPayPeriods: async (): Promise<PayPeriodOption[]> => {
      const response = await http.get('api/payroll/payPeriod', { params: { entries: 1000 } });
      const raw: any[] = response.data?.payrollperiod?.data ?? [];
      
      // Filter for unclosed periods (status === 0 / statname !== 'Processed')
      const openPeriods = raw.filter((p: any) => Number(p.status) !== 1);
      const targetList = openPeriods.length > 0 ? openPeriods : raw;

      return targetList.map((p: any) => {
        const startFormatted = p.period_start ? formatDate(p.period_start) : '';
        const endFormatted = p.period_end ? formatDate(p.period_end) : '';
        const name = (startFormatted && endFormatted)
          ? `${startFormatted} - ${endFormatted}`
          : (p.period_start && p.period_end ? `${p.period_start} - ${p.period_end}` : `Period ${p.id}`);

        return {
          id: p.id,
          period_name: name,
          period_start: p.period_start,
          period_end: p.period_end,
          is_closed: Number(p.status) === 1,
        };
      });
    },

    /**
     * Fetch transaction types (earnings and deductions) for the type selector.
     * GET api/payroll/transactionTypes — reuses existing transactionTypes resource route.
     * Response shape: { transtypes: { data: [...] }, list: N }
     */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      const response = await http.get('api/payroll/transactionTypes', { params: { entries: 1000 } });
      const raw: any[] = response.data?.transtypes?.data ?? [];
      return raw.map((t: any) => ({
        id: t.id,
        name: t.desc ?? t.name ?? `Type #${t.id}`,
        code: t.code ?? '',
        kind: (t.tclassdesc ?? '').toLowerCase().includes('deduction') || (t.entrytype ?? '').toUpperCase() === 'D' ? 'deduction' : 'earning',
        taxable: Boolean(t.rate || t.isdef),
      }));
    },

    /**
     * Fetch active employee candidates for the employee picker.
     * GET api/payroll/bonus-special/candidates
     */
    getCandidates: async (
      params: { search?: string; department?: string } = {}
    ): Promise<BonusCandidate[]> => {
      const response = await http.get('api/payroll/bonus-special/candidates', { params });
      return response.data ?? [];
    },

    /**
     * Fetch a single bonus run's header and its employee entries.
     * GET api/payroll/bonus-special/{id}
     */
    getRunDetails: async (id: number): Promise<{ run: BonusRun; entries: BonusRunEntry[] }> => {
      const response = await http.get(`api/payroll/bonus-special/${id}`);
      return response.data;
    },

    /**
     * Save a new or existing bonus run with per-employee entries.
     * POST  api/payroll/bonus-special         (create — no id in payload)
     * PUT   api/payroll/bonus-special/{id}    (update — id present in payload)
     */
    saveRun: async (payload: BonusRunFormPayload): Promise<{ message: string; id?: number; data?: Partial<BonusRun> }> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/bonus-special/${payload.id}`, payload);
        return response.data;
      }
      const response = await http.post('api/payroll/bonus-special', payload);
      return response.data;
    },

    /**
     * Post a Draft bonus run (sets status=1).
     * PUT api/payroll/bonus-special/{id}  with { status: 1 }
     */
    postRun: async (id: number): Promise<{ message: string; data?: Partial<BonusRun> }> => {
      const response = await http.put(`api/payroll/bonus-special/${id}`, { status: 1 });
      return response.data;
    },

    /**
     * Delete a Draft bonus run (cascades payroll_entry deletion).
     * DELETE api/payroll/bonus-special/{id}
     */
    deleteRun: async (id: number): Promise<boolean> => {
      await http.delete(`api/payroll/bonus-special/${id}`);
      return true;
    },
  };
}
