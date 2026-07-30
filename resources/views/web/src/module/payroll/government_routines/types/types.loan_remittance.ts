export type LoanCategory = 'all' | 'government' | 'company' | 'third_party';
export type PeriodMode = 'monthly' | 'single';

export interface LoanTypeOption {
  id: number;
  code: string;
  desc: string;
  type: number; // 1=Gov, 2=Company, 3=Third-Party
}

export interface LoanRemittanceSummaryByCategory {
  government: number;
  company: number;
  third_party: number;
}

export interface LoanRemittanceSummaryByLoanType {
  loantype_id: number;
  code: string;
  desc: string;
  type: number;
  count: number;
  amount: number;
}

export interface LoanRemittanceSummary {
  period_mode: PeriodMode;
  year: number;
  month: number;
  total_headcount: number;
  total_deductions: number;
  by_category: LoanRemittanceSummaryByCategory;
  by_loan_type: LoanRemittanceSummaryByLoanType[];
}

export interface LoanRemittanceGovIds {
  sss_no?: string;
  pagibig_no?: string;
  philhealth_no?: string;
}

export interface LoanTypeDetail {
  id: number;
  code: string;
  desc: string;
  category: 'Government' | 'Company' | 'Third-Party';
}

export interface LoanRemittanceItem {
  idloan: number;
  idacct: number;
  empid: string;
  fullname: string;
  unit: string;
  position: string;
  gov_ids: LoanRemittanceGovIds;
  loan_type: LoanTypeDetail;
  reference_no: string;
  principal: number;
  term_count: number;
  seq: number;
  deduction_amount: number;
  outstanding_balance: number;
  status: 'Paid' | 'Partial' | 'Fully Paid' | 'Manual Override';
  missing_ref_warning: boolean;
}

export interface LoanRemittanceParams {
  category?: LoanCategory;
  loantype_id?: number | null;
  period_id?: number | null;
  year?: number;
  month?: number;
  pay_group_id?: number | null;
  department?: string;
  search?: string;
  period_mode?: PeriodMode;
  page?: number;
  per_page?: number;
}

export interface LoanRemittanceResponse {
  summary: LoanRemittanceSummary;
  loans: LoanRemittanceItem[];
  loan_types: LoanTypeOption[];
  departments: string[];
  total: number;
  per_page: number;
  page: number;
}
