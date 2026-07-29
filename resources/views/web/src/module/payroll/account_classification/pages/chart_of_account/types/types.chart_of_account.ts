export interface ChartOfAccountRow {
  id: number;
  code: string;
  desc: string;
  type: string;
  status: number;
  statname?: string;
  created_at?: string;
  updated_at?: string;
}

export interface ChartOfAccountFilterOption {
  id: number | string;
  text: string;
}

export interface ChartOfAccountFilters {
  search: string;
  desc: string | number;
  type: string;
  status: string | number;
  entries: number;
  page: number;
}

export interface ChartOfAccountPayload {
  id?: number;
  code: string;
  coa_desc: string;
  type: string;
  status?: number;
}

export interface ChartOfAccountListResponse {
  list: number;
  coa: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    data: ChartOfAccountRow[];
  };
  filter: {
    coa_desc: ChartOfAccountFilterOption[];
  };
  column?: any;
}

export interface ChartOfAccountSaveResponse {
  success: boolean;
  message: string | Record<string, string[]>;
  coa?: ChartOfAccountRow;
}
