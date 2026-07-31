export interface NightDiffRecord {
  id: number;
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  avatar_url?: string;
  date: string;
  clock_in: string;
  clock_out: string;
  nd_hours: number;
  nd_rate_factor: number;
  nd_type: 'Regular ND' | 'Rest Day ND' | 'Holiday ND' | 'Special Holiday ND';
  shift: string;
  payroll_status: 'Processed' | 'Pending';
  idpayperiod: number;
  pay_period: string;
  created_at: string;
}

export interface NightDiffEmployeeSummary {
  idacct: number;
  empid: string;
  fullname: string;
  department: string;
  position: string;
  total_days_worked: number;
  regular_nd_hrs: number;
  rest_day_nd_hrs: number;
  holiday_nd_hrs: number;
  total_nd_hrs: number;
}

export interface NightDiffDepartmentStat {
  department: string;
  total_employees: number;
  total_nd_hrs: number;
  regular_nd_hrs: number;
  holiday_nd_hrs: number;
}

export interface NightDiffReportStats {
  total_headcount: number;
  total_nd_hours: number;
  regular_nd_hours: number;
  holiday_nd_hours: number;
  avg_nd_per_employee: number;
  processed_nd_hours: number;
}

export interface NightDiffReportResponse {
  records: {
    data: NightDiffRecord[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  employee_summaries: {
    data: NightDiffEmployeeSummary[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
  };
  department_stats: NightDiffDepartmentStat[];
  stats: NightDiffReportStats;
  departments: string[];
  statuses: string[];
  pay_periods: { id: number; period_label: string }[];
}
