export interface SpecialPayItem {
  id?: number | string;
  description: string;
  kind: 'earning' | 'deduction';
  amount: number;
  source: 'bonus' | 'incentive' | 'allowance' | 'manual' | 'correction';
  taxable?: boolean;
}

export interface SpecialPayEmployee {
  empid: string;
  fullname: string;
  profile?: string | null;
  position: string;
  unit: string;
  entry_source: 'Bonus' | 'Incentive' | 'Allowance' | 'Manual' | 'Correction';
  special_items_count: number;
  special_items: SpecialPayItem[];
  gross_pay: number | null;
  statutory_deductions: number | null;
  special_deductions: number | null;
  total_deductions: number | null;
  net_pay: number | null;
  payroll_status: 'Pending' | 'Processed' | 'Closed' | 'No Items';
  contribution_bearing?: boolean;
}

export interface SpecialPayPeriod {
  id: number;
  period_start: string;
  period_end: string;
  tk_process_status?: number;
  pay_process_status?: number;
}

export interface SpecialPayGates {
  tk_closed: boolean;
  pay_processed: boolean;
  statutory_enabled: boolean;
}
