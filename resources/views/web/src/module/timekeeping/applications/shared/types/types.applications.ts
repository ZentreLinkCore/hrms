export type ReportType = 'leaves' | 'logsheet' | 'overtime' | 'obt' | 'change-shift' | 'cancelled';

export interface ApproverChainStep {
  id: number;
  order: number;
  approver: number;
  approver_name?: string;
  status: number; // 0: Pending, 1: Approved, 2: Disapproved, 3: Canceled
  date_approve?: string | null;
  remarks?: string | null;
}

export interface ApplicationRecord {
  id: number;
  docnumber?: string | null;
  idacct: number;
  fullname: string;
  empid: string;
  unit: string; // Department name from vw_accounts_details.unit
  position?: string | null;
  date: string;
  remarks?: string | null;
  file?: string | null;
  idpayperiod?: number | null;
  payperiod_name?: string | null;
  approvers?: ApproverChainStep[] | string | null;
  cancelby?: number | null;
  canceller_name?: string | null;
  cancel_at?: string | null;
  cancel_reason?: string | null;
  date_approve?: string | null;
  status: number; // 0: Pending, 1: Approved, 2: Disapproved
  status_label?: string;
  created_at: string;
  updated_at?: string;

  // Type-specific fields
  pay_period?: string | null;
  // Leaves
  idleave?: number;
  leave_type?: string;
  leave_name?: string;
  leave_alias?: string; // SL, VL, LWOP
  leave_color?: string;
  idtimeleavetype?: number; // 1: Whole Day, 2: 1st Half, 3: 2nd Half
  stime?: string | null;
  etime?: string | null;
  hrs?: number | string;
  days?: number | string;

  // Logsheet & OBT & OT Shift reference
  idshift?: number | null;
  shift_name?: string | null;
  shift_code?: string | null;

  // OBT
  obt_type?: string | null;

  // Overtime
  date_from?: string | null;
  date_to?: string | null;
  planhrs?: number | string | null;
  eto_stat?: number | null; // 0: Inactive, 1: Active

  // Change Shift
  old_shift_name?: string | null;
  old_shift_code?: string | null;
  old_shift_time?: string | null;
  new_shift_name?: string | null;
  new_shift_code?: string | null;
  new_shift_time?: string | null;

  // Cancelled Applications union tag
  application_type?: ReportType;
  application_type_label?: string;
}

export interface ApplicationMetrics {
  total: number;
  pending: number;
  approved: number;
  disapproved: number;
  cancelled?: number;
}

export interface ColumnConfig {
  key: string;
  label: string;
  width?: string;
  align?: 'left' | 'center' | 'right';
  format?: (row: ApplicationRecord) => string;
}

export interface FilterOption {
  value: string | number;
  label: string;
}

export type PortalText = string | { timekeeping: string; employee: string };

export interface ReportConfig {
  type: ReportType;
  title: PortalText;
  description: PortalText;
  icon: string;
  docPrefix: string;
  columns: ColumnConfig[];
  extraFilterKey?: string;
  extraFilterLabel?: string;
  extraFilterOptions?: FilterOption[];
  metricLabels?: {
    total?: string;
    pending?: string;
    approved?: string;
    disapproved?: string;
    cancelled?: string;
  };
}

export interface ApplicationFilterParams {
  search?: string;
  status?: string | number;
  department?: string | number;
  pay_period?: string | number;
  date_from?: string;
  date_to?: string;
  page?: number;
  per_page?: number;
  extra_filter?: string | number;
  [key: string]: any;
}
