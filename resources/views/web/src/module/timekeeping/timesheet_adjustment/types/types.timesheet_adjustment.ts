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

  // Change Shift & Logsheet — resulting timesheet audit metrics for the affected date
  timein?: string | null;
  timeout?: string | null;
  late?: number;
  ut?: number;
  absent?: number;
  np?: number;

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
  holiday_type?: string | null;
  ot_reg_days?: number; ot_reg_hrs?: number;
  ot_rd_days?: number; ot_rd_hrs?: number;
  ot_lh_days?: number; ot_lh_hrs?: number;
  ot_lhrd_days?: number; ot_lhrd_hrs?: number;
  ot_sh_days?: number; ot_sh_hrs?: number;
  ot_shrd_days?: number; ot_shrd_hrs?: number;
  ot_lsh_days?: number; ot_lsh_hrs?: number;
  ot_lshrd_days?: number; ot_lshrd_hrs?: number;
  ot_dlh_days?: number; ot_dlh_hrs?: number;
  ot_dlhrd_days?: number; ot_dlhrd_hrs?: number;
  ot_dsh_days?: number; ot_dsh_hrs?: number;
  ot_dshrd_days?: number; ot_dshrd_hrs?: number;

  // Overtime — night premium portion of the OT span (same 12 holiday/rest-day buckets)
  npot_reg_days?: number; npot_reg_hrs?: number;
  npot_rd_days?: number; npot_rd_hrs?: number;
  npot_lh_days?: number; npot_lh_hrs?: number;
  npot_lhrd_days?: number; npot_lhrd_hrs?: number;
  npot_sh_days?: number; npot_sh_hrs?: number;
  npot_shrd_days?: number; npot_shrd_hrs?: number;
  npot_lsh_days?: number; npot_lsh_hrs?: number;
  npot_lshrd_days?: number; npot_lshrd_hrs?: number;
  npot_dlh_days?: number; npot_dlh_hrs?: number;
  npot_dlhrd_days?: number; npot_dlhrd_hrs?: number;
  npot_dsh_days?: number; npot_dsh_hrs?: number;
  npot_dshrd_days?: number; npot_dshrd_hrs?: number;

  // Leave
  leave_type?: string | null;
  leave_alias?: string | null;
  leave_color?: string | null;
  leave_paid?: boolean;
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
