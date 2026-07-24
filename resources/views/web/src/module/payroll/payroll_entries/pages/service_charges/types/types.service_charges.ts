// Distribution method for a service-charge pool.
// Mirrors payroll_service_charge.method (see spec §3): equal share, or weighted by points/hours.
export type ServiceChargeMethod = 'equal' | 'points' | 'hours';
export type ServiceChargeStatus = 0 | 1; // 0: Draft, 1: Distributed

/**
 * A service-charge pool header — one row of `payroll_service_charge`.
 * Per-employee shares are the produced `payroll_entry` rows (source='service_charge').
 */
export interface ServiceChargePool {
  id: number;
  idpayperiod: number;
  payperiod_name: string;
  idtranstype: number | null;
  transtype_name: string;
  transtype_code: string;
  pool_amount: number;
  method: ServiceChargeMethod;
  total_weight: number;
  headcount: number;
  status: ServiceChargeStatus;
  created_by_name?: string;
  created_at: string;
  updated_at: string;
}

/**
 * An eligible employee (accountjob.sc_stat = 1) with the weight used for the
 * chosen method and their computed share for the current pool preview.
 * `empid`, `fullname`, `unit`, `position` mirror vw_accounts_details columns.
 * `idacct` = vw_accounts_details.id (→ payroll_entry.idacct).
 */
export interface EligibleShare {
  idacct: number;
  empid: string;
  fullname: string;
  unit: string;
  position: string;
  points: number;
  hours: number;
  weight: number;       // resolved weight for the active method (equal = 1 each)
  share: number;        // computed = pool × weight / total_weight (or pool / headcount)
}

export interface PayPeriodOption {
  id: number;
  period_name: string;
  period_start: string;
  period_end: string;
  is_closed: boolean;
}

export interface TransactionTypeOption {
  id: number;
  name: string;
  code: string;
  kind: 'earning' | 'deduction';
}

export interface ServiceChargeFilterParams {
  search?: string;
  idpayperiod?: number | string;
  status?: number | string;
  page?: number;
  per_page?: number;
}

/** Payload sent to scPreview / scDistribute. */
export interface ServiceChargePayload {
  idpayperiod: number;
  idtranstype: number | null;
  pool_amount: number;
  method: ServiceChargeMethod;
}
