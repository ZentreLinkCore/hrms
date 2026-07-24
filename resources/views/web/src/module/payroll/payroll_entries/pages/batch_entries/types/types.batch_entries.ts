export type BatchStatus = 'staged' | 'committed';
export type EntryKind = 'earning' | 'deduction';
export type EntrySource = 'manual' | 'batch' | 'recurring' | 'loan' | 'service_charge' | 'bonus';

export interface PayrollEntryBatch {
  id: number;
  idpayperiod: number;
  payperiod_name: string;
  filename: string;
  total_rows: number;
  posted_rows: number;
  valid_rows_count: number;
  invalid_rows_count: number;
  total_amount: number;
  status: BatchStatus;
  created_by_name?: string;
  created_at: string;
  updated_at: string;
}

export interface PayrollEntry {
  id: number;
  idpayperiod: number;
  idacct?: number;
  idtranstype: number;
  transtype_name: string;
  transtype_code: string;
  empid: string;
  employee_name: string;
  department: string;
  kind: EntryKind;
  amount: number;
  taxable: boolean;
  source: EntrySource;
  source_ref?: number;
  remarks?: string;
  status: number; // 0: Draft / 1: Posted
  created_at: string;
}

export interface BatchPreviewRow {
  row_number: number;
  empid: string;
  employee_name?: string;
  department?: string;
  transaction_type: string;
  transtype_name?: string;
  kind?: EntryKind;
  amount: number;
  remarks?: string;
  is_valid: boolean;
  errors: string[];
}

export interface PayPeriodOption {
  id: number;
  period_name: string;
  period_start: string;
  period_end: string;
  is_closed: boolean;
  pay_process_status: number; // 0: Open, 1: Closed
}

export interface TransactionTypeOption {
  id: number;
  name: string;
  code: string;
  kind: EntryKind;
  taxable: boolean;
}

export interface BatchEntriesFilterParams {
  search?: string;
  idpayperiod?: number | string;
  status?: string;
  page?: number;
  per_page?: number;
}

export interface BatchUploadResponse {
  filename: string;
  total_rows: number;
  valid_rows_count: number;
  invalid_rows_count: number;
  total_valid_amount: number;
  rows: BatchPreviewRow[];
}
