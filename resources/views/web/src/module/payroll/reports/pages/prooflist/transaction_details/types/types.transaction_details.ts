export interface TransactionItem {
  id: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  transaction_class: 'Earning' | 'Deduction' | 'Adjustment' | 'Allowance';
  transaction_code: string;
  transaction_name: string;
  is_taxable: boolean;
  amount: number;
  quantity?: number;
  rate?: number;
  effective_date: string;
  remarks?: string;
  status: 'Approved' | 'Pending' | 'Processed';
  idpayperiod?: number;
  breakdown?: TransactionBreakdownItem[];
}

export interface TransactionBreakdownItem {
  id: number;
  date: string;
  ref_no: string;
  description: string;
  amount: number;
  entry_by: string;
  status: 'Posted' | 'Pending';
}

export interface TransactionSummary {
  total_earnings: number;
  total_deductions: number;
  total_adjustments: number;
  total_allowances: number;
  total_records: number;
}

export interface TransactionDetailsPeriod {
  id: number | string;
  period_start: string;
  period_end: string;
  paydate?: string;
  pay_process_status: number;
  description?: string;
}
