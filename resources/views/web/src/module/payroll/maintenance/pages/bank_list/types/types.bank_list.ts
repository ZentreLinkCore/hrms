export interface BankItem {
  id: number;
  acronym: string;
  bank: string;
  status: number; // 1 = Active, 0 = Disable
  statname?: string;
}

export interface BankListFilter {
  search: string;
  acronym: string;
  bank: string;
  status: number | string | null;
  entries: number;
  page: number;
}

export interface BankFormData {
  id?: number | null;
  acronym: string;
  bank: string;
  status: number;
}

export interface PaginationMeta {
  currentPage: number;
  lastPage: number;
  total: number;
  from: number;
  to: number;
  perPage: number;
}

export interface FilterOption {
  value: string | number;
  label: string;
}
