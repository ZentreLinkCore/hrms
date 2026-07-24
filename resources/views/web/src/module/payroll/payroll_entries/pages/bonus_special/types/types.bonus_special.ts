export type BonusRunKind = 'earning' | 'deduction';
export type BonusRunMode = 'fixed' | 'per_employee';
export type BonusRunStatus = 0 | 1; // 0: Draft, 1: Posted

export interface BonusRun {
  id: number;
  idpayperiod: number;
  payperiod_name: string;
  idtranstype: number;
  transtype_name: string;
  transtype_code: string;
  name: string;
  kind: BonusRunKind;
  mode: BonusRunMode;
  total_amount: number;
  headcount: number;
  status: BonusRunStatus;
  created_by_name?: string;
  created_at: string;
  updated_at: string;
}

export interface BonusRunEntry {
  id: number;
  idbonusrun: number;
  empid: string;
  employee_name: string;
  department: string;
  position: string;
  amount: number;
  notes?: string;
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
  kind: BonusRunKind;
  taxable: boolean;
}

export interface BonusCandidate {
  empid: string;
  fullname: string;
  department: string;
  position: string;
  amount: number;
  selected: boolean;
}

export interface BonusRunFilterParams {
  search?: string;
  idpayperiod?: number | string;
  idtranstype?: number | string;
  status?: number | string;
  page?: number;
  per_page?: number;
}

export interface BonusRunFormPayload {
  id?: number;
  idpayperiod: number;
  idtranstype: number;
  name: string;
  kind: BonusRunKind;
  mode: BonusRunMode;
  default_fixed_amount?: number;
  entries: { empid: string; amount: number }[];
  status?: BonusRunStatus;
}
