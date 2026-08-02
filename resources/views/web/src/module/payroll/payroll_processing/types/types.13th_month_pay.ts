export interface ThirteenthMonthPayItem {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  status: number;
  profile?: string | null;

  // 13th Month details
  salary?: number;
  daily_rate?: number | null;
  hire_date: string;
  months_worked: number;
  total_basic_ytd: number;             // Sum of basic_pay this year

  // Annual Rate
  basic_rate: number;                  // current monthly salary x 12 (full annual rate)
  pro_rate: number;                    // total_basic_ytd, actually-earned amount this year

  // Adjustment
  retro: number;                       // HR-entered manual adjustment, default 0

  // Deductions
  absent_amount: number;               // Sum of absent_deduction this year
  undertime_amount: number;            // Sum of undertime_deduction this year
  late_amount: number;                 // Sum of late_deduction this year

  // 13th Month Pay
  total_annual_salary: number;         // pro_rate + retro - absent_amount - undertime_amount - late_amount
  non_taxable: number;                 // min(gross_amount, 90000)
  taxable: number;                     // max(0, gross_amount - 90000)
  gross_amount: number;                // total_annual_salary / 12
  thirteenth_month_pay: number | null; // alias of gross_amount (kept for compatibility)
  tax_on_excess: number | null;        // taxable * 12%
  net_pay: number | null;              // gross_amount - tax_on_excess

  payroll_status: 'Pending' | 'Processed' | 'Closed' | 'No Rate' | 'No Timesheet';
  last_processed: string | null;
  breakdown_json?: any | null;
}

export interface ThirteenthMonthPeriod {
  year: number;
  tk_process_status: number;  // 1 = closed/locked, 0 = open
  pay_process_status: number; // 1 = closed/locked, 0 = open
}

export interface ThirteenthMonthGates {
  tk_closed: boolean;
  pay_processed: boolean;
}
