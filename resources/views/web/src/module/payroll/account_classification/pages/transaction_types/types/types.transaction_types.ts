export interface TransactionTypeRow {
  id?: number;
  code: string;
  desc: string;
  ttype_desc?: string;
  idclass?: number;
  classname?: string;
  classcode?: string;
  entrytype?: string | string[];
  coaids?: string | number;
  coaname?: string;
  coacode?: string;
  rate?: number;
  isdef?: number; // 1 = Default, 0 = Optional
  status: number; // 1 = Active, 0 = Disabled
  created_at?: string;
  updated_at?: string;
}

export interface TransactionTypePayload {
  id?: number;
  code: string;
  ttype_desc: string;
  tclass: number | string; // idclass
  entrytype: string[]; // array for multi-select
  coa: number | string; // coaids
  rate?: number;
  isdef?: number;
  status?: number;
}

export interface TransactionTypeFilters {
  desc?: string;
  ttype_code?: string;
  status?: string | number;
  entries?: number;
  page?: number;
}

export interface OptionItem {
  id: number | string;
  value: number | string;
  label: string;
  code?: string;
  desc?: string;
}

export interface TransactionTypeResponse {
  list: number;
  transtypes: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    data: TransactionTypeRow[];
  };
  filter?: any;
  column?: any;
}
