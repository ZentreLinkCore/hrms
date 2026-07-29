export interface PayrollGroup {
  id: number;
  code: string;
  group: string;
  period: string;
  flags: number; // 1 = Active, 0 = Disable
  statname?: string;
}

export interface PayrollGroupFilter {
  search: string;
  group: string;
  period: string;
  status: number | string | null;
  entries: number;
  page: number;
}

export interface PayrollGroupFormData {
  id?: number | null;
  code: string;
  group: string;
  period: string;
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

export const PROCESSING_PERIOD_OPTIONS: FilterOption[] = [
  { value: 'Semi-Monthly', label: 'Semi-Monthly' },
  { value: 'Monthly', label: 'Monthly' },
  { value: 'Weekly', label: 'Weekly' },
  { value: 'Bi-Weekly', label: 'Bi-Weekly' },
  { value: 'Daily', label: 'Daily' },
];
