export interface DepartmentDetailItem {
  id: number;
  empid: string;
  full_name: string;
  profile_img: string | null;
  position: string;
  basic_pay: number;
  ot_pay: number;
  allowances: number;
  gross_pay: number;
  sss_ee: number;
  philhealth_ee: number;
  pagibig_ee: number;
  tax_wh: number;
  other_deductions: number;
  total_deductions: number;
  net_pay: number;
  payout_method: 'Bank Transfer' | 'Cash' | 'Check';
  bank_name?: string;
  account_no?: string;
}

export interface ControlTotalScheduleItem {
  id: number;
  department_id: number;
  department_code: string;
  department_name: string;
  department_head: {
    name: string;
    profile_img: string | null;
  };
  headcount: number;
  basic_pay: number;
  ot_pay: number;
  allowances: number;
  gross_pay: number;
  sss_ee: number;
  sss_er: number;
  philhealth_ee: number;
  philhealth_er: number;
  pagibig_ee: number;
  pagibig_er: number;
  tax_wh: number;
  other_deductions: number;
  total_deductions: number;
  net_pay: number;
  bank_payout: number;
  cash_payout: number;
  status: 'Finalized' | 'Draft' | 'Audited';
}

export interface ControlTotalSummary {
  total_headcount: number;
  total_basic_pay: number;
  total_ot_pay: number;
  total_allowances: number;
  total_gross_pay: number;
  total_sss_ee: number;
  total_sss_er: number;
  total_philhealth_ee: number;
  total_philhealth_er: number;
  total_pagibig_ee: number;
  total_pagibig_er: number;
  total_tax_wh: number;
  total_other_deductions: number;
  total_deductions: number;
  total_net_pay: number;
  total_bank_payout: number;
  total_cash_payout: number;
}

export interface PayrollPeriodOption {
  id: number;
  code: string;
  name: string;
  period_start: string;
  period_end: string;
  payout_date: string;
  status: 'Closed' | 'Processing' | 'Draft';
}
