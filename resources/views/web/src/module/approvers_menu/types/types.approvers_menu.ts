export interface ApprovalItem {
  id: number;
  name: string;
  docnumber: string;
  type: string;
  filter: string;
  alias?: string;
  pending: number;
  filed_by?: string | number;
  filed_by_name?: string;
  pay_period_status?: number;
  remarks?: string;
  selected?: boolean;
  pic?: string;
  date?: string;
  stime?: string;
  etime?: string;
  content?: string;
  message?: string;
  approvers?: any[];
  status?: number;
  [key: string]: any;
}

export interface CutoffPeriod {
  id: number;
  period_start: string;
  period_end: string;
  label?: string;
}

export interface TypeMetaEntry {
  icon: string;
  color: string;
  bg: string;
  border?: string;
}

export interface RawCancellationItem {
  id: number;
  docnumber: string;
  employee?: string;
  type?: string;
  date_filed?: string;
  cancel_date?: string;
  reason?: string;
  status: string | number;
  pending: number;
}

export interface LogsheetApprovalItem {
  id: number;
  docnumber: string;
  employee: string;
  date: string;
  stime?: string;
  etime?: string;
  actuallogs: string;
  remarks: string;
  status: number;
  pending: number;
  approvers?: any[];
  alias?: string;
  pic?: string;
}

export interface ApproverStatItem {
  key: string;
  label: string;
  value?: number | string;
  icon: string;
  bg: string;
  color: string;
}

export interface FilterOption {
  value: string;
  label: string;
  icon?: string;
  badge?: number;
}

export interface PaginationData {
  from: number;
  to: number;
  total: number;
  currentPage: number;
  totalPages: number;
  perPage: number;
}