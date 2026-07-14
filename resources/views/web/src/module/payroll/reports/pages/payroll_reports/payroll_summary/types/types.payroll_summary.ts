export interface PayrollSummaryRow {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  daily_rate: number;
  // earnings
  basic_pay: number;
  ot_pay: number;
  night_diff_pay: number;
  holiday_pay: number;
  leave_pay: number;
  adjustments: number;
  gross_pay: number;
  // deductions
  late_deduction: number;
  undertime_deduction: number;
  absent_deduction: number;
  sss: number;
  philhealth: number;
  pagibig: number;
  withholding_tax: number;
  loans: number;
  other_deductions: number;
  total_deductions: number;
  // result
  net_pay: number;
  breakdown_json?: Record<string, any> | null;
  last_processed?: string | null;
}

export interface PayrollSummaryTotals {
  headcount: number;
  total_gross: number;
  total_deductions: number;
  total_net: number;
  sss: number;
  philhealth: number;
  pagibig: number;
  withholding_tax: number;
  loans: number;
}

export interface PayrollSummaryPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  pay_process_status?: number;
  check_period_flag?: boolean;
  [key: string]: any;
}
