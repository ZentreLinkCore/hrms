export interface BirMonthlyItwParams {
  year?: number;
  month?: number;
  company_id?: number | null;
  paygroup_id?: number | null;
  department_id?: number | null;
  search?: string;
  include_draft?: boolean;
  page?: number;
  per_page?: number;
}

export interface BirMonthlyItwCutoffHeader {
  key: string;
  label: string;
}

export interface BirMonthlyItwEmployeeCutoffDetail {
  run_id: number;
  period_code: string;
  period_start: string;
  period_end: string;
  pay_date: string;
  cycle: 'regular' | 'special' | 'retro' | 'final';
  cutoff_label: string;
  taxable_compensation: number;
  withholding_tax: number;
  tax_adjustment: number;
  tax_refund: number;
  net_tax_withheld: number;
}

export interface BirMonthlyItwEmployeeRow {
  idacct: number;
  empid: string;
  fullname: string;
  profile?: string | null;
  tin: string;
  unit: string;
  position: string;
  paygroup_name: string;
  taxable_compensation: number;
  tax_cutoff_1: number;
  tax_cutoff_2: number;
  tax_special_retro: number;
  tax_adjustments: number;
  tax_refunds: number;
  net_tax_withheld: number;
  payroll_runs_count: number;
  details?: BirMonthlyItwEmployeeCutoffDetail[];
}

export interface BirMonthlyItwSummaryStats {
  reporting_period: string;
  total_employees_withheld: number;
  total_taxable_compensation: number;
  total_gross_tax_withheld: number;
  total_tax_adjustments: number;
  total_tax_refunds: number;
  total_net_tax_withheld: number;
}

export interface BirMonthlyItwResponse {
  summary: BirMonthlyItwSummaryStats;
  cutoff_headers: BirMonthlyItwCutoffHeader[];
  data: BirMonthlyItwEmployeeRow[];
  companies: { id: number; name: string }[];
  paygroups: { id: number; name: string }[];
  departments: { id: number; name: string }[];
  pagination: {
    total: number;
    per_page: number;
    current_page: number;
    last_page: number;
  };
}
