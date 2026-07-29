export interface TransactionClassRow {
  id?: number;
  code: string;
  desc: string;
  tclass_desc?: string;
  istax: number; // 0 = Non-taxable, 1 = Taxable
  transtype: number; // 0 = Deductions, 1 = Earnings
  status: number; // 1 = Active, 0 = Disabled
  taxstatname?: string;
  transtypename?: string;
  statusname?: string;
  created_at?: string;
  updated_at?: string;
}

export interface TransactionClassPayload {
  id?: number;
  code: string;
  tclass_desc: string;
  istax: number;
  transtype: number;
  status?: number;
}

export interface TransactionClassFilters {
  desc?: string;
  tclass_code?: string;
  istax?: string | number;
  transtype?: string | number;
  status?: string | number;
  entries?: number;
  page?: number;
}

export interface TransactionClassPaginatorMeta {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

export interface TransactionClassResponse {
  list: number;
  transclass: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    data: TransactionClassRow[];
  };
  filter?: any;
  column?: any;
}
