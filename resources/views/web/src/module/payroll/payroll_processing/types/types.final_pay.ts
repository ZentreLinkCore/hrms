export interface FinalPayItem {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  status: number;
  profile?: string | null;

  // Final Pay identity fields
  last_day: string;
  separation_reason: 'Resigned' | 'Terminated' | 'End of Contract' | 'Retired' | string;
  clearance_status: 'Cleared' | 'With Accountability' | 'Pending';

  // Attendance (from TK Final Pay Processing)
  reg_hrs: number;
  worked_hrs: number;
  ot_hrs: number;
  late_hrs: number;
  ut_hrs: number;
  leaves: number;
  absents: number;

  // Rate (from accountjob)
  salary: number | null;
  daily_rate: number | null;

  // Final Pay Earnings (null until processed)
  last_salary: number | null;             // unpaid days × daily_rate
  thirteenth_month_prorated: number | null; // Σ basic this year ÷ 12
  leave_conversion: number | null;         // unused leave balance × daily_rate
  separation_pay: number | null;           // if applicable per policy

  // Deductions
  loan_payoff: number | null;              // full outstanding payroll_loan.balance
  accountability_deduction: number | null; // sourced from employee_clearance via GetClearanceAccountabilitiesQuery
  withholding_tax: number | null;
  sss: number | null;
  philhealth: number | null;
  pagibig: number | null;
  total_deductions: number | null;

  // Totals
  gross_pay: number | null;
  net_pay: number | null;

  payroll_status: 'Pending' | 'Processed' | 'Closed' | 'No Rate' | 'No Clearance';
  last_processed: string | null;
  breakdown_json?: any | null;
}

export interface FinalPayPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  tk_process_status?: number;
  pay_process_status?: number;
  [key: string]: any;
}

export interface FinalPayGates {
  tk_closed: boolean;
  pay_processed: boolean;
  clearance_endorsed: boolean;
}
