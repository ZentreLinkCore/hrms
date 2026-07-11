export interface ApprovalItem {
  id: number;
  name: string;
  docnumber: string;
  type: string;
  filter: string;
  pending: number;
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
