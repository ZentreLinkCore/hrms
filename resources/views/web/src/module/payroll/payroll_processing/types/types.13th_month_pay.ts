export interface ThirteenthMonthPayItem {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  status: number;
  profile?: string | null;

  // 13th Month details
  hire_date: string;
  months_worked: number;
  total_basic_ytd: number;             // Sum of basic_pay this year
  thirteenth_month_pay: number | null; // total_basic_ytd / 12 (Gross)
  tax_on_excess: number | null;        // Tax calculated on amount exceeding threshold
  net_pay: number | null;              // thirteenth_month_pay - tax_on_excess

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
