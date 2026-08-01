export interface RegisterCategoryEntry {
  hrs: number;
  amt: number;
}

export interface RegisterLeaveEntry {
  days: number;
  amount: number;
}

export interface PayrollRegisterLeaveType {
  alias: string;
  label: string;
}

export interface PayrollRegisterRow {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  paygroup?: string;
  employee_type: string;

  salary: number;
  daily_rate: number;

  worked_hrs: number;
  worked_amount: number;
  late_hrs: number;
  late_amount: number;
  ut_hrs: number;
  ut_amount: number;
  absent_days: number;
  absent_amount: number;

  leaves: Record<string, RegisterLeaveEntry>;
  ot: Record<string, RegisterCategoryEntry>;
  night: Record<string, RegisterCategoryEntry>;
  holiday: Record<string, RegisterCategoryEntry>;

  service_charge: number;
  incentives: number;
  retro: number;
  adjustment: number;

  gross_pay: number;

  sss: number;
  sss_wisp: number;
  hdmf: number;
  phic: number;
  withholding_tax: number;
  retro_withholding_tax: number;

  hdmf_loan: number;
  sss_loan: number;

  total_deductions: number;
  net_pay: number;
}

export interface PayrollRegisterPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  pay_process_status?: number;
  [key: string]: any;
}
