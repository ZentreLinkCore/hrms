export type AdjustmentCategory = 'change-shift' | 'logsheet' | 'overtime' | 'obt' | 'leaves';

export interface ApproverStep {
  id: number;
  order: number;
  approver: number;
  approver_name?: string;
  status: number; // 0: Pending, 1: Approved, 2: Disapproved
  date_approve?: string | null;
  remarks?: string | null;
}

export interface TimesheetAdjustmentRecord {
  id: number;
  docnumber: string;
  idacct: number;
  fullname: string;
  empid: string;
  unit: string;
  position?: string | null;
  date: string; // Affected date
  remarks?: string | null;
  status: number; // 0: Pending, 1: Approved, 2: Disapproved
  status_label?: string;
  category: AdjustmentCategory;
  category_label: string;
  created_at: string;
  date_approve?: string | null;
  approvers?: ApproverStep[] | string | null;

  // Category specific fields
  // Logsheet & OBT & OT
  stime?: string | null;
  etime?: string | null;
  hrs?: number | string;
  days?: number | string;
  shift_name?: string | null;

  // Change Shift
  old_shift_name?: string | null;
  old_shift_time?: string | null;
  new_shift_name?: string | null;
  new_shift_time?: string | null;

  // OBT
  obt_type?: string | null;

  // Overtime
  planhrs?: number | string | null;
  eto_stat?: number | null; // 0: Paid OT, 1: ETO

  // Leave
  leave_type?: string | null;
  leave_alias?: string | null;
  leave_color?: string | null;
  idtimeleavetype?: number | null;
}

export interface TimesheetAdjustmentMetrics {
  total: number;
  pending: number;
  approved: number;
  disapproved: number;
}

export interface TimesheetAdjustmentFilterParams {
  search?: string;
  status?: string | number;
  department?: string | number;
  pay_period?: string | number;
  category?: string;
  page?: number;
  per_page?: number;
}

export interface FilterOption {
  value: string | number;
  label: string;
}
