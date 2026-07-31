export interface LoanItem {
  id: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  loan_type: string;
  loan_code: string;
  principal_amount: number;
  monthly_amortization: number;
  current_deduction: number;
  total_paid: number;
  remaining_balance: number;
  status: 'Active' | 'Fully Paid' | 'Suspended';
  start_date: string;
  end_date: string;
  idpayperiod?: number;
  schedule?: LoanAmortizationSchedule[];
}

export interface LoanAmortizationSchedule {
  installment_no: number;
  due_date: string;
  period_label: string;
  amount_due: number;
  amount_paid: number;
  balance_after: number;
  status: 'Paid' | 'Pending' | 'Waived';
}

export interface LoanSummary {
  total_principal: number;
  total_current_deductions: number;
  total_remaining_balance: number;
  total_active_loans: number;
  total_completed_loans: number;
}

export interface LoanDetailsPeriod {
  id: number;
  period_start: string;
  period_end: string;
  paydate?: string;
  pay_process_status: number;
  description?: string;
}
