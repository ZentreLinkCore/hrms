export interface StatutoryDeductionBreakdown {
  sss_no?: string;
  sss_ee: number;
  sss_er: number;
  sss_ec: number;
  sss_wisp: number;
  philhealth_no?: string;
  philhealth_ee: number;
  philhealth_er: number;
  pagibig_no?: string;
  pagibig_ee: number;
  pagibig_er: number;
  pagibig_mp2: number;
  tin_no?: string;
  withholding_tax: number;
}

export interface TimekeepingDeductionBreakdown {
  late_mins: number;
  late_deduction: number;
  undertime_mins: number;
  undertime_deduction: number;
  absent_days: number;
  absent_deduction: number;
}

export interface LoanDeductionItem {
  id: string | number;
  loan_type: string;
  loan_code: string;
  principal_amount: number;
  monthly_amortization: number;
  current_period_deduction: number;
  remaining_balance: number;
}

export interface OtherDeductionItem {
  id: string | number;
  description: string;
  category: string;
  amount: number;
}

export interface DeductionDetailRow {
  id: number | string;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  employment_type: string;
  basic_pay: number;
  gross_pay: number;
  
  // Statutory
  statutory: StatutoryDeductionBreakdown;
  
  // Timekeeping
  timekeeping: TimekeepingDeductionBreakdown;
  
  // Loans
  loans_total: number;
  loans: LoanDeductionItem[];
  
  // Other / Voluntary
  other_deductions_total: number;
  other_deductions: OtherDeductionItem[];
  
  // Calculated totals
  total_statutory: number;
  total_timekeeping: number;
  total_deductions: number;
  net_pay: number;
}

export interface DeductionSummary {
  total_employees: number;
  total_gross_pay: number;
  total_statutory: number;
  total_timekeeping: number;
  total_loans: number;
  total_other_deductions: number;
  total_deductions: number;
  total_net_pay: number;
}

export interface DeductionPeriod {
  id: number | string;
  code: string;
  description: string;
  start_date: string;
  end_date: string;
  payout_date: string;
  pay_process_status: number; // 1 = Finalized, 0 = Draft
}

export interface DeductionFilterState {
  search: string;
  period_id: string | number;
  department: string;
  category: string;
  employment_type: string;
  page: number;
  per_page: number;
}
