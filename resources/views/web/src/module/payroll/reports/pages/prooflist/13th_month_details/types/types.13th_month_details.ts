export interface ThirteenthMonthBreakdownDetail {
  month: string;
  basic_pay: number;
  retro_pay: number;
  absent_deduction: number;
  undertime_deduction: number;
  late_deduction: number;
  net_monthly_basis: number;
}

export interface ThirteenthMonthItem {
  id: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  hire_date: string;
  basic_rate: number;
  pro_rate: number;
  total_basic_ytd: number;
  retro: number;
  absent_amount: number;
  undertime_amount: number;
  late_amount: number;
  total_annual_salary: number;
  months_worked: number;
  gross_13th_month: number;
  non_taxable: number;
  taxable: number;
  tax_on_excess: number;
  net_pay: number;
  status: 'Processed' | 'Pending' | 'Draft' | 'Closed';
  last_processed?: string;
  breakdown?: ThirteenthMonthBreakdownDetail[];
}

export interface ThirteenthMonthSummary {
  total_employees: number;
  processed_count: number;
  total_gross_13th_month: number;
  total_net_disbursement: number;
  total_tax_exempt: number;
  total_taxable_excess: number;
  total_withholding_tax: number;
}

export interface ThirteenthMonthPeriodInfo {
  year: string | number;
  year_label: string;
  status: string;
  process_date?: string;
}

export interface ThirteenthMonthDetailsResponse {
  period: ThirteenthMonthPeriodInfo;
  summary: ThirteenthMonthSummary;
  records: ThirteenthMonthItem[];
  count: number;
}
