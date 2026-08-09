export interface ApplicationStatusRecord {
  id: number;
  idacct?: number;
  empid?: string;
  fullname?: string;
  unit?: string;
  docnumber?: string;
  date?: string;
  date_formatted?: string;
  actuallogs?: string;
  remarks?: string;
  reason?: string;
  status: number; // 0=Pending, 1=Approved, 2=Disapproved, 3=Cancelled
  status_name?: string;
  created_at?: string;
  type?: string;
  str_type?: string;
  old_shift_name?: string;
  new_shift_name?: string;
  ot_logs?: string;
  hrs?: number | string;
  time_start?: string;
  time_end?: string;
  destination?: string;
  activity?: string;
  leave_type?: string;
  day_type?: string;
  approvers?: Array<{
    order: number;
    approver_name: string;
    status: string;
  }>;
}

export interface ApplicationMetrics {
  total: number;
  pending: number;
  approved: number;
  disapproved: number;
  cancelled?: number;
}

export interface FilterOption {
  label: string;
  value: string | number;
}

export interface TableColumnConfig {
  key: string;
  label: string;
  align?: 'left' | 'center' | 'right';
  width?: string;
}

export interface ApplicationTypeConfig {
  type: 'logsheet' | 'changeshift' | 'overtime' | 'obt' | 'leaves';
  title: string;
  description: string;
  icon: string;
  colorTheme: string;
  apiEndpoint: string;
  columns: TableColumnConfig[];
  metricLabels?: {
    total?: string;
    pending?: string;
    approved?: string;
    disapproved?: string;
  };
}
