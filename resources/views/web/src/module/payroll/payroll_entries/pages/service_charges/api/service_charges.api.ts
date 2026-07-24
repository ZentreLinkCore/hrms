import type {
  ServiceChargePool,
  EligibleShare,
  PayPeriodOption,
  TransactionTypeOption,
  ServiceChargeFilterParams,
  ServiceChargePayload,
} from '../types/types.service_charges';

// ─────────────────────────────────────────────────────────────────────────────
// GATE 1 — DESIGN-FIRST: hard-coded placeholder data, no live HTTP calls yet.
// Field names mirror the real backend: vw_accounts_details (empid, fullname, unit,
// position, id→idacct, sc_stat), payroll_service_charge (spec §3), payroll_period,
// transactiontype. NOTHING here is invented.
//
// TODO(backend): /webkit.backend-implement replaces each method with live calls:
//   getPools        → GET    api/payroll/service-charges
//   getEligible     → POST   api/payroll/service-charges/preview   (scPreview)
//   distribute      → POST   api/payroll/service-charges/distribute (scDistribute)
//   deletePool      → DELETE api/payroll/service-charges/{id}       (scDestroy)
//   getPayPeriods   → GET    api/payroll/payPeriod        (already live in sibling)
//   getTransactionTypes → GET api/payroll/transactionTypes (already live in sibling)
// ─────────────────────────────────────────────────────────────────────────────

const MOCK_PERIODS: PayPeriodOption[] = [
  { id: 101, period_name: 'Jul 1 - Jul 15, 2026', period_start: '2026-07-01', period_end: '2026-07-15', is_closed: false },
  { id: 100, period_name: 'Jun 16 - Jun 30, 2026', period_start: '2026-06-16', period_end: '2026-06-30', is_closed: true },
  { id: 99, period_name: 'Jun 1 - Jun 15, 2026', period_start: '2026-06-01', period_end: '2026-06-15', is_closed: true },
];

const MOCK_TRANSTYPES: TransactionTypeOption[] = [
  { id: 21, name: 'Service Charge', code: 'SVCHG', kind: 'earning' },
  { id: 22, name: 'Other Earnings', code: 'OTHER', kind: 'earning' },
];

// Eligible employees (accountjob.sc_stat = 1). points/hours drive the weighted methods.
const MOCK_ELIGIBLE: Omit<EligibleShare, 'weight' | 'share'>[] = [
  { idacct: 1001, empid: 'EMP001', fullname: 'Dela Cruz, Juan M.', unit: 'Food & Beverage', position: 'Server', points: 10, hours: 88 },
  { idacct: 1002, empid: 'EMP002', fullname: 'Santos, Maria L.', unit: 'Food & Beverage', position: 'Senior Waiter', points: 14, hours: 96 },
  { idacct: 1003, empid: 'EMP003', fullname: 'Reyes, Pedro A.', unit: 'Kitchen', position: 'Line Cook', points: 12, hours: 80 },
  { idacct: 1004, empid: 'EMP004', fullname: 'Garcia, Ana P.', unit: 'Kitchen', position: 'Sous Chef', points: 16, hours: 92 },
  { idacct: 1005, empid: 'EMP005', fullname: 'Torres, Jose R.', unit: 'Front Desk', position: 'Concierge', points: 8, hours: 72 },
  { idacct: 1006, empid: 'EMP006', fullname: 'Flores, Liza C.', unit: 'Front Desk', position: 'Receptionist', points: 8, hours: 84 },
  { idacct: 1007, empid: 'EMP007', fullname: 'Ramos, Mark D.', unit: 'Housekeeping', position: 'Room Attendant', points: 9, hours: 88 },
  { idacct: 1008, empid: 'EMP008', fullname: 'Mendoza, Grace T.', unit: 'Housekeeping', position: 'Supervisor', points: 13, hours: 90 },
  { idacct: 1009, empid: 'EMP009', fullname: 'Aquino, Ben S.', unit: 'Bar', position: 'Bartender', points: 11, hours: 78 },
  { idacct: 1010, empid: 'EMP010', fullname: 'Cruz, Nena V.', unit: 'Bar', position: 'Barback', points: 7, hours: 66 },
  { idacct: 1011, empid: 'EMP011', fullname: 'Villanueva, Rico G.', unit: 'Food & Beverage', position: 'Busser', points: 6, hours: 60 },
  { idacct: 1012, empid: 'EMP012', fullname: 'Bautista, Carmen H.', unit: 'Kitchen', position: 'Pastry Chef', points: 15, hours: 94 },
];

const MOCK_POOLS: ServiceChargePool[] = [
  {
    id: 5, idpayperiod: 100, payperiod_name: 'Jun 16 - Jun 30, 2026',
    idtranstype: 21, transtype_name: 'Service Charge', transtype_code: 'SVCHG',
    pool_amount: 120000, method: 'points', total_weight: 129, headcount: 12,
    status: 1, created_by_name: 'Payroll Admin', created_at: '2026-07-01', updated_at: '2026-07-01',
  },
  {
    id: 4, idpayperiod: 99, payperiod_name: 'Jun 1 - Jun 15, 2026',
    idtranstype: 21, transtype_name: 'Service Charge', transtype_code: 'SVCHG',
    pool_amount: 96000, method: 'equal', total_weight: 12, headcount: 12,
    status: 1, created_by_name: 'Payroll Admin', created_at: '2026-06-16', updated_at: '2026-06-16',
  },
  {
    id: 6, idpayperiod: 101, payperiod_name: 'Jul 1 - Jul 15, 2026',
    idtranstype: 21, transtype_name: 'Service Charge', transtype_code: 'SVCHG',
    pool_amount: 0, method: 'hours', total_weight: 0, headcount: 0,
    status: 0, created_by_name: 'Payroll Admin', created_at: '2026-07-24', updated_at: '2026-07-24',
  },
];

export function useServiceChargesApi() {
  return {
    /** GET api/payroll/service-charges — paginated past pools for the period filter. */
    getPools: async (
      params: ServiceChargeFilterParams = {}
    ): Promise<{ data: ServiceChargePool[]; total: number; current_page: number; last_page: number; per_page: number }> => {
      let rows = [...MOCK_POOLS];
      if (params.idpayperiod) rows = rows.filter((p) => p.idpayperiod === Number(params.idpayperiod));
      if (params.status !== '' && params.status !== undefined && params.status !== null) {
        rows = rows.filter((p) => p.status === Number(params.status));
      }
      if (params.search) {
        const q = String(params.search).toLowerCase();
        rows = rows.filter((p) => p.payperiod_name.toLowerCase().includes(q) || p.transtype_name.toLowerCase().includes(q));
      }
      const perPage = Number(params.per_page) || 10;
      const page = Number(params.page) || 1;
      const total = rows.length;
      const start = (page - 1) * perPage;
      return {
        data: rows.slice(start, start + perPage),
        total,
        current_page: page,
        last_page: Math.max(1, Math.ceil(total / perPage)),
        per_page: perPage,
      };
    },

    /**
     * POST api/payroll/service-charges/preview (scPreview) — eligible employees
     * (accountjob.sc_stat = 1) with their raw weight for the chosen method.
     * Share math is done reactively in the composable so the form previews live.
     */
    getEligible: async (_payload: Partial<ServiceChargePayload> = {}): Promise<Omit<EligibleShare, 'weight' | 'share'>[]> => {
      return MOCK_ELIGIBLE.map((e) => ({ ...e }));
    },

    /** GET api/payroll/payPeriod — open pay periods for the selector. */
    getPayPeriods: async (): Promise<PayPeriodOption[]> => {
      return MOCK_PERIODS.map((p) => ({ ...p }));
    },

    /** GET api/payroll/transactionTypes — earning transaction types to post shares under. */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      return MOCK_TRANSTYPES.filter((t) => t.kind === 'earning').map((t) => ({ ...t }));
    },

    /** POST api/payroll/service-charges/distribute (scDistribute) — create the pool + one earning payroll_entry per employee. */
    distribute: async (_payload: ServiceChargePayload): Promise<{ message: string; id?: number }> => {
      return { message: 'Service charge distributed successfully.', id: 7 };
    },

    /** DELETE api/payroll/service-charges/{id} (scDestroy) — removes the pool and its payroll_entry rows. */
    deletePool: async (_id: number): Promise<boolean> => {
      return true;
    },
  };
}
