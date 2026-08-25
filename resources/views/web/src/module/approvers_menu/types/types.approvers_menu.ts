export interface ApprovalItem {
  id: number;
  name: string;
  docnumber: string;
  type: string;
  filter: string;
  pending: number;
  filed_by?: string | number;
  filed_by_name?: string;
  pay_period_status?: number;
  remarks?: string;
  selected?: boolean;
  [key: string]: any;
}

export interface CutoffPeriod {
  id: number;
  period_start: string;
  period_end: string;
  label: string;
}

export interface TypeMetaEntry {
    icon: string;
    color: string;
    bg: string;
}


export interface RawCancellationItem {
  id: number;
  docnumber: string;
  employee?: string;
  type?: string;
  date_filed: string;
  cancel_date: string;
  reason?: string;
  status: string;
  pending: number;
}