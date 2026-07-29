export interface SapCodeRow {
  id: number;
  sapcodes: string;
  desc: string;
  coaid: number;
  coa_desc?: string;
  status: number;
  statname?: string;
  created_at?: string;
  updated_at?: string;
}

export interface SapCodeFilterOption {
  id: number | string;
  text: string;
}

export interface SapCodeFilters {
  search: string;
  desc: string | number;     // COA parent filter (coaid)
  sap_code: string | number; // SAP code description filter (id)
  status: string | number;
  entries: number;
  page: number;
}

export interface SapCodePayload {
  id?: number;
  sapcodes: string;
  sap_desc: string;
  coa: number | string; // maps to coaid
  status?: number;
}

export interface SapCodeListResponse {
  list: number;
  sapcode: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    data: SapCodeRow[];
  };
  filtersapcode: {
    coa_desc: SapCodeFilterOption[];
    sap_code: SapCodeFilterOption[];
  };
  column?: any;
}

export interface SapCodeSaveResponse {
  success: boolean;
  message: string | Record<string, string[]>;
  sapcode?: SapCodeRow;
}
