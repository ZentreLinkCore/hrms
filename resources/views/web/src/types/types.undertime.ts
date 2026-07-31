export interface UndertimeRecord {
  id: number | string;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  clock_out: string;
  shift_end: string;
  undertime_minutes: number;
  undertime_deduction_hrs: number;
  shift: string;
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  remarks?: string;
  created_at: string;
}

export interface UndertimeEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_undertime_count: number;
  total_undertime_minutes: number;
  total_deduction_hrs: number;
}

export interface UndertimeDepartmentStat {
  department: string;
  total_employees: number;
  total_undertime_count: number;
  total_undertime_minutes: number;
  total_deduction_hrs: number;
}

export interface UndertimeReportStats {
  total_undertime_count: number;
  total_employees_undertime: number;
  total_undertime_minutes: number;
  total_deduction_hours: number;
  avg_undertime_minutes_per_employee: number;
  processed_undertime_count: number;
}

export interface UndertimeReportResponse {
  records: {
    data: UndertimeRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: UndertimeEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: UndertimeDepartmentStat[];
  stats: UndertimeReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
