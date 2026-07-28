export interface LoanTypeRow {
  id?: number;
  code: string;
  desc: string;
  ltypes_desc?: string;
  type: number; // 1 = Government, 2 = Company, 3 = Third Party
  typename?: string;
  loan_mode?: string;
  mode?: string;
  priority?: number;
  idtrans?: number;
  trans_type?: string; // Resolved transaction type description or code
  status: number; // 1 = Active, 0 = Disabled
  statname?: string;
  created_at?: string;
  updated_at?: string;
}

export interface LoanTypePayload {
  id?: number;
  code: string;
  ltypes_desc: string;
  type: number;
  mode: string;
  trans_type: number | string; // idtrans
  priority: number;
  status: number;
}

export interface LoanTypeFilters {
  desc?: string;
  loan_code?: string;
  type?: string | number;
  status?: string | number;
  entries?: number;
  page?: number;
}

export interface TransactionTypeOption {
  id: number;
  code: string;
  desc: string;
}

export interface LoanTypePaginatorMeta {
  current_page: number;
  last_page: number;
  total: number;
  per_page: number;
  from: number;
  to: number;
}
