// types/types.loans.ts — Loans module type definitions
// Shapes derived from spec §3 (payroll_loan + payroll_loan_schedule columns)

export type LoanStatus = 'active' | 'paid' | 'suspended';

export interface LoanType {
  id: number;
  name: string;
  code?: string;
  idtrans?: number;
  priority?: number;
}

export interface PayrollPeriod {
  id: number;
  period_start: string;
  period_end: string;
  pay_process_status?: number; // 1 = closed/locked
}

export interface PayrollLoan {
  id: number;
  idacct: number;
  idloantype: number;
  reference_no: string | null;
  principal: number;
  term_count: number;
  amort_amount: number;
  balance: number;
  start_period: number;
  status: LoanStatus;
  remarks: string | null;
  created_by?: number | null;
  created_at?: string;
  updated_at?: string;
  // Resolved relations
  employee?: {
    empid: string;
    fullname: string;
    unit?: string;
    position?: string;
  };
  loan_type?: LoanType;
  // Derived
  paid_terms?: number;    // how many schedule rows are paid
}

export interface PayrollLoanSchedule {
  id: number;
  idloan: number;
  seq: number;
  idpayperiod: number | null;
  due_amount: number;
  paid: 0 | 1;
  idpayrollentry: number | null;
  // Resolved
  period_label?: string;
  status_label?: string;
  status_key?: string;
  running_balance?: number;
}

export interface LoansFilters {
  search: string;
  idloantype: string | number;
  status: string;
  page: number;
  per_page: number;
}

export interface LoanFormPayload {
  idacct: number | null;
  idloantype: number | null;
  reference_no: string;
  principal: number | string;
  term_count: number | string;
  amort_amount: number | string;
  start_period: number | null;
  remarks: string;
}

export interface LoansListResponse {
  data: PayrollLoan[];
  total: number;
  per_page: number;
  current_page: number;
  last_page: number;
}

export interface GeneratePreviewItem {
  idloan: number;
  empid: string;
  fullname: string;
  loan_type_name: string;
  amort_amount: number;
  balance: number;
}

export interface GenerateAmortizationsPayload {
  idperiod: number;
}
