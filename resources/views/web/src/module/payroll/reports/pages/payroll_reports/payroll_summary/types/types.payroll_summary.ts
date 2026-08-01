export interface LeaveBreakdownEntry {
  days: number;
  amount: number;
}

export interface PayrollLeaveType {
  alias: string;
  label: string;
}

export interface PayrollSummaryRow {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  paygroup?: string;
  tax_status: string | null;
  remarks: string | null;
  employee_type: string;
  salary: number;
  daily_rate: number;
  // earnings
  basic_pay: number;
  misc: number;
  ot_pay: number;
  night_diff_pay: number;
  holiday_pay: number;
  leave_pay: number;
  adjustments: number;
  total_taxable: number;
  non_taxable: number;
  gross_pay: number;
  // attendance quantities (used by the detailed register, not the summary table)
  worked_hrs: number;
  late_hrs: number;
  ut_hrs: number;
  absent_days: number;
  leave_days: number;
  leaves_breakdown: Record<string, LeaveBreakdownEntry>;
  // deductions
  late_deduction: number;
  undertime_deduction: number;
  absent_deduction: number;
  sss: number;
  sss_wisp: number;
  philhealth: number;
  pagibig: number;
  withholding_tax: number;
  loans: number;
  hdmf_loan: number;
  sss_loan: number;
  other_deductions: number;
  total_deductions: number;
  // result
  net_pay: number;
  breakdown_json?: Record<string, any> | null;
  last_processed?: string | null;
}

export interface PayrollSummaryTotals {
  headcount: number;
  basic_pay: number;
  misc: number;
  ot_pay: number;
  total_taxable: number;
  non_taxable: number;
  total_gross: number;
  total_deductions: number;
  total_net: number;
  sss: number;
  sss_wisp: number;
  philhealth: number;
  pagibig: number;
  withholding_tax: number;
  loans: number;
  hdmf_loan: number;
  sss_loan: number;
  other_deductions: number;
}

export interface PayrollSummaryPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  pay_process_status?: number;
  check_period_flag?: boolean;
  [key: string]: any;
}
