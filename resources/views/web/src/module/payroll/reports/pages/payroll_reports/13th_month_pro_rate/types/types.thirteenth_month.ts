// Field names mirror the spec's data contract (13th_month_pro_rate.md §4.5) and the
// verified backend columns: payroll_run_detail.basic_pay, accountjob.hdate, vw_accounts_details.

export interface ThirteenthMonthRow {
  empid: string;
  fullname: string;
  unit: string;
  hire_date: string | null;
  months_worked: number;
  total_basic: number;          // Σ payroll_run_detail.basic_pay across the year (basic only)
  thirteenth_month: number;     // round(total_basic / 12, 2)
}

export interface ThirteenthMonthTotals {
  headcount: number;
  total_basic: number;
  thirteenth_month: number;
}

export interface ThirteenthMonthResponse {
  year: number;
  years: number[];
  employees: ThirteenthMonthRow[];
  totals: ThirteenthMonthTotals;
  count: number;
}
