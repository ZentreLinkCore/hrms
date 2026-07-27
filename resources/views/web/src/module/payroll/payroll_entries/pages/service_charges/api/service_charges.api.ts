import http from '@/app/axios/axiosInstance';
import type {
  ServiceChargePool,
  ServiceChargePoolDetail,
  EligibleShare,
  PayPeriodOption,
  TransactionTypeOption,
  ServiceChargeFilterParams,
  ServiceChargePayload,
} from '../types/types.service_charges';
import { formatDate } from '@/src/utils/dateFormatter';

// ─────────────────────────────────────────────────────────────────────────────
// GATE 2 — LIVE: all methods now call the real backend. Response shapes are
// identical to the Gate-1 hard-coded stubs, so this was a drop-in swap.
// Backend prefix: api/payroll (per project-profile.md portal table).
// ─────────────────────────────────────────────────────────────────────────────

export function useServiceChargesApi() {
  return {
    /** GET api/payroll/service-charges — paginated past pools. */
    getPools: async (
      params: ServiceChargeFilterParams = {}
    ): Promise<{ data: ServiceChargePool[]; total: number; current_page: number; last_page: number; per_page: number }> => {
      const response = await http.get('api/payroll/service-charges', { params });
      // Laravel paginator shape: { data, current_page, last_page, total, per_page }
      return response.data;
    },

    /**
     * POST api/payroll/service-charges/preview (scPreview) — eligible employees
     * (accountjob.sc_stat = 1) with worked hours. Shares are computed reactively
     * in the composable (hours → SC hourly rate, or equal split).
     */
    getEligible: async (payload: Partial<ServiceChargePayload> = {}): Promise<Omit<EligibleShare, 'weight' | 'share'>[]> => {
      const response = await http.post('api/payroll/service-charges/preview', payload);
      return response.data ?? [];
    },

    /**
     * GET api/payroll/payPeriod — open pay periods for the selector.
     * Response shape: { payrollperiod: { data: [...] } }.
     */
    getPayPeriods: async (): Promise<PayPeriodOption[]> => {
      const response = await http.get('api/payroll/payPeriod', { params: { entries: 1000 } });
      const raw: any[] = response.data?.payrollperiod?.data ?? [];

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
     * GET api/payroll/transactionTypes — earning transaction types to post shares under.
     * Response shape: { transtypes: { data: [...] } }.
     */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      const response = await http.get('api/payroll/transactionTypes', { params: { entries: 1000 } });
      const raw: any[] = response.data?.transtypes?.data ?? [];
      return raw
        .map((t: any) => ({
          id: t.id,
          name: t.desc ?? t.name ?? `Type #${t.id}`,
          code: t.code ?? '',
          kind: ((t.entrytype ?? 'E').toUpperCase() === 'D' ? 'deduction' : 'earning') as 'earning' | 'deduction',
        }))
        .filter((t) => t.kind === 'earning');
    },

    /** GET api/payroll/service-charges/{id} (scShow) — per-employee transaction detail for a pool. */
    getPoolDetail: async (id: number): Promise<ServiceChargePoolDetail> => {
      const response = await http.get(`api/payroll/service-charges/${id}`);
      return response.data;
    },

    /** POST api/payroll/service-charges/distribute (scDistribute) — create pool + payroll entries. */
    distribute: async (payload: ServiceChargePayload): Promise<{ message: string; id?: number }> => {
      const response = await http.post('api/payroll/service-charges/distribute', payload);
      return response.data;
    },

    /** DELETE api/payroll/service-charges/{id} (scDestroy) — removes the pool + its payroll_entry rows + shares. */
    deletePool: async (id: number): Promise<boolean> => {
      await http.delete(`api/payroll/service-charges/${id}`);
      return true;
    },
  };
}
