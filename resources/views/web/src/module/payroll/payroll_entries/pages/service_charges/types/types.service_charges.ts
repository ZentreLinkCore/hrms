// Distribution method for a service-charge pool.
// hours = weighted by worked hours (SC hourly rate); equal = statutory equal share.
export type ServiceChargeMethod = 'hours' | 'equal';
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
  total_workhours: number;
  sc_hourly_rate: number;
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
  hours: number;        // worked hours in the period (hours-method weight)
  weight: number;       // resolved weight for the active method (equal = 1 each, hours = worked hrs)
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

/** One employee row in the pool's transaction-detail modal. */
export interface EmployeeShareDetail {
  no: number;
  idacct: number;
  empid: string;
  employee_name: string;
  unit: string;
  position: string;
  default_hours: number;
  no_of_days: number;
  overtime_days: number;
  overtime_hours: number;
  add_hours: number;
  absences_days: number;
  absences_hours: number;
  less_hours: number;
  net_hours: number;
  share_pct: number;
  net_sc_per_employee: number;
}

/** Header + per-employee breakdown returned by scShow. */
export interface ServiceChargePoolDetail {
  pool: {
    id: number;
    idpayperiod: number;
    cut_off_start: string;
    cut_off_end: string;
    method: ServiceChargeMethod;
    transtype_name: string | null;
    amount: number;
    total_man_hours: number;
    sc_hourly_rate: number;
    total_employees: number;
    total_net_sc: number;
    status: ServiceChargeStatus;
  };
  employees: EmployeeShareDetail[];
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
