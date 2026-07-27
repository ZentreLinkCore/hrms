export type RecurringEntryKind = 'earning' | 'deduction';

export type RecurringEntryFrequency = 'every' | 'monthly' | 'first_half' | 'second_half';

export interface PayrollRecurringEntry {
  id: number;
  idacct: number;
  idaccts?: number[];
  employee_name?: string;
  empid?: string;
  department_name?: string;
  idtranstype: number;
  transtype_name?: string;
  transtype_code?: string;
  kind: RecurringEntryKind;
  amount: number;
  frequency: RecurringEntryFrequency;
  start_period: number | null;
  start_period_name?: string | null;
  end_period: number | null;
  end_period_name?: string | null;
  active: number; // 1 | 0
  is_generated?: boolean;
  remarks: string | null;
  created_by?: number | null;
  created_at?: string;
  updated_at?: string;
}

export interface TransactionTypeOption {
  id: number;
  code: string;
  name?: string;
  description?: string;
  kind: RecurringEntryKind;
}

export interface EmployeeOption {
  id: number;
  empid: string;
  full_name: string;
  department?: string;
}

export interface PayPeriodOption {
  id: number;
  period_name: string;
  period_start: string;
  period_end: string;
  period_type: 'first_half' | 'second_half' | 'monthly';
  pay_process_status: number; // 0 = open, 1 = processed/closed
}

export interface GenerateResult {
  generated_count: number;
  skipped_count: number;
  period_name: string;
}

export interface RecurringEntriesFilter {
  search: string;
  idpayperiod?: string | number;
  idtranstype: string | number;
  kind: string; // '' | 'earning' | 'deduction'
  frequency: string;
  active: string; // '' | '1' | '0'
  page: number;
  per_page: number;
}
