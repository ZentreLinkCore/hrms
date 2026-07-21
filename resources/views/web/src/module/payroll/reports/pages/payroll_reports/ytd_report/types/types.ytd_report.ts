export interface YtdPeriodBreakdownRow {
  period_id: number;
  period_start: string;
  period_end: string;
  gross_pay: number;
  sss: number;
  sss_wisp: number;
  philhealth: number;
  pagibig: number;
  withholding_tax: number;
  loans: number;
  other_deductions: number;
  total_deductions: number;
  net_pay: number;
  pay_process_status: number; // 1 = closed/final, 0 = draft
}

export interface YtdEmployeeRow {
  // Identity
  payroll_group: string;
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  tax_status: string | null;
  employee_type: string;

  // Earnings/Gross
  annual_gross: number; // Annual Gross Income

  // Non-Taxable
  non_tax_13th: number; // 13th Month And Other Benefits (90K)
  non_tax_de_minimis: number; // De Minimis Benefits
  non_tax_salaries: number; // Salaries & Other Forms of Comp
  non_tax_total: number; // Total Non-taxable

  // Exclusion
  gov_union_dues: number; // Gov't Contribution + Union Dues

  // Taxable
  taxable_basic: number; // Taxable Basic Salary
  taxable_13th: number; // 13th Month & Other Benefits
  taxable_salaries: number; // Salaries & Other Compensation
  taxable_gross: number; // Gross Amount (Taxable)

  // Previous Employer
  prev_taxable: number;
  prev_non_taxable: number;
  prev_add_exclusion: number;
  prev_13th_exempt: number;
  prev_de_minimis: number;
  prev_tax_withheld: number;

  // BIR Tax Annual Computation
  taxable_net_income: number;
  bracket_minimum: number;
  excess_over_minimum: number;
  tax_rate: number;
  tax_on_excess: number;
  fixed_tax: number;
  tax_due: number;
  ytd_tax_withheld: number;
  tax_refund: number;
  tax_payable: number;

  // Monthly Period breakdowns
  periods: YtdPeriodBreakdownRow[];
}

export interface YtdReportTotals {
  headcount: number;
  annual_gross: number;

  // Non-Taxable
  non_tax_13th: number;
  non_tax_de_minimis: number;
  non_tax_salaries: number;
  non_tax_total: number;

  // Exclusion
  gov_union_dues: number;

  // Taxable
  taxable_basic: number;
  taxable_13th: number;
  taxable_salaries: number;
  taxable_gross: number;

  // Previous Employer
  prev_taxable: number;
  prev_non_taxable: number;
  prev_add_exclusion: number;
  prev_13th_exempt: number;
  prev_de_minimis: number;
  prev_tax_withheld: number;

  // BIR Tax Annual Computation
  taxable_net_income: number;
  bracket_minimum: number;
  excess_over_minimum: number;
  tax_on_excess: number;
  fixed_tax: number;
  tax_due: number;
  ytd_tax_withheld: number;
  tax_refund: number;
  tax_payable: number;
}

export interface YtdReportResponse {
  year: number;
  years: number[];
  employees: YtdEmployeeRow[];
  totals: YtdReportTotals;
  count: number;
}
