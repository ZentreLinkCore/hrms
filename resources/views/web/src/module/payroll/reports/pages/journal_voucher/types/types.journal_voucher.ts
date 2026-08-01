export interface JournalVoucherHeaderRow {
  id: number;
  jv_number: string;
  idpayrun: number;
  idpayperiod: number;
  pay_period_code?: string;
  pay_period_label?: string;
  posting_date: string;
  document_date: string;
  reference: string;
  total_debit: number;
  total_credit: number;
  status: number; // 1=Draft, 2=Posted, 3=Exported
  created_by?: number;
  created_at: string;
  updated_at?: string;
}

export interface JournalVoucherDetailRow {
  id: number;
  idjv?: number;
  coaid?: number;
  sapid?: number;
  account_code: string;
  sap_code?: string;
  account_desc: string;
  account_type: 'Expense' | 'Liability' | 'Asset' | 'Equity';
  debit_amount: number;
  credit_amount: number;
  cost_center?: string;
  remarks?: string;
}

export interface JournalVoucherListResponse {
  list: number;
  jvs: {
    data: JournalVoucherHeaderRow[];
    total: number;
    current_page: number;
    per_page: number;
  };
  pay_runs_without_jv?: EligiblePayRunRow[];
}

export interface EligiblePayRunRow {
  id: number;
  idpayperiod: number;
  pay_period_code: string;
  pay_period_label: string;
  total_gross: number;
  total_net: number;
  employee_count: number;
  status: 'Completed' | 'Approved';
  processed_date: string;
}

export interface JvFilterParams {
  search?: string;
  pay_period_id?: number | string;
  status?: number | string;
  page?: number;
  per_page?: number;
}

export interface JvGeneratePayload {
  idpayrun: number;
  posting_date: string;
  document_date: string;
  reference?: string;
  auto_balance_rounding?: boolean;
}

export interface JvSummaryStats {
  total_jvs: number;
  total_debit: number;
  total_credit: number;
  draft_count: number;
  posted_count: number;
  exported_count: number;
}
