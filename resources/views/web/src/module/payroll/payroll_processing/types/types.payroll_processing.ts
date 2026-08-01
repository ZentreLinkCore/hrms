export interface LeaveBreakdownRow {
  idleave: number | null;
  leave_alias: string | null;
  leave_type: string | null;
  days: number;
  is_carryover: number;
}

export interface PayrollProcessingItem {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  status: number;
  profile?: string;

  // Pay group scope (paygroup.id / paygroup.group)
  idpaygrp: number | null;
  paygroup: string;
  
  // Hours from timesheet_summary
  reg_hrs: number;
  worked_hrs: number;
  ot_hrs: number;
  late_hrs: number;
  ut_hrs: number;
  leaves: number;
  absents: number;
  has_carryover_leaves?: boolean;

  // Rate preview from accountjob
  salary: number | null;
  daily_rate: number | null;
  hourly_rate?: number;

  // Computed payroll details (null until processed)
  basic_pay?: number | null;
  ot_pay?: number | null;
  night_diff_pay?: number | null;
  holiday_pay?: number | null;
  leave_pay?: number | null;
  adjustments?: number | null;
  retro?: number | null;
  gross_pay: number | null;
  
  late_deduction?: number | null;
  undertime_deduction?: number | null;
  absent_deduction?: number | null;
  
  sss?: number | null;
  philhealth?: number | null;
  pagibig?: number | null;
  withholding_tax?: number | null;
  
  loans?: number | null;
  other_deductions?: number | null;
  total_deductions: number | null;
  
  net_pay: number | null;
  
  payroll_status: 'No Timesheet' | 'No Rate' | 'Pending' | 'Processed' | 'Pending Retro' | 'Closed';
  last_processed: string | null;
  leave_breakdown: LeaveBreakdownRow[];
  breakdown_json?: any | null;

  // Detailed OT and NP breakdown columns
  h_sh?: number;
  h_shrd?: number;
  h_lh?: number;
  h_lhrd?: number;
  h_lsh?: number;
  h_lshrd?: number;
  ot_reg?: number;
  ot_rd?: number;
  ot_sh?: number;
  ot_shrd?: number;
  ot_lh?: number;
  ot_lhrd?: number;
  ot_lsh?: number;
  ot_lshrd?: number;
  np_npreg?: number;
  np_rd?: number;
  np_sh?: number;
  np_shrd?: number;
  np_lh?: number;
  np_lhrd?: number;
  np_lsh?: number;
  np_lshrd?: number;
  npot_npot?: number;
  npot_rd?: number;
  npot_sh?: number;
  npot_shrd?: number;
  npot_lh?: number;
  npot_lhrd?: number;
  npot_lsh?: number;
  npot_lshrd?: number;
  [key: string]: any;
}

export interface PayrollPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  tk_process_status?: number;
  pay_process_status?: number;
  check_period_flag?: boolean;
  [key: string]: any;
}

export interface PayrollGates {
  tk_closed: boolean;
  pay_processed: boolean;
}
