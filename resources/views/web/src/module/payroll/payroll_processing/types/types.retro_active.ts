export interface RetroActiveBreakdownRow {
  period_name: string;      // e.g. "Jan 1 - Jan 15, 2026"
  days_paid: number;        // worked/paid days in that cutoff
  old_daily_rate: number;   // rate actually in force / paid at
  new_daily_rate: number;   // rate computed based on new salary
  daily_rate_diff: number;  // new_daily_rate - old_daily_rate
  amount_owed: number;      // daily_rate_diff * days_paid
}

export interface RetroActiveEmployee {
  empid: string;
  fullname: string;
  position: string;
  unit: string;             // department/cost center
  employee_type: string;
  profile?: string | null;

  // Retro adjustment details
  adjustment_type: string;  // e.g. "Promotion", "Merit Increase"
  effective_date: string;   // e.g. "2026-01-01"
  old_rate: number;         // old monthly salary
  new_rate: number;         // new monthly salary
  affected_periods_count: number;

  // Computed totals (null until processed)
  retro_amount: number | null;     // Sum of breakdown amount_owed
  withholding_tax: number | null;  // tax on retro_amount
  net_pay: number | null;          // retro_amount - withholding_tax

  payroll_status: 'Pending' | 'Processed' | 'Closed' | 'No Rate';
  last_processed: string | null;
  breakdown: RetroActiveBreakdownRow[];
  [key: string]: any;
}

export interface RetroActivePeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  tk_process_status?: number;
  pay_process_status?: number;
  [key: string]: any;
}

export interface RetroActiveGates {
  tk_closed: boolean;
  pay_processed: boolean;
}
